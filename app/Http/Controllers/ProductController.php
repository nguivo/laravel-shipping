<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // sample complex data: an array of products with nested attributes
        $products = [
            [
                'id' => 1,
                'name' => 'Smartphone Model X',
                'price' => 69999,
                'features' => [
                    'Display' => '6.1 inch OLED',
                    'Battery' => '3700 mAh',
                    'Camera' => '12 MP dual rear camera'
                ],
                'images' => [
                    'front' => 'modelx-front.jpg',
                    'back' => 'modelx-back.jpg'
                ]
            ],
            [
                'id' => 2,
                'name' => 'Laptop Pro 15',
                'price' => 1299.99,
                'features' => [
                    'Display' => '15.6 inch retina',
                    'Processor' => 'Intel i7',
                    'Memory' => '16 GB'
                ],
                'images' => [
                    'front' => 'laptoppro-front.jpg',
                    'side' => 'laptoppro-side.jpg'
                ]
            ]
        ];

        // Now we pass the data to the blade view named index
        return view('products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
