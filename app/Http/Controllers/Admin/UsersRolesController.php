<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
class UsersRolesController extends Controller {
    public function index() { return view('admin.users-roles'); }
}
