<x-app-layout>
    <x-slot name="header">
        <x-back-button />
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
            {{ __('Detail Produk') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <!-- Breadcrumb -->
            <nav class="flex items-center text-sm text-gray-500 dark:text-gray-400 mb-4">
                <a href="{{ route('products.index') }}" class="hover:text-indigo-600 dark:hover:text-indigo-400">Jelajah Produk</a>
                <svg class="w-4 h-4 mx-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
                <span class="text-gray-700 dark:text-gray-200 font-medium truncate">{{ $product->name }}</span>
            </nav>

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 p-6">

                    <div>
                        @if ($product->photo)
                            <img src="{{ Storage::url($product->photo) }}" class="w-full aspect-square object-cover rounded-lg">
                        @else
                            <div class="w-full aspect-square bg-gray-100 flex items-center justify-center text-gray-300 rounded-lg">
                                <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14M14 8h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                        @endif
                    </div>

                    <div>
                        <div class="flex items-center gap-2 flex-wrap">
                            <h1 class="text-2xl font-bold text-gray-800">{{ $product->name }}</h1>
                            <span class="bg-gray-100 text-gray-600 text-xs font-medium px-2 py-1 rounded-full">{{ $product->condition }}</span>
                            @if ($product->status === 'sold')
                                <span class="bg-red-100 text-red-700 text-xs font-medium px-2 py-1 rounded-full">Terjual</span>
                            @endif
                        </div>
                        <p class="text-indigo-600 text-2xl font-bold mt-3">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </p>
                        <p class="text-sm text-gray-500 mt-1">
                            Kategori: {{ $product->category->name }}
                        </p>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                            Dijual oleh:
                            <a href="{{ route('reviews.seller', $product->user) }}" class="font-medium text-gray-700 dark:text-gray-200 hover:text-indigo-600 dark:hover:text-indigo-400 hover:underline">
                                {{ $product->user->name }}
                            </a>
                        </p>

                        @if ($product->user->reviewsCount() > 0)
                            <div class="flex items-center gap-1 mt-1">
                                @php $avg = round($product->user->averageRating(), 1); @endphp
                                @for ($i = 1; $i <= 5; $i++)
                                    <svg class="w-4 h-4 {{ $i <= round($avg) ? 'text-amber-400' : 'text-gray-300 dark:text-gray-600' }}"
                                        fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.957a1 1 0 00.95.69h4.162c.969 0 1.371 1.24.588 1.81l-3.368 2.447a1 1 0 00-.363 1.118l1.287 3.957c.3.921-.755 1.688-1.538 1.118l-3.367-2.447a1 1 0 00-1.176 0l-3.367 2.447c-.783.57-1.838-.197-1.538-1.118l1.287-3.957a1 1 0 00-.363-1.118L2.02 9.384c-.783-.57-.38-1.81.588-1.81h4.162a1 1 0 00.951-.69l1.286-3.957z" />
                                    </svg>
                                @endfor
                                <span class="text-sm text-gray-500 dark:text-gray-400 ml-1">
                                    {{ $avg }} ({{ $product->user->reviewsCount() }} ulasan)
                                </span>
                            </div>
                        @else
                            <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">Belum ada ulasan</p>
                        @endif

                        <div class="mt-4">
                            <h3 class="font-semibold text-gray-700">Deskripsi</h3>
                            <p class="text-gray-600 mt-1 leading-relaxed">{{ $product->description }}</p>
                        </div>

                        @if ($product->status === 'sold')
                            <div class="mt-6 bg-red-50 text-red-700 px-4 py-3 rounded-lg border border-red-100">
                                Produk ini sudah terjual.
                            </div>
                        @elseif ($product->user_id === auth()->id())
                            <div class="mt-6 flex gap-3">
                                <a href="{{ route('products.edit', $product) }}"
                                    class="bg-amber-500 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-amber-600 transition">
                                    Edit Produk
                                </a>
                                <form action="{{ route('products.destroy', $product) }}" method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit"
                                        class="bg-red-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-red-700 transition">
                                        Hapus Produk
                                    </button>
                                </form>
                            </div>
                        @else
                            <form action="{{ route('offers.store', $product) }}" method="POST" class="mt-6">
                                @csrf
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Ajukan Tawaran (Rp)</label>
                                <div class="flex gap-3">
                                    <input type="number" name="offered_price" required
                                        class="border border-gray-300 dark:border-gray-600 rounded-lg px-3 py-2 w-full bg-white dark:bg-gray-900 text-gray-800 dark:text-gray-100 focus:ring-indigo-500 focus:border-indigo-500">
                                    <button type="submit"
                                        class="bg-indigo-600 text-white px-5 py-2 rounded-lg font-medium hover:bg-indigo-700 transition whitespace-nowrap">
                                        Kirim Tawaran
                                    </button>
                                </div>
                                @error('offered_price')
                                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </form>
                        @endif
                    </div>

                </div>
            </div>

            @if ($product->offers->count() > 0)
                <div class="mt-6 bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <h3 class="font-semibold text-gray-800 mb-4">Riwayat Tawaran</h3>
                    <div class="space-y-3">
                        @foreach ($product->offers->whereNull('parent_offer_id') as $offer)
                            <div class="border border-gray-100 rounded-lg p-4 bg-gray-50">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <p class="font-medium text-gray-800">
                                            {{ $offer->buyer->name }}
                                            <span class="text-sm text-gray-500 font-normal">menawar</span>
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

                                @if ($product->user_id === auth()->id() && $offer->status === 'pending')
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
                                    <div class="mt-3 ml-4 pl-4 border-l-2 border-indigo-200">
                                        <p class="text-sm text-gray-500 mb-1">Tawar balik:</p>
                                        <p class="font-medium text-gray-800">
                                            Rp {{ number_format($offer->childOffer->offered_price, 0, ',', '.') }}
                                            <span class="text-xs px-2 py-0.5 rounded-full font-medium ml-2
                                                @if ($offer->childOffer->status === 'pending') bg-yellow-100 text-yellow-800
                                                @elseif ($offer->childOffer->status === 'accepted') bg-green-100 text-green-800
                                                @elseif ($offer->childOffer->status === 'rejected') bg-red-100 text-red-800
                                                @else bg-gray-100 text-gray-600
                                                @endif">
                                                {{ ucfirst($offer->childOffer->status) }}
                                            </span>
                                        </p>

                                        @if ($product->user_id === auth()->id() && $offer->childOffer->status === 'pending')
                                            <div class="mt-2 flex flex-col gap-2">
                                                <div class="flex flex-wrap gap-2 items-center">
                                                    <form action="{{ route('offers.accept', $offer->childOffer) }}" method="POST">
                                                        @csrf @method('PATCH')
                                                        <button type="submit"
                                                            onclick="return confirm('Terima tawaran ini? Produk akan ditandai terjual.')"
                                                            class="bg-green-600 text-white px-4 py-1.5 rounded-md text-xs font-medium hover:bg-green-700 transition">
                                                            ✓ Terima
                                                        </button>
                                                    </form>

                                                    <form action="{{ route('offers.reject', $offer->childOffer) }}" method="POST">
                                                        @csrf @method('PATCH')
                                                        <button type="submit"
                                                            class="bg-red-600 text-white px-4 py-1.5 rounded-md text-xs font-medium hover:bg-red-700 transition">
                                                            ✗ Tolak
                                                        </button>
                                                    </form>
                                                </div>

                                                <form action="{{ route('offers.counter', $offer->childOffer) }}" method="POST" class="flex gap-2 items-center">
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
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="mt-6 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                <h3 class="font-semibold text-gray-800 dark:text-gray-100 mb-4">
                    Chat dengan {{ $product->user_id === auth()->id() ? 'Pembeli' : $product->user->name }}
                </h3>

                <div id="chat-box" class="h-72 overflow-y-auto border border-gray-100 dark:border-gray-700 rounded-lg p-4 mb-3 bg-gray-50 dark:bg-gray-900 space-y-3">
                    <p class="text-sm text-gray-400 dark:text-gray-500 text-center">Memuat percakapan...</p>
                </div>

                <form id="chat-form" class="flex gap-2">
                    <input type="text" id="chat-input" placeholder="Tulis pesan..." autocomplete="off"
                        class="flex-1 border border-gray-300 dark:border-gray-600 rounded-lg px-3 py-2 text-sm bg-white dark:bg-gray-900 text-gray-800 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-500 focus:ring-indigo-500 focus:border-indigo-500">
                    <button type="submit"
                        class="bg-indigo-600 text-white px-5 py-2 rounded-lg text-sm font-medium hover:bg-indigo-700 transition">
                        Kirim
                    </button>
                </form>
                <p id="chat-error" class="text-red-600 dark:text-red-400 text-sm mt-2 hidden"></p>
            </div>

        </div>
    </div>

    @push('scripts')
    <script>
        (function () {
            const productId = {{ $product->id }};
            const currentUserId = {{ auth()->id() }};
            const chatBox = document.getElementById('chat-box');
            const chatForm = document.getElementById('chat-form');
            const chatInput = document.getElementById('chat-input');
            const chatError = document.getElementById('chat-error');

            async function loadMessages() {
                try {
                    const res = await fetch(`/products/${productId}/messages`);
                    const messages = await res.json();

                    if (messages.length === 0) {
                        chatBox.innerHTML = '<p class="text-sm text-gray-400 dark:text-gray-500 text-center">Belum ada pesan. Mulai percakapan sekarang.</p>';
                        return;
                    }

                    chatBox.innerHTML = messages.map(m => `
                        <div class="flex ${m.sender_id === currentUserId ? 'justify-end' : 'justify-start'}">
                            <div class="max-w-[75%] px-3 py-2 rounded-lg text-sm ${m.sender_id === currentUserId ? 'bg-indigo-600 text-white' : 'bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-100'}">
                                <p class="text-[11px] opacity-70 mb-0.5">${m.sender.name}</p>
                                <p>${m.body}</p>
                            </div>
                        </div>
                    `).join('');

                    chatBox.scrollTop = chatBox.scrollHeight;
                } catch (err) {
                    chatBox.innerHTML = '<p class="text-sm text-red-500 dark:text-red-400 text-center">Gagal memuat pesan.</p>';
                }
            }

            chatForm.addEventListener('submit', async function (e) {
                e.preventDefault();
                chatError.classList.add('hidden');

                const body = chatInput.value.trim();
                if (!body) return;

                try {
                    const res = await fetch(`/products/${productId}/messages`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify({ body }),
                    });

                    if (!res.ok) {
                        const data = await res.json();
                        chatError.textContent = data.message || 'Gagal mengirim pesan.';
                        chatError.classList.remove('hidden');
                        return;
                    }

                    chatInput.value = '';
                    loadMessages();
                } catch (err) {
                    chatError.textContent = 'Terjadi kesalahan jaringan.';
                    chatError.classList.remove('hidden');
                }
            });

            loadMessages();
            setInterval(loadMessages, 4000);
        })();
    </script>
    @endpush
</x-app-layout>