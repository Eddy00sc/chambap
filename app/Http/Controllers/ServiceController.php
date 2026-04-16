<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        return response()->json(Service::with([
            'client', 'worker', 'serviceType', 'address'])->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'service_type_id' => 'required|exist:service_types,service_type_id',
            'client_id' => 'required|exist:users,user_id',
            'worker_id' => 'required|exist:users,user_id',
            'description' => 'nullable|string',
            'scheduled_date' => 'nullable|date',
            'address_id' => 'nullable|exist:addresses,address_id',
        ]);

        $service = Service::create($validated);
        return response()->json($service, 201);
    }

    public function show($id)
    {
        $service = Service::findOrFail($id);
        return response()->json($service);
    }

    public function update(Request $request, $id)
    {
        $service = Service::findoOrFail($id);
        $validated = $request->validate([
            'status' => 'in:pendiente,realizado,completado,cancelado',            
            'scheduled_date' => 'nullable|date',
            'finished_date' => 'nullable|date',
            'client_rating' => 'nullable|integer|min:1|max:5',
            'worker_rating' => 'nullable|integer|min:1|max:5',
        ]);

        $service->update($validated);
        return response()->json($service);
    }

    public function destroy($id)
    {
        $service = Service::findORFail($id);
        $service->delete();
        return response()->json(['message' => 'Service successfully removed']);
    }
    
}
