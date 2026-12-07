<?php

use App\Models\AuditLog;
use App\Models\Miner;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('miner edit page shows its audit history', function () {
    $user = User::factory()->create();
    $miner = new Miner;
    $miner->user_id = $user->id;
    $miner->name = 'History miner';
    $miner->ip_address = '192.0.2.1';
    $miner->pool_url = 'stratum+tcp://pool.example.com:3333';
    $miner->worker_name = 'worker';
    $miner->save();

    $this->actingAs($user)
        ->put(route('miners.update', $miner), [
            'pool_url' => 'stratum+ssl://pool.example.com:443',
        ])
        ->assertRedirect(route('miners.index'));

    $this->get(route('miners.edit', $miner))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('miners/Edit')
            ->has('history', 2)
            ->where('history.0.action', 'Update')
            ->where('history.0.user_name', $user->name)
            ->where('history.0.original.pool_url', 'stratum+tcp://pool.example.com:3333')
            ->where('history.0.changes.pool_url', 'stratum+ssl://pool.example.com:443'));

    expect(AuditLog::query()
        ->where('actionable_type', $miner->getMorphClass())
        ->where('actionable_id', $miner->id)
        ->count())->toBe(2);
});
