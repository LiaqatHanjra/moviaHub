<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class WhatsappSettingsTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config(['database.connections.whatsapp_tests' => [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
            'foreign_key_constraints' => true,
        ]]);
        DB::setDefaultConnection('whatsapp_tests');
        (require database_path('migrations/2014_10_12_000000_create_users_table.php'))->up();
        (require database_path('migrations/2024_10_05_063330_create_profiles_table.php'))->up();
        (require database_path('migrations/2025_07_29_120525_create_site_settings_table.php'))->up();
        (require database_path('migrations/2026_10_09_060453_create_user_wallets_table.php'))->up();
    }

    public function test_admin_can_change_the_number_returned_to_wallet_users(): void
    {
        $admin = User::factory()->create(['admin' => true]);
        $user = User::factory()->create();

        $this->actingAs($user, 'sanctum')->getJson('/api/my-wallet')
            ->assertOk()->assertJsonPath('whatsapp_number', SiteSetting::DEFAULT_WHATSAPP_NUMBER);

        $this->actingAs($admin, 'web')->withSession(['admin_login_expires_at' => now()->addHour()->timestamp])
            ->post(route('admin.settings.whatsapp-number.update'), ['whatsapp_number' => '442071234567'])
            ->assertRedirect(route('admin.settings'));

        $this->get(route('admin.settings'))->assertOk()->assertSee('442071234567');

        $this->actingAs($user, 'sanctum')->getJson('/api/my-wallet')
            ->assertOk()->assertJsonPath('whatsapp_number', '442071234567');

        $this->actingAs($admin, 'web')->withSession(['admin_login_expires_at' => now()->addHour()->timestamp])
            ->post(route('admin.settings.whatsapp-number.update'), ['whatsapp_number' => '12025550123'])
            ->assertRedirect(route('admin.settings'));

        $this->assertSame(1, SiteSetting::where('slug', SiteSetting::WHATSAPP_NUMBER_SLUG)->count());
        $this->actingAs($user, 'sanctum')->getJson('/api/my-wallet')
            ->assertOk()->assertJsonPath('whatsapp_number', '12025550123');
    }

    public function test_invalid_numbers_and_generic_setting_updates_cannot_overwrite_the_number(): void
    {
        $admin = User::factory()->create(['admin' => true]);
        $this->actingAs($admin, 'web')->withSession(['admin_login_expires_at' => now()->addHour()->timestamp]);

        foreach (['', '+923001234567', '03001234567', '123456', '1234567890123456', '123abc789'] as $number) {
            $this->post(route('admin.settings.whatsapp-number.update'), ['whatsapp_number' => $number])
                ->assertSessionHasErrors('whatsapp_number');
        }

        $this->postJson(route('admin.settings.values.store'), [
            'name' => 'WhatsApp Number',
            'slug' => SiteSetting::WHATSAPP_NUMBER_SLUG,
            'value' => [1234567],
        ])->assertUnprocessable()->assertJsonValidationErrors('slug');

        $this->assertDatabaseCount('site_settings', 0);
    }

    public function test_non_admin_cannot_change_the_number(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user, 'web')->post(route('admin.settings.whatsapp-number.update'), [
            'whatsapp_number' => '12025550123',
        ])->assertNotFound();

        $this->assertDatabaseCount('site_settings', 0);
    }
}
