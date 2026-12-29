<?php

namespace Tests\Feature\Admin;

use App\Enums\Role\RoleEnum;
use App\Enums\UserStatusEnum;
use App\Models\PredefinedCrest;
use App\Models\Role;
use App\Models\User;
use Tests\TestCase;

class EditBadgeTest extends TestCase
{
    /**
     * The migrations for the only tables these pages read.
     */
    const MIGRATIONS = [
        '2014_10_12_000000_create_users_table.php',
        '2018_11_15_112914_create_permission_tables.php',
        '2018_11_23_061403_create_media_table.php',
        '2018_12_24_064851_create_predefined_crests_table.php',
        '2026_12_22_000000_upgrade_media_table_for_media_library_11.php',
    ];

    protected function setUp(): void
    {
        parent::setUp();

        // An empty in-memory database, so the test never touches the one in .env.
        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.url' => null,
            'database.connections.sqlite.database' => ':memory:',
        ]);

        $this->artisan('migrate', [
            '--database' => 'sqlite',
            '--path' => array_map(function ($file) {
                return 'database/migrations/'.$file;
            }, self::MIGRATIONS),
        ])->assertExitCode(0);

        Role::create(['name' => RoleEnum::SUPERADMIN]);

        $admin = factory(User::class)->create(['status' => UserStatusEnum::ACTIVE]);
        $admin->assignRole(RoleEnum::SUPERADMIN);

        $this->actingAs($admin);
    }

    public function testEditPageOpens()
    {
        $badge = factory(PredefinedCrest::class)->create(['name' => 'Red Lion']);

        $this->get(route('admin.options.crests.edit', ['crest' => $badge]))
            ->assertOk()
            ->assertSee('Edit Badge')
            ->assertSee('value="Red Lion"', false)
            ->assertSee('action="'.route('admin.options.crests.update', ['predefined_crest' => $badge]).'"', false);
    }

    public function testEditPageSaves()
    {
        $badge = factory(PredefinedCrest::class)->create(['name' => 'Red Lion', 'is_published' => true]);

        $this->put(route('admin.options.crests.update', ['predefined_crest' => $badge]), ['name' => 'Blue Lion'])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('admin.options.crests.index'));

        $badge->refresh();

        $this->assertSame('Blue Lion', $badge->name);
        $this->assertFalse($badge->is_published);
    }
}
