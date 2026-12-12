<?php

declare(strict_types=1);

namespace App\Http\Controllers\Backend;

use App\Models\User;
use App\Models\MenuItem;
use App\Http\Controllers\Controller;
use App\Http\Requests\RoleRequest;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesController extends Controller
{
    public function index(): Renderable
    {
        $this->checkAuthorization(auth()->user(), ['role.view']);

        return view('backend.pages.roles.index', [
            'roles' => Role::all(),
        ]);
    }

    public function create(): Renderable
    {
        $this->checkAuthorization(auth()->user(), ['role.create']);

        return view('backend.pages.roles.create', [
            'all_permissions' => Permission::all(),
            'permission_groups' => User::getpermissionGroups(),
            'menu_items' => MenuItem::where('is_active', true)->orderBy('sort_order')->get(),
        ]);
    }

    public function store(RoleRequest $request): RedirectResponse
    {
        $this->checkAuthorization(auth()->user(), ['role.create']);

        // Process Data.
        $role = Role::create(['name' => $request->name, 'guard_name' => 'admin']);

        // $role = DB::table('roles')->where('name', $request->name)->first();
        $permissions = $request->input('permissions');

        if (!empty($permissions)) {
            $role->syncPermissions($permissions);
        }

        $this->syncMenuItems($role->id, $request->input('menu_items', []));

        session()->flash('success', 'Role has been created.');
        return redirect()->route('admin.roles.index');
    }

    public function edit(int $id): Renderable|RedirectResponse
    {
        $this->checkAuthorization(auth()->user(), ['role.edit']);

        $role = Role::findById($id, 'admin');
        if (!$role) {
            session()->flash('error', 'Role not found.');
            return back();
        }

        return view('backend.pages.roles.edit', [
            'role' => $role,
            'all_permissions' => Permission::all(),
            'permission_groups' => User::getpermissionGroups(),
            'menu_items' => MenuItem::where('is_active', true)->orderBy('sort_order')->get(),
            'assigned_menu_items' => DB::table('role_menu_items')
                ->where('role_id', $role->id)
                ->pluck('menu_item_id')
                ->all(),
        ]);
    }

    public function update(RoleRequest $request, int $id): RedirectResponse
    {
        $this->checkAuthorization(auth()->user(), ['role.edit']);

        $role = Role::findById($id, 'admin');
        if (!$role) {
            session()->flash('error', 'Role not found.');
            return back();
        }

        $role->name = $request->name;
        $role->save();
        $role->syncPermissions($request->input('permissions', []));
        $this->syncMenuItems($role->id, $request->input('menu_items', []));

        session()->flash('success', 'Role has been updated.');
        return back();
    }

    public function destroy(int $id): RedirectResponse
    {
        $this->checkAuthorization(auth()->user(), ['role.delete']);

        $role = Role::findById($id, 'admin');
        if (!$role) {
            session()->flash('error', 'Role not found.');
            return back();
        }

        $role->delete();
        session()->flash('success', 'Role has been deleted.');
        return redirect()->route('admin.roles.index');
    }

    private function syncMenuItems(int $roleId, array $menuItemIds): void
    {
        DB::table('role_menu_items')->where('role_id', $roleId)->delete();

        if (empty($menuItemIds)) {
            return;
        }

        $rows = collect($menuItemIds)->unique()->map(fn ($menuItemId) => [
            'role_id' => $roleId,
            'menu_item_id' => (int) $menuItemId,
        ]);

        DB::table('role_menu_items')->insert($rows->all());
    }
}
