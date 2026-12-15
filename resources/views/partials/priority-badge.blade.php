@php
    $priorityClasses = [
        'rendah' => 'bg-mist text-navy',
        'sedang' => 'bg-sun text-navy',
        'tinggi' => 'bg-navy text-white',
    ][$priority] ?? 'bg-mist text-navy';
@endphp

<span class="inline-flex items-center rounded-full px-3 py-1 text-[11px] font-semibold {{ $priorityClasses }}">
    {{ ucfirst($priority) }}
</span>
