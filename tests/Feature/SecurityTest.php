<?php

use App\Models\Portfolio;

function makePortfolio(): Portfolio
{
    return Portfolio::create([
        'title' => 'Security Test',
        'slug' => 'security-test-'.uniqid(),
        'data' => ['name' => 'Tester'],
        'is_paid' => false,
    ]);
}

test('endpoint mark-paid yang lama sudah tidak ada', function () {
    $portfolio = makePortfolio();

    $this->post("/portfolio/{$portfolio->id}/mark-paid")->assertNotFound();
});

test('guest tidak bisa mengedit portfolio milik orang lain', function () {
    $portfolio = makePortfolio();

    $this->get("/{$portfolio->id}/edit")->assertForbidden();
});

test('guest tidak bisa memverifikasi pembayaran portfolio orang lain', function () {
    $portfolio = makePortfolio();

    $this->post("/portfolio/{$portfolio->id}/verify-payment", [
        'order_id' => 'PORTO-'.$portfolio->id.'-123',
    ])->assertForbidden();
});

test('callback Midtrans tanpa signature ditolak', function () {
    $this->post('/midtrans/callback', [])->assertStatus(400);
});

test('header keamanan dasar terpasang', function () {
    $this->get('/')
        ->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
        ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
});
