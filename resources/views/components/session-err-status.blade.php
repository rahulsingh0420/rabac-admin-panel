@props(['err'])

@if ($err)
    <div {{ $attributes->merge(['class' => 'font-medium text-sm text-red-600 bg-pink-100 rounded-md p-3']) }}>
        {{ $err }}
    </div>
@endif
