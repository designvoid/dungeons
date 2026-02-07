<script setup lang="ts">
import { ref, watch } from 'vue';
import { Head } from '@inertiajs/vue3';
import { router } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import EditorToolbar from './components/EditorToolbar.vue';
import TilePalette from './components/TilePalette.vue';
import DungeonGrid from './components/DungeonGrid.vue';
import InfoPanelSheet from './components/InfoPanelSheet.vue';
import { useDungeonState } from '@/composables/useDungeonState';
import { usePlacementValidator } from '@/composables/usePlacementValidator';
import { index, place, remove } from '@/routes/dungeons';
import type { BreadcrumbItem } from '@/types';

type Tile = {
    id: number;
    name: string;
    exits: number[];
    rotation?: number;
};

type Dungeon = {
    id: number;
    name: string;
    grid_cols: number;
    grid_rows: number;
};

const props = defineProps<{
    tiles: Tile[];
    dungeon: Dungeon;
}>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dungeons',
        href: index().url,
    },
    {
        title: props.dungeon.name,
        href: '#',
    },
];

const {
    grid,
    gridCols,
    gridRows,
    selectedId,
    rotation,
    hover,
    placedCount,
    selectedTile,
    selectTile,
    setRotation,
} = useDungeonState(props.tiles, props.dungeon);

const { checkPlacement, hoverResult } = usePlacementValidator(
    grid,
    hover,
    selectedTile,
    gridCols,
    gridRows,
    placedCount,
);

const saving = ref(false);
const lastError = ref<string | null>(null);
const infoPanelOpen = ref(false);
const selectedCell = ref<{ col: number; row: number } | null>(null);

// Load info panel state from sessionStorage
if (typeof window !== 'undefined') {
    const saved = sessionStorage.getItem('dungeonInfoPanelOpen');
    if (saved !== null) {
        infoPanelOpen.value = saved === 'true';
    }
}

// Save info panel state to sessionStorage
watch(infoPanelOpen, (val) => {
    if (typeof window !== 'undefined') {
        sessionStorage.setItem('dungeonInfoPanelOpen', String(val));
    }
});

// Clear errors after a few seconds
watch(lastError, (val) => {
    if (val) setTimeout(() => (lastError.value = null), 3000);
});

function handlePlace(col: number, row: number): void {
    // If clicking on a placed tile, store the reference for info panel
    const existingTile = grid.value[row][col];
    if (existingTile) {
        selectedCell.value = { col, row };
        return;
    }

    // Otherwise, place a new tile if one is selected
    if (!selectedTile.value) return;
    const result = checkPlacement(col, row, selectedTile.value);
    if (!result.valid) return;

    const tile = { ...selectedTile.value };
    grid.value[row][col] = tile;
    placedCount.value++;
    saving.value = true;

    router.post(
        place(props.dungeon.id).url,
        {
            col,
            row,
            tile_id: tile.id,
            rotation: rotation.value,
        },
        {
            preserveState: true,
            preserveScroll: true,
            onSuccess: () => {
                saving.value = false;
                lastError.value = null;
            },
            onError: (errors) => {
                grid.value[row][col] = null;
                placedCount.value--;
                saving.value = false;
                lastError.value =
                    (errors as any).placement || 'Placement failed';
            },
        },
    );
}

function handleRemove(col: number, row: number): void {
    const prev = grid.value[row][col];
    if (!prev) return;

    grid.value[row][col] = null;
    placedCount.value--;
    saving.value = true;

    router.delete(remove([props.dungeon.id, col, row]).url, {
        preserveState: true,
        preserveScroll: true,
        onSuccess: () => {
            saving.value = false;
        },
        onError: () => {
            grid.value[row][col] = prev;
            placedCount.value++;
            saving.value = false;
            lastError.value = 'Remove failed';
        },
    });
}

function handleHover(col: number, row: number): void {
    hover.value = { col, row };
}

function handleLeave(): void {
    hover.value = null;
}

function toggleInfoPanel(): void {
    infoPanelOpen.value = !infoPanelOpen.value;
}
</script>

<template>
    <Head :title="dungeon.name + ' — Editor'" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-col">
            <EditorToolbar
                :dungeon-name="dungeon.name"
                :grid-cols="gridCols"
                :grid-rows="gridRows"
                :tile-count="placedCount"
                :saving="saving"
                :error-message="lastError"
                :info-panel-open="infoPanelOpen"
                @toggle-info-panel="toggleInfoPanel"
            />

            <div class="flex flex-1 overflow-hidden">
                <TilePalette
                    :tiles="tiles"
                    :selected-id="selectedId"
                    :rotation="rotation"
                    :selected-tile="selectedTile"
                    @select="selectTile"
                    @set-rotation="setRotation"
                />

                <div class="flex-1 overflow-auto p-4">
                    <DungeonGrid
                        :grid="grid"
                        :grid-cols="gridCols"
                        :grid-rows="gridRows"
                        :hover="hover"
                        :selected-tile="selectedTile"
                        :hover-result="hoverResult"
                        @hover-cell="handleHover"
                        @leave-cell="handleLeave"
                        @place-cell="handlePlace"
                        @remove-cell="handleRemove"
                    />
                </div>
            </div>
        </div>

        <InfoPanelSheet
            v-model:open="infoPanelOpen"
            :selected-cell="selectedCell"
            :grid="grid"
        />
    </AppLayout>
</template>
