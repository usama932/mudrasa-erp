<?php

declare(strict_types=1);

use App\Models\User;
use App\Services\MenuService\AdminMenuItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;

pest()->use(RefreshDatabase::class);

test('menu children the user may not open are left out', function () {
    Permission::firstOrCreate(['name' => 'menu.allowed', 'guard_name' => 'web']);
    Permission::firstOrCreate(['name' => 'menu.denied', 'guard_name' => 'web']);
    $user = User::factory()->create();
    $user->givePermissionTo('menu.allowed');
    $this->actingAs($user);

    $item = (new AdminMenuItem())->setAttributes(['label' => 'Parent'])->setChildren([
        (new AdminMenuItem())->setAttributes(['label' => 'Open', 'permissions' => ['menu.allowed']]),
        (new AdminMenuItem())->setAttributes(['label' => 'Closed', 'permissions' => ['menu.denied']]),
        (new AdminMenuItem())->setAttributes(['label' => 'Public']),
    ]);

    expect(collect($item->children)->pluck('label')->all())->toBe(['Open', 'Public']);
});
