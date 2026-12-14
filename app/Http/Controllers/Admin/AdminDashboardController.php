<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\UserAdminService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function __construct(private readonly UserAdminService $userAdminService) {}

    public function index(Request $request): View
    {
        $stats = $this->userAdminService->dashboardSummary();
        $search = (string) $request->query('search', '');
        $status = (string) $request->query('status', '');

        return view('admin.dashboard', [
            'stats' => $stats,
            'users' => $this->userAdminService->listUsers($search !== '' ? $search : null, $status !== '' ? $status : null),
            'search' => $search,
            'status' => $status,
            'subscriptionEnforcement' => (bool) config('subscription.enforcement', false),
        ]);
    }
}
