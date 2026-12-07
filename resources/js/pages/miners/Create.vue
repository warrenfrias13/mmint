<script setup lang="ts">
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { computed } from 'vue';
import MinerController from '@/actions/App/Http/Controllers/MinerController';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Label } from '@/components/ui/label';

const form = useForm({
    name: '',
    ip_address: '',
    pool_url: '',
    worker_name: '',
});

const errors = computed(() => form.errors);
const processing = computed(() => form.processing);

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Miners',
                href: '/miners',
            },
            {
                title: 'Add miner',
                href: '/miners/create',
            },
        ],
    },
});

function submit() {
    form.post(MinerController.store.url(), {
        onSuccess: () => router.visit('/miners', { replace: true, preserveState: false }),
    });
}
</script>

<template>
    <Head title="Add miner" />

    <div class="flex max-w-2xl flex-col gap-6 p-4">
        <div>
            <h1 class="text-2xl font-semibold">Add a miner</h1>
            <p class="mt-1 text-sm text-muted-foreground">
                Enter the miner's details to add it to your account.
            </p>
        </div>

        <form class="grid gap-5" @submit.prevent="submit">
            <div class="grid gap-2">
                <Label for="name">
                    Name <span class="text-destructive" aria-hidden="true">*</span>
                </Label>
                <input
                    id="name"
                    v-model="form.name"
                    name="name"
                    type="text"
                    required
                    maxlength="255"
                    autocomplete="off"
                    class="border-input h-9 w-full min-w-0 rounded-md border bg-transparent px-3 py-1 text-base outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] md:text-sm"
                />
                <InputError :message="errors.name" />
            </div>

            <div class="grid gap-2">
                <Label for="ip_address">
                    IP Address
                    <span class="text-destructive" aria-hidden="true">*</span>
                </Label>
                <input
                    id="ip_address"
                    v-model="form.ip_address"
                    name="ip_address"
                    type="text"
                    required
                    autocomplete="off"
                    placeholder="192.0.2.10"
                    class="border-input h-9 w-full min-w-0 rounded-md border bg-transparent px-3 py-1 text-base outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] md:text-sm"
                />
                <InputError :message="errors.ip_address" />
            </div>

            <div class="grid gap-2">
                <Label for="pool_url">
                    Pool URL
                    <span class="text-destructive" aria-hidden="true">*</span>
                </Label>
                <input
                    id="pool_url"
                    v-model="form.pool_url"
                    name="pool_url"
                    type="text"
                    required
                    maxlength="255"
                    autocomplete="url"
                    placeholder="stratum+tcp://pool.example.com:3333"
                    class="border-input h-9 w-full min-w-0 rounded-md border bg-transparent px-3 py-1 text-base outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] md:text-sm"
                />
                <InputError :message="errors.pool_url" />
            </div>

            <div class="grid gap-2">
                <Label for="worker_name">
                    Worker name
                    <span class="text-destructive" aria-hidden="true">*</span>
                </Label>
                <input
                    id="worker_name"
                    v-model="form.worker_name"
                    name="worker_name"
                    type="text"
                    required
                    maxlength="255"
                    autocomplete="off"
                    class="border-input h-9 w-full min-w-0 rounded-md border bg-transparent px-3 py-1 text-base outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] md:text-sm"
                />
                <InputError :message="errors.worker_name" />
            </div>

            <div class="flex items-center gap-4">
                <Button type="submit" :disabled="processing">
                    Add miner
                </Button>
                <Link
                    href="/miners"
                    class="text-sm text-muted-foreground underline underline-offset-4"
                >
                    Cancel
                </Link>
            </div>
        </form>
    </div>
</template>
