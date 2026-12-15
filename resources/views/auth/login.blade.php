<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#152B6F">
    <title>Masuk — Laporin</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-canvas font-sans text-navy antialiased">
    <div class="flex min-h-screen items-center justify-center p-4 sm:p-6">
        <div class="grid w-full max-w-5xl overflow-hidden rounded-[24px] bg-white shadow-[0_30px_80px_-30px_rgba(21,43,111,0.45)] lg:grid-cols-[1.05fr_0.95fr]">
            <section class="relative flex flex-col justify-between overflow-hidden bg-navy px-7 py-8 text-white sm:px-10 sm:py-10">
                <div class="pointer-events-none absolute -right-16 -top-16 h-56 w-56 rounded-full border border-white/10"></div>
                <div class="pointer-events-none absolute -bottom-20 -left-16 h-64 w-64 rounded-full border border-white/10"></div>

                <div class="relative z-10">
                    <a href="{{ route('login') }}" class="inline-flex items-center text-2xl font-extrabold tracking-tight">
                        Laporin<span class="text-sun">.</span>
                    </a>
                    <p class="mt-1 text-[11px] font-medium tracking-[0.18em] text-white/45">SISTEM HELPDESK &amp; TICKETING</p>
                </div>

                <div class="relative z-10 mx-auto my-7 w-full max-w-[280px] sm:max-w-[330px]">
                    @include('partials.helpdesk-illustration', ['class' => 'h-auto w-full'])
                </div>

                <div class="relative z-10">
                    <p class="max-w-sm text-lg font-semibold leading-relaxed sm:text-xl">
                        Ada kendala? Ceritakan saja, biar departemen yang tepat bantu.
                    </p>
                    <div class="mt-5 flex items-center gap-2 text-[11px] font-medium text-white/45">
                        <span class="h-2 w-2 rounded-full bg-sun"></span>
                        Respon cepat, tindak lanjut jelas.
                    </div>
                </div>
            </section>

            <section class="flex flex-col justify-center px-7 py-9 sm:px-11 sm:py-12">
                <div class="mx-auto w-full max-w-sm">
                    @include('partials.flash', ['showErrors' => false])

                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-navy/40">Selamat datang</p>
                    <h1 class="mt-2 text-3xl font-extrabold leading-tight sm:text-[2.15rem]">Halo, selamat datang!</h1>
                    <p class="mt-2 text-sm leading-relaxed text-navy/55">
                        Masuk untuk melanjutkan cerita kendalamu.
                    </p>

                    <form method="POST" action="{{ route('login.store') }}" class="mt-8 space-y-5">
                        @csrf

                        <div>
                            <label for="email" class="field-label">Email</label>
                            <input
                                id="email"
                                name="email"
                                type="email"
                                value="{{ old('email') }}"
                                required
                                autofocus
                                autocomplete="email"
                                placeholder="nama@kantor.id"
                                class="field @error('email') border-mist focus:border-navy focus:ring-sun/30 @enderror"
                            >
                            @error('email')
                                <p class="mt-2 text-xs font-semibold text-navy">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password" class="field-label">Kata sandi</label>
                            <input
                                id="password"
                                name="password"
                                type="password"
                                required
                                autocomplete="current-password"
                                placeholder="Masukkan kata sandi"
                                class="field @error('password') border-mist focus:border-navy focus:ring-sun/30 @enderror"
                            >
                            @error('password')
                                <p class="mt-2 text-xs font-semibold text-navy">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit" class="btn-primary w-full py-3.5">
                            Masuk
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                <path d="M5 12h14m-5-5 5 5-5 5" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </button>
                    </form>

                    <p class="mt-6 text-center text-xs leading-relaxed text-navy/40">
                        Belum punya akun? Hubungi admin helpdesk untuk membuatkan akun.
                    </p>
                </div>
            </section>
        </div>
    </div>
</body>
</html>
