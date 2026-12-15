<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTicketRequest;
use App\Http\Requests\UpdateTicketRequest;
use App\Http\Requests\UpdateTicketStatusRequest;
use App\Models\Department;
use App\Models\Ticket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TicketController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $query = Ticket::query()
            ->with(['department', 'user'])
            ->latest();

        if (! $user->isAdmin()) {
            $query->where('user_id', $user->id);
        }

        if ($request->filled('department_id')) {
            $query->where('department_id', $request->integer('department_id'));
        }

        if ($request->filled('status') && in_array($request->string('status')->toString(), Ticket::STATUSES, true)) {
            $query->where('status', $request->string('status')->toString());
        }

        return view('tickets.index', [
            'user' => $user,
            'tickets' => $query->get(),
            'departments' => Department::query()->orderBy('name')->get(),
        ]);
    }

    public function store(StoreTicketRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['status'] = 'baru';

        $ticket = $request->user()->tickets()->create($data);
        $ticket->load('department');

        return redirect()
            ->route('tickets.index')
            ->with('success', 'Tiket '.$ticket->ticket_number.' berhasil dikirim.');
    }

    public function update(UpdateTicketRequest $request, Ticket $ticket): RedirectResponse
    {
        $this->authorize('update', $ticket);

        $data = $request->validated();

        if (! $request->user()->isAdmin()) {
            unset($data['status']);
        }

        $ticket->update($data);
        $ticket->load('department');

        return back()->with('success', 'Tiket '.$ticket->ticket_number.' berhasil diperbarui.');
    }

    public function updateStatus(UpdateTicketStatusRequest $request, Ticket $ticket): RedirectResponse
    {
        $this->authorize('update', $ticket);

        $ticket->update(['status' => $request->validated('status')]);
        $ticket->load('department');

        return back()->with('success', 'Status tiket '.$ticket->ticket_number.' diubah menjadi '.$ticket->status_label.'.');
    }

    public function destroy(Ticket $ticket): RedirectResponse
    {
        $this->authorize('delete', $ticket);

        $ticket->loadMissing('department');
        $ticketNumber = $ticket->ticket_number;

        $ticket->delete();

        return back()->with('success', 'Tiket '.$ticketNumber.' berhasil dihapus.');
    }
}
