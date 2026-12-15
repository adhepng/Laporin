<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $newTodayQuery = Ticket::query()
            ->where('status', 'baru')
            ->whereDate('created_at', today());

        if (! $user->isAdmin()) {
            $newTodayQuery->where('user_id', $user->id);
        }

        $departments = Department::query()
            ->withCount([
                'tickets as open_tickets_count' => fn ($query) => $query->whereIn('status', ['baru', 'diproses']),
            ])
            ->orderBy('name')
            ->get();

        return view('dashboard', [
            'user' => $user,
            'newTodayCount' => $newTodayQuery->count(),
            'departments' => $departments,
        ]);
    }
}
