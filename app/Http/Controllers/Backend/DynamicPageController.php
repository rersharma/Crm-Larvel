<?php

declare(strict_types=1);

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\MenuItem;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Support\Facades\Auth;

class DynamicPageController extends Controller
{
    public function show(string $slug): Renderable
    {
        $admin = Auth::guard('admin')->user();
        $menuItem = MenuItem::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $hasAccess = $menuItem->roles()
            ->whereIn('roles.id', $admin->roles()->pluck('roles.id'))
            ->exists();

        abort_unless($hasAccess, 403, 'Sorry !! You are unauthorized to view this page.');

        return view('backend.pages.dynamic-page', [
            'menuItem' => $menuItem,
        ]);
    }
}
