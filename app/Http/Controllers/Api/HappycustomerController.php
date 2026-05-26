<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\HappyCustomer;
use Illuminate\Http\Request;

class HappycustomerController extends Controller
{
    /**
     * Display all customers
     */
    public function index()
    {
        $customers = HappyCustomer::latest()->get();

        return response()->json([
            'status' => true,
            'data' => $customers
        ]);
    }

    /**
     * Store new customer testimonial
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'nullable|string',
            'testimony' => 'nullable|string',
        ]);

        $customer = HappyCustomer::create([
            'name' => $request->name,
            'testimony' => $request->testimony,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Created successfully',
            'data' => $customer
        ], 201);
    }

    /**
     * Show single customer
     */
    public function show(HappyCustomer $happycustomer)
    {
        return response()->json([
            'status' => true,
            'data' => $happycustomer
        ]);
    }

    /**
     * Update customer
     */
    public function update(Request $request, HappyCustomer $happycustomer)
    {
        $request->validate([
            'name' => 'nullable|string',
            'testimony' => 'nullable|string',
        ]);

        $happycustomer->update([
            'name' => $request->name,
            'testimony' => $request->testimony,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Updated successfully',
            'data' => $happycustomer
        ]);
    }

    /**
     * Delete customer
     */
    public function destroy(HappyCustomer $happycustomer)
    {
        $happycustomer->delete();

        return response()->json([
            'status' => true,
            'message' => 'Deleted successfully'
        ]);
    }
}