<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';

type AuditValue = string | number | boolean | null;

type AuditEntry = {
    id: number;
    action: string;
    user_name: string;
    original: Record<string, AuditValue> | null;
    changes: Record<string, AuditValue> | null;
    created_at: string;
};

const props = defineProps<{
    miner: {
        id: number;
        name: string;
        pool_url: string;
    };
    history: AuditEntry[];
}>();

const form = useForm({
    pool_url: props.miner.pool_url,
});

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Miners',
                href: '/miners',
            },
            {
                title: 'Edit miner',
                href: '/miners',
            },
        ],
    },
});

function submit() {
    form.put(`/miners/${props.miner.id}`);
}
</script>

<template>
    <Head :title="`Edit ${miner.name}`" />

    <div class="flex max-w-2xl flex-col gap-6 p-4">
        <div>
            <h1 class="text-2xl font-semibold">Edit {{ miner.name }}</h1>
            <p class="mt-1 text-sm text-muted-foreground">
                Update this miner's pool URL.
            </p>
        </div>

        <form class="grid gap-2" @submit.prevent="submit">
            <Label for="pool_url">Pool URL</Label>
            <Input
                id="pool_url"
                v-model="form.pool_url"
                name="pool_url"
                required
                autocomplete="url"
            />
            <InputError :message="form.errors.pool_url" />
            <div class="mt-3 flex items-center gap-4">
                <Button type="submit" :disabled="form.processing">
                    Save changes
                </Button>
                <Link
                    href="/miners"
                    class="text-sm text-muted-foreground underline underline-offset-4"
                >
                    Cancel
                </Link>
            </div>
        </form>

        <section
            class="rounded-xl border border-sidebar-border/70 bg-card p-6 dark:border-sidebar-border"
            aria-labelledby="miner-history-heading"
        >
            <h2 id="miner-history-heading" class="font-semibold">History</h2>

            <p
                v-if="history.length === 0"
                class="mt-4 text-sm text-muted-foreground"
            >
                No history is available for this miner.
            </p>

            <ol v-else class="mt-4 divide-y divide-sidebar-border/70 dark:divide-sidebar-border">
                <li
                    v-for="entry in history"
                    :key="entry.id"
                    class="py-4 first:pt-0 last:pb-0"
                >
                    <div class="flex flex-wrap items-baseline justify-between gap-2">
                        <p class="font-medium">
                            {{ entry.action }} by {{ entry.user_name }}
                        </p>
                        <time
                            :datetime="entry.created_at"
                            class="text-sm text-muted-foreground"
                        >
                            {{ new Date(entry.created_at).toLocaleString() }}
                        </time>
                    </div>
                    <p
                        v-if="entry.changes?.pool_url"
                        class="mt-2 break-all text-sm text-muted-foreground"
                    >
                        Pool URL:
                        {{ entry.original?.pool_url ?? '—' }}
                        →
                        {{ entry.changes.pool_url }}
                    </p>
                </li>
            </ol>
        </section>
    </div>
</template>
