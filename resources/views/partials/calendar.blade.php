@php
    use Illuminate\Support\Carbon;

    $today = Carbon::now();
    $cursor = $today->copy()->startOfMonth()->startOfWeek(Carbon::MONDAY);
    $lastDay = $today->copy()->endOfMonth()->endOfWeek(Carbon::SUNDAY);
    $dayLabels = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
@endphp

<div class="card p-5">
    <div class="flex items-start justify-between gap-3">
        <div>
            <p class="text-sm font-extrabold text-navy">{{ $today->translatedFormat('F Y') }}</p>
            <p class="mt-0.5 text-[11px] font-medium text-navy/45">Kalender bulan ini</p>
        </div>
        <span class="rounded-full bg-mist px-3 py-1 text-[10px] font-bold text-navy">Hari ini</span>
    </div>

    <div class="mt-4 grid grid-cols-7 gap-y-1 text-center text-[10px] font-bold text-navy/40">
        @foreach ($dayLabels as $label)
            <span>{{ $label }}</span>
        @endforeach
    </div>

    <div class="mt-1 grid grid-cols-7 gap-y-1 text-center text-[11px] font-semibold text-navy/75">
        @while ($cursor->lte($lastDay))
            @php
                $isCurrentMonth = $cursor->month === $today->month;
                $isToday = $cursor->isSameDay($today);
            @endphp
            <span class="mx-auto grid h-7 w-7 place-items-center rounded-full
                {{ ! $isCurrentMonth ? 'text-navy/20' : '' }}
                {{ $isToday ? 'bg-sun font-extrabold text-navy' : '' }}">
                {{ $cursor->day }}
            </span>
            @php $cursor->addDay(); @endphp
        @endwhile
    </div>
</div>
