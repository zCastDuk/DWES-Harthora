@props(['title' => null])

<div class="rounded-2xl border border-oro-claro/60 bg-white">
    @if ($title)
        <h2 class="border-b border-oro-claro/60 px-6 py-4 font-semibold text-[#2B2620]">{{ $title }}</h2>
    @endif
    <dl class="divide-y divide-oro-claro/40">
        {{ $slot }}
    </dl>
</div>
