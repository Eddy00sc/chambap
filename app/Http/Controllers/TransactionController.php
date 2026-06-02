<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TransactionController extends Controller
{
    /**
     * Transferencia de dinero (requiere firma)
     * POST /api/transactions/transfer
     * Headers requeridos: X-Signature, X-Timestamp, X-Nonce
     */
    public function transfer(Request $request)
    {
        $validated = $request->validate([
            'to_account' => 'required|string',
            'amount' => 'required|numeric|min:0.01',
            'description' => 'nullable|string',
        ]);

        // Si llegó aquí, la firma fue verificada
        return response()->json([
            'message' => 'Transfer completed successfully',
            'transaction' => [
                'from' => $request->user()->id,
                'to' => $validated['to_account'],
                'amount' => $validated['amount'],
                'status' => 'completed',
                'timestamp' => now(),
            ],
        ]);
    }
}