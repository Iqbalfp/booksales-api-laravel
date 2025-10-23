<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    // Tampilkan semua transaksi
    public function index()
    {
        $transactions = Transaction::all();
        return response()->json($transactions);
    }

    // Simpan transaksi baru
    public function store(Request $request)
    {
        $request->validate([
            'order_number' => 'required|string|unique:transactions',
            'customer_id' => 'required|integer',
            'book_id' => 'required|integer',
            'total_amount' => 'required|numeric',
        ]);

        $transaction = Transaction::create($request->all());

        return response()->json([
            'message' => 'Transaction created successfully',
            'data' => $transaction
        ], 201);
    }

    // Tampilkan satu transaksi
    public function show($id)
    {
        $transaction = Transaction::find($id);
        if (!$transaction) {
            return response()->json(['message' => 'Transaction not found'], 404);
        }
        return response()->json($transaction);
    }

    // Update transaksi
    public function update(Request $request, $id)
    {
        $transaction = Transaction::find($id);
        if (!$transaction) {
            return response()->json(['message' => 'Transaction not found'], 404);
        }

        $request->validate([
            'order_number' => 'sometimes|string|unique:transactions,order_number,' . $transaction->id,
            'customer_id' => 'sometimes|integer',
            'book_id' => 'sometimes|integer',
            'total_amount' => 'sometimes|numeric',
        ]);

        $transaction->update($request->all());

        return response()->json([
            'message' => 'Transaction updated successfully',
            'data' => $transaction
        ]);
    }

    // Hapus transaksi
    public function destroy($id)
    {
        $transaction = Transaction::find($id);
        if (!$transaction) {
            return response()->json(['message' => 'Transaction not found'], 404);
        }

        $transaction->delete();

        return response()->json(['message' => 'Transaction deleted successfully']);
    }
}
