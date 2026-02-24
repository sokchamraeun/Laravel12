<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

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
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'details' => 'required',
            'price' => 'required|numeric',
            'quantity' => 'required|integer',
        ]);

        if ($validator->passes()) {
            $product = new Product();
            $product->name = $request->name;
            $product->details = $request->details;
            $product->price = $request->price;
            $product->quantity = $request->quantity;

            if($request->file('image')) {
                $file = $request->file('image');
                $filename = rand(0,999999) . '_' . $file->getClientOriginalName();
                $file->move(public_path('uploads/images/'), $filename);
                $product->image = $filename;
            }
            session()->flash('success', 'Product created successfully');

            $product->save();

                    return response()->json([
            'success' => 200,
            'message' => 'Product created successfully'
        ]);

        }else {
            return response()->json([
                'success' => 400,
                'message' =>"Validation error",
                'errors' => $validator->errors()
            ]);
        }


    }

}
