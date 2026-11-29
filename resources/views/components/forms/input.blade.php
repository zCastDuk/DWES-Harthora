@props([
    'name',
    'type',
    'value' => null,
])

<input type="{{ $type }}"
       id="{{ $name }}"
       name="{{ $name }}"
       @unless ($type === 'password') value="{{ old($name, $value) }}" @endunless
    {{ $attributes->merge(['class' => 'mt-2 w-full rounded-xl border border-cyan-200 px-4 py-3 focus:border-cyan-500 focus:outline-none focus:ring-2 focus:ring-cyan-200']) }}>

@error($name)
<p class="mt-1 text-sm text-red-600">{{ $message }}</p>
@enderror
