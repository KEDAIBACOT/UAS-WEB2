<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    // Riwayat transaksi user (sebagai pembeli maupun penjual)
    public function index()
    {
        $transactions = Transaction::where('buyer_id', Auth::id())
            ->orWhere('seller_id', Auth::id())
            ->with(['product', 'buyer', 'seller'])
            ->latest()
            ->get();

        return view('transactions.index', compact('transactions'));
    }

    // Detail satu transaksi
    public function show(Transaction $transaction)
    {
        if ($transaction->buyer_id !== Auth::id() && $transaction->seller_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke transaksi ini.');
        }

        return view('transactions.show', compact('transaction'));
    }
}