<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    // Simpan ulasan baru untuk sebuah transaksi
    public function store(Request $request, Transaction $transaction)
    {
        // Hanya pembeli di transaksi ini yang boleh memberi ulasan
        if ($transaction->buyer_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses untuk memberi ulasan pada transaksi ini.');
        }

        // Cegah review ganda (selain constraint unique di database, kita cek juga di sini agar pesan errornya ramah)
        if ($transaction->review) {
            return back()->with('error', 'Anda sudah memberikan ulasan untuk transaksi ini.');
        }

        $validated = $request->validate([
            'rating'  => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        Review::create([
            'transaction_id' => $transaction->id,
            'reviewer_id'    => $transaction->buyer_id,
            'reviewee_id'    => $transaction->seller_id,
            'rating'         => $validated['rating'],
            'comment'        => $validated['comment'] ?? null,
        ]);

        return back()->with('success', 'Ulasan berhasil dikirim. Terima kasih!');
    }

    // Menampilkan semua ulasan milik seorang penjual (dipakai di halaman produk / profil penjual)
    public function forSeller(\App\Models\User $user)
    {
        $reviews = $user->reviewsReceived()->with('reviewer')->latest()->paginate(10);

        return view('reviews.index', compact('user', 'reviews'));
    }
}