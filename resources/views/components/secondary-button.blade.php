@props(['size' => 'md'])

@php
    $sizes = [
        'sm' => 'px-2 py-1 text-xs',
        'md' => 'px-4 py-2 text-sm',
        'lg' => 'px-5 py-3 text-base',
    ];
@endphp

<button {{ $attributes->merge(['type' => 'button', 'class' => "inline-flex items-center bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-500 rounded-md font-semibold text-gray-700 dark:text-gray-200 dark:hover:text-gray-100 uppercase tracking-widest shadow-sm hover:bg-blue-100 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 disabled:opacity-25 transition ease-in-out duration-150 {$sizes[$size]}" ]) }}>
    {{ $slot }}
</button>