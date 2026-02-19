<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        // Theme: Gadgets
        $products = [
            ['name' => 'iPhone 15 Pro', 'brand' => 'Apple', 'price' => 999, 'stock' => 'In Stock'],
            ['name' => 'Galaxy S24 Ultra', 'brand' => 'Samsung', 'price' => 1199, 'stock' => 'Limited'],
            ['name' => 'Sony WH-1000XM5', 'brand' => 'Sony', 'price' => 399, 'stock' => 'In Stock'],
            ['name' => 'MacBook Air M3', 'brand' => 'Apple', 'price' => 1099, 'stock' => 'Out of Stock'],
            ['name' => 'Nintendo Switch OLED', 'brand' => 'Nintendo', 'price' => 349, 'stock' => 'In Stock'],
        ];

        return view('products', compact('products'));
    }
}