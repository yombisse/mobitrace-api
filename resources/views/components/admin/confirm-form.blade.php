@props(['action', 'confirmation', 'method' => 'POST'])

<form
    method="POST"
    action="{{ $action }}"
    data-confirm="{{ $confirmation }}"
    {{ $attributes->class(['w-full']) }}
>
    @csrf
    @if (strtoupper($method) !== 'POST')
        @method($method)
    @endif
    {{ $slot }}
</form>
