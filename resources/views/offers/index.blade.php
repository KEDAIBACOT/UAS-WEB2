<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
            Tawaran Masuk
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="space-y-4">
                @forelse ($offers as $offer)
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-5">
                        <div class="flex justify-between items-start">
                            <div>
                                <a href="{{ route('products.show', $offer->product) }}" class="font-semibold text-gray-800 dark:text-gray-100 hover:underline">
                                    {{ $offer->product->name }}
                                </a>
                                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                                    Ditawar oleh: <span class="font-medium">{{ $offer->buyer->name }}</span>
                                </p>
                                <p class="text-indigo-600 font-bold mt-1">
                                    Rp {{ number_format($offer->offered_price, 0, ',', '.') }}
                                </p>
                            </div>
                            <span class="text-xs text-gray-400 dark:text-gray-500">{{ $offer->created_at->diffForHumans() }}</span>
                        </div>

                        <div class="mt-4 flex flex-wrap items-center gap-3">
                            <form action="{{ route('offers.accept', $offer) }}" method="POST">
                                @csrf @method('PATCH')
                                <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-md text-sm">
                                    ✓ Terima
                                </button>
                            </form>

                            <form action="{{ route('offers.reject', $offer) }}" method="POST">
                                @csrf @method('PATCH')
                                <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-md text-sm">
                                    ✗ Tolak
                                </button>
                            </form>

                            <form action="{{ route('offers.counter', $offer) }}" method="POST" class="flex gap-2">
                                @csrf
                                <input type="number" name="offered_price" placeholder="Tawar balik (Rp)" required
                                    class="border border-gray-300 dark:border-gray-600 rounded-md px-3 py-2 text-sm w-40 bg-white dark:bg-gray-900 text-gray-800 dark:text-gray-100">
                                <button type="submit" class="bg-gray-800 text-white px-4 py-2 rounded-md text-sm">
                                    Tawar Balik
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500 dark:text-gray-400">Belum ada tawaran masuk.</p>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>