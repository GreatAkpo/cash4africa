<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
class FundingAdminController extends Controller {
    public function index() { return view('admin.funding'); }
}
