<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use Illuminate\Http\Request;

class BranchController extends Controller
{
    public function index()
    {
        $branches = Branch::all();
        return response()->json([
            'data' => $branches
        ]);
    }

    public function store(Request $request)
    {
        if (is_string($request->input('code'))) $request->merge(['code' => strtoupper(trim($request->input('code')))]);
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|alpha:ascii|size:3|unique:branches,code',
            'locationId' => 'required|exists:locations,id',
            'addressLine1' => 'required|string|max:255',
            'addressLine2' => 'nullable|string|max:255',
            'addressLine3' => 'nullable|string|max:255',
            'phone' => 'required|regex:/^\d{11}$/',
            'email' => 'required|email|max:100',
            'yieldRatioDoor' => 'required|numeric|min:0|max:100',
            'yieldRatioWarehouse' => 'required|numeric|min:0|max:100',
            'region' => 'nullable|string|max:255',
            'pincode' => 'nullable|digits:6',
            'state' => 'required|exists:states,id',
            'discount' => ['nullable', 'numeric', 'min:0', \Illuminate\Validation\Rule::when($request->input('discountType') === 'flat', 'max:99999999.99', 'max:100')],
            'discountType' => 'nullable|string|in:percentage,flat',
        ]);

        $branch = Branch::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'code' => $data['code'],
            'location_id' => $data['locationId'],
            'address_line_1' => $data['addressLine1'],
            'address_line_2' => $data['addressLine2'] ?? null,
            'address_line_3' => $data['addressLine3'] ?? null,
            'phone' => $data['phone'],
            'yield_ratio_door' => $data['yieldRatioDoor'],
            'yield_ratio_warehouse' => $data['yieldRatioWarehouse'],
            'region' => $data['region'] ?? null,
            'pincode' => $data['pincode'] ?? null,
            'state_id' => $data['state'],
            'discount' => $data['discount'] ?? null,
            'discount_type' => $data['discountType'] ?? null,
        ]);

        return response()->json([
            'message' => 'Branch created successfully!',
            'data' => $branch
        ], 201);
    }

    public function show(Branch $branch)
    {
        return response()->json($branch);
    }

    public function update(Request $request, Branch $branch)
    {
        if (is_string($request->input('code'))) $request->merge(['code' => strtoupper(trim($request->input('code')))]);
        // Legacy codes (not 3 letters) stay valid until someone changes them.
        $codeRule = $request->input('code') === strtoupper($branch->code) ? ['required', 'string', 'max:50'] : ['required', 'alpha:ascii', 'size:3'];
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'code' => [...$codeRule, \Illuminate\Validation\Rule::unique('branches', 'code')->ignore($branch->id)],
            'locationId' => 'required|exists:locations,id',
            'addressLine1' => 'required|string|max:255',
            'addressLine2' => 'nullable|string|max:255',
            'addressLine3' => 'nullable|string|max:255',
            'phone' => 'required|regex:/^\d{11}$/',
            'email' => 'required|email|max:100',
            'yieldRatioDoor' => 'required|numeric|min:0|max:100',
            'yieldRatioWarehouse' => 'required|numeric|min:0|max:100',
            'region' => 'nullable|string|max:255',
            'pincode' => 'nullable|digits:6',
            'state' => 'required|exists:states,id',
            'discount' => ['nullable', 'numeric', 'min:0', \Illuminate\Validation\Rule::when($request->input('discountType') === 'flat', 'max:99999999.99', 'max:100')],
            'discountType' => 'nullable|string|in:percentage,flat',
        ]);

        $branch->update([
            'name' => $data['name'],
            'email' => $data['email'],
            'code' => $data['code'],
            'location_id' => $data['locationId'],
            'address_line_1' => $data['addressLine1'],
            'address_line_2' => $data['addressLine2'] ?? null,
            'address_line_3' => $data['addressLine3'] ?? null,
            'phone' => $data['phone'],
            'yield_ratio_door' => $data['yieldRatioDoor'],
            'yield_ratio_warehouse' => $data['yieldRatioWarehouse'],
            'region' => $data['region'] ?? null,
            'pincode' => $data['pincode'] ?? null,
            'state_id' => $data['state'],
            'discount' => $data['discount'] ?? null,
            'discount_type' => $data['discountType'] ?? null,
        ]);

        return response()->json([
            'message' => 'Branch updated successfully!',
            'data' => $branch
        ]);
    }

    public function destroy(Branch $branch)
    {
        $branch->update(['is_active' => false]);

        return response()->json([
            'message' => 'Branch deleted successfully!'
        ]);
    }

    public function activate($id)
    {
        $branch = Branch::findOrFail($id);
        $branch->update(['is_active' => true]);

        return response()->json([
            'message' => 'Branch activated successfully!'
        ]);
    }
}
