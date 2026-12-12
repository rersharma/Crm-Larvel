<?php

declare(strict_types=1);

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\MenuItem;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;

class MenuItemsController extends Controller
{
    public function index(): Renderable
    {
        $this->checkAuthorization(auth()->user(), ['role.edit']);

        return view('backend.pages.menu-items.index', [
            'menuItems' => MenuItem::with('roles')->orderBy('sort_order')->orderBy('title')->get(),
        ]);
    }

    public function create(): Renderable
    {
        $this->checkAuthorization(auth()->user(), ['role.edit']);

        return view('backend.pages.menu-items.create', [
            'roles' => Role::where('guard_name', 'admin')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->checkAuthorization(auth()->user(), ['role.edit']);
        $validated = $this->validateMenuItem($request);

        $menuItem = MenuItem::create($validated);
        $menuItem->roles()->sync($request->input('roles', []));

        session()->flash('success', 'Menu page has been created.');

        return redirect()->route('admin.menu-items.index');
    }

    public function edit(int $menuItem): Renderable
    {
        $this->checkAuthorization(auth()->user(), ['role.edit']);

        return view('backend.pages.menu-items.edit', [
            'menuItem' => MenuItem::with('roles')->findOrFail($menuItem),
            'roles' => Role::where('guard_name', 'admin')->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, int $menuItem): RedirectResponse
    {
        $this->checkAuthorization(auth()->user(), ['role.edit']);
        $item = MenuItem::findOrFail($menuItem);
        $validated = $this->validateMenuItem($request, $item);

        $item->update($validated);
        $item->roles()->sync($request->input('roles', []));

        session()->flash('success', 'Menu page has been updated.');

        return redirect()->route('admin.menu-items.index');
    }

    public function destroy(int $menuItem): RedirectResponse
    {
        $this->checkAuthorization(auth()->user(), ['role.edit']);
        MenuItem::findOrFail($menuItem)->delete();

        session()->flash('success', 'Menu page has been deleted.');

        return redirect()->route('admin.menu-items.index');
    }

    private function validateMenuItem(Request $request, ?MenuItem $menuItem = null): array
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:100'],
            'slug' => [
                'required',
                'string',
                'max:100',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('menu_items', 'slug')->ignore($menuItem?->id),
            ],
            'icon' => ['nullable', 'string', 'max:50'],
            'content' => ['nullable', 'string', 'max:10000'],
            'sort_order' => ['required', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
            'roles' => ['nullable', 'array'],
            'roles.*' => ['integer', 'exists:roles,id'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        return $validated;
    }
}
