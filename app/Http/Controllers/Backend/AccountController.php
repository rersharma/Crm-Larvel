<?php

declare(strict_types=1);

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AccountController extends Controller
{
    public function profile(): Renderable
    {
        return view('backend.pages.account.profile', [
            'admin' => Auth::guard('admin')->user(),
        ]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $admin = Auth::guard('admin')->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:50'],
            'email' => [
                'required',
                'email',
                'max:100',
                Rule::unique('admins', 'email')->ignore($admin->id),
            ],
            'username' => [
                'required',
                'string',
                'max:100',
                Rule::unique('admins', 'username')->ignore($admin->id),
            ],
        ]);

        $admin->update($validated);

        session()->flash('success', 'Your profile has been updated.');

        return redirect()->route('admin.profile');
    }

    public function security(): Renderable
    {
        return view('backend.pages.account.security', [
            'admin' => Auth::guard('admin')->user(),
        ]);
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password:admin'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        Auth::guard('admin')->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        session()->flash('success', 'Your password has been changed.');

        return redirect()->route('admin.security');
    }
}
