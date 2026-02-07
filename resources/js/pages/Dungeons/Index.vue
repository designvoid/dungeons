<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { index, create, edit, destroy } from '@/routes/dungeons';
import type { BreadcrumbItem } from '@/types';

type Dungeon = {
    id: number;
    name: string;
    grid_cols: number;
    grid_rows: number;
    tile_count: number;
    updated_at: string;
};

defineProps<{
    dungeons: Dungeon[];
}>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dungeons',
        href: index().url,
    },
];

function deleteDungeon(id: number): void {
    if (confirm('Delete this dungeon? This cannot be undone.')) {
        router.delete(destroy(id).url);
    }
}
</script>

<template>
    <Head title="Dungeons" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <template #header>
            <div class="flex items-center justify-between">
                <h2
                    class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200"
                >
                    My Dungeons
                </h2>
                <Link
                    :href="create().url"
                    class="inline-flex items-center rounded-md bg-amber-600 px-4 py-2 text-sm font-medium text-white shadow-sm transition hover:bg-amber-700"
                >
                    + New Dungeon
                </Link>
            </div>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-4xl sm:px-6 lg:px-8">
                <!-- Empty state -->
                <div
                    v-if="dungeons.length === 0"
                    class="rounded-lg border-2 border-dashed border-gray-300 p-12 text-center dark:border-gray-600"
                >
                    <svg
                        class="mx-auto h-12 w-12 text-gray-400"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="1.5"
                            d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z"
                        />
                    </svg>
                    <h3
                        class="mt-4 text-lg font-medium text-gray-900 dark:text-gray-100"
                    >
                        No dungeons yet
                    </h3>
                    <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                        Create your first dungeon to get started.
                    </p>
                    <Link
                        :href="create().url"
                        class="mt-4 inline-flex items-center rounded-md bg-amber-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-amber-700"
                    >
                        Create Dungeon
                    </Link>
                </div>

                <!-- Dungeon list -->
                <div v-else class="space-y-3">
                    <div
                        v-for="dungeon in dungeons"
                        :key="dungeon.id"
                        class="flex items-center justify-between rounded-lg border border-gray-200 bg-white p-4 shadow-sm dark:border-gray-700 dark:bg-gray-800"
                    >
                        <div>
                            <Link
                                :href="edit(dungeon.id).url"
                                class="text-lg font-medium text-gray-900 transition hover:text-amber-600 dark:text-gray-100 dark:hover:text-amber-400"
                            >
                                {{ dungeon.name }}
                            </Link>
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                {{ dungeon.grid_cols }}×{{ dungeon.grid_rows }}
                                grid · {{ dungeon.tile_count }} tiles · updated
                                {{ dungeon.updated_at }}
                            </p>
                        </div>
                        <div class="flex items-center gap-2">
                            <Link
                                :href="edit(dungeon.id).url"
                                class="rounded px-3 py-1.5 text-sm font-medium text-amber-600 transition hover:bg-amber-50 dark:text-amber-400 dark:hover:bg-amber-900/20"
                            >
                                Edit
                            </Link>
                            <button
                                @click="deleteDungeon(dungeon.id)"
                                class="rounded px-3 py-1.5 text-sm font-medium text-red-600 transition hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-900/20"
                            >
                                Delete
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
