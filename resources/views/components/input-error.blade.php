@props(['messages'])

@if (!empty($messages))
    <ul {{ $attributes->merge(['class' => 'text-sm text-red-600 space-y-1']) }}>
        @foreach (collect($messages)->flatten()->filter() as $message)
            <li>{{ (string) $message }}</li>
        @endforeach
    </ul>
@endif