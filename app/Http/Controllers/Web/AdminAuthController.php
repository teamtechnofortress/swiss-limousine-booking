<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use App\Services\Settings\SettingsService;

final class AdminAuthController extends Controller
{
    public function create(SettingsService $settings): View
    {
        return view('admin.auth.login', [
            'brandName' => $settings->string('site_name')
                ?: $settings->string('company_legal_name')
                ?: 'Swiss Limousine',
            'brandLogo' => $settings->string('site_logo_url') ?: null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::query()->where('email', mb_strtolower($credentials['email']))->first();

        if ($user === null || ! $user->is_active || ! $user->roles()->exists() || ! Hash::check($credentials['password'], $user->password)) {
            return back()->withErrors(['email' => 'These details do not match an active admin account.'])->onlyInput('email');
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();
        $user->forceFill(['last_login_at' => now()])->save();

        return redirect()->intended(route('admin.dashboard'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('status', 'You have been signed out.');
    }
}
