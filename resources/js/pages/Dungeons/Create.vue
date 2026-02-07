<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { index, store } from '@/routes/dungeons';
import type { BreadcrumbItem } from '@/types';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dungeons',
        href: index().url,
    },
    {
        title: 'Create',
        href: '#',
    },
];

const form = useForm({
    name: '',
    grid_cols: 10,
    grid_rows: 8,
});

function submit(): void {
    form.post(store().url);
}
</script>

<template>
    <Head title="New Dungeon" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <template #header>
            <h2
                class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200"
            >
                Create New Dungeon
            </h2>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-lg sm:px-6 lg:px-8">
                <div
                    class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800"
                >
                    <form @submit.prevent="submit" class="space-y-6">
                        <!-- Name -->
                        <div>
                            <label
                                for="name"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300"
                            >
                                Dungeon Name
                            </label>
                            <input
                                id="name"
                                v-model="form.name"
                                type="text"
                                required
                                autofocus
                                placeholder="The Sunken Crypts"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100"
                            />
                            <p
                                v-if="form.errors.name"
                                class="mt-1 text-sm text-red-600"
                            >
                                {{ form.errors.name }}
                            </p>
                        </div>

                        <!-- Grid size -->
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label
                                    for="grid_cols"
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300"
                                >
                                    Width (columns)
                                </label>
                                <input
                                    id="grid_cols"
                                    v-model.number="form.grid_cols"
                                    type="number"
                                    min="4"
                                    max="30"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100"
                                />
                                <p
                                    v-if="form.errors.grid_cols"
                                    class="mt-1 text-sm text-red-600"
                                >
                                    {{ form.errors.grid_cols }}
                                </p>
                            </div>
                            <div>
                                <label
                                    for="grid_rows"
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300"
                                >
                                    Height (rows)
                                </label>
                                <input
                                    id="grid_rows"
                                    v-model.number="form.grid_rows"
                                    type="number"
                                    min="4"
                                    max="30"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100"
                                />
                                <p
                                    v-if="form.errors.grid_rows"
                                    class="mt-1 text-sm text-red-600"
                                >
                                    {{ form.errors.grid_rows }}
                                </p>
                            </div>
                        </div>

                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            Default is 10×8. Each cell is one tile. You can go
                            up to 30×30 for larger dungeons.
                        </p>

                        <!-- Submit -->
                        <div class="flex justify-end gap-3">
                            <a
                                :href="index().url"
                                class="rounded-md px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50 dark:text-gray-300 dark:hover:bg-gray-700"
                            >
                                Cancel
                            </a>
                            <button
                                type="submit"
                                :disabled="form.processing"
                                class="rounded-md bg-amber-600 px-4 py-2 text-sm font-medium text-white shadow-sm transition hover:bg-amber-700 disabled:opacity-50"
                            >
                                Create &amp; Open Editor
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
