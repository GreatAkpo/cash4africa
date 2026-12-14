"""
Central Face Recognition API
==============================
Multi-tenant face service using InsightFace (ArcFace buffalo_l).
Serves any number of organisations (Navy, Attendance, etc.)

Endpoints:
  POST /admin/orgs          - Create org (returns org_id + api_key)
  GET  /admin/orgs          - List all orgs
  POST /api/register        - Register face for an identifier
  POST /api/verify          - Compare submitted face vs stored face
  POST /api/search          - AFIS scan (find duplicates across org)
  DELETE /api/delete        - Remove face record

Run:
  uvicorn main:app --host 127.0.0.1 --port 8002
"""

import base64
import json
import os
import secrets
import tempfile

import cv2
import numpy as np
import pymysql
import pymysql.cursors
from dotenv import load_dotenv
from fastapi import FastAPI, HTTPException
from fastapi.middleware.cors import CORSMiddleware
from pydantic import BaseModel
from typing import Optional

load_dotenv()

# ── Config ───────────────────────────────────────────────────────────────────
DB_HOST         = os.getenv("DB_HOST",      "127.0.0.1")
DB_PORT         = int(os.getenv("DB_PORT",  "3306"))
DB_NAME         = os.getenv("DB_NAME",      "faceapi")
DB_USER         = os.getenv("DB_USER",      "root")
DB_PASSWORD     = os.getenv("DB_PASSWORD",  "")
MATCH_THRESHOLD = float(os.getenv("MATCH_THRESHOLD", "0.45"))
ADMIN_KEY       = os.getenv("ADMIN_KEY",    "changeme")

# ── InsightFace (loaded once at startup) ─────────────────────────────────────
from insightface.app import FaceAnalysis

_face_app = None

def get_face_app() -> FaceAnalysis:
    global _face_app
    if _face_app is None:
        _face_app = FaceAnalysis(
            name="buffalo_l",
            providers=["CPUExecutionProvider"],
        )
        _face_app.prepare(ctx_id=0, det_size=(640, 640))
    return _face_app

# ── FastAPI ───────────────────────────────────────────────────────────────────
app = FastAPI(title="Central Face API", version="1.0.0")
app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],
    allow_methods=["*"],
    allow_headers=["*"],
)

# ── DB ────────────────────────────────────────────────────────────────────────
def get_db():
    return pymysql.connect(
        host=DB_HOST, port=DB_PORT, db=DB_NAME,
        user=DB_USER, password=DB_PASSWORD,
        charset="utf8mb4",
        cursorclass=pymysql.cursors.DictCursor,
        autocommit=True,
    )

def validate_org(org_id: str, api_key: str) -> bool:
    conn = get_db()
    try:
        with conn.cursor() as cur:
            cur.execute(
                "SELECT id FROM orgs WHERE org_id=%s AND api_key=%s AND is_active=1",
                (org_id, api_key),
            )
            return cur.fetchone() is not None
    finally:
        conn.close()

# ── Schemas ───────────────────────────────────────────────────────────────────
class OrgCreate(BaseModel):
    name: str
    admin_key: str

class RegisterRequest(BaseModel):
    org_id: str
    api_key: str
    identifier: str        # service_number / phone / staff_id — anything
    face_image: str        # base64 JPEG
    metadata: Optional[dict] = None

class VerifyRequest(BaseModel):
    org_id: str
    api_key: str
    identifier: str
    face_image: str

class SearchRequest(BaseModel):
    org_id: str
    api_key: str
    face_image: str

class DeleteRequest(BaseModel):
    org_id: str
    api_key: str
    identifier: str


class CompareRequest(BaseModel):
    org_id: str
    api_key: str
    image1: str   # base64 — first face (e.g. govt ID)
    image2: str   # base64 — second face (e.g. live selfie)

# ── Helpers ───────────────────────────────────────────────────────────────────
def b64_to_cv2(b64: str):
    if "," in b64:
        b64 = b64.split(",", 1)[1]
    data = base64.b64decode(b64)
    arr = np.frombuffer(data, np.uint8)
    img = cv2.imdecode(arr, cv2.IMREAD_COLOR)
    return img

def extract_embedding(b64: str) -> np.ndarray:
    img = b64_to_cv2(b64)
    if img is None:
        raise HTTPException(400, "Could not decode image")
    fa = get_face_app()
    faces = fa.get(img)
    if not faces:
        raise HTTPException(400, "No face detected in image")
    if len(faces) > 1:
        raise HTTPException(400, "Multiple faces detected — ensure only one face is visible")
    return faces[0].embedding  # 512-dim float32

def cosine_sim(a: np.ndarray, b: np.ndarray) -> float:
    return float(np.dot(a, b) / (np.linalg.norm(a) * np.linalg.norm(b)))

# ── Routes ────────────────────────────────────────────────────────────────────
@app.get("/")
def health():
    return {"status": "ok", "service": "Central Face API", "version": "1.0.0"}

# ── Admin ─────────────────────────────────────────────────────────────────────
@app.post("/admin/orgs")
def create_org(body: OrgCreate):
    if body.admin_key != ADMIN_KEY:
        raise HTTPException(403, "Invalid admin key")
    org_id  = body.name.lower().strip().replace(" ", "_")
    api_key = secrets.token_hex(32)
    conn = get_db()
    try:
        with conn.cursor() as cur:
            cur.execute("SELECT id FROM orgs WHERE org_id=%s", (org_id,))
            if cur.fetchone():
                raise HTTPException(409, f"Org '{org_id}' already exists")
            cur.execute(
                "INSERT INTO orgs (org_id, name, api_key, is_active, created_at) VALUES (%s,%s,%s,1,NOW())",
                (org_id, body.name, api_key),
            )
    finally:
        conn.close()
    return {"org_id": org_id, "name": body.name, "api_key": api_key}

