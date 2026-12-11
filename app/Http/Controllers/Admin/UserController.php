<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    /**
     * Display all registered users.
     */
    public function index(Request $request): View
    {
        $query = User::query();

        // Search by name or email
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filter by role
        if ($request->role === 'admin') {
            $query->where('is_admin', true);
        } elseif ($request->role === 'user') {
            $query->where('is_admin', false);
        }

        // Filter by account status
        if ($request->status === 'active') {
            $query->where('is_active', true);
        } elseif ($request->status === 'inactive') {
            $query->where('is_active', false);
        }

        $users = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // Dashboard statistics
        $totalUsers = User::count();
        $totalAdmins = User::where('is_admin', true)->count();
        $activeUsers = User::where('is_active', true)->count();
        $inactiveUsers = User::where('is_active', false)->count();

        return view('admin.users.index', compact(
            'users',
            'totalUsers',
            'totalAdmins',
            'activeUsers',
            'inactiveUsers'
        ));
    }


    /**
     * Display the create user form.
     */
    public function create(): View
    {
        return view('admin.users.create');
    }

    /**
     * Store a newly created user.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', 'in:admin,user'],
        ]);

        $user = new User();

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->password = $validated['password'];

        // Assign role explicitly.
        $user->is_admin = $validated['role'] === 'admin';

        // New accounts are active by default.
        $user->is_active = true;

        $user->save();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User account created successfully.');
    }


    /**
     * Display user details.
     */
    public function show(User $user): View
    {
        return view('admin.users.show', compact('user'));
    }
    /**
     * Display the edit user form.
     */
    public function edit(User $user): View
    {
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update an existing user.
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email,' . $user->id,
            ],
            'role' => ['required', 'in:admin,user'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $newIsAdmin = $validated['role'] === 'admin';

        if ($user->id === $request->user()->id && !$newIsAdmin) {
            return back()
                ->withErrors([
                    'role' => 'You cannot remove your own administrator privileges.',
                ])
                ->withInput();
        }

        try {
            DB::transaction(function () use ($validated, $newIsAdmin, $user) {

                // Common lock to serialize user role/status changes.
                User::query()
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->firstOrFail();

                // Reload and lock the target account.
                $target = User::whereKey($user->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if (
                    $target->is_admin &&
                    $target->is_active &&
                    !$newIsAdmin
                ) {
                    $activeAdminCount = User::where('is_admin', true)
                        ->where('is_active', true)
                        ->count();

                    if ($activeAdminCount <= 1) {
                        throw new \RuntimeException(
                            'You cannot demote the last active administrator.'
                        );
                    }
                }

                $target->name = $validated['name'];
                $target->email = $validated['email'];
                $target->is_admin = $newIsAdmin;

                if (!empty($validated['password'])) {
                    $target->password = $validated['password'];
                }

                $target->save();
            });

        } catch (\RuntimeException $exception) {
            return back()
                ->withErrors(['role' => $exception->getMessage()])
                ->withInput();
        }

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User account updated successfully.');
    }

    
    /**
     * Activate or deactivate a user account.
     */
    public function toggleStatus(User $user): RedirectResponse
    {
        if ($user->id === auth()->id()) {
            return back()->with(
                'error',
                'You cannot deactivate your own account.'
            );
        }

        try {
            $updatedUser = DB::transaction(function () use ($user) {

                // Common lock to serialize user role/status changes.
                User::query()
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->firstOrFail();

                // Reload and lock the target account.
                $target = User::whereKey($user->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($target->is_admin && $target->is_active) {

                    $activeAdminCount = User::where('is_admin', true)
                        ->where('is_active', true)
                        ->count();

                    if ($activeAdminCount <= 1) {
                        throw new \RuntimeException(
                            'The last active administrator cannot be deactivated.'
                        );
                    }
                }

                $target->is_active = !$target->is_active;
                $target->save();

                return $target;
            });

        } catch (\RuntimeException $exception) {
            return back()->with('error', $exception->getMessage());
        }

        $message = $updatedUser->is_active
            ? 'User account activated successfully.'
            : 'User account deactivated successfully.';

        return back()->with('success', $message);
    }



}