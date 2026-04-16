<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $customers = Customer::all();
        // FIXED: Changed 'customers.index' to 'customer.index' to match your folder name
        return view('customer.index', compact('customers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('customer.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'          => 'required|string|max:255',
            'email'         => 'required|email|unique:customers,email',
            'address'       => 'required|string|max:500',
            'gender'        => 'required|in:Male,Female,Other',
            'date_of_birth' => 'required|date|before:today',
        ]);

        Customer::create($request->all());
        return redirect()->route('customer.index')->with('success', 'Customer added!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Customer $customer)
    {
        return view('customer.edit', compact('customer'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Customer $customer)
    {
        // FIXED: Added missing '$' to $request and added the missing validation fields
        $request->validate([
            'name'          => 'required|string|max:255',
            'email'         => 'required|email|unique:customers,email,' . $customer->id,
            'address'       => 'required|string|max:500',
            'gender'        => 'required|in:Male,Female,Other',
            'date_of_birth' => 'required|date|before:today',
        ]);

        $customer->update($request->all());
        return redirect()->route('customer.index')->with('success', 'Customer updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Customer $customer)
    {
        $customer->delete();
        return redirect()->route('customer.index')->with('success', 'Customer deleted!');
    }
}