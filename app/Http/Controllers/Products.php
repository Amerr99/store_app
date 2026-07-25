<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Products extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = [
            [
                'name' => 'Laptop',
                'description' => 'This is the description of the laptop.',
                'image' => 'https://th.bing.com/th/id/OIP.hXWwNOQw15ZVWKlMs-xv0wAAAA?w=294&h=209&c=7&r=0&o=7&dpr=1.3&pid=1.7&rm=3',
                'price' => 600,
                'is_available' => false,
            ],
            [
                'name' => 'Phone',
                'description' => 'This is the description of the phone',
                'image' => 'https://th.bing.com/th/id/OIP.hXWwNOQw15ZVWKlMs-xv0wAAAA?w=294&h=209&c=7&r=0&o=7&dpr=1.3&pid=1.7&rm=3',
                'price' => 300,
                'is_available' => true,
            ],
            [
                'name' => 'Ipad',
                'description' => 'This is the description of the Ipad',
                'image' => 'https://th.bing.com/th/id/OIP.hXWwNOQw15ZVWKlMs-xv0wAAAA?w=294&h=209&c=7&r=0&o=7&dpr=1.3&pid=1.7&rm=3',
                'price' => 700,
                'is_available' => true,
            ]
        ];


        return view('products', compact('products'));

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
