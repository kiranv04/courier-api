<?php

namespace App\Http\Controllers\Api;

use App\Models\Warehouse;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class WarehouseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $warehouses = Warehouse::all();
        return response()->json([
            'data' => $warehouses
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if (is_string($request->input('code'))) $request->merge(['code' => strtoupper(trim($request->input('code')))]);
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|alpha:ascii|size:3|unique:warehouses,code',
            'phone' => 'required|regex:/^\d{11}$/',
            'email' => 'required|email|max:125',
            'addressLine1' => 'required|string|max:255',
            'addressLine2' => 'nullable|string|max:255',
            'addressLine3' => 'nullable|string|max:255',
            'location_id' => 'required|exists:locations,id',
            'region' => 'nullable|string|max:255',
            'pincode' => 'nullable|digits:6',
            'state' => 'required|exists:states,id'
        ]);

        $warehouse = Warehouse::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'code' => $data['code'],
            'location_id' => $data['location_id'],
            'address_line_1' => $data['addressLine1'],
            'address_line_2' => $data['addressLine2'] ?? null,
            'address_line_3' => $data['addressLine3'] ?? null,
            'phone' => $data['phone'],
            'region' => $data['region'] ?? null,
            'pincode' => $data['pincode'] ?? null,
            'state_id' => $data['state'],
        ]);

        return response()->json([
            'message' => 'Warehouse created successfully',
            'data' => $warehouse
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Warehouse $warehouse)
    {
        return response()->json([
            'data' => $warehouse
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Warehouse $warehouse)
    {
        if (is_string($request->input('code'))) $request->merge(['code' => strtoupper(trim($request->input('code')))]);
        // Legacy codes (not 3 letters) stay valid until someone changes them.
        $codeRule = $request->input('code') === strtoupper($warehouse->code) ? ['string', 'max:100'] : ['alpha:ascii', 'size:3'];
        $data = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'code' => ['sometimes', 'required', ...$codeRule, \Illuminate\Validation\Rule::unique('warehouses', 'code')->ignore($warehouse->id)],
            'location_id' => 'sometimes|required|exists:locations,id',
            'addressLine1' => 'required|string|max:255',
            'addressLine2' => 'nullable|string|max:255',
            'addressLine3' => 'nullable|string|max:255',
            'phone' => 'nullable|regex:/^\d{11}$/',
            'email' => 'nullable|email|max:125',
            'region' => 'nullable|string|max:255',
            'pincode' => 'nullable|digits:6',
            'state' => 'required|exists:states,id'
        ]);

        $warehouse->update([
            'name' => $data['name'] ?? $warehouse->name,
            'email' => $data['email'] ?? $warehouse->email,
            'code' => $data['code'] ?? $warehouse->code,
            'location_id' => $data['location_id'] ?? $warehouse->location_id,
            'address_line_1' => $data['addressLine1'],
            'address_line_2' => $data['addressLine2'] ?? null,
            'address_line_3' => $data['addressLine3'] ?? null,
            'phone' => $data['phone'] ?? $warehouse->phone,
            'region' => $data['region'] ?? null,
            'pincode' => $data['pincode'] ?? null,
            'state_id' => $data['state'],
        ]);

        return response()->json([
            'message' => 'Warehouse updated successfully',
            'data' => $warehouse
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Warehouse $warehouse)
    {
        $warehouse->update(['is_active' => false]);

        return response()->json([
            'message' => 'Warehouse deleted successfully'
        ]);
    }

    public function activate($id)
    {
        $warehouse = Warehouse::findOrFail($id);
        $warehouse->update(['is_active' => true]);

        return response()->json([
            'message' => 'Warehouse activated successfully',
            'data' => $warehouse
        ]);
    }
}
