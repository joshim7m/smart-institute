<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\Otp\OtpService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index(Request $request): Response
    {
        return Inertia::render('App/Users/Index', [
            'users' => User::with('roles')
                ->when($request->search, fn ($q) => $q->where(fn ($q) => $q->where('name', 'like', "%{$request->search}%")->orWhere('phone', 'like', "%{$request->search}%")))
                ->orderByDesc('created_at')
                ->paginate(15)
                ->withQueryString(),
            'filters' => $request->only(['search']),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('App/Users/Create', [
            'roles' => Role::all(),
        ]);
    }

    public function store(Request $request, OtpService $otp): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'regex:/^(013|014|015|016|017|018|019)\d{8}$/', 'unique:users,phone'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'exists:roles,id'],
            'user_type' => ['required', 'in:admin,manager,trainer'],
            'is_active' => ['boolean'],
        ]);

        $user = DB::transaction(function () use ($validated, $request) {
            $user = User::create([
                'name' => $validated['name'],
                'phone' => $validated['phone'],
                'password' => $validated['password'],
                'user_type' => $validated['user_type'],
                'is_active' => $request->boolean('is_active', true),
            ]);

            $user->assignRole($validated['role']);

            return $user;
        });

        try {
            $otp->send($user->phone, 'register');
        } catch (\RuntimeException) {
            // OTP already recently sent; user can still verify on login screen.
        }

        return redirect()->route('app.users.index')->with('success', 'User created successfully. Verification OTP sent to their phone.');
    }

    public function edit(User $user): Response
    {
        $user->load('roles');

        return Inertia::render('App/Users/Edit', [
            'user' => $user,
            'roles' => Role::all(),
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'regex:/^(013|014|015|016|017|018|019)\d{8}$/', 'unique:users,phone,'.$user->id],
            'password' => ['nullable', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'exists:roles,id'],
            'user_type' => ['required', 'in:admin,manager,trainer'],
            'is_active' => ['boolean'],
        ]);

        DB::transaction(function () use ($validated, $request, $user) {
            $user->update([
                'name' => $validated['name'],
                'phone' => $validated['phone'],
                'user_type' => $validated['user_type'],
                'is_active' => $request->boolean('is_active', true),
            ]);

            if (! empty($validated['password'])) {
                $user->update(['password' => $validated['password']]);
            }

            $user->syncRoles($validated['role']);
        });

        return redirect()->route('app.users.index')->with('success', 'User updated successfully.');
    }

    public function destroy(User $user): RedirectResponse
    {
        abort_if($user->id === auth()->id(), 403, 'You cannot delete your own account.');

        $user->delete();

        return redirect()->route('app.users.index')->with('success', 'User deleted successfully.');
    }
}
