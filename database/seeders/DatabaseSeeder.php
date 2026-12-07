<?php

namespace Database\Seeders;

use App\Models\Miner;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $accounts = [
            [
                'name' => 'Alice Miner',
                'email' => 'alice@example.com',
                'miners' => [
                    ['name' => 'Alice Miner 1', 'ip_address' => '192.0.2.10', 'pool_url' => 'stratum+tcp://pool.example.com:3333', 'worker_name' => 'alice.worker1'],
                    ['name' => 'Alice Miner 2', 'ip_address' => '192.0.2.11', 'pool_url' => 'stratum+ssl://pool.example.com:443', 'worker_name' => 'alice.worker2'],
                ],
            ],
            [
                'name' => 'Bob Miner',
                'email' => 'bob@example.com',
                'miners' => [
                    ['name' => 'Bob Miner 1', 'ip_address' => '192.0.2.20', 'pool_url' => 'stratum+tcp://pool.example.com:3333', 'worker_name' => 'bob.worker1'],
                    ['name' => 'Bob Miner 2', 'ip_address' => '192.0.2.21', 'pool_url' => 'stratum+ssl://pool.example.com:443', 'worker_name' => 'bob.worker2'],
                ],
            ],
            [
                'name' => 'Casey Miner',
                'email' => 'casey@example.com',
                'miners' => [
                    ['name' => 'Casey Miner 1', 'ip_address' => '192.0.2.30', 'pool_url' => 'stratum+tcp://pool.example.com:3333', 'worker_name' => 'casey.worker1'],
                    ['name' => 'Casey Miner 2', 'ip_address' => '192.0.2.31', 'pool_url' => 'stratum+ssl://pool.example.com:443', 'worker_name' => 'casey.worker2'],
                ],
            ],
        ];

        foreach ($accounts as $account) {
            $user = User::query()->where('email', $account['email'])->first()
                ?? User::factory()->create([
                    'name' => $account['name'],
                    'email' => $account['email'],
                ]);

            foreach ($account['miners'] as $minerData) {
                $miner = Miner::query()
                    ->where('user_id', $user->id)
                    ->where('name', $minerData['name'])
                    ->first() ?? new Miner;

                $miner->user_id = $user->id;
                $miner->name = $minerData['name'];
                $miner->ip_address = $minerData['ip_address'];
                $miner->pool_url = $minerData['pool_url'];
                $miner->worker_name = $minerData['worker_name'];
                $miner->save();
            }
        }

        $user = User::query()->findOrFail(1);

        foreach (range(1, 10) as $number) {
            $miner = Miner::query()
                ->where('user_id', $user->id)
                ->where('name', "User 1 Miner {$number}")
                ->first() ?? new Miner;

            $miner->user_id = $user->id;
            $miner->name = "User 1 Miner {$number}";
            $miner->ip_address = '192.0.2.'.(100 + $number);
            $miner->pool_url = $number % 2 === 0
                ? 'stratum+ssl://pool.example.com:443'
                : 'stratum+tcp://pool.example.com:3333';
            $miner->worker_name = "user1.worker{$number}";
            $miner->save();
        }
    }
}
