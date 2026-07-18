<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    // Ambil semua pesan untuk 1 produk (dipanggil via fetch/AJAX)
    public function index(Product $product)
    {
        $messages = Message::where('product_id', $product->id)
            ->where(function ($query) {
                $query->where('sender_id', Auth::id())
                      ->orWhere('receiver_id', Auth::id());
            })
            ->with(['sender', 'receiver'])
            ->orderBy('created_at')
            ->get();

        // Tandai pesan yang masuk ke user ini sebagai sudah dibaca
        Message::where('product_id', $product->id)
            ->where('receiver_id', Auth::id())
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return response()->json($messages);
    }

    // Simpan pesan baru
    public function store(Request $request, Product $product)
    {
        $request->validate([
            'body' => 'required|string|max:1000',
        ]);

        // Kalau yang kirim adalah pemilik produk (penjual), lawan bicaranya
        // adalah pembeli terakhir yang chat di produk ini.
        // Kalau yang kirim bukan pemilik produk (pembeli), lawan bicaranya
        // otomatis adalah pemilik produk (penjual).
        if (Auth::id() === $product->user_id) {
            $lastMessage = Message::where('product_id', $product->id)
                ->where('sender_id', '!=', $product->user_id)
                ->latest()
                ->first();

            if (!$lastMessage) {
                return response()->json([
                    'message' => 'Belum ada pembeli yang memulai percakapan.'
                ], 422);
            }

            $receiverId = $lastMessage->sender_id;
        } else {
            $receiverId = $product->user_id;
        }

        $message = Message::create([
            'product_id'  => $product->id,
            'sender_id'   => Auth::id(),
            'receiver_id' => $receiverId,
            'body'        => $request->body,
        ]);

        return response()->json($message->load('sender'));
    }
}