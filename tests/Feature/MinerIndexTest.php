<?php

use App\Models\Miner;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('users only see their own miners in the list', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();

    $ownedMiner = new Miner;
    $ownedMiner->user_id = $user->id;
    $ownedMiner->name = 'Owned miner';
    $ownedMiner->ip_address = '192.0.2.1';
    $ownedMiner->pool_url = 'stratum+tcp://pool.example.com:3333';
    $ownedMiner->worker_name = 'worker1';
    $ownedMiner->save();

    $otherMiner = new Miner;
    $otherMiner->user_id = $otherUser->id;
    $otherMiner->name = 'Other miner';
    $otherMiner->ip_address = '192.0.2.2';
    $otherMiner->pool_url = 'stratum+tcp://pool.example.com:3333';
    $otherMiner->worker_name = 'worker2';
    $otherMiner->save();

    $this->actingAs($user)
        ->get(route('miners.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('miners/Index')
            ->has('miners', 1)
            ->where('miners.0.id', $ownedMiner->id));
});