@app.get("/admin/orgs")
def list_orgs(admin_key: str):
    if admin_key != ADMIN_KEY:
        raise HTTPException(403, "Invalid admin key")
    conn = get_db()
    try:
        with conn.cursor() as cur:
            cur.execute("SELECT org_id, name, api_key, is_active, created_at FROM orgs ORDER BY created_at DESC")
            return cur.fetchall()
    finally:
        conn.close()

# ── Register ──────────────────────────────────────────────────────────────────
@app.post("/api/register")
def register(body: RegisterRequest):
    if not validate_org(body.org_id, body.api_key):
        raise HTTPException(403, "Invalid org_id or api_key")

    embedding = extract_embedding(body.face_image)
    emb_json  = json.dumps(embedding.tolist())
    meta_json = json.dumps(body.metadata) if body.metadata else None

    conn = get_db()
    try:
        with conn.cursor() as cur:
            cur.execute(
                "SELECT id FROM face_embeddings WHERE org_id=%s AND identifier=%s",
                (body.org_id, body.identifier),
            )
            existing = cur.fetchone()
            if existing:
                cur.execute(
                    "UPDATE face_embeddings SET embedding=%s, metadata=%s, updated_at=NOW() "
                    "WHERE org_id=%s AND identifier=%s",
                    (emb_json, meta_json, body.org_id, body.identifier),
                )
                action = "updated"
            else:
                cur.execute(
                    "INSERT INTO face_embeddings (org_id, identifier, embedding, metadata, is_active, created_at, updated_at) "
                    "VALUES (%s,%s,%s,%s,1,NOW(),NOW())",
                    (body.org_id, body.identifier, emb_json, meta_json),
                )
                action = "registered"
    finally:
        conn.close()

    return {"success": True, "action": action, "identifier": body.identifier}

# ── Verify ────────────────────────────────────────────────────────────────────
@app.post("/api/verify")
def verify(body: VerifyRequest):
    if not validate_org(body.org_id, body.api_key):
        raise HTTPException(403, "Invalid org_id or api_key")

    conn = get_db()
    try:
        with conn.cursor() as cur:
            cur.execute(
                "SELECT embedding FROM face_embeddings WHERE org_id=%s AND identifier=%s AND is_active=1",
                (body.org_id, body.identifier),
            )
            row = cur.fetchone()
    finally:
        conn.close()

    if not row:
        raise HTTPException(404, f"No face registered for identifier '{body.identifier}'")

    stored    = np.array(json.loads(row["embedding"]), dtype=np.float32)
    submitted = extract_embedding(body.face_image)
    similarity = cosine_sim(stored, submitted)
    matched   = similarity >= MATCH_THRESHOLD

    return {
        "success":    True,
        "matched":    matched,
        "similarity": round(similarity, 4),
        "identifier": body.identifier,
    }

# ── Search (AFIS) ─────────────────────────────────────────────────────────────
@app.post("/api/search")
def search(body: SearchRequest):
    if not validate_org(body.org_id, body.api_key):
        raise HTTPException(403, "Invalid org_id or api_key")

    submitted = extract_embedding(body.face_image)

    conn = get_db()
    try:
        with conn.cursor() as cur:
            cur.execute(
                "SELECT identifier, embedding, metadata FROM face_embeddings WHERE org_id=%s AND is_active=1",
                (body.org_id,),
            )
            rows = cur.fetchall()
    finally:
        conn.close()

    matches = []
    for row in rows:
        stored = np.array(json.loads(row["embedding"]), dtype=np.float32)
        sim    = cosine_sim(stored, submitted)
        if sim >= MATCH_THRESHOLD:
            matches.append({
                "identifier": row["identifier"],
                "similarity": round(sim, 4),
                "metadata":   json.loads(row["metadata"]) if row["metadata"] else None,
            })

    matches.sort(key=lambda x: x["similarity"], reverse=True)

    return {
        "success":          True,
        "duplicate_found":  len(matches) > 0,
        "matches":          matches,
    }

# ── Delete ────────────────────────────────────────────────────────────────────
@app.delete("/api/delete")
def delete(body: DeleteRequest):
    if not validate_org(body.org_id, body.api_key):
        raise HTTPException(403, "Invalid org_id or api_key")

    conn = get_db()
    try:
        with conn.cursor() as cur:
            cur.execute(
                "DELETE FROM face_embeddings WHERE org_id=%s AND identifier=%s",
                (body.org_id, body.identifier),
            )
            affected = cur.rowcount
    finally:
        conn.close()

    if affected == 0:
        raise HTTPException(404, "Identifier not found")

    return {"success": True, "identifier": body.identifier, "deleted": True}



# ── Compare (direct image-to-image, no storage) ──────────────────────────────
@app.post("/api/compare")
def compare(body: CompareRequest):
    if not validate_org(body.org_id, body.api_key):
        raise HTTPException(403, "Invalid org_id or api_key")
    emb1 = extract_embedding(body.image1)
    emb2 = extract_embedding(body.image2)
    similarity = cosine_sim(emb1, emb2)
    matched = similarity >= MATCH_THRESHOLD
    return {"success": True, "matched": matched, "similarity": round(similarity, 4)}

# ── Startup ───────────────────────────────────────────────────────────────────
# Load the face model when the service starts, not on the first request. Loading takes ~15 s,
# and uvicorn's worker supervisor killed workers that were busy loading it (502 to callers).
@app.on_event("startup")
def preload_face_model():
    get_face_app()
