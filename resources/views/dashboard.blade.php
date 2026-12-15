@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    @php
        $loginAt = session('login_at') ? \Illuminate\Support\Carbon::parse(session('login_at')) : now();
        $roleLabel = $user->isAdmin() ? 'Admin helpdesk' : 'Pelapor';
    @endphp

    <div class="grid gap-5 xl:grid-cols-[minmax(0,1fr)_300px]">
        <div class="min-w-0 space-y-5">
            <section class="relative overflow-hidden rounded-[24px] bg-navy px-6 py-6 text-white sm:px-8 sm:py-7">
                <div class="relative z-10 max-w-lg pr-2 sm:pr-24">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-white/45">Dashboard helpdesk</p>
                    <h1 class="mt-2 text-2xl font-extrabold leading-tight sm:text-3xl">Halo, {{ $user->name }}!</h1>
                    <p class="mt-2 max-w-md text-sm leading-relaxed text-white/70">
                        @if ($user->isAdmin())
                            Ada <span class="font-extrabold text-sun">{{ $newTodayCount }} tiket baru</span> hari ini.
                            Tim helpdesk siap membantu menyelesaikannya.
                        @else
                            Ada <span class="font-extrabold text-sun">{{ $newTodayCount }} tiket barumu</span> hari ini.
                            Ceritakan kendalamu, biar departemen yang tepat bantu.
                        @endif
                    </p>
                    <a href="{{ route('tickets.index') }}" class="btn-primary mt-5">
                        Lihat tiket
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                            <path d="M5 12h14m-5-5 5 5-5 5" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </a>
                </div>

                <div class="pointer-events-none absolute -bottom-7 -right-5 hidden w-52 sm:block lg:w-60">
                    @include('partials.helpdesk-illustration', ['class' => 'h-auto w-full'])
                </div>
            </section>

            <section class="card p-5 sm:p-6">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-navy/40">Layanan kami</p>
                        <h2 class="mt-1 text-lg font-extrabold text-navy sm:text-xl">Departemen layanan</h2>
                        <p class="mt-1 text-xs text-navy/50">Temukan departemen yang tepat untuk kendalamu.</p>
                    </div>

                    @if ($user->isAdmin())
                        <button type="button" class="btn-navy self-start px-4 py-2.5 text-xs sm:self-auto" data-dialog-open="add-department">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                <path d="M12 5v14M5 12h14" stroke-linecap="round" />
                            </svg>
                            Tambah departemen
                        </button>
                    @endif
                </div>

                <div class="mt-4 space-y-3">
                    @forelse ($departments as $department)
                        <div class="rounded-[20px] border border-mist bg-white p-4 transition hover:border-navy/20">
                            <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
                                <div class="flex min-w-0 flex-1 items-start gap-3">
                                    <span class="grid h-11 w-11 shrink-0 place-items-center rounded-2xl bg-mist text-xs font-extrabold text-navy">
                                        {{ $department->initials }}
                                    </span>
                                    <div class="min-w-0">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <p class="truncate font-bold text-navy">{{ $department->name }}</p>
                                            <span class="rounded-full bg-sun px-2.5 py-1 text-[10px] font-bold text-navy">
                                                {{ $department->open_tickets_count }} tiket terbuka
                                            </span>
                                        </div>
                                        <p class="mt-1 text-xs font-medium text-navy/50">PIC: {{ $department->pic_name }}</p>
                                        <p class="mt-2 text-xs leading-relaxed text-navy/60">
                                            {{ $department->description ?: 'Belum ada deskripsi departemen.' }}
                                        </p>
                                    </div>
                                </div>

                                @if ($user->isAdmin())
                                    <div class="flex shrink-0 items-center gap-2">
                                        <button
                                            type="button"
                                            class="icon-btn"
                                            title="Ubah {{ $department->name }}"
                                            data-dialog-open="edit-department-{{ $department->id }}"
                                        >
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                <path d="m4 20 4.5-1 9.9-9.9a2.1 2.1 0 0 0-3-3L5.5 16 4 20Z" stroke-linecap="round" stroke-linejoin="round" />
                                                <path d="m13.8 6.6 3 3" stroke-linecap="round" />
                                            </svg>
                                            <span class="sr-only">Ubah {{ $department->name }}</span>
                                        </button>
                                        <button
                                            type="button"
                                            class="icon-btn-danger"
                                            title="Hapus {{ $department->name }}"
                                            data-dialog-open="delete-department-{{ $department->id }}"
                                        >
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                <path d="M4 7h16M9 7V5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v2m-9 0 1 13h8l1-13M10 11v5M14 11v5" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                            <span class="sr-only">Hapus {{ $department->name }}</span>
                                        </button>
                                    </div>
                                @endif
                            </div>
                        </div>

                        @if ($user->isAdmin())
                            @php
                                $editFormId = 'edit-department-'.$department->id;
                                $isEditing = old('_form') === $editFormId;
                            @endphp

                            <dialog id="{{ $editFormId }}" class="modal-card">
                                <div class="flex items-start justify-between gap-4">
                                    <div>
                                        <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-navy/40">Departemen</p>
                                        <h2 class="mt-1 text-xl font-extrabold">Ubah departemen</h2>
                                    </div>
                                    <button type="button" class="icon-btn" data-dialog-close aria-label="Tutup">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                            <path d="m6 6 12 12M18 6 6 18" stroke-linecap="round" />
                                        </svg>
                                    </button>
                                </div>

                                <form method="POST" action="{{ route('departments.update', $department) }}" class="mt-5 space-y-4">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="_form" value="{{ $editFormId }}">

                                    <div>
                                        <label class="field-label" for="name-{{ $department->id }}">Nama departemen</label>
                                        <input id="name-{{ $department->id }}" name="name" type="text" class="field" required maxlength="80"
                                            value="{{ $isEditing ? old('name') : $department->name }}">
                                    </div>
                                    <div>
                                        <label class="field-label" for="pic-{{ $department->id }}">Penanggung jawab</label>
                                        <input id="pic-{{ $department->id }}" name="pic_name" type="text" class="field" required maxlength="80"
                                            value="{{ $isEditing ? old('pic_name') : $department->pic_name }}">
                                    </div>
                                    <div>
                                        <label class="field-label" for="description-{{ $department->id }}">Deskripsi</label>
                                        <textarea id="description-{{ $department->id }}" name="description" rows="3" class="field" maxlength="1000">{{ $isEditing ? old('description') : $department->description }}</textarea>
                                    </div>

                                    <div class="flex flex-col-reverse gap-2 pt-1 sm:flex-row sm:justify-end">
                                        <button type="button" class="btn-soft px-5 py-3" data-dialog-close>Batal</button>
                                        <button type="submit" class="btn-primary px-5 py-3">Simpan perubahan</button>
                                    </div>
                                </form>
                            </dialog>

                            <dialog id="delete-department-{{ $department->id }}" class="modal-card max-w-md">
                                <div class="flex items-start gap-3">
                                    <span class="grid h-11 w-11 shrink-0 place-items-center rounded-full bg-danger/10 text-danger">
                                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <path d="M4 7h16M9 7V5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v2m-9 0 1 13h8l1-13M10 11v5M14 11v5" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </span>
                                    <div>
                                        <h2 class="text-xl font-extrabold">Hapus departemen?</h2>
                                        <p class="mt-2 text-sm leading-relaxed text-navy/60">
                                            Departemen <span class="font-bold text-navy">{{ $department->name }}</span> akan dihapus permanen.
                                            Departemen yang masih memiliki tiket tidak dapat dihapus.
                                        </p>
                                    </div>
                                </div>

                                <div class="mt-5 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                                    <button type="button" class="btn-soft px-5 py-3" data-dialog-close>Batal</button>
                                    <form method="POST" action="{{ route('departments.destroy', $department) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-danger w-full px-5 py-3 sm:w-auto">Hapus departemen</button>
                                    </form>
                                </div>
                            </dialog>
                        @endif
                    @empty
                        <div class="rounded-[20px] border border-dashed border-mist bg-canvas/60 px-5 py-8 text-center">
                            <p class="font-bold text-navy">Belum ada departemen.</p>
                            <p class="mt-1 text-xs text-navy/50">Tambahkan departemen pertama untuk mulai menerima tiket.</p>
                        </div>
                    @endforelse
                </div>
            </section>
        </div>

        <aside class="space-y-5">
            <div class="card p-5">
                <div class="flex items-center gap-3">
                    @include('partials.avatar', ['name' => $user->name, 'size' => 'h-12 w-12 text-base'])
                    <div class="min-w-0">
                        <p class="truncate font-extrabold text-navy">{{ $user->name }}</p>
                        <p class="text-xs font-medium text-navy/45">{{ $roleLabel }}</p>
                    </div>
                </div>

                <div class="mt-4 space-y-2">
                    <div class="rounded-2xl bg-canvas px-3.5 py-3">
                        <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-navy/35">Sesi aktif</p>
                        <p class="mt-1 text-xs font-semibold text-navy">Mulai {{ $loginAt->translatedFormat('H.i') }} WIB</p>
                    </div>
                    <div class="rounded-2xl bg-canvas px-3.5 py-3">
                        <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-navy/35">Email</p>
                        <p class="mt-1 truncate text-xs font-semibold text-navy">{{ $user->email }}</p>
                    </div>
                </div>
            </div>

            @include('partials.calendar')
        </aside>
    </div>

    @if ($user->isAdmin())
        <dialog id="add-department" class="modal-card">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-navy/40">Departemen baru</p>
                    <h2 class="mt-1 text-xl font-extrabold">Tambah departemen</h2>
                    <p class="mt-1 text-xs text-navy/50">Buat layanan baru agar tiket masuk ke penanggung jawab yang tepat.</p>
                </div>
                <button type="button" class="icon-btn" data-dialog-close aria-label="Tutup">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                        <path d="m6 6 12 12M18 6 6 18" stroke-linecap="round" />
                    </svg>
                </button>
            </div>

            <form method="POST" action="{{ route('departments.store') }}" class="mt-5 space-y-4">
                @csrf
                <input type="hidden" name="_form" value="add-department">

                <div>
                    <label class="field-label" for="add-department-name">Nama departemen</label>
                    <input id="add-department-name" name="name" type="text" class="field" required maxlength="80"
                        value="{{ old('_form') === 'add-department' ? old('name') : '' }}" placeholder="Contoh: IT Support">
                </div>
                <div>
                    <label class="field-label" for="add-department-pic">Penanggung jawab</label>
                    <input id="add-department-pic" name="pic_name" type="text" class="field" required maxlength="80"
                        value="{{ old('_form') === 'add-department' ? old('pic_name') : '' }}" placeholder="Nama PIC departemen">
                </div>
                <div>
                    <label class="field-label" for="add-department-description">Deskripsi</label>
                    <textarea id="add-department-description" name="description" rows="3" class="field" maxlength="1000"
                        placeholder="Jelaskan layanan departemen ini...">{{ old('_form') === 'add-department' ? old('description') : '' }}</textarea>
                </div>

                <div class="flex flex-col-reverse gap-2 pt-1 sm:flex-row sm:justify-end">
                    <button type="button" class="btn-soft px-5 py-3" data-dialog-close>Batal</button>
                    <button type="submit" class="btn-primary px-5 py-3">Tambah departemen</button>
                </div>
            </form>
        </dialog>
    @endif
@endsection
