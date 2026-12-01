<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $isLight = session('theme', 'dark') === 'light';

        // Data kategori
        $categories = [
            ['icon' => 'tent', 'name' => 'Tenda', 'slug' => 'tenda', 'total' => ' 2 item'],
            ['icon' => 'backpack', 'name' => 'Tas & Carrier', 'slug' => 'tas-carrier', 'total' => '5 item'],
            ['icon' => 'bed', 'name' => 'Perlengkapan Tidur', 'slug' => 'perlengkapan-tidur', 'total' => '4 item'],
            ['icon' => 'utensils', 'name' => 'Peralatan Memasak', 'slug' => 'peralatan-memasak', 'total' => '12 item'],
            ['icon' => 'shirt', 'name' => 'Pakaian Pendakian', 'slug' => 'pakaian-pendakian', 'total' => '20 item'],
        ];

        // Data produk
        $products = [
            [
                'name' => 'Tenda Dome 4 Orang',
                'category' => 'tenda',
                'price' => 75000,
                'image' => '/images/tenda.jpg',
            ],
            [
                'name' => 'Carrier 60 Liter',
                'category' => 'tas-carrier',
                'price' => 50000,
                'image' => '/images/carrier.jpg',
            ],
            [
                'name' => 'Sleeping Bag Ultralight',
                'category' => 'perlengkapan-tidur',
                'price' => 30000,
                'image' => '/images/sleeping_bag.jpg',
            ],
            [
                'name' => "Trekking Pole Carbon",
                "category" => "peralatan-memasak", // Sesuaikan kategorinya
                "price" => 20000,
                "image" => "/images/trekking_pole.jpg",
            ],
            [
                "name" => "Gas Kaleng Canister",
                "category" => "peralatan-memasak",
                "price" => 25000,
                "image" => "/images/gas_canister.jpg",
            ],
            [
                "name" => "Sepatu Hiking Waterproof",
                "category" => "pakaian-pendakian",
                "price" => 60000,
                "image" => "/images/hiking_shoes.jpg",
            ],
        ];

        return view('vendor.home', compact('isLight', 'categories', 'products'));
    }
}
