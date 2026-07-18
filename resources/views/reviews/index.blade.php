<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
            Ulasan untuk {{ $user->name }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 mb-6">
                <div class="flex items-center gap-4">
                    <img src="{{ $user->avatarUrl() }}" class="w-16 h-16 rounded-full object-cover">
                    <div>
                        <h3 class="font-semibold text-gray-800 dark:text-gray-100 text-lg">{{ $user->name }}</h3>
                        @if ($user->reviewsCount() > 0)
                            @php $avg = round($user->averageRating(), 1); @endphp
                            <div class="flex items-center gap-1 mt-1">
                                @for ($i = 1; $i <= 5; $i++)
                                    <svg class="w-5 h-5 {{ $i <= round($avg) ? 'text-amber-400' : 'text-gray-300 dark:text-gray-600' }}"
                                        fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.957a1 1 0 00.95.69h4.162c.969 0 1.371 1.24.588 1.81l-3.368 2.447a1 1 0 00-.363 1.118l1.287 3.957c.3.921-.755 1.688-1.538 1.118l-3.367-2.447a1 1 0 00-1.176 0l-3.367 2.447c-.783.57-1.838-.197-1.538-1.118l1.287-3.957a1 1 0 00-.363-1.118L2.02 9.384c-.783-.57-.38-1.81.588-1.81h4.162a1 1 0 00.951-.69l1.286-3.957z" />
                                    </svg>
                                @endfor
                                <span class="text-sm text-gray-500 dark:text-gray-400 ml-1">
                                    {{ $avg }} ({{ $user->reviewsCount() }} ulasan)
                                </span>
                            </div>
                        @else
                            <p class="text-sm text-gray-400 dark:text-gray-500 mt-1">Belum ada ulasan</p>
                        @endif
                    </div>
                </div>
            </div>

            <div class="space-y-4">
                @forelse ($reviews as $review)
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-5">
                        <div class="flex justify-between items-start mb-2">
                            <p class="font-medium text-gray-800 dark:text-gray-100">{{ $review->reviewer->name }}</p>
                            <span class="text-xs text-gray-400 dark:text-gray-500">{{ $review->created_at->diffForHumans() }}</span>
                        </div>
                        <div class="flex items-center gap-1 mb-2">
                            @for ($i = 1; $i <= 5; $i++)
                                <svg class="w-4 h-4 {{ $i <= $review->rating ? 'text-amber-400' : 'text-gray-300 dark:text-gray-600' }}"
                                    fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.957a1 1 0 00.95.69h4.162c.969 0 1.371 1.24.588 1.81l-3.368 2.447a1 1 0 00-.363 1.118l1.287 3.957c.3.921-.755 1.688-1.538 1.118l-3.367-2.447a1 1 0 00-1.176 0l-3.367 2.447c-.783.57-1.838-.197-1.538-1.118l1.287-3.957a1 1 0 00-.363-1.118L2.02 9.384c-.783-.57-.38-1.81.588-1.81h4.162a1 1 0 00.951-.69l1.286-3.957z" />
                                </svg>
                            @endfor
                        </div>
                        @if ($review->comment)
                            <p class="text-gray-600 dark:text-gray-300 text-sm">{{ $review->comment }}</p>
                        @endif
                    </div>
                @empty
                    <p class="text-gray-500 dark:text-gray-400 text-center py-8">Belum ada ulasan untuk penjual ini.</p>
                @endforelse
            </div>

            @if ($reviews->hasPages())
                <div class="mt-6">
                    {{ $reviews->links() }}
                </div>
            @endif

        </div>
    </div>
</x-app-layout>