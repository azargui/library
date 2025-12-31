@props(['isPage' => false])

<a {{ $attributes->merge([
    'class' => 'text-gray-600 px-3 py-2 rounded-md text-sm font-medium ' . ($isPage ? 'bg-blue-100' : 'hover:bg-gray-100')
]) }}>
    {{ $slot }}
</a>
