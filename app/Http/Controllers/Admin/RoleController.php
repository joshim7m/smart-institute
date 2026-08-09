<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('App/Roles/Index', [
            'roles' => Role::with('permissions')->orderBy('name')->paginate(15),
        ]);
    }

    public function edit(Role $role): Response
    {
        $role->load('permissions');

        return Inertia::render('App/Roles/Edit', [
            'role' => $role,
            'permissions' => Permission::orderBy('name')->get()->groupBy(function ($permission) {
                return explode('.', $permission->name)[0];
            }),
        ]);
    }

    public function update(Request $request, Role $role): RedirectResponse
    {
        $request->validate([
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['exists:permissions,name'],
        ]);

        $role->syncPermissions($request->input('permissions', []));

        return redirect()->route('app.roles.index')->with('success', 'Role permissions updated successfully.');
    }
}
