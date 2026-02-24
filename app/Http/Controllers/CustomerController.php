<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CustomerController extends Controller
{
    public function customer()
    {
        $customers = Customer::orderBy('id', 'DESC')->paginate(10);
        return view('customer',[
            'customers' => $customers
        ]);

    }
    public function create()
    {
        return view('customer_create');
    }
    public function store(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required|email|unique:customers,email',
            'password' => 'required',
            'phone' => 'required|numeric',
        ]);
        if($validator->passes()) {
            $customer = new Customer();
            $customer->name = $request->name;
            $customer->email = $request->email;
            $customer->password = bcrypt($request->password);
            $customer->phone = $request->phone;

            session()->flash('success', 'Customer created successfully');

            $customer->save();

            return response()->json([
                'success' => 200,
                'message' => 'Customer created successfully'
            ]);
        }else {
            return response()->json([
                'success' => 400,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ]);
        }


    }

}
