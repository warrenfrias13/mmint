<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Miner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class MinerController extends Controller
{
    private const POOL_URL_RULE = 'regex:/\Astratum\+(?:tcp|ssl):\/\/\S+\z/';

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): Response
    {
        return Inertia::render('miners/Index', [
            'miners' => Miner::query()
                ->where('user_id', $request->user()->getAuthIdentifier())
                ->orderBy('name')
                ->get(['id', 'name', 'ip_address', 'pool_url', 'worker_name']),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): Response
    {
        Gate::authorize('create-miner');

        return Inertia::render('miners/Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Gate::authorize('create-miner');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'ip_address' => ['required', 'ip'],
            'pool_url' => [
                'required',
                'string',
                'max:255',
                self::POOL_URL_RULE,
            ],
            'worker_name' => ['required', 'string', 'max:255'],
        ]);

        $miner = new Miner;
        $miner->name = $validated['name'];
        $miner->ip_address = $validated['ip_address'];
        $miner->pool_url = $validated['pool_url'];
        $miner->worker_name = $validated['worker_name'];
        $miner->user_id = $request->user()->getAuthIdentifier();
        $miner->save();

        return to_route('miners.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Miner $miner)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Miner $miner): Response
    {
        Gate::authorize('update-miner-pool-url', $miner);

        return Inertia::render('miners/Edit', [
            'miner' => $miner->only(['id', 'name', 'pool_url']),
            'history' => AuditLog::query()
                ->where('actionable_type', $miner->getMorphClass())
                ->where('actionable_id', $miner->getKey())
                ->orderByDesc('id')
                ->get(['id', 'action', 'user_name', 'original', 'changes', 'created_at'])
                ->map(fn (AuditLog $entry): array => [
                    'id' => $entry->id,
                    'action' => $entry->action,
                    'user_name' => $entry->user_name,
                    'original' => $entry->original === null
                        ? null
                        : json_decode($entry->original, true, flags: JSON_THROW_ON_ERROR),
                    'changes' => $entry->changes === null
                        ? null
                        : json_decode($entry->changes, true, flags: JSON_THROW_ON_ERROR),
                    'created_at' => $entry->created_at?->toISOString(),
                ]),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Miner $miner)
    {
        Gate::authorize('update-miner-pool-url', $miner);

        $validated = $request->validate([
            'pool_url' => [
                'required',
                'string',
                'max:255',
                self::POOL_URL_RULE,
            ],
        ]);

        $miner->pool_url = $validated['pool_url'];
        $miner->save();

        return to_route('miners.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Miner $miner)
    {
        Gate::authorize('delete-miner', $miner);

        $miner->delete();

        return to_route('miners.index');
    }
}
