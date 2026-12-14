<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\UserAdminService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AdminUserController extends Controller
{
    public function __construct(private readonly UserAdminService $userAdminService) {}

    public function index(Request $request): View
    {
        $search = (string) $request->query('search', '');
        $status = (string) $request->query('status', '');

        return view('admin.users.index', [
            'users' => $this->userAdminService->listUsers($search !== '' ? $search : null, $status !== '' ? $status : null),
            'search' => $search,
            'status' => $status,
            'subscriptionEnforcement' => (bool) config('subscription.enforcement', false),
        ]);
    }

    public function show(User $user): View
    {
        $user->loadMissing('tokens');

        return view('admin.users.show', [
            'user' => $user,
            'subscriptionEnforcement' => (bool) config('subscription.enforcement', false),
        ]);
    }

    public function activate(Request $request, User $user): RedirectResponse
    {
        $days = (int) $request->input('days', 30);
        $this->userAdminService->activate($user, $days);

        return redirect()->route('admin.users.show', $user)->with('success', 'Abonnement activé.');
    }

    public function extend(Request $request, User $user): RedirectResponse
    {
        $days = (int) $request->input('days', 30);
        $this->userAdminService->extend($user, $days);

        return redirect()->route('admin.users.show', $user)->with('success', 'Abonnement prolongé.');
    }

    public function deactivate(User $user): RedirectResponse
    {
        $this->userAdminService->deactivate($user);

        return redirect()->route('admin.users.show', $user)->with('success', 'Compte désactivé.');
    }

    public function suspend(User $user): RedirectResponse
    {
        $this->userAdminService->suspend($user);

        return redirect()->route('admin.users.show', $user)->with('success', 'Compte suspendu.');
    }

    public function reactivate(User $user): RedirectResponse
    {
        $this->userAdminService->reactivate($user);

        return redirect()->route('admin.users.show', $user)->with('success', 'Compte réactivé.');
    }

    public function resetAccessCode(User $user): RedirectResponse
    {
        $code = $this->userAdminService->resetAccessCode($user);

        return redirect()->route('admin.users.show', $user)
            ->with('success', 'Le code d’accès temporaire a été généré.')
            ->with('temporary_access_code', $code);
    }

    public function destroy(User $user): RedirectResponse
    {
        $this->userAdminService->deleteAccount($user);

        return redirect()->route('admin.users.index')->with('success', 'Compte supprimé.');
    }

    public function restore(User $user): RedirectResponse
    {
        $this->userAdminService->restoreAccount($user);

        return redirect()->route('admin.users.index')->with('success', 'Compte restauré.');
    }
}
