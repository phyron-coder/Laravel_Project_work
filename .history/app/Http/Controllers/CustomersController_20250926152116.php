<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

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
    public function store(Request $request) {
        $Validator = Validator::make($request->all(), [
            'full_name' => 'required',
        ])
    }








    public function ShowDetail()
    {
        return view('admin.customers.customers_detail');
    }
}
