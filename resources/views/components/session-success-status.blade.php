@props(['success'])

@if ($success)
    <div {{ $attributes->merge(['class' => 'font-medium text-sm text-green-600 rounded-md bg-emerald-100 p-3']) }}>
        {{ $success }}
    </div>
@endif
