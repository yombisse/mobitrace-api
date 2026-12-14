<?php

namespace Tests\Feature;

use App\Models\Reseau;
use App\Models\User;
use App\Services\UserAdminService;
use Database\Seeders\TestAdminSeeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SubscriptionAndAdminAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_subscription_enforcement_is_disabled_by_default_and_expired_users_can_still_use_mobile_endpoints(): void
    {
        config(['subscription.enforcement' => false]);

        $user = User::factory()->create([
            'telephone' => '70000050',
            'password' => 'Password1!',
            'abonnement_expire_le' => now()->subDay(),
            'est_suspendu' => true,
        ]);

        $this->postJson('/api/v1/auth/login', [
            'telephone' => '70000050',
            'password' => 'Password1!',
        ])->assertOk();

        $reseau = Reseau::factory()->create(['owner_user_id' => $user->id]);

        $this->actingAs($user, 'sanctum')->postJson('/api/v1/caisse/sessions/ouvrir', [
            'reseau_id' => $reseau->id,
            'solde_float_ouverture' => 1000,
            'solde_cash_ouverture' => 1000,
        ])->assertCreated();

        $this->actingAs($user, 'sanctum')->postJson('/api/v1/transactions', [
            'telephone' => '70000051',
            'nom' => 'Doe',
            'prenoms' => 'Jane',
            'reseau_id' => $reseau->id,
            'type_operation' => 'depot',
            'montant' => 500,
            'solde_apres_operation' => 500,
            'client_confirme' => true,
        ])->assertCreated();

        $this->actingAs($user, 'sanctum')
            ->getJson('/api/v1/transactions/export?debut='.now()->subDays(5)->format('Y-m-d').'&fin='.now()->format('Y-m-d'))
            ->assertOk();
    }

    public function test_subscription_enforcement_blocks_expired_users_when_enabled(): void
    {
        config(['subscription.enforcement' => true]);

        $user = User::factory()->create([
            'telephone' => '70000052',
            'password' => 'Password1!',
            'abonnement_expire_le' => now()->subDay(),
            'est_suspendu' => false,
        ]);

        $this->actingAs($user, 'sanctum')
            ->getJson('/api/v1/transactions')
            ->assertOk();

        $reseau = Reseau::factory()->create(['owner_user_id' => $user->id]);

        $this->actingAs($user, 'sanctum')->postJson('/api/v1/transactions', [
            'telephone' => '70000053',
            'nom' => 'Smith',
            'prenoms' => 'John',
            'reseau_id' => $reseau->id,
            'type_operation' => 'depot',
            'montant' => 150,
            'solde_apres_operation' => 150,
            'client_confirme' => true,
        ])->assertStatus(403)
            ->assertJsonPath('code', 'ABONNEMENT_EXPIRE');
    }

    public function test_suspended_users_cannot_login_when_enforcement_is_enabled(): void
    {
        config(['subscription.enforcement' => true]);

        User::factory()->create([
            'telephone' => '70000054',
            'password' => 'Password1!',
            'est_suspendu' => true,
        ]);

        $this->postJson('/api/v1/auth/login', [
            'telephone' => '70000054',
            'password' => 'Password1!',
        ])->assertStatus(403);
    }

    public function test_non_admin_cannot_access_admin_dashboard(): void
    {
        $user = User::factory()->create([
            'telephone' => '70000055',
            'password' => 'Password1!',
            'is_admin' => false,
        ]);

        $this->actingAs($user, 'web')->get('/admin')->assertStatus(403);
    }

    public function test_admin_can_login_and_dashboard_is_available(): void
    {
        User::factory()->create([
            'telephone' => '70000056',
            'password' => bcrypt('12345678'),
            'is_admin' => true,
        ]);

        $this->post('/admin/login', [
            'telephone' => '70000056',
            'code' => '12345678',
        ])->assertRedirect('/admin');

        $this->get('/admin')
            ->assertOk()
            ->assertSee('Mode non bloquant');
    }

    public function test_local_test_admin_seeder_creates_a_web_login_account(): void
    {
        $this->seed(TestAdminSeeder::class);

        $admin = User::where('telephone', '99999999')->firstOrFail();

        $this->assertTrue($admin->is_admin);
        $this->assertTrue(Hash::check('12345678', $admin->password));

        $this->post(route('admin.login.submit'), [
            'telephone' => '99999999',
            'code' => '12345678',
        ])->assertRedirect(route('admin.dashboard'));
    }

    public function test_admin_views_are_available_only_to_admins(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $nonAdmin = User::factory()->create(['is_admin' => false]);
        $user = User::factory()->create();

        $this->get(route('admin.login'))
            ->assertOk()
            ->assertSee('Connexion administrateur');

        $this->actingAs($admin, 'web')
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Tableau de bord');
        $this->get(route('admin.users.index'))->assertOk();
        $this->get(route('admin.users.show', $user))->assertOk();

        auth()->logout();
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));
        $this->get(route('admin.users.index'))
            ->assertRedirect(route('admin.login'));
        $this->get(route('admin.users.show', $user))
            ->assertRedirect(route('admin.login'));

        $this->actingAs($nonAdmin, 'web')
            ->get(route('admin.dashboard'))
            ->assertForbidden();
        $this->get(route('admin.users.index'))->assertForbidden();
        $this->get(route('admin.users.show', $user))->assertForbidden();
    }

    public function test_temporary_access_code_is_displayed_only_once(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $user = User::factory()->create();

        $this->actingAs($admin, 'web')
            ->post(route('admin.users.reset-access-code', $user))
            ->assertRedirect(route('admin.users.show', $user));

        $firstPage = $this->get(route('admin.users.show', $user))->assertOk();
        $firstPage->assertSee('Nouveau code d’accès temporaire')
            ->assertSee('data-temporary-access-code', false);

        preg_match('/data-temporary-access-code[^>]*>(\\d{8})<\\/code>/', $firstPage->getContent(), $matches);
        $this->assertArrayHasKey(1, $matches);
        $temporaryCode = $matches[1];

        $this->get(route('admin.users.show', $user))
            ->assertOk()
            ->assertDontSee($temporaryCode);
    }

    public function test_admin_login_throttle_message_is_shown_on_login_form(): void
    {
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post(route('admin.login.submit'), [
                'telephone' => '60000001',
                'code' => 'invalid',
            ]);
        }

        $this->post(route('admin.login.submit'), [
            'telephone' => '60000001',
            'code' => 'invalid',
        ])->assertRedirect(route('admin.login'));

        $this->get(route('admin.login'))
            ->assertOk()
            ->assertSee('Trop de tentatives. Réessayez dans une minute.');
    }

    public function test_admin_dashboard_summary_counts_each_subscription_group_independently(): void
    {
        User::factory()->create(['abonnement_expire_le' => today()]);
        User::factory()->create(['abonnement_expire_le' => today()->addDays(5)]);
        User::factory()->create(['abonnement_expire_le' => today()->subDay()]);
        User::factory()->create(['abonnement_expire_le' => null]);

        $summary = app(UserAdminService::class)->dashboardSummary();

        $this->assertSame(4, $summary['total_utilisateurs']);
        $this->assertSame(2, $summary['utilisateurs_actifs']);
        $this->assertSame(1, $summary['utilisateurs_expirés']);
        $this->assertSame(2, $summary['utilisateurs_expirent_sous_7_jours']);
        $this->assertSame(4, $summary['nouveaux_ce_mois']);
        $this->assertCount(4, $summary['a_relancer']);
    }

    public function test_admin_can_deactivate_and_renew_a_user_subscription(): void
    {
        $admin = User::factory()->create([
            'telephone' => '70000057',
            'password' => bcrypt('12345678'),
            'is_admin' => true,
        ]);

        $user = User::factory()->create([
            'telephone' => '70000058',
            'password' => 'Password1!',
            'abonnement_expire_le' => now()->addDays(30),
        ]);

        $this->actingAs($admin, 'web')
            ->patch('/admin/users/'.$user->id.'/deactivate')
            ->assertRedirect('/admin/users/'.$user->id);

        $this->assertTrue($user->fresh()->abonnement_expire_le->isPast());

        $this->actingAs($admin, 'web')
            ->patch('/admin/users/'.$user->id.'/activate', ['days' => 30])
            ->assertRedirect('/admin/users/'.$user->id);

        $this->assertTrue($user->fresh()->abonnement_expire_le->isFuture());
    }
}
