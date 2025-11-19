<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Daftar produk
    private $products = [
        [
            'id' => 1,
            'nama' => 'Cheesecake Blueberry',
            'harga' => 45000,
            'gambar' => 'Cheesecake-Blueberry.jpg',
            'detail' => 'Cheesecake blueberry adalah hidangan penutup yang lembut dan creamy dengan lapisan blueberry segar yang memberikan rasa manis-asam yang seimbang.'
        ],
        [
            'id' => 2,
            'nama' => 'Brownies Fudgy',
            'harga' => 30000,
            'gambar' => 'Brownies Fudgy.jpg',
            'detail' => 'Brownies fudgy dengan tekstur lembap, padat, dan kaya cokelat, cocok untuk pecinta cokelat sejati.'
        ],
        [
            'id' => 3,
            'nama' => 'Red Velvet Slice',
            'harga' => 38000,
            'gambar' => 'Red Velvet Slice.jpg',
            'detail' => 'Red velvet slice yang lembut dengan warna merah khas, dipadukan dengan cream cheese frosting yang manis dan creamy.'
        ],
        [
            'id' => 4,
            'nama' => 'Tiramisu Cup',
            'harga' => 25000,
            'gambar' => 'Tiramissu-cup.jpg',
            'detail' => 'Tiramisu cup dengan lapisan mascarpone lembut, taburan cocoa, dan aroma kopi yang khas—dalam porsi mini yang praktis.'
        ],
        [
            'id' => 5,
            'nama' => 'Matcha Roll Cake',
            'harga' => 50000,
            'gambar' => 'Matcha Roll Cake.jpg',
            'detail' => 'Bolu gulung matcha yang lembut dengan isian krim matcha yang wangi dan tidak terlalu manis, cocok untuk pecinta teh hijau.'
        ],
        [
            'id' => 6,
            'nama' => 'cake strobery',
            'harga' => 80000,
            'gambar' => 'cake strobery.jpg',
            'detail' => 'Kue strawberry adalah kue yang menggunakan buah stroberi sebagai bahan utama, baik dalam adonan, isian, maupun sebagai hiasan.
                         Ciri khas utama dari kue ini adalah perpaduan rasa manis, asam, dan segar dari stroberi dengan tekstur kue yang lembut. .'
        ],
         [
            'id' => 7,
            'nama' => 'small vanilla cake',
            'harga' => 70000,
            'gambar' => 'small vanilla cake.jpg',
            'detail' => 'Small Vanilla Cake adalah kue yang dicirikan oleh ukurannya yang ringkas dan aroma serta rasa vanila yang manis dan lembut. Kue ini seringkali memiliki tekstur yang ringan dan mengembang, menjadikannya pilihan klasik dan serbaguna. . .'
        ],
    ];

    // Halaman beranda
    public function home()
    {
        return view('home', [
            'products' => $this->products
        ]);
    }

    // Halaman daftar semua produk
    public function index()
    {
        return view('products', [
            'products' => $this->products
        ]);
    }

    // Menampilkan detail produk
    public function show($id)
    {
        $product = collect($this->products)->firstWhere('id', $id);

        if (!$product) {
            abort(404);
        }

       
    }
}
