@php
    $sidebarUser = auth()->user();
    $roleLabel = $sidebarUser?->isAdmin() ? 'Admin helpdesk' : 'Pelapor';
    $navClass = fn (bool $active) => $active
        ? 'bg-white text-navy shadow-sm'
        : 'text-white/75 hover:bg-white/10 hover:text-white';
@endphp

<aside class="w-full bg-navy px-4 py-4 text-white lg:sticky lg:top-0 lg:flex lg:h-screen lg:w-60 lg:flex-col lg:px-5 lg:py-7">
    <div class="flex items-center justify-between gap-3">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-2 text-xl font-extrabold tracking-tight">
            Laporin<span class="text-sun">.</span>
        </a>

        <div class="text-right lg:hidden">
            <p class="max-w-36 truncate text-xs font-semibold">{{ $sidebarUser?->name }}</p>
            <p class="text-[10px] text-white/55">{{ $roleLabel }}</p>
        </div>
    </div>

    <div class="mt-5 hidden items-center gap-3 rounded-2xl bg-white/10 p-3 lg:flex">
        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-sun text-sm font-extrabold text-navy">
            {{ $sidebarUser?->initials }}
        </span>
        <div class="min-w-0">
            <p class="truncate text-sm font-semibold">{{ $sidebarUser?->name }}</p>
            <p class="text-[11px] text-white/55">{{ $roleLabel }}</p>
        </div>
    </div>

    <nav class="mt-4 flex items-center gap-2 overflow-x-auto pb-1 lg:mt-6 lg:flex-col lg:items-stretch lg:overflow-visible lg:pb-0">
        <a href="{{ route('dashboard') }}" class="sidebar-link shrink-0 {{ $navClass(request()->routeIs('dashboard')) }}">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <rect x="3" y="3" width="7" height="7" rx="2" />
                <rect x="14" y="3" width="7" height="7" rx="2" />
                <rect x="3" y="14" width="7" height="7" rx="2" />
                <rect x="14" y="14" width="7" height="7" rx="2" />
            </svg>
            Dashboard
        </a>

        <a href="{{ route('tickets.index') }}" class="sidebar-link shrink-0 {{ $navClass(request()->routeIs('tickets.*')) }}">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path d="M4 7a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v3a2 2 0 0 0 0 4v3a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2v-3a2 2 0 0 0 0-4V7Z" stroke-linejoin="round" />
                <path d="M14 5v2M14 11v2M14 17v2" stroke-linecap="round" />
            </svg>
            Tiket
        </a>

        <form method="POST" action="{{ route('logout') }}" class="shrink-0 lg:mt-1">
            @csrf
            <button type="submit" class="sidebar-link w-full text-white/75 hover:bg-white/10 hover:text-white">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M15 17l5-5-5-5M20 12H9M12 19H6a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h6" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                Keluar
            </button>
        </form>
    </nav>

    <div class="mt-auto hidden pt-6 lg:block">
        <div class="rounded-[20px] bg-sun p-4 text-navy">
            <p class="text-sm font-extrabold leading-snug">Ada keluhan baru?</p>
            <p class="mt-1 text-[11px] font-medium leading-relaxed text-navy/65">
                Ceritakan saja, biar departemen yang tepat bantu.
            </p>
            <a href="{{ route('tickets.index') }}" class="mt-3 inline-flex rounded-full bg-navy px-4 py-2 text-xs font-bold text-white transition hover:bg-navy/90">
                Buat tiket
            </a>
        </div>
    </div>
</aside>
