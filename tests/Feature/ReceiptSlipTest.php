<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Route;

test('slip splits the number into book and receipt and prints the letterhead from config', function () {
    config([
        'receipt.title_image' => null,
        'receipt.title_text' => 'Jamia Test',
        'receipt.branches' => [['label' => 'Branch A', 'name' => 'Main', 'address' => 'Lahore', 'phone' => '042-111']],
    ]);

    $html = Blade::render('<x-receipt.slip number="FR-2026-00012" date="01-12-2026" name="Ali" :amount="2500.5" />');

    expect($html)->toContain('>FR-2026</span>')
        ->toContain('>00012</span>')
        ->toContain('2,500.5/-')
        ->toContain('Jamia Test')
        ->toContain('042-111')
        ->not->toContain('slip-stamp')
        ->not->toContain('slip-meals');
});

test('slip escapes names and shows the cancelled stamp', function () {
    $html = Blade::render('<x-receipt.slip number="X-1" date="d" :name="$n" :cancelled="true" cancel-reason="Wrong" />', ['n' => '<script>x</script>']);

    expect($html)->toContain('slip-stamp')->toContain('Wrong')->not->toContain('<script>x');
});

test('the receipt page prints on A4 by default and on an 80mm receipt printer when asked', function () {
    $render = fn (string $query = '') => $this->get('/__receipt-test' . $query)->assertOk()->getContent();
    Route::get('/__receipt-test', fn () => Blade::render('<x-receipt.page title="T"><x-receipt.slip number="FR-2026-00012" date="d" /><x-receipt.slip number="FR-2026-00012" date="d" /></x-receipt.page>'));

    config(['receipt.default_size' => 'a4']);
    expect($render())->toContain('<body class="a4">')->not->toContain('thermal-page')
        ->and($render('?size=thermal'))->toContain('<body class="thermal">')->toContain('size: 80mm')->toContain('size=a4')
        ->and($render('?size=other'))->toContain('<body class="a4">');

    config(['receipt.default_size' => 'thermal']);
    expect($render())->toContain('<body class="thermal">');
});

test('receipts open for the 80mm receipt printer unless set otherwise', function () {
    expect(config('receipt.default_size'))->toBe('thermal');
});
