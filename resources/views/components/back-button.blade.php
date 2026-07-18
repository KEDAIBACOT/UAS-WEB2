@props(['label' => 'Kembali'])

<a href="{{ url()->previous() }}"
    class="inline-flex items-center gap-1.5 text-sm text-gray-500 hover:text-indigo-600 transition-colors group mb-4">
    <svg class="w-4 h-4 transition-transform group-hover:-translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
    </svg>
    {{ $label }}
</a>