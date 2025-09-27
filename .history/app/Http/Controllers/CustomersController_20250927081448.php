<?php

namespace App\Http\Controllers;

use App\Models\Customers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CustomersController extends Controller
{
    public function index()
    {
        $customers = Customers::orderBy('id', 'desc')->paginate(2)->withQueryString();
        return view('admin.customers.customers_list', compact('customers'));
    }
    public function ShowCreate()
    {
        $customers = Customers::limit(5)->orderBy('id', 'desc')->get();
        return view('admin.customers.customers_create', compact('customers'));
    }
    public function store(Request $request)
    {
        $Validator = Validator::make($request->all(), [
            'full_name' => 'required',
            'email' => 'nullable|email|unique:customers,email',
            'phone' => 'nullable|unique:customers,phone',
            'password' => 'nullable',
            'notes' => 'nullable',
            'meta' => 'nullable'
        ]);
        if ($Validator->fails()) {
            return redirect()->back()->withErrors($Validator->errors())->withInput();
        }
        // create data 

        $customer = Customers::create([
            'full_name' => $request->full_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => $request->password,
            'status' => $request->status,
            'notes' => $request->notes,
            'meta' => $request->meta
        ]);

        if ($customer) {
            return redirect()->back()->with([
                'status' => 200,
                'success' => 'Customer created successfully'
            ]);
        }
    }
    // public function getLimit()
    // {
    //     $customers = Customers::limit(5)->get();
    //     return view('admin.customers.customers_create', compact('customers'));
    // }








    public function ShowDetail()
    {
        return view('admin.customers.customers_detail');
    }
}
