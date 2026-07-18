<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
            Detail Transaksi
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">

                <div class="flex gap-4 items-center border-b border-gray-200 dark:border-gray-700 pb-4 mb-4">
                    @if ($transaction->product->photo)
                        <img src="{{ Storage::url($transaction->product->photo) }}" class="w-20 h-20 object-cover rounded-md">
                    @endif
                    <div>
                        <h3 class="font-semibold text-gray-800 dark:text-gray-100">{{ $transaction->product->name }}</h3>
                        <p class="text-indigo-600 font-bold">Rp {{ number_format($transaction->final_price, 0, ',', '.') }}</p>
                    </div>
                </div>

                <dl class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <dt class="text-gray-500 dark:text-gray-400">Peran Saya</dt>
                        <dd class="font-medium text-gray-800 dark:text-gray-100">{{ $transaction->buyer_id === auth()->id() ? 'Pembeli' : 'Penjual' }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-500 dark:text-gray-400">Pembeli</dt>
                        <dd class="font-medium text-gray-800 dark:text-gray-100">{{ $transaction->buyer->name }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-500 dark:text-gray-400">Penjual</dt>
                        <dd class="font-medium text-gray-800 dark:text-gray-100">{{ $transaction->seller->name }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-500 dark:text-gray-400">Harga Disepakati</dt>
                        <dd class="font-medium text-gray-800 dark:text-gray-100">Rp {{ number_format($transaction->final_price, 0, ',', '.') }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-500 dark:text-gray-400">Tanggal Transaksi</dt>
                        <dd class="font-medium text-gray-800 dark:text-gray-100">{{ $transaction->created_at->format('d M Y, H:i') }}</dd>
                    </div>
                </dl>

                @if ($transaction->buyer_id === auth()->id())
                    <div class="mt-6 border-t border-gray-200 dark:border-gray-700 pt-6">
                        @if ($transaction->review)
                            <h3 class="font-semibold text-gray-800 dark:text-gray-100 mb-3">Ulasan Anda</h3>
                            <div class="flex items-center gap-1 mb-2">
                                @for ($i = 1; $i <= 5; $i++)
                                    <svg class="w-5 h-5 {{ $i <= $transaction->review->rating ? 'text-amber-400' : 'text-gray-300 dark:text-gray-600' }}"
                                        fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.957a1 1 0 00.95.69h4.162c.969 0 1.371 1.24.588 1.81l-3.368 2.447a1 1 0 00-.363 1.118l1.287 3.957c.3.921-.755 1.688-1.538 1.118l-3.367-2.447a1 1 0 00-1.176 0l-3.367 2.447c-.783.57-1.838-.197-1.538-1.118l1.287-3.957a1 1 0 00-.363-1.118L2.02 9.384c-.783-.57-.38-1.81.588-1.81h4.162a1 1 0 00.951-.69l1.286-3.957z" />
                                    </svg>
                                @endfor
                            </div>
                            @if ($transaction->review->comment)
                                <p class="text-gray-600 dark:text-gray-300 text-sm">{{ $transaction->review->comment }}</p>
                            @endif
                        @else
                            <h3 class="font-semibold text-gray-800 dark:text-gray-100 mb-3">Beri Ulasan untuk Penjual</h3>
                            <form action="{{ route('reviews.store', $transaction) }}" method="POST">
                                @csrf

                                <div class="mb-3">
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Rating</label>
                                    <div class="flex items-center gap-1" x-data="{ rating: 0 }">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <label class="cursor-pointer">
                                                <input type="radio" name="rating" value="{{ $i }}" class="hidden peer" required
                                                    @click="rating = {{ $i }}">
                                                <svg class="w-7 h-7 text-gray-300 dark:text-gray-600 peer-checked:text-amber-400 hover:text-amber-300 transition"
                                                    :class="rating >= {{ $i }} ? 'text-amber-400' : 'text-gray-300 dark:text-gray-600'"
                                                    fill="currentColor" viewBox="0 0 20 20">
                                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.957a1 1 0 00.95.69h4.162c.969 0 1.371 1.24.588 1.81l-3.368 2.447a1 1 0 00-.363 1.118l1.287 3.957c.3.921-.755 1.688-1.538 1.118l-3.367-2.447a1 1 0 00-1.176 0l-3.367 2.447c-.783.57-1.838-.197-1.538-1.118l1.287-3.957a1 1 0 00-.363-1.118L2.02 9.384c-.783-.57-.38-1.81.588-1.81h4.162a1 1 0 00.951-.69l1.286-3.957z" />
                                                </svg>
                                            </label>
                                        @endfor
                                    </div>
                                    @error('rating') <p class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
                                </div>

                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Komentar (opsional)</label>
                                    <textarea name="comment" rows="3" placeholder="Bagaimana pengalaman Anda dengan penjual ini?"
                                        class="w-full border border-gray-300 dark:border-gray-600 rounded-md px-3 py-2 text-sm bg-white dark:bg-gray-900 text-gray-800 dark:text-gray-100"></textarea>
                                    @error('comment') <p class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
                                </div>

                                <button type="submit" class="bg-indigo-600 text-white px-5 py-2 rounded-md text-sm font-medium hover:bg-indigo-700 transition">
                                    Kirim Ulasan
                                </button>
                            </form>
                        @endif
                    </div>
                @endif

                <div class="mt-6">
                    <a href="{{ route('transactions.index') }}" class="text-indigo-600 dark:text-indigo-400 hover:underline text-sm">
                        ← Kembali ke Riwayat Transaksi
                    </a>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>