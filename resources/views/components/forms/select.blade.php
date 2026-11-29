@props(['name', 'options'])

<select id="{{ $name }}" name="{{ $name }}"
    {{ $attributes->merge(['class' => 'mt-2 w-full rounded-xl border border-cyan-200 px-4 py-3 focus:border-cyan-500 focus:outline-none focus:ring-2 focus:ring-cyan-200']) }}>
    @foreach ($options as $value => $label)
        <option value="{{ $value }}">{{ $label }}</option>
    @endforeach
</select>

@error($name)
<p class="mt-1 text-sm text-red-600">{{ $message }}</p>
@enderror
