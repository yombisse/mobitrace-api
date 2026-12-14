<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateAdminUser extends Command
{
    protected $signature = 'admin:create {--telephone=} {--name=} {--code=12345678}';

    protected $description = 'Créer un compte administrateur avec un code d’accès web.';

    public function handle(): int
    {
        $telephone = $this->option('telephone');
        $name = $this->option('name') ?: 'Admin';
        $code = $this->option('code');

        if (empty($telephone)) {
            $this->error('Le téléphone est obligatoire.');

            return self::FAILURE;
        }

        $user = User::firstOrNew(['telephone' => $telephone]);
        $user->fill([
            'name' => $name,
            'email' => $user->email ?: $telephone.'@mobitrace.local',
            'password' => Hash::make((string) $code),
            'is_admin' => true,
            'abonnement_expire_le' => today()->addYear(),
            'est_suspendu' => false,
        ]);

        $user->save();

        $this->info(sprintf('Compte administrateur créé ou mis à jour : %s (%s). Code d’accès : %s', $user->telephone, $user->name, $code));

        return self::SUCCESS;
    }
}
