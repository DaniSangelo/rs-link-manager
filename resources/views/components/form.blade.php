@props(['route', 'post' => null, 'put' => null])

@php
    $method = $post || $put ? 'POST' : 'GET';
@endphp

<form
    action="{{ $route }}"
    method="{{ $method }}"
    {{ $attributes->class(['flex flex-col gap-4']) }}
>
    @csrf
    @if($put)
        @method('put')
    @endif

    {{ $slot }}
</form>