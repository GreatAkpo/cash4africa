<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
class LedgerController extends Controller {
    public function index() { return view('admin.ledger'); }
}
