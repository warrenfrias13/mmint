<?php

use App\Models\Miner;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

test('only registered owners may update their miner pool URL', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();
    $miner = new Miner;
    $miner->user_id = $owner->id;
    $miner->name = 'Miner';
    $miner->ip_address = '127.0.0.1';
    $miner->pool_url = 'stratum+tcp://pool.example:3333';
    $miner->worker_name = 'worker';
    $miner->save();

    expect(Gate::forUser(null)->allows('update-miner-pool-url', $miner))->toBeFalse()
        ->and(Gate::forUser(new User)->allows('update-miner-pool-url', $miner))->toBeFalse()
        ->and(Gate::forUser($otherUser)->allows('update-miner-pool-url', $miner))->toBeFalse()
        ->and(Gate::forUser($owner)->allows('update-miner-pool-url', $miner))->toBeTrue();
});

test('users cannot update or delete another user\'s miner', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();
    $makeMiner = function (User $user, string $name): Miner {
        $miner = new Miner;
        $miner->user_id = $user->id;
        $miner->name = $name;
        $miner->ip_address = '192.0.2.1';
        $miner->pool_url = 'stratum+tcp://pool.example.com:3333';
        $miner->worker_name = 'worker';
        $miner->save();

        return $miner;
    };

    $ownedMiner = $makeMiner($owner, 'Owned miner');
    $otherMiner = $makeMiner($otherUser, 'Other miner');

    $this->actingAs($owner)
        ->get(route('miners.edit', $otherMiner))
        ->assertForbidden();

    $this->put(route('miners.update', $otherMiner), [
        'pool_url' => 'stratum+ssl://pool.example.com:443',
    ])->assertForbidden();

    expect($otherMiner->fresh()->pool_url)->toBe('stratum+tcp://pool.example.com:3333');

    $this->delete(route('miners.destroy', $otherMiner))->assertForbidden();

    expect(Miner::query()->whereKey($otherMiner->id)->exists())->toBeTrue();

    $this->get(route('miners.edit', $ownedMiner))->assertOk();
    $this->put(route('miners.update', $ownedMiner), [
        'pool_url' => 'stratum+ssl://pool.example.com:443',
    ])->assertRedirect(route('miners.index'));

    expect($ownedMiner->fresh()->pool_url)->toBe('stratum+ssl://pool.example.com:443');

    $this->delete(route('miners.destroy', $ownedMiner))
        ->assertRedirect(route('miners.index'));

    $this->assertDatabaseMissing('miners', ['id' => $ownedMiner->id]);
});
