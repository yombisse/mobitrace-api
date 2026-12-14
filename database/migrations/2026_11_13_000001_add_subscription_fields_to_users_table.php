<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->date('abonnement_expire_le')->nullable()->after('email_verified_at');
            $table->boolean('est_suspendu')->default(false)->after('abonnement_expire_le');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn(['abonnement_expire_le', 'est_suspendu']);
        });
    }
};
