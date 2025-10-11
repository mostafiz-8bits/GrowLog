@props([
    'options' => [],
    'selected' => null,
    'disabled' => false,
])

<select
    @disabled($disabled)
    {{ $attributes->merge([
        'class' => '
            select select-bordered w-full border-gray-300 dark:border-gray-700 bg-gray-100 dark:bg-gray-900 text-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600
        '
    ]) }}
>
    @foreach($options as $value => $label)
        <option value="{{ $value }}" {{ $selected == $value ? 'selected' : '' }}>
            {{ $label }}
        </option>
    @endforeach
</select>

