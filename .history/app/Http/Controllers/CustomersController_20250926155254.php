<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CustomersController extends Controller
{
    public function index()
    {
        return view('admin.customers.customers_list');
    }
    public function ShowCreate()
    {
        return view('admin.customers.customers_create');
    }
    public function store(Request $request)
    {
        $Validator = Validator::make($request->all(), [
            'full_name' => 'required',
            'email' => 'nullable|email|unique:customers,email',
            'phone' => 'nullable|unique:customers,phone',
            'password' => 'nullable',
            'status' => 'nullable',
            'notes' => 'nullable',
            'meta' => 'nullable'
        ]);
        if ($Validator->fails()) {
            return redirect()->back()->withErrors($Validator->errors())->withInput();
        }
        // create data 

    }








    public function ShowDetail()
    {
        return view('admin.customers.customers_detail');
    }
}
