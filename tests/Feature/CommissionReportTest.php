<?php

declare(strict_types=1);

use Illuminate\Foundation\Testing\DatabaseTransactions;

uses(DatabaseTransactions::class);

describe('Commission Report Page', function () {
    it('loads the commission report page', function () {
        $this->get('/commission-report')
            ->assertStatus(200)
            ->assertSee('Commission Report');
    });

    it('filters by invoice number', function () {
        $this->get('/commission-report?invoice=ABC4170')
            ->assertStatus(200)
            ->assertSee('ABC4170');
    });

    it('filters by distributor name', function () {
        $this->get('/commission-report?distributor=Demario')
            ->assertStatus(200)
            ->assertSee('Demario Purdy');
    });

    it('filters by date range', function () {
        $this->get('/commission-report?date_from=2020-01-16&date_to=2020-01-16')
            ->assertStatus(200)
            ->assertSee('ABC4170');
    });
});

describe('Commission Verification', function () {
    it('shows $6.00 commission for ABC4170', function () {
        $this->get('/commission-report?invoice=ABC4170')
            ->assertStatus(200)
            ->assertSee('$6.00');
    });

    it('shows $37.20 commission for ABC6931', function () {
        $this->get('/commission-report?invoice=ABC6931')
            ->assertStatus(200)
            ->assertSee('$37.20');
    });

    it('shows $27.60 commission for ABC23352', function () {
        $this->get('/commission-report?invoice=ABC23352')
            ->assertStatus(200)
            ->assertSee('$27.60');
    });

    it('shows $0.00 commission for ABC3010 (referrer is not a Distributor)', function () {
        $response = $this->get('/commission-report?invoice=ABC3010');
        $response->assertStatus(200);
        $response->assertSee('ABC3010');

        $content = $response->getContent();
        preg_match('/ABC3010.*?\$([0-9]+\.[0-9]+).*?\$([0-9]+\.[0-9]+)/s', $content, $matches);
        expect($matches[2])->toBe('0.00');
    });

    it('shows $0.00 commission for ABC19323 (purchaser is not a Customer)', function () {
        $response = $this->get('/commission-report?invoice=ABC19323');
        $response->assertStatus(200);
        $response->assertSee('ABC19323');

        $content = $response->getContent();
        preg_match('/ABC19323.*?\$([0-9]+\.[0-9]+).*?\$([0-9]+\.[0-9]+)/s', $content, $matches);
        expect($matches[2])->toBe('0.00');
    });
});

describe('Order Items Endpoint', function () {
    it('returns order items as JSON', function () {
        // ABC4170 has order_id 218463
        $this->get('/commission-report/order-items/218463')
            ->assertStatus(200)
            ->assertJsonStructure([
                '*' => ['productSku', 'productName', 'unitPrice', 'quantity', 'lineTotal'],
            ]);
    });

    it('returns empty array for non-existent order', function () {
        $this->get('/commission-report/order-items/999999')
            ->assertStatus(200)
            ->assertJson([]);
    });
});
