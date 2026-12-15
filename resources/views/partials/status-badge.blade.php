@php
    $statusClasses = [
        'baru' => 'bg-sun text-navy',
        'diproses' => 'bg-navy text-white',
        'selesai' => 'bg-mist text-navy',
    ][$status] ?? 'bg-mist text-navy';
@endphp

<span class="inline-flex items-center rounded-full px-3 py-1 text-[11px] font-semibold {{ $statusClasses }}">
    {{ ucfirst($status) }}
</span>
