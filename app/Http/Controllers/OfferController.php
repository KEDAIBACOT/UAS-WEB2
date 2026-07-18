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
    // Halaman "Tawaran Masuk" — daftar offer pending pada produk milik user (sisi seller)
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

    // Ajukan tawaran baru pada suatu produk (selalu diajukan oleh buyer, offer "akar"/root)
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
            'offered_by' => 'buyer',
        ]);

        return back()->with('success', 'Tawaran berhasil diajukan!');
    }

    // Menerima tawaran -> logika inti sesuai PRD.
    // Bisa dipakai seller (menerima offer buyer) maupun buyer (menerima counter-offer seller).
    public function accept(Offer $offer)
    {
        if (! $offer->isRespondableBy(Auth::user())) {
            abort(403, 'Anda tidak memiliki akses untuk merespon tawaran ini.');
        }

        $product = $offer->product;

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

        $redirectRoute = Auth::id() === $product->user_id ? 'offers.index' : 'transactions.index';

        return redirect()->route($redirectRoute)->with('success', 'Tawaran diterima, transaksi selesai!');
    }

    // Menolak tawaran. Bisa dipakai seller maupun buyer.
    // Menolak TIDAK menutup negosiasi untuk produk ini — buyer tetap bisa
    // mengajukan tawaran baru (root offer baru) ke produk yang sama nantinya.
    public function reject(Offer $offer)
    {
        if (! $offer->isRespondableBy(Auth::user())) {
            abort(403, 'Anda tidak memiliki akses untuk merespon tawaran ini.');
        }

        $offer->update(['status' => 'rejected']);

        return back()->with('success', 'Tawaran ditolak.');
    }

    // Memberi tawaran balik (counter-offer). Bisa dipakai seller maupun buyer,
    // sehingga negosiasi bisa bolak-balik (berjenjang) sampai salah satu pihak accept/reject.
    public function counter(Request $request, Offer $offer)
    {
        if (! $offer->isRespondableBy(Auth::user())) {
            abort(403, 'Anda tidak memiliki akses untuk merespon tawaran ini.');
        }

        $validated = $request->validate([
            'offered_price' => 'required|numeric|min:1',
        ]);

        $respondingAsSeller = Auth::id() === $offer->product->user_id;

        DB::transaction(function () use ($offer, $validated, $respondingAsSeller) {
            $offer->update(['status' => 'countered']);

            Offer::create([
                'product_id' => $offer->product_id,
                'buyer_id' => $offer->buyer_id,
                'offered_price' => $validated['offered_price'],
                'status' => 'pending',
                'parent_offer_id' => $offer->id,
                'offered_by' => $respondingAsSeller ? 'seller' : 'buyer',
            ]);
        });

        return back()->with('success', 'Tawaran balik berhasil dikirim.');
    }
}