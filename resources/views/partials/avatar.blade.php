@php
    $initials = collect(preg_split('/\s+/', trim($name)) ?: [])
        ->filter()
        ->take(2)
        ->map(fn (string $word) => mb_strtoupper(mb_substr($word, 0, 1)))
        ->implode('');

    $avatarSize = $size ?? 'h-11 w-11 text-sm';
    $avatarTone = $tone ?? 'bg-sun text-navy';
@endphp

<span class="inline-flex shrink-0 items-center justify-center rounded-full font-extrabold {{ $avatarSize }} {{ $avatarTone }}">
    {{ $initials ?: '?' }}
</span>
