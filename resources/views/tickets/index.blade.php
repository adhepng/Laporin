@extends('layouts.app')

@section('title', 'Tiket')

@section('content')
    <div class="grid gap-5 xl:grid-cols-[minmax(0,1fr)_340px]">
        <section class="min-w-0 space-y-4">
            <div class="card p-5 sm:p-6">
                <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-navy/40">
                            {{ $user->isAdmin() ? 'Semua laporan' : 'Laporan saya' }}
                        </p>
                        <h1 class="mt-1 text-2xl font-extrabold text-navy">Cerita kendala</h1>
                        <p class="mt-1 text-xs leading-relaxed text-navy/50">
                            {{ $user->isAdmin() ? 'Pantau dan tindak lanjuti tiket dari seluruh pelapor.' : 'Lihat perkembangan tiket yang sudah kamu kirim.' }}
                        </p>
                    </div>

                    <span class="self-start rounded-full bg-mist px-3.5 py-1.5 text-[11px] font-bold text-navy lg:self-auto">
                        {{ $tickets->count() }} tiket ditemukan
                    </span>
                </div>

                <form method="GET" action="{{ route('tickets.index') }}" class="mt-5 grid gap-3 sm:grid-cols-2 lg:grid-cols-[1fr_1fr_auto_auto]">
                    <div>
                        <label for="filter-department" class="field-label text-xs">Departemen</label>
                        <select id="filter-department" name="department_id" class="field py-2.5 text-xs">
                            <option value="">Semua departemen</option>
                            @foreach ($departments as $department)
                                <option value="{{ $department->id }}" @selected((string) request('department_id') === (string) $department->id)>
                                    {{ $department->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="filter-status" class="field-label text-xs">Status</label>
                        <select id="filter-status" name="status" class="field py-2.5 text-xs">
                            <option value="">Semua status</option>
                            @foreach (['baru', 'diproses', 'selesai'] as $status)
                                <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="btn-navy h-[42px] self-end px-5 py-2.5 text-xs">
                        Filter
                    </button>
                    <a href="{{ route('tickets.index') }}" class="btn-soft h-[42px] self-end px-5 py-2.5 text-xs">
                        Reset
                    </a>
                </form>
            </div>

            @forelse ($tickets as $ticket)
                <article class="card p-5">
                    <div class="flex gap-3 sm:gap-4">
                        @include('partials.avatar', ['name' => $ticket->user->name, 'size' => 'h-11 w-11 text-sm', 'tone' => 'bg-mist text-navy'])

                        <div class="min-w-0 flex-1">
                            <div class="flex flex-col gap-2 sm:flex-row sm:items-start sm:justify-between">
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <h2 class="text-base font-extrabold leading-snug text-navy">{{ $ticket->title }}</h2>
                                        @include('partials.priority-badge', ['priority' => $ticket->priority])
                                        @include('partials.status-badge', ['status' => $ticket->status])
                                    </div>
                                    <p class="mt-1 text-[11px] font-medium text-navy/45">
                                        {{ $ticket->user->name }}
                                        <span class="text-navy/25">•</span>
                                        {{ $ticket->department->name }}
                                        <span class="text-navy/25">•</span>
                                        <span class="font-bold text-navy/65">{{ $ticket->ticket_number }}</span>
                                        <span class="text-navy/25">•</span>
                                        {{ $ticket->created_at->translatedFormat('d M Y, H.i') }}
                                    </p>
                                </div>
                            </div>

                            <p class="mt-3 line-clamp-2 text-sm leading-relaxed text-navy/65">{{ $ticket->detail }}</p>

                            <div class="mt-4 flex flex-wrap items-center gap-2">
                                @can('update', $ticket)
                                    <button type="button" class="btn-soft" data-dialog-open="edit-ticket-{{ $ticket->id }}">
                                        Ubah
                                    </button>
                                @endcan

                                @can('delete', $ticket)
                                    <button type="button" class="btn-danger" data-dialog-open="delete-ticket-{{ $ticket->id }}">
                                        Hapus
                                    </button>
                                @endcan

                                @if ($user->isAdmin())
                                    @if ($ticket->status === 'baru')
                                        <form method="POST" action="{{ route('tickets.status.update', $ticket) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="diproses">
                                            <button type="submit" class="btn-primary px-4 py-2.5 text-xs">Proses</button>
                                        </form>
                                    @elseif ($ticket->status === 'diproses')
                                        <form method="POST" action="{{ route('tickets.status.update', $ticket) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="selesai">
                                            <button type="submit" class="btn-primary px-4 py-2.5 text-xs">Selesai</button>
                                        </form>
                                    @endif
                                @endif
                            </div>
                        </div>
                    </div>
                </article>

                @can('update', $ticket)
                    @php
                        $editFormId = 'edit-ticket-'.$ticket->id;
                        $isEditing = old('_form') === $editFormId;
                    @endphp

                    <dialog id="{{ $editFormId }}" class="modal-card">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-navy/40">{{ $ticket->ticket_number }}</p>
                                <h2 class="mt-1 text-xl font-extrabold">Ubah tiket</h2>
                            </div>
                            <button type="button" class="icon-btn" data-dialog-close aria-label="Tutup">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                    <path d="m6 6 12 12M18 6 6 18" stroke-linecap="round" />
                                </svg>
                            </button>
                        </div>

                        <form method="POST" action="{{ route('tickets.update', $ticket) }}" class="mt-5 space-y-4">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="_form" value="{{ $editFormId }}">

                            <div>
                                <label class="field-label" for="edit-department-{{ $ticket->id }}">Departemen</label>
                                <select id="edit-department-{{ $ticket->id }}" name="department_id" class="field" required>
                                    @foreach ($departments as $department)
                                        <option value="{{ $department->id }}" @selected((string) ($isEditing ? old('department_id') : $ticket->department_id) === (string) $department->id)>
                                            {{ $department->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="field-label" for="edit-title-{{ $ticket->id }}">Judul</label>
                                <input id="edit-title-{{ $ticket->id }}" name="title" type="text" class="field" required maxlength="120"
                                    value="{{ $isEditing ? old('title') : $ticket->title }}">
                            </div>

                            <div>
                                <label class="field-label" for="edit-priority-{{ $ticket->id }}">Prioritas</label>
                                <select id="edit-priority-{{ $ticket->id }}" name="priority" class="field" required>
                                    @foreach (['rendah', 'sedang', 'tinggi'] as $priority)
                                        <option value="{{ $priority }}" @selected(($isEditing ? old('priority') : $ticket->priority) === $priority)>
                                            {{ ucfirst($priority) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            @if ($user->isAdmin())
                                <div>
                                    <label class="field-label" for="edit-status-{{ $ticket->id }}">Status</label>
                                    <select id="edit-status-{{ $ticket->id }}" name="status" class="field" required>
                                        @foreach (['baru', 'diproses', 'selesai'] as $status)
                                            <option value="{{ $status }}" @selected(($isEditing ? old('status') : $ticket->status) === $status)>
                                                {{ ucfirst($status) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            @endif

                            <div>
                                <label class="field-label" for="edit-detail-{{ $ticket->id }}">Detail</label>
                                <textarea id="edit-detail-{{ $ticket->id }}" name="detail" rows="4" class="field" required maxlength="2000">{{ $isEditing ? old('detail') : $ticket->detail }}</textarea>
                            </div>

                            <div class="flex flex-col-reverse gap-2 pt-1 sm:flex-row sm:justify-end">
                                <button type="button" class="btn-soft px-5 py-3" data-dialog-close>Batal</button>
                                <button type="submit" class="btn-primary px-5 py-3">Simpan perubahan</button>
                            </div>
                        </form>
                    </dialog>
                @endcan

                @can('delete', $ticket)
                    <dialog id="delete-ticket-{{ $ticket->id }}" class="modal-card max-w-md">
                        <div class="flex items-start gap-3">
                            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-full bg-danger/10 text-danger">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path d="M4 7h16M9 7V5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v2m-9 0 1 13h8l1-13M10 11v5M14 11v5" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                            <div>
                                <h2 class="text-xl font-extrabold">Hapus tiket?</h2>
                                <p class="mt-2 text-sm leading-relaxed text-navy/60">
                                    Tiket <span class="font-bold text-navy">{{ $ticket->ticket_number }}</span> — “{{ $ticket->title }}” akan dihapus permanen.
                                </p>
                            </div>
                        </div>

                        <div class="mt-5 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                            <button type="button" class="btn-soft px-5 py-3" data-dialog-close>Batal</button>
                            <form method="POST" action="{{ route('tickets.destroy', $ticket) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-danger w-full px-5 py-3 sm:w-auto">Hapus tiket</button>
                            </form>
                        </div>
                    </dialog>
                @endcan
            @empty
                <div class="card px-5 py-10 text-center">
                    <div class="mx-auto grid h-14 w-14 place-items-center rounded-full bg-mist text-navy">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M4 7a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v3a2 2 0 0 0 0 4v3a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2v-3a2 2 0 0 0 0-4V7Z" stroke-linejoin="round" />
                        </svg>
                    </div>
                    <p class="mt-3 font-bold text-navy">Belum ada tiket di sini.</p>
                    <p class="mt-1 text-xs text-navy/50">Coba ubah filter atau kirim cerita kendala pertamamu.</p>
                </div>
            @endforelse
        </section>

        <aside class="space-y-4">
            <div class="card p-5 xl:sticky xl:top-7">
                <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-navy/40">Tiket baru</p>
                <h2 class="mt-1 text-xl font-extrabold">Cerita kendalamu</h2>
                <p class="mt-1 text-xs leading-relaxed text-navy/50">
                    Pilih departemen yang paling sesuai. Tim terkait akan menindaklanjuti tiketmu.
                </p>

                <form method="POST" action="{{ route('tickets.store') }}" class="mt-5 space-y-4">
                    @csrf

                    <div>
                        <label for="create-department" class="field-label text-xs">Departemen</label>
                        <select id="create-department" name="department_id" class="field py-2.5 text-xs" required>
                            <option value="" disabled @selected(! old('department_id'))>Pilih departemen</option>
                            @foreach ($departments as $department)
                                <option value="{{ $department->id }}" @selected((string) old('department_id') === (string) $department->id)>
                                    {{ $department->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="create-title" class="field-label text-xs">Judul</label>
                        <input id="create-title" name="title" type="text" class="field py-2.5 text-xs" required maxlength="120"
                            value="{{ old('title') }}" placeholder="Contoh: Wi-Fi lantai 3 sering putus">
                    </div>

                    <div>
                        <label for="create-priority" class="field-label text-xs">Prioritas</label>
                        <select id="create-priority" name="priority" class="field py-2.5 text-xs" required>
                            @foreach (['rendah', 'sedang', 'tinggi'] as $priority)
                                <option value="{{ $priority }}" @selected(old('priority', 'sedang') === $priority)>
                                    {{ ucfirst($priority) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="create-detail" class="field-label text-xs">Detail</label>
                        <textarea id="create-detail" name="detail" rows="5" class="field py-2.5 text-xs" required maxlength="2000"
                            placeholder="Di mana dan sejak kapan kendalanya terjadi?">{{ old('detail') }}</textarea>
                    </div>

                    <button type="submit" class="btn-primary w-full">Kirim tiket</button>
                </form>
            </div>

            <div class="rounded-[20px] bg-sun p-4 text-navy">
                <p class="text-sm font-extrabold">Tips singkat</p>
                <p class="mt-1 text-[11px] font-medium leading-relaxed text-navy/65">
                    Sertakan lokasi dan waktu kejadian agar departemen bisa lebih cepat membantu.
                </p>
            </div>
        </aside>
    </div>
@endsection
