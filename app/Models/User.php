<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\Concerns\UsesUuid;
use Carbon\Carbon;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

#[Fillable(['name', 'email', 'password', 'code_agent', 'photo', 'telephone', 'localisation_point', 'abonnement_expire_le', 'est_suspendu'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes, UsesUuid;

    protected $attributes = [
        'is_admin' => false,
        'est_suspendu' => false,
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
            'est_suspendu' => 'boolean',
            'abonnement_expire_le' => 'date',
        ];
    }

    public function getAbonnementActifAttribute(): bool
    {
        if ($this->abonnement_expire_le === null) {
            return false;
        }

        return $this->abonnement_expire_le->greaterThanOrEqualTo(today());
    }

    public function getAbonnementStatutAttribute(): string
    {
        if ($this->abonnement_expire_le === null) {
            return 'Jamais activé';
        }

        $daysRemaining = $this->abonnement_expire_le->diffInDays(today(), false);

        if ($this->abonnement_expire_le->isPast()) {
            return 'Expiré';
        }

        if ($daysRemaining <= 5) {
            return 'Expire bientôt';
        }

        return 'Actif';
    }

    public function getDerniereActiviteAttribute(): ?string
    {
        $lastUsedAt = $this->tokens()
            ->whereNotNull('last_used_at')
            ->latest('last_used_at')
            ->value('last_used_at');

        return $lastUsedAt === null ? null : Carbon::parse($lastUsedAt)->toDateTimeString();
    }

    public function scopeAbonnementStatut(Builder $query, string $statut): Builder
    {
        return match ($statut) {
            'actif' => $query->whereNotNull('abonnement_expire_le')->whereDate('abonnement_expire_le', '>=', today()),
            'expire_bientot' => $query->whereNotNull('abonnement_expire_le')->whereDate('abonnement_expire_le', '<=', today()->addDays(5))->whereDate('abonnement_expire_le', '>=', today()),
            'expire' => $query->whereNotNull('abonnement_expire_le')->whereDate('abonnement_expire_le', '<', today()),
            'jamais' => $query->whereNull('abonnement_expire_le'),
            default => $query,
        };
    }

    public function revokeAllTokens(): void
    {
        $this->tokens()->delete();
    }

    public function clients(): HasMany
    {
        return $this->hasMany(Client::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function transactionHistories(): HasMany
    {
        return $this->hasMany(TransactionHistory::class);
    }

    public function reseaux(): HasMany
    {
        return $this->hasMany(Reseau::class, 'owner_user_id');
    }
}
