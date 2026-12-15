<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDepartmentRequest;
use App\Http\Requests\UpdateDepartmentRequest;
use App\Models\Department;
use Illuminate\Http\RedirectResponse;

class DepartmentController extends Controller
{
    public function index(): RedirectResponse
    {
        return redirect()->route('dashboard');
    }

    public function store(StoreDepartmentRequest $request): RedirectResponse
    {
        $department = Department::create($request->validated());

        return back()->with('success', 'Departemen '.$department->name.' berhasil ditambahkan.');
    }

    public function update(UpdateDepartmentRequest $request, Department $department): RedirectResponse
    {
        $department->update($request->validated());

        return back()->with('success', 'Departemen '.$department->name.' berhasil diperbarui.');
    }

    public function destroy(Department $department): RedirectResponse
    {
        $ticketCount = $department->tickets()->count();

        if ($ticketCount > 0) {
            return back()->with(
                'error',
                'Departemen '.$department->name.' tidak bisa dihapus karena masih memiliki '.$ticketCount.' tiket. Pindahkan atau selesaikan tiket tersebut terlebih dahulu.',
            );
        }

        $name = $department->name;
        $department->delete();

        return back()->with('success', 'Departemen '.$name.' berhasil dihapus.');
    }
}
