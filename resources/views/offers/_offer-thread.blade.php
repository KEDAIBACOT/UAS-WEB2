@php
    $roleLabel = $offer->offered_by === 'seller' ? $product->user->name : $offer->buyer->name;
    $canRespond = $offer->isRespondableBy(auth()->user());
@endphp

<div class="border border-gray-100 rounded-lg p-4 bg-gray-50 {{ $offer->parent_offer_id ? 'mt-3 ml-4 border-l-2 border-indigo-200' : '' }}">
    <div class="flex justify-between items-start">
        <div>
            <p class="font-medium text-gray-800">
                {{ $roleLabel }}
                <span class="text-sm text-gray-500 font-normal">
                    {{ $offer->offered_by === 'seller' ? 'menawar balik' : 'menawar' }}
                </span>
            </p>
            <p class="text-indigo-600 font-bold">
                Rp {{ number_format($offer->offered_price, 0, ',', '.') }}
            </p>
            <p class="text-xs text-gray-400 mt-1">
                {{ $offer->created_at->diffForHumans() }}
            </p>
        </div>

        <span class="text-xs px-2 py-1 rounded-full font-medium
            @if ($offer->status === 'pending') bg-yellow-100 text-yellow-800
            @elseif ($offer->status === 'accepted') bg-green-100 text-green-800
            @elseif ($offer->status === 'rejected') bg-red-100 text-red-800
            @else bg-gray-100 text-gray-600
            @endif">
            {{ ucfirst($offer->status) }}
        </span>
    </div>

    @if ($canRespond)
        <div class="mt-3 flex flex-col gap-2">
            <div class="flex flex-wrap gap-2 items-center">
                <form action="{{ route('offers.accept', $offer) }}" method="POST">
                    @csrf @method('PATCH')
                    <button type="submit"
                        onclick="return confirm('Terima tawaran ini? Produk akan ditandai terjual.')"
                        class="bg-green-600 text-white px-4 py-1.5 rounded-md text-xs font-medium hover:bg-green-700 transition">
                        ✓ Terima
                    </button>
                </form>

                <form action="{{ route('offers.reject', $offer) }}" method="POST">
                    @csrf @method('PATCH')
                    <button type="submit"
                        class="bg-red-600 text-white px-4 py-1.5 rounded-md text-xs font-medium hover:bg-red-700 transition">
                        ✗ Tolak
                    </button>
                </form>
            </div>

            <form action="{{ route('offers.counter', $offer) }}" method="POST" class="flex gap-2 items-center">
                @csrf
                <input type="number" name="offered_price" placeholder="Tawar balik (Rp)" required
                    class="border border-gray-300 dark:border-gray-600 rounded-md px-3 py-1.5 text-xs w-36 bg-white dark:bg-gray-900 text-gray-800 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-500">
                <button type="submit"
                    class="bg-gray-800 text-white px-4 py-1.5 rounded-md text-xs font-medium hover:bg-gray-900 transition">
                    Tawar Balik
                </button>
            </form>
        </div>
    @endif

    @if ($offer->childOffer)
        @include('offers._offer-thread', ['offer' => $offer->childOffer, 'product' => $product])
    @endif
</div>