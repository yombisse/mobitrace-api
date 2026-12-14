<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class TestAdminSeeder extends Seeder
{
    private const TELEPHONE = '99999999';

    private const ACCESS_CODE = '12345678';

    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            throw new RuntimeException('Le compte administrateur de test ne peut être créé qu’en local ou en environnement de test.');
        }

        $user = User::withTrashed()->firstOrNew([
            'telephone' => self::TELEPHONE,
        ]);

        if ($user->trashed()) {
            $user->restore();
        }

        $user->forceFill([
            'name' => 'Administrateur de test',
            'email' => 'admin-test@example.test',
            'password' => self::ACCESS_CODE,
            'is_admin' => true,
            'est_suspendu' => false,
            'abonnement_expire_le' => today()->addYear(),
        ])->save();
    }
}
