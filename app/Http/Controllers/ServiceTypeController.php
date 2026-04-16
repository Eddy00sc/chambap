<?php

namespace App\Http\Controllers;

use App\Models\ServiceType;
use Illuminate\Http\Request;

class ServiceTypeController extends Controller
{
    public function index()
    {
        return response()->json(ServiceType::all());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'service_name' => 'required|string|max:80|unique:service_types,service_name',
            'description' => 'nullable|string',
        ]);

        $type = ServiceType::create($validated);
        return response()->json($type, 201);
    }

    public function show($id)
    {
        $type = ServiceType::findOrFail($id);
        return response()->json($type);
    }

    public function update(Request $request, $id)
    {
        $type = ServiceType::findOrFail($id);
        $validated = $request->validate([
            'service_name' => 'sometimes|string|max:80|unique:service_types,service_name,' .$id .',service_type_id',
            'description' => 'nullable|string',
        ]);

        $type->update($validated);
        return response()->json($type);
    }

    public function destroy($id)
    {
        $type = ServiceType::findOrFail($id);
        $type->delete();
        return response()->json(['message', 'Service type deleted successfully']);
    }
}
