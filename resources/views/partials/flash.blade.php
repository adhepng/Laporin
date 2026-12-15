@if (session('success'))
    <div class="mb-5 flex items-start gap-3 rounded-2xl border border-sun/70 bg-white px-4 py-3 text-sm text-navy shadow-sm" role="status">
        <span class="grid h-7 w-7 shrink-0 place-items-center rounded-full bg-sun text-navy">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                <path d="m5 12 4 4L19 6" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
        </span>
        <p class="pt-0.5 font-medium">{{ session('success') }}</p>
    </div>
@endif

@if (session('error'))
    <div class="mb-5 flex items-start gap-3 rounded-2xl border border-danger/25 bg-white px-4 py-3 text-sm text-navy shadow-sm" role="alert">
        <span class="grid h-7 w-7 shrink-0 place-items-center rounded-full bg-danger text-xs font-extrabold text-white">!</span>
        <p class="pt-0.5 font-medium">{{ session('error') }}</p>
    </div>
@endif

@if ($errors->any() && ($showErrors ?? true))
    <div class="mb-5 rounded-2xl border border-mist bg-white px-4 py-3 text-sm text-navy shadow-sm" role="alert">
        <p class="font-bold">Periksa kembali data berikut:</p>
        <ul class="mt-2 list-disc space-y-1 pl-5 text-navy/75">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
