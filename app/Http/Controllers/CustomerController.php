<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;

class CustomerController extends Controller
{
    public function customer()
    {
        $customers = Customer::orderBy('id', 'DESC')->paginate(10);
        return view('customer',[
            'customers' => $customers
        ]);

    }
}
