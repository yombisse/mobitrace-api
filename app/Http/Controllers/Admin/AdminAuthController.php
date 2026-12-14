<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\UserAdminService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AdminAuthController extends Controller
{
    public function __construct(private readonly UserAdminService $userAdminService) {}

    public function showLoginForm(): View
    {
        return view('admin.login', [
            'subscriptionEnforcement' => (bool) config('subscription.enforcement', false),
        ]);
    }

    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'telephone' => ['required', 'string'],
            'code' => ['required', 'string'],
        ]);

        $user = $this->userAdminService->adminLoginAttempt(
            $validated['telephone'],
            $validated['code'],
        );

        if ($user === null) {
            throw ValidationException::withMessages([
                'telephone' => ['Identifiants administrateurs invalides.'],
            ]);
        }

        Auth::guard('web')->login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->intended(route('admin.dashboard'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
