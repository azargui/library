@props(['status' => 'info'])


<div {{ $attributes->merge(['class' => 'border-l-4 p-4 mb-3 ' .
    ($status === 'success' ? 'bg-green-50 border-green-400 text-green-700' :
    ($status === 'error' ? 'bg-red-50 border-red-400 text-red-700' :
    'bg-blue-50 border-blue-400 text-blue-700'))]) }}>
    {{ $slot }}
</div>
