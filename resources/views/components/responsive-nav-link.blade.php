@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full px-4 py-2.5 rounded-xl text-start text-base font-semibold text-white bg-gradient-to-r from-indigo-500 to-violet-500 transition-all duration-200'
            : 'block w-full px-4 py-2.5 rounded-xl text-start text-base font-medium text-gray-600 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400 hover:bg-indigo-50 dark:hover:bg-gray-700 transition-all duration-200';
@endphp