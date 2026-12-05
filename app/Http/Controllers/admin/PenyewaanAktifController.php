<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PenyewaanAktifController extends Controller
{
    public function index(Request $request)
    {
        return view('admin.pengajuandanpenyewaan.penyewaan.index');
    }
}
