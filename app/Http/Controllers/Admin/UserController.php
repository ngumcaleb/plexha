<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserStatus;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:120'],
            'role' => ['nullable', 'in:student,business,admin'],
            'status' => ['nullable', 'in:active,suspended,deactivated'],
        ]);

        $users = User::query()
            ->when($validated['q'] ?? null, fn ($q, $term) => $q->where(function ($inner) use ($term) {
                $inner->whereLike('name', '%'.$term.'%')->orWhereLike('email', '%'.$term.'%');
            }))
            ->when($validated['role'] ?? null, fn ($q, $role) => $q->where('role', $role))
            ->when($validated['status'] ?? null, fn ($q, $status) => $q->where('status', $status))
            ->latest()->paginate(20)->withQueryString();

        return view('admin.users.index', compact('users', 'validated'));
    }

    public function updateStatus(Request $request, User $target): RedirectResponse
    {
        $this->authorize('updateStatus', $target);

        $data = $request->validate([
            'status' => ['required', 'in:active,suspended,deactivated'],
        ]);

        $target->update(['status' => UserStatus::from($data['status'])]);

        if ($data['status'] !== 'active') {
            $target->tokens()->delete();
        }

        return back()->with('status', 'Account status updated.');
    }
}
