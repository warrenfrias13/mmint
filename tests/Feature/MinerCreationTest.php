<?php

use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('registered users can create miners with supported pool URL schemes', function () {
    $user = User::factory()->create();

    foreach (['stratum+tcp://pool.example.com:3333', 'stratum+ssl://pool.example.com:443'] as $index => $poolUrl) {
        $name = 'Miner '.($index + 1);

        $this->actingAs($user)
            ->post(route('miners.store'), [
                'name' => $name,
                'ip_address' => '192.0.2.'.($index + 1),
                'pool_url' => $poolUrl,
                'worker_name' => 'worker'.($index + 1),
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('miners.index'));

        $this->assertDatabaseHas('miners', [
            'user_id' => $user->id,
            'name' => $name,
            'ip_address' => '192.0.2.'.($index + 1),
            'pool_url' => $poolUrl,
            'worker_name' => 'worker'.($index + 1),
        ]);
    }
});

test('a newly created miner appears on the user miner list', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('miners.store'), [
            'name' => 'Visible miner',
            'ip_address' => '192.0.2.42',
            'pool_url' => 'stratum+tcp://pool.example.com:3333',
            'worker_name' => 'visible.worker',
        ])
        ->assertRedirect(route('miners.index'));

    $this->get(route('miners.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('miners/Index')
            ->has('miners', 1)
            ->where('miners.0.name', 'Visible miner')
            ->where('miners.0.worker_name', 'visible.worker'));
});

test('miners cannot be created with unsupported pool URL schemes', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->from(route('miners.create'))
        ->post(route('miners.store'), [
            'name' => 'Invalid miner',
            'ip_address' => '192.0.2.3',
            'pool_url' => 'https://pool.example.com:443',
            'worker_name' => 'worker3',
        ])
        ->assertSessionHasErrors('pool_url')
        ->assertRedirect(route('miners.create'));

    $this->assertDatabaseMissing('miners', ['name' => 'Invalid miner']);
});

test('miner creation is limited to ten requests per minute', function () {
    $user = User::factory()->create();

    foreach (range(1, 10) as $number) {
        $this->actingAs($user)
            ->post(route('miners.store'), [
                'name' => "Rate limited miner {$number}",
                'ip_address' => '192.0.2.'.(100 + $number),
                'pool_url' => 'stratum+tcp://pool.example.com:3333',
                'worker_name' => "worker{$number}",
            ])
            ->assertRedirect(route('miners.index'));
    }

    $this->actingAs($user)
        ->post(route('miners.store'), [
            'name' => 'Miner after limit',
            'ip_address' => '192.0.2.111',
            'pool_url' => 'stratum+tcp://pool.example.com:3333',
            'worker_name' => 'worker11',
        ])
        ->assertTooManyRequests();

    $this->assertDatabaseMissing('miners', ['name' => 'Miner after limit']);
});
