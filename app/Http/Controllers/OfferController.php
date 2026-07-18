<?php

namespace App\Http\Controllers;

use App\Models\Offer;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OfferController extends Controller
{
    // Halaman "Tawaran Masuk" — daftar offer pending pada produk milik user
    public function index()
    {
        $offers = Offer::whereHas('product', function ($query) {
                $query->where('user_id', Auth::id());
            })
            ->where('status', 'pending')
            ->with(['product', 'buyer'])
            ->latest()
            ->get();

        // Tandai semua tawaran pending milik user ini sebagai sudah dibaca
        Offer::whereHas('product', function ($query) {
                $query->where('user_id', Auth::id());
            })
            ->where('status', 'pending')
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return view('offers.index', compact('offers'));
    }

    // Ajukan tawaran baru pada suatu produk
    public function store(Request $request, Product $product)
    {
        if ($product->user_id === Auth::id()) {
            return back()->with('error', 'Anda tidak bisa menawar produk sendiri.');
        }

        if ($product->status !== 'available') {
            return back()->with('error', 'Produk ini sudah tidak tersedia.');
        }

        $validated = $request->validate([
            'offered_price' => 'required|numeric|min:1',
        ]);

        Offer::create([
            'product_id' => $product->id,
            'buyer_id' => Auth::id(),
            'offered_price' => $validated['offered_price'],
            'status' => 'pending',
        ]);

        return back()->with('success', 'Tawaran berhasil diajukan!');
    }

    // Penjual menerima tawaran -> logika inti sesuai PRD
    public function accept(Offer $offer)
    {
        $product = $offer->product;

        if ($product->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses untuk merespon tawaran ini.');
        }

        if ($product->status !== 'available') {
            return back()->with('error', 'Produk ini sudah tidak tersedia.');
        }

        DB::transaction(function () use ($offer, $product) {
            // 1. Update status offer jadi accepted
            $offer->update(['status' => 'accepted']);

            // 2. Buat record transaksi
            Transaction::create([
                'product_id' => $product->id,
                'offer_id' => $offer->id,
                'buyer_id' => $offer->buyer_id,
                'seller_id' => $product->user_id,
                'final_price' => $offer->offered_price,
            ]);

            // 3. Update status produk jadi sold
            $product->update(['status' => 'sold']);

            // 4. Reject semua offer pending lain pada produk yang sama
            Offer::where('product_id', $product->id)
                ->where('id', '!=', $offer->id)
                ->where('status', 'pending')
                ->update(['status' => 'rejected']);
        });

        return redirect()->route('offers.index')->with('success', 'Tawaran diterima, transaksi selesai!');
    }

    // Penjual menolak tawaran
    public function reject(Offer $offer)
    {
        if ($offer->product->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses untuk merespon tawaran ini.');
        }

        $offer->update(['status' => 'rejected']);

        return back()->with('success', 'Tawaran ditolak.');
    }

    // Penjual memberi tawaran balik (counter-offer)
    public function counter(Request $request, Offer $offer)
    {
        if ($offer->product->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses untuk merespon tawaran ini.');
        }

        $validated = $request->validate([
            'offered_price' => 'required|numeric|min:1',
        ]);

        DB::transaction(function () use ($offer, $validated) {
            $offer->update(['status' => 'countered']);

            Offer::create([
                'product_id' => $offer->product_id,
                'buyer_id' => $offer->buyer_id,
                'offered_price' => $validated['offered_price'],
                'status' => 'pending',
                'parent_offer_id' => $offer->id,
            ]);
        });

        return back()->with('success', 'Tawaran balik berhasil dikirim.');
    }
}