<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ResidentController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::where('role', 'resident')->orderByDesc('created_at');

        if ($request->filled('q')) {
            $search = $request->string('q');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%'.$search.'%')
                    ->orWhere('email', 'like', '%'.$search.'%');
            });
        }

        if ($request->filled('active')) {
            $query->where('is_active', $request->boolean('active'));
        }

        $residents = $query->paginate(15)->withQueryString();

        return view('admin.residents.index', compact('residents'));
    }

    public function edit(User $resident): View
    {
        abort_unless($resident->isResident(), 404);

        return view('admin.residents.edit', compact('resident'));
    }

    public function update(Request $request, User $resident): RedirectResponse
    {
        abort_unless($resident->isResident(), 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,'.$resident->id],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:500'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $resident->update($validated);

        return redirect()->route('admin.residents.index')->with('success', 'Resident updated.');
    }
}
