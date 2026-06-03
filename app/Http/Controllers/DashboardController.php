<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();


        if ($request->filled('search')) {
            $q = $request->search;
            $query->where(function ($q2) use ($q) {
                $q2->where('name', 'like', "%$q%")
                   ->orWhere('email', 'like', "%$q%");
            });
        }

        // Filter
        if ($request->filled('filter') && $request->filter !== 'all') {
            $filter = $request->filter;
            if (in_array($filter, ['admin', 'user'])) {
                $query->where('role', $filter);
            } elseif (in_array($filter, ['active', 'inactive'])) {
                $query->where('status', $filter);
            }
        }

        $users     = $query->paginate(5)->withQueryString();
        $allUsers  = User::all();

        $stats = [
            'total'    => $allUsers->count(),
            'active'   => $allUsers->where('status', 'active')->count(),
            'admins'   => $allUsers->where('role', 'admin')->count(),
            'inactive' => $allUsers->where('status', 'inactive')->count(),
        ];

        return view('dashboard', compact('users', 'stats'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'gender'   => 'required|in:male,female,other',
            'role'     => 'required|in:admin,user',
            'status'   => 'required|in:active,inactive',
        ]);

        User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
            'gender'   => $validated['gender'],
            'role'     => $validated['role'],
            'status'   => $validated['status'],
        ]);

        return back()->with('toast_success', 'User created successfully.');
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'password' => 'nullable|string|min:8|confirmed',
            'gender'   => 'required|in:male,female,other',
            'role'     => 'required|in:admin,user',
            'status'   => 'required|in:active,inactive',
        ]);

        $user->name   = $validated['name'];
        $user->email  = $validated['email'];
        $user->gender = $validated['gender'];
        $user->role   = $validated['role'];
        $user->status = $validated['status'];

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return back()->with('toast_success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return back()->with('toast_error', 'User deleted.');
    }
}