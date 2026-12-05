<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class KatalogAlatVendorController extends Controller
{
    public function index(Request $request)
    {
        return view('admin.VendorDestinasiGunung.KatalogAlatVendor.index');
    }
}
