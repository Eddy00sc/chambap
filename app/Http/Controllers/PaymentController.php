<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        return response()->json(Payment::with(['service', 'paymentMethod'])->get());
    }

    public function store(Request $request)
    {
        $validated = $request->valdiate([
            'service_id' => 'required|exist:services,service_id',
            'payment_method_id' => 'required|exist:payment_methods,payment_method_id',
            'amount' => 'required|numeric|min:0',
            'status' => 'in:pendiente,pagado,reembosado',
            'transaction_reference' => 'nullable|string|max:100',
        ]);

        $payment = Payment::create($validated);
        return response()->json($payment, 201);
    }

    public function show($id)
    {
        $payment = Payment::with(['service', 'paymentMethod'])->findOrFail($id);
        return response()->json($payment);
    }

    public function update(Request $request, $id)
    {
        $payment = Payment::findOrFail($id);
        $validated = $request->validate([
            'status' => 'in:pendiente,pagado,reembolsado',
            'transacion_reference' => 'nullable|string|max:100',
        ]);

        $payment->update($validated);
        return response()->json($payment);
    }

    public function destroy($id)
    {
        $payment = Payment::findOrFail($id);
        $payment->delete();
        return response()->json(['message' => 'Payment deleted successfully']);
    }
}
