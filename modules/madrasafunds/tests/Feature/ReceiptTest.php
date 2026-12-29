<?php

declare(strict_types=1);

use App\Http\Middleware\VerifyCsrfToken;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\MadrasaFunds\Models\Fund;
use Modules\MadrasaFunds\Models\Receipt;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

pest()->use(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutMiddleware(VerifyCsrfToken::class);

    $this->admin = User::factory()->create();
    $role = Role::firstOrCreate(['name' => 'superadmin', 'guard_name' => 'web']);

    $permissions = [
        'madrasa_funds.view_any',
        'madrasa_funds.create',
        'madrasa_funds.edit',
        'madrasa_funds.delete',
        'madrasa_funds.print_receipt',
        'madrasa_funds.view_reports',
        'madrasa_funds.manage_funds',
        'madrasa_funds.manage_departments',
    ];

    foreach ($permissions as $perm) {
        Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
    }

    $role->syncPermissions($permissions);
    $this->admin->assignRole($role);
});

test('admin can view receipt list', function () {
    $this->actingAs($this->admin)
        ->get(route('admin.madrasafunds.receipts.index'))
        ->assertOk();
});

test('admin can create a donation receipt and it gets an auto receipt number', function () {
    $fund = Fund::factory()->donation()->create();

    $response = $this->actingAs($this->admin)
        ->post(route('admin.madrasafunds.receipts.store'), [
            'receipt_date' => now()->toDateString(),
            'fund_id' => $fund->id,
            'donor_name' => 'Abdullah',
            'amount' => 5000,
        ]);

    $receipt = Receipt::query()->latest('id')->first();

    expect($receipt)->not->toBeNull();
    $response->assertRedirect(route('admin.madrasafunds.receipts.print', $receipt));

    $this->assertDatabaseHas('madrasa_receipts', [
        'fund_id' => $fund->id,
        'donor_name' => 'Abdullah',
        'created_by' => $this->admin->id,
    ]);

    expect($receipt->receipt_number)->toStartWith('RCP-' . now()->year . '-');
});

test('receipt numbers increment sequentially', function () {
    $fund = Fund::factory()->donation()->create();

    $first = Receipt::create([
        'receipt_date' => now()->toDateString(),
        'fund_id' => $fund->id,
        'amount' => 100,
        'created_by' => $this->admin->id,
    ]);

    $second = Receipt::create([
        'receipt_date' => now()->toDateString(),
        'fund_id' => $fund->id,
        'amount' => 200,
        'created_by' => $this->admin->id,
    ]);

    expect($first->receipt_number)->toBe('RCP-' . now()->year . '-0001');
    expect($second->receipt_number)->toBe('RCP-' . now()->year . '-0002');
});

test('admin can cancel a receipt', function () {
    $receipt = Receipt::factory()->create(['created_by' => $this->admin->id]);

    $this->actingAs($this->admin)
        ->patch(route('admin.madrasafunds.receipts.cancel', $receipt), [
            'cancelled_reason' => 'Duplicate entry',
        ])
        ->assertRedirect(route('admin.madrasafunds.receipts.index'));

    $this->assertDatabaseHas('madrasa_receipts', [
        'id' => $receipt->id,
        'is_cancelled' => true,
        'cancelled_reason' => 'Duplicate entry',
    ]);
});

test('admin can print a receipt', function () {
    $receipt = Receipt::factory()->create(['created_by' => $this->admin->id]);

    $this->actingAs($this->admin)
        ->get(route('admin.madrasafunds.receipts.print', $receipt))
        ->assertOk()
        ->assertSee($receipt->receipt_number)
        ->assertSee('کتاب نمبر')
        ->assertSee('051-4623544');
});

test('creating a receipt requires an amount', function () {
    $fund = Fund::factory()->create();

    $this->actingAs($this->admin)
        ->post(route('admin.madrasafunds.receipts.store'), [
            'receipt_date' => now()->toDateString(),
            'fund_id' => $fund->id,
        ])
        ->assertSessionHasErrors('amount');
});

test('receipt screens use dd/mm/yyyy dates', function () {
    Receipt::factory()->create(['receipt_date' => '2026-03-05']);

    foreach (['receipts.index' => 2, 'receipts.create' => 1, 'reports.consolidated' => 2] as $route => $pickers) {
        $html = $this->actingAs($this->admin)->get(route("admin.madrasafunds.{$route}"))->assertOk()->getContent();

        expect($html)->not->toContain('type="date"')
            ->and(substr_count($html, 'placeholder="dd/mm/yyyy"'))->toBe($pickers);
    }

    $this->actingAs($this->admin)->getJson(route('admin.madrasafunds.receipts.data'))->assertOk()->assertJsonFragment(['receipt_date' => '05/03/2026']);
});

test('the receipt form script starts with the form, which x-card adds to the page late', function () {
    $html = $this->actingAs($this->admin)->get(route('admin.madrasafunds.receipts.create'))->assertOk()
        ->assertSee('x-init="mfReceiptForm()"', false)
        ->assertSee('window.mfReceiptForm = function', false)
        ->getContent();

    expect($html)->toContain('id="fund_id"')->toContain("getElementById('fund_id')");
});

test('a receipt prints on the 80mm receipt printer with both copies', function () {
    $receipt = Receipt::factory()->create();

    $this->actingAs($this->admin)->get(route('admin.madrasafunds.receipts.print', [$receipt, 'size' => 'thermal', 'noprint' => 1]))
        ->assertOk()
        ->assertSee('<body class="thermal">', false)
        ->assertSee('ادا کنندہ کی کاپی')
        ->assertSee('دفتر کی کاپی');
});

test('a user who made fund receipts is not deleted', function () {
    foreach (['user.view', 'user.delete'] as $perm) {
        Spatie\Permission\Models\Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
    }
    $this->admin->givePermissionTo(['user.view', 'user.delete']);
    $maker = App\Models\User::factory()->create();
    $receipt = Receipt::factory()->create(['created_by' => $maker->id]);

    $this->actingAs($this->admin)->delete(route('admin.users.destroy', $maker->id))->assertSessionHas('error');

    expect(App\Models\User::find($maker->id))->not->toBeNull()
        ->and(Receipt::find($receipt->id))->not->toBeNull();
});
