<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';

type Miner = {
    id: number;
    name: string;
    ip_address: string;
    pool_url: string;
    worker_name: string;
};

defineProps<{
    miners: Miner[];
}>();

function deleteMiner(miner: Miner) {
    if (window.confirm(`Delete ${miner.name}?`)) {
        router.delete(`/miners/${miner.id}`);
    }
}

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Miners',
                href: '/miners',
            },
        ],
    },
});
</script>

<template>
    <Head title="Miners" />

    <div class="flex flex-col gap-6 p-4">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
            <h1 class="text-2xl font-semibold">Miners</h1>
            <p class="mt-1 text-sm text-muted-foreground">
                View the miners registered to your account.
            </p>
            </div>
            <Button as-child>
                <Link href="/miners/create">Add a miner</Link>
            </Button>
        </div>

        <div
            class="overflow-hidden rounded-xl border border-sidebar-border/70 bg-card dark:border-sidebar-border"
        >
            <div v-if="miners.length === 0" class="p-8 text-center">
                <p class="font-medium">No miners yet</p>
                <p class="mt-1 text-sm text-muted-foreground">
                    Miners you register will appear here.
                </p>
            </div>

            <div v-else class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead
                        class="border-b border-sidebar-border/70 bg-muted/50 text-muted-foreground dark:border-sidebar-border"
                    >
                        <tr>
                            <th class="px-4 py-3 font-medium">Name</th>
                            <th class="px-4 py-3 font-medium">IP address</th>
                            <th class="px-4 py-3 font-medium">Pool URL</th>
                            <th class="px-4 py-3 font-medium">Worker</th>
                            <th class="px-4 py-3 font-medium">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sidebar-border/70 dark:divide-sidebar-border">
                        <tr v-for="miner in miners" :key="miner.id">
                            <td class="whitespace-nowrap px-4 py-3 font-medium">
                                {{ miner.name }}
                            </td>
                            <td class="whitespace-nowrap px-4 py-3">
                                {{ miner.ip_address }}
                            </td>
                            <td class="min-w-64 px-4 py-3 break-all">
                                {{ miner.pool_url }}
                            </td>
                            <td class="whitespace-nowrap px-4 py-3">
                                {{ miner.worker_name }}
                            </td>
                            <td class="whitespace-nowrap px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <Link
                                        :href="`/miners/${miner.id}/edit`"
                                        class="text-primary underline underline-offset-4"
                                    >
                                        Edit
                                    </Link>
                                    <button
                                        type="button"
                                        class="text-destructive underline underline-offset-4"
                                        @click="deleteMiner(miner)"
                                    >
                                        Delete
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</template>
