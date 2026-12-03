@props(['messages'])

@if ($messages)
    <ul role="alert" aria-live="polite" {{ $attributes->merge(['class' => 'sr-field-error text-sm text-red-700 space-y-1']) }}>
        @foreach ((array) $messages as $message)
            <li>{{ $message }}</li>
        @endforeach
    </ul>
@endif
