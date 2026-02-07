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
    selectedCell.value = { col, row };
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

    <div class="editor-shell">
        <!-- Top bar -->
        <div class="editor-header">
            <div class="header-left">
                <Link :href="index().url" class="back-link">
                    ← Dungeons
                </Link>
                <h1 class="dungeon-name">{{ dungeon.name }}</h1>
                <span class="dungeon-meta">
                    {{ gridCols }}×{{ gridRows }} · {{ placedCount }} tiles
                </span>
            </div>
            <div class="header-right">
                <span v-if="saving" class="save-indicator saving">
                    Saving…
                </span>
                <span v-else class="save-indicator saved">Saved</span>
                <span v-if="lastError" class="error-msg">
                    {{ lastError }}
                </span>
                <span class="hints">
                    <kbd>R</kbd> rotate · <kbd>Click</kbd> place ·
                    <kbd>Right-click</kbd> remove · <kbd>Esc</kbd> deselect
                </span>
            </div>
        </div>

        <!-- Editor panels -->
        <div class="editor-main">
            <TilePalette
                :tiles="tiles"
                :selected-id="selectedId"
                :rotation="rotation"
                :selected-tile="selectedTile"
                @select="selectTile"
                @set-rotation="setRotation"
            />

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

            <InfoPanel :hover="hover" :grid="grid" />
        </div>
    </div>
</template>

<style scoped>
.editor-shell {
  display: flex;
  flex-direction: column;
  height: 100vh;
  background: #0d0d12;
  color: #b0b0cc;
  font-family: 'Palatino Linotype', 'Book Antiqua', Palatino, Georgia, serif;
  user-select: none;
}

.editor-header {
  padding: 10px 20px;
  border-bottom: 1px solid #1e1e30;
  display: flex;
  align-items: center;
  justify-content: space-between;
  background: #101018;
  flex-shrink: 0;
}

.header-left {
  display: flex;
  align-items: baseline;
  gap: 12px;
}

.back-link {
  font-size: 12px;
  color: #666680;
  text-decoration: none;
  transition: color 0.15s;
}
.back-link:hover { color: #c9a96e; }

.dungeon-name {
  font-size: 16px;
  font-weight: 600;
  color: #c9a96e;
  letter-spacing: 0.03em;
  margin: 0;
}

.dungeon-meta {
  font-size: 11px;
  color: #666680;
}

.header-right {
  display: flex;
  align-items: center;
  gap: 12px;
}

.save-indicator {
  font-size: 11px;
  padding: 2px 8px;
  border-radius: 3px;
}
.save-indicator.saving {
  color: #c9a96e;
  background: rgba(201,169,110,0.1);
}
.save-indicator.saved {
  color: #2ecc71;
  background: rgba(46,204,113,0.1);
}

.error-msg {
  font-size: 11px;
  color: #e74c3c;
  background: rgba(231,76,60,0.1);
  padding: 2px 8px;
  border-radius: 3px;
}

.hints {
  font-size: 11px;
  color: #666680;
}

kbd {
  display: inline-block;
  padding: 1px 5px;
  font-size: 10px;
  font-family: 'SF Mono', 'Fira Code', monospace;
  background: rgba(255,255,255,0.06);
  border: 1px solid rgba(255,255,255,0.1);
  border-radius: 3px;
  color: #999;
}

.editor-main {
  display: flex;
  flex: 1;
  overflow: hidden;
}
</style>
