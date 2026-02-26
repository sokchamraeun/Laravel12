<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    //
    public function index()
    {

        $Products = Product::orderBy('id', 'DESC')->paginate(8);

        return view('product',[
            'Products' => $Products
        ]);
    }

    public function create()
    {
        return view('create');
    }

    public function edit()
    {
        return view('edit');
    }

}
