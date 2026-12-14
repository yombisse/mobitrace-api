<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserAdminService
{
    public function dashboardSummary(): array
    {
        return [
            'total_utilisateurs' => User::query()->count(),
            'utilisateurs_actifs' => User::query()
                ->whereNotNull('abonnement_expire_le')
                ->whereDate('abonnement_expire_le', '>=', today())
                ->count(),
            'utilisateurs_expirés' => User::query()
                ->whereNotNull('abonnement_expire_le')
                ->whereDate('abonnement_expire_le', '<', today())
                ->count(),
            'utilisateurs_expirent_sous_7_jours' => User::query()
                ->whereNotNull('abonnement_expire_le')
                ->whereDate('abonnement_expire_le', '<=', today()->addDays(7))
                ->whereDate('abonnement_expire_le', '>=', today())
                ->count(),
            'nouveaux_ce_mois' => User::query()
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count(),
            'a_relancer' => User::query()->where(function ($query): void {
                $query->whereNull('abonnement_expire_le')
                    ->orWhereDate('abonnement_expire_le', '<=', today()->addDays(5));
            })->latest('created_at')->limit(10)->get(),
        ];
    }

    public function listUsers(?string $search = null, ?string $status = null): LengthAwarePaginator
    {
        $query = User::query()->with(['tokens' => function (Relation $relation): void {
            $relation->orderByDesc('last_used_at');
        }]);

        if ($search !== null && $search !== '') {
            $query->where(function ($query) use ($search): void {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('telephone', 'like', "%{$search}%")
                    ->orWhere('code_agent', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($status !== null && $status !== '') {
            $query->abonnementStatut($status);
        }

        return $query->latest('created_at')->paginate(15)->withQueryString();
    }

    public function findUser(string $id): User
    {
        return User::withTrashed()->findOrFail($id);
    }

    public function activate(User $user, int $days): void
    {
        $baseDate = $user->abonnement_expire_le !== null && $user->abonnement_expire_le->isFuture()
            ? $user->abonnement_expire_le
            : today();

        $user->forceFill([
            'abonnement_expire_le' => $baseDate->copy()->addDays($days),
            'est_suspendu' => false,
        ])->save();

        if (config('subscription.enforcement', false)) {
            $user->revokeAllTokens();
        }
    }

    public function extend(User $user, int $days): void
    {
        $baseDate = $user->abonnement_expire_le !== null && $user->abonnement_expire_le->isFuture()
            ? $user->abonnement_expire_le
            : today();

        $user->forceFill([
            'abonnement_expire_le' => $baseDate->copy()->addDays($days),
            'est_suspendu' => false,
        ])->save();
    }

    public function deactivate(User $user): void
    {
        $user->forceFill([
            'abonnement_expire_le' => today()->subDay(),
            'est_suspendu' => false,
        ])->save();

        if (config('subscription.enforcement', false)) {
            $user->revokeAllTokens();
        }
    }

    public function suspend(User $user): void
    {
        if ($user->is_admin || auth()->id() === $user->id) {
            throw new \RuntimeException('Un administrateur ne peut pas être suspendu.');
        }

        $user->forceFill(['est_suspendu' => true])->save();

        if (config('subscription.enforcement', false)) {
            $user->revokeAllTokens();
        }
    }

    public function reactivate(User $user): void
    {
        if ($user->is_admin && $user->est_suspendu) {
            throw new \RuntimeException('Un administrateur ne peut pas être suspendu.');
        }

        $user->forceFill(['est_suspendu' => false])->save();
    }

    public function resetAccessCode(User $user): string
    {
        $code = (string) random_int(10000000, 99999999);

        $user->forceFill([
            'password' => Hash::make($code),
        ])->save();

        $user->revokeAllTokens();

        return $code;
    }

    public function deleteAccount(User $user): void
    {
        if ($user->is_admin || auth()->id() === $user->id) {
            throw new \RuntimeException('Un administrateur ne peut pas être supprimé.');
        }

        $user->delete();
        $user->revokeAllTokens();
    }

    public function restoreAccount(User $user): void
    {
        $user->restore();
    }

    public function adminLoginAttempt(string $telephone, string $code): ?User
    {
        $user = User::where('telephone', $telephone)->first();

        if ($user === null || ! Hash::check($code, $user->password)) {
            return null;
        }

        if (config('subscription.enforcement', false) && $user->est_suspendu) {
            return null;
        }

        return $user;
    }
}
