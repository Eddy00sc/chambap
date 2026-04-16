<?php

namespace App\Http\Controllers;

use App\Models\Address;
use Illuminate\Http\Request;

class AddressController extends Controller
{
    public function index()
    {
        return response()->json(Address::all());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'entity_type' => 'in:user,company,foreign',
            'address_type' => 'nullable|string|max:50',
            'postal_code_id' => 'required|integer|exist:postal_codes,postal_code_id',
            'street_name' => 'required|string|max:255',
            'ext_number' => 'nullable|string|max:20',
            'int_number' => 'nullable|string|max:20',
            'phone_number' => 'nullable|string|max:20',
            'is_active' => 'boolean' ,
        ]);

        $address = Address::create($validated);
        return response()->json($address, 201);
    }

    public function show($id)
    {
        $address = Address::findOrFail($id);
        return response()->json($address);
    }

    public function update(Request $request, $id)
    {
        $address = Address::findOrFail($id);
        $validated = $request->validate([
            'address_type' => 'string|max:50',
            'is_active' => 'boolean' ,
        ]);

        $address->update($validated);
        return response()->json($address);
    }

    public function destroy($id) 
    {
        $address = Address::findOrFail($id);
        $address->delete();
        return response()->json(['message', 'Address successfully removed']);
    }
     
}
