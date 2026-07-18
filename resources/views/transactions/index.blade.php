<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
            Riwayat Transaksi
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-50 dark:bg-gray-900 text-gray-600 dark:text-gray-300">
                        <tr>
                            <th class="px-4 py-3">Produk</th>
                            <th class="px-4 py-3">Peran Saya</th>
                            <th class="px-4 py-3">Harga Final</th>
                            <th class="px-4 py-3">Tanggal</th>
                            <th class="px-4 py-3"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($transactions as $transaction)
                            <tr class="border-t border-gray-200 dark:border-gray-700">
                                <td class="px-4 py-3">
                                    <a href="{{ route('products.show', $transaction->product) }}"
                                        class="text-gray-800 dark:text-gray-100 hover:text-indigo-600 dark:hover:text-indigo-400 hover:underline">
                                        {{ $transaction->product->name }}
                                    </a>
                                </td>
                                <td class="px-4 py-3 text-gray-800 dark:text-gray-100">
                                    {{ $transaction->buyer_id === auth()->id() ? 'Pembeli' : 'Penjual' }}
                                </td>
                                <td class="px-4 py-3 font-medium text-indigo-600">
                                    Rp {{ number_format($transaction->final_price, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3 text-gray-500 dark:text-gray-400">
                                    {{ $transaction->created_at->format('d M Y, H:i') }}
                                </td>
                                <td class="px-4 py-3">
                                    <a href="{{ route('transactions.show', $transaction) }}" class="text-indigo-600 hover:underline">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center text-gray-500 dark:text-gray-400">
                                    Belum ada transaksi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>