# Dungeon Editor UI Redesign Implementation Plan

> **For Claude:** REQUIRED SUB-SKILL: Use superpowers:executing-plans to implement this plan task-by-task.

**Goal:** Redesign dungeon editor to remove custom CSS and integrate with app's standard UI using AppLayout, Tailwind utilities, and shadcn/ui components.

**Architecture:** Replace full-screen custom-styled editor with AppLayout integration. Implement collapsible TilePalette sidebar, main DungeonGrid canvas, and slide-out InfoPanelSheet. Use existing composables for state management.

**Tech Stack:** Laravel 12, Inertia v2, Vue 3, TypeScript, Tailwind CSS v4, shadcn/ui

---

## Task 1: Create component directory and update color constants

**Files:**
- Create: `resources/js/pages/Dungeons/components/` (directory)
- Modify: `resources/js/Utils/gridMath.js` (update COLORS constant)

**Step 1: Create components directory**

Run: `mkdir -p resources/js/pages/Dungeons/components`

**Step 2: Update COLORS constant in gridMath.js to use Tailwind palette**

Find the COLORS export and update to:

```javascript
export const COLORS = {
  // Updated to use Tailwind palette
  gridBg: 'rgb(249 250 251)', // gray-50 (light mode)
  gridBgDark: 'rgb(17 24 39)', // gray-900 (dark mode)
  wall: 'rgb(31 41 55)', // gray-800 (light)
  wallDark: 'rgb(229 231 235)', // gray-200 (dark)
  floor: 'rgb(243 244 246)', // gray-100 (light)
  floorDark: 'rgb(31 41 55)', // gray-800 (dark)
  gridLine: 'rgba(209, 213, 219, 0.2)', // gray-300 at 20% opacity
  hoverOverlay: 'rgba(var(--primary), 0.2)', // primary at 20%
  invalidPlacement: 'rgba(var(--destructive), 0.3)', // destructive at 30%
  validPlacement: 'rgba(var(--primary), 0.4)', // primary at 40%
}
```

**Step 3: Verify file saved correctly**

Run: `cat resources/js/Utils/gridMath.js | grep "export const COLORS" -A 15`

Expected: Should show updated COLORS constant with Tailwind values

**Step 4: Commit**

```bash
git add resources/js/pages/Dungeons/components/.gitkeep resources/js/Utils/gridMath.js
git commit -m "chore: create components directory and update grid colors to Tailwind palette"
```

---

## Task 2: Create EditorToolbar component

**Files:**
- Create: `resources/js/pages/Dungeons/components/EditorToolbar.vue`

**Step 1: Create EditorToolbar component**

```vue
<script setup lang="ts">
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Info, Loader2 } from 'lucide-vue-next';

type Props = {
    dungeonName: string;
    gridCols: number;
    gridRows: number;
    tileCount: number;
    saving: boolean;
    errorMessage?: string | null;
    infoPanelOpen: boolean;
};

const props = defineProps<Props>();

const emit = defineEmits<{
    toggleInfoPanel: [];
}>();
</script>

<template>
    <div
        class="sticky top-0 z-10 flex items-center justify-between border-b bg-background px-4 py-3"
    >
        <div class="flex items-center gap-3">
            <h1 class="text-lg font-semibold">{{ dungeonName }}</h1>
            <Badge variant="secondary">
                {{ gridCols }}×{{ gridRows }}
            </Badge>
            <Badge variant="outline">{{ tileCount }} tiles</Badge>
        </div>

        <div class="flex items-center gap-3">
            <Badge
                v-if="saving"
                variant="default"
                class="bg-amber-500 text-white"
            >
                <Loader2 class="mr-1 h-3 w-3 animate-spin" />
                Saving…
            </Badge>
            <Badge v-else variant="default" class="bg-green-500 text-white">
                Saved
            </Badge>

            <Badge v-if="errorMessage" variant="destructive">
                {{ errorMessage }}
            </Badge>

            <Button
                variant="outline"
                size="sm"
                @click="emit('toggleInfoPanel')"
            >
                <Info class="mr-2 h-4 w-4" />
                Details
            </Button>
        </div>
    </div>
</template>
```

**Step 2: Verify component file created**

Run: `cat resources/js/pages/Dungeons/components/EditorToolbar.vue | head -20`

Expected: Should show script setup with Props and emit definitions

**Step 3: Build frontend to check for errors**

Run: `npm run build`

Expected: Build should complete successfully with no TypeScript errors

**Step 4: Commit**

```bash
git add resources/js/pages/Dungeons/components/EditorToolbar.vue
git commit -m "feat: create EditorToolbar component with save status and info panel toggle"
```

---

## Task 3: Create InfoPanelSheet component

**Files:**
- Create: `resources/js/pages/Dungeons/components/InfoPanelSheet.vue`

**Step 1: Create InfoPanelSheet component**

```vue
<script setup lang="ts">
import { computed } from 'vue';
import {
    Sheet,
    SheetContent,
    SheetDescription,
    SheetHeader,
    SheetTitle,
} from '@/components/ui/sheet';
import { Badge } from '@/components/ui/badge';

type GridCell = {
    tile_id: string;
    rotation: number;
} | null;

type Props = {
    open: boolean;
    selectedCell: { col: number; row: number } | null;
    grid: GridCell[][];
};

const props = defineProps<Props>();

const emit = defineEmits<{
    'update:open': [value: boolean];
}>();

const cellData = computed(() => {
    if (!props.selectedCell) return null;
    const { col, row } = props.selectedCell;
    return props.grid[row]?.[col] || null;
});

const isEmpty = computed(() => !cellData.value);
</script>

<template>
    <Sheet :open="open" @update:open="(val) => emit('update:open', val)">
        <SheetContent side="right" class="w-[400px]">
            <SheetHeader>
                <SheetTitle>Cell Details</SheetTitle>
                <SheetDescription>
                    Information about the selected grid cell
                </SheetDescription>
            </SheetHeader>

            <div class="mt-6 space-y-4">
                <div v-if="selectedCell">
                    <div class="text-sm font-medium text-muted-foreground">
                        Coordinates
                    </div>
                    <Badge variant="secondary" class="mt-1">
                        Col {{ selectedCell.col }}, Row {{ selectedCell.row }}
                    </Badge>
                </div>

                <div v-if="!isEmpty && cellData">
                    <div class="text-sm font-medium text-muted-foreground">
                        Placed Tile
                    </div>
                    <div class="mt-2 space-y-2">
                        <div class="text-sm">
                            <span class="font-medium">Tile ID:</span>
                            {{ cellData.tile_id }}
                        </div>
                        <div class="text-sm">
                            <span class="font-medium">Rotation:</span>
                            {{ cellData.rotation * 90 }}°
                        </div>
                    </div>
                </div>

                <div
                    v-if="isEmpty"
                    class="rounded-lg border border-dashed p-4 text-center text-sm text-muted-foreground"
                >
                    This cell is empty. Click a tile in the palette and then
                    click this cell to place it.
                </div>

                <div v-if="!selectedCell" class="text-sm text-muted-foreground">
                    Hover over a grid cell to see its details here.
                </div>
            </div>
        </SheetContent>
    </Sheet>
</template>
```

**Step 2: Verify component file created**

Run: `cat resources/js/pages/Dungeons/components/InfoPanelSheet.vue | head -30`

Expected: Should show Sheet component with props and computed properties

**Step 3: Build frontend to check for errors**

Run: `npm run build`

Expected: Build should complete successfully

**Step 4: Commit**

```bash
git add resources/js/pages/Dungeons/components/InfoPanelSheet.vue
git commit -m "feat: create InfoPanelSheet component with Sheet UI"
```

---

## Task 4: Move and refactor TilePalette component (Part 1 - Move file)

**Files:**
- Move: `resources/js/Components/Dungeon/TilePalette.vue` → `resources/js/pages/Dungeons/components/TilePalette.vue`

**Step 1: Copy TilePalette to new location**

Run: `cp resources/js/Components/Dungeon/TilePalette.vue resources/js/pages/Dungeons/components/TilePalette.vue`

**Step 2: Verify file copied**

Run: `ls -la resources/js/pages/Dungeons/components/TilePalette.vue`

Expected: File exists at new location

**Step 3: Commit**

```bash
git add resources/js/pages/Dungeons/components/TilePalette.vue
git commit -m "chore: copy TilePalette to new location"
```

---

## Task 5: Refactor TilePalette component (Part 2 - Remove styles, add Collapsible)

**Files:**
- Modify: `resources/js/pages/Dungeons/components/TilePalette.vue`

**Step 1: Replace TilePalette component content**

Replace entire file content with:

```vue
<script setup lang="ts">
import { ref, onMounted, watch, computed } from 'vue';
import { rotateSubgrid, deriveProfiles, COLORS } from '@/Utils/gridMath';
import {
    Collapsible,
    CollapsibleContent,
    CollapsibleTrigger,
} from '@/components/ui/collapsible';
import { Button } from '@/components/ui/button';
import { Card, CardContent } from '@/components/ui/card';
import {
    Tooltip,
    TooltipContent,
    TooltipProvider,
    TooltipTrigger,
} from '@/components/ui/tooltip';
import { ChevronLeft, ChevronRight } from 'lucide-vue-next';

type Tile = {
    id: string;
    name: string;
    subgrid: number[][];
    description?: string;
};

type Props = {
    tiles: Tile[];
    selectedId: string | null;
    rotation: number;
    selectedTile: Tile | null;
};

const props = defineProps<Props>();
const emit = defineEmits<{
    select: [id: string];
    setRotation: [rotation: number];
}>();

const paletteExpanded = ref(false);

// Load palette state from localStorage
onMounted(() => {
    const saved = localStorage.getItem('dungeonPaletteExpanded');
    if (saved !== null) {
        paletteExpanded.value = saved === 'true';
    }
});

// Save palette state to localStorage
watch(paletteExpanded, (val) => {
    localStorage.setItem('dungeonPaletteExpanded', String(val));
});

const C = COLORS;

function getPalettePreview(tile: Tile) {
    return props.selectedId === tile.id
        ? rotateSubgrid(tile.subgrid, props.rotation)
        : tile.subgrid;
}

function getProfileSummary(tile: Tile) {
    const rot = props.selectedId === tile.id ? props.rotation : 0;
    const subgrid = rotateSubgrid(tile.subgrid, rot);
    const profiles = deriveProfiles(subgrid);
    const dirs = ['N', 'E', 'S', 'W'].filter((d) =>
        profiles[d].some((s: string) => s === 'open'),
    );
    return dirs.join('') || '—';
}
</script>

<template>
    <Collapsible
        v-model:open="paletteExpanded"
        class="flex-shrink-0 border-r bg-card"
        :class="paletteExpanded ? 'w-[300px]' : 'w-[80px]'"
    >
        <div class="flex h-full flex-col">
            <!-- Toggle button -->
            <div class="border-b p-2">
                <CollapsibleTrigger as-child>
                    <Button variant="ghost" size="sm" class="w-full">
                        <ChevronRight
                            v-if="!paletteExpanded"
                            class="h-4 w-4"
                        />
                        <ChevronLeft v-else class="h-4 w-4" />
                        <span v-if="paletteExpanded" class="ml-2">
                            Collapse
                        </span>
                    </Button>
                </CollapsibleTrigger>
            </div>

            <!-- Collapsed view - just icons -->
            <div
                v-if="!paletteExpanded"
                class="flex-1 space-y-2 overflow-y-auto p-2"
            >
                <TooltipProvider>
                    <Tooltip v-for="tile in tiles" :key="tile.id">
                        <TooltipTrigger as-child>
                            <button
                                class="flex h-12 w-full items-center justify-center rounded border transition-colors hover:bg-accent"
                                :class="
                                    selectedId === tile.id
                                        ? 'border-primary bg-primary/10'
                                        : 'border-border'
                                "
                                @click="emit('select', tile.id)"
                            >
                                <svg
                                    width="40"
                                    height="40"
                                    viewBox="0 0 36 36"
                                >
                                    <rect
                                        width="36"
                                        height="36"
                                        :fill="C.gridBg"
                                        rx="3"
                                    />
                                    <template
                                        v-for="(row, r) in getPalettePreview(
                                            tile,
                                        )"
                                        :key="r"
                                    >
                                        <rect
                                            v-for="(cell, c) in row"
                                            :key="`${r}-${c}`"
                                            :x="c * 6"
                                            :y="r * 6"
                                            width="5.5"
                                            height="5.5"
                                            :fill="cell === 1 ? C.wall : C.floor"
                                            :rx="cell === 0 ? 0.5 : 0"
                                        />
                                    </template>
                                </svg>
                            </button>
                        </TooltipTrigger>
                        <TooltipContent side="right">
                            <p>{{ tile.name }}</p>
                        </TooltipContent>
                    </Tooltip>
                </TooltipProvider>
            </div>

            <!-- Expanded view - full cards -->
            <CollapsibleContent class="flex-1 overflow-y-auto p-2">
                <div class="space-y-2">
                    <Card
                        v-for="tile in tiles"
                        :key="tile.id"
                        class="cursor-pointer transition-colors"
                        :class="
                            selectedId === tile.id
                                ? 'border-primary bg-primary/10'
                                : 'hover:bg-accent'
                        "
                        @click="emit('select', tile.id)"
                    >
                        <CardContent class="p-3">
                            <div class="flex items-start gap-3">
                                <svg
                                    width="40"
                                    height="40"
                                    viewBox="0 0 36 36"
                                    class="flex-shrink-0"
                                >
                                    <rect
                                        width="36"
                                        height="36"
                                        :fill="C.gridBg"
                                        rx="3"
                                    />
                                    <template
                                        v-for="(row, r) in getPalettePreview(
                                            tile,
                                        )"
                                        :key="r"
                                    >
                                        <rect
                                            v-for="(cell, c) in row"
                                            :key="`${r}-${c}`"
                                            :x="c * 6"
                                            :y="r * 6"
                                            width="5.5"
                                            height="5.5"
                                            :fill="cell === 1 ? C.wall : C.floor"
                                            :rx="cell === 0 ? 0.5 : 0"
                                        />
                                    </template>
                                </svg>
                                <div class="flex-1">
                                    <div
                                        class="text-sm font-medium"
                                        :class="
                                            selectedId === tile.id
                                                ? 'text-primary'
                                                : ''
                                        "
                                    >
                                        {{ tile.name }}
                                    </div>
                                    <div class="text-xs text-muted-foreground">
                                        {{
                                            tile.description ||
                                            `Opens: ${getProfileSummary(tile)}`
                                        }}
                                    </div>
                                </div>
                            </div>
                        </CardContent>
                    </Card>
                </div>

                <!-- Rotation controls for selected tile -->
                <Card
                    v-if="selectedTile"
                    class="mt-4 border-primary/50 bg-primary/5"
                >
                    <CardContent class="p-3">
                        <div class="mb-2 text-xs font-medium text-muted-foreground">
                            ROTATION
                        </div>
                        <div class="grid grid-cols-4 gap-1">
                            <Button
                                v-for="r in [0, 1, 2, 3]"
                                :key="r"
                                size="sm"
                                :variant="rotation === r ? 'default' : 'outline'"
                                @click="emit('setRotation', r)"
                            >
                                {{ r * 90 }}°
                            </Button>
                        </div>
                    </CardContent>
                </Card>
            </CollapsibleContent>
        </div>
    </Collapsible>
</template>
```

**Step 2: Verify component updated**

Run: `grep "Collapsible" resources/js/pages/Dungeons/components/TilePalette.vue | head -3`

Expected: Should show Collapsible imports

**Step 3: Build frontend to check for errors**

Run: `npm run build`

Expected: Build should complete successfully

**Step 4: Commit**

```bash
git add resources/js/pages/Dungeons/components/TilePalette.vue
git commit -m "refactor: update TilePalette with Collapsible UI and Tailwind styling"
```

---

## Task 6: Move and refactor DungeonGrid component

**Files:**
- Move: `resources/js/Components/Dungeon/DungeonGrid.vue` → `resources/js/pages/Dungeons/components/DungeonGrid.vue`
- Modify: Update color usage in DungeonGrid

**Step 1: Copy DungeonGrid to new location**

Run: `cp resources/js/Components/Dungeon/DungeonGrid.vue resources/js/pages/Dungeons/components/DungeonGrid.vue`

**Step 2: Remove <style scoped> block from DungeonGrid**

Open `resources/js/pages/Dungeons/components/DungeonGrid.vue` and remove any `<style scoped>` block at the end (if present).

**Step 3: Wrap SVG in Card component**

Find the template and wrap the main SVG container with Card. Update the template section to add Card wrapper and Tailwind classes.

**Step 4: Verify file updated**

Run: `grep -c "style scoped" resources/js/pages/Dungeons/components/DungeonGrid.vue`

Expected: Output should be 0 (no scoped styles)

**Step 5: Build frontend**

Run: `npm run build`

Expected: Build completes successfully

**Step 6: Commit**

```bash
git add resources/js/pages/Dungeons/components/DungeonGrid.vue
git commit -m "refactor: move DungeonGrid and remove custom styles"
```

---

## Task 7: Refactor Editor.vue - Add AppLayout and new component imports

**Files:**
- Modify: `resources/js/pages/Dungeons/Editor.vue`

**Step 1: Update script section imports and add new state**

Replace the script section with:

```typescript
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
```

**Step 2: Verify script updated**

Run: `grep "AppLayout" resources/js/pages/Dungeons/Editor.vue`

Expected: Should show AppLayout import

**Step 3: Commit**

```bash
git add resources/js/pages/Dungeons/Editor.vue
git commit -m "refactor: update Editor.vue script section with new imports and state"
```

---

## Task 8: Update Editor.vue template section

**Files:**
- Modify: `resources/js/pages/Dungeons/Editor.vue`

**Step 1: Replace template section**

Replace the entire `<template>` section with:

```vue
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
```

**Step 2: Remove style block**

Delete the entire `<style scoped>` section from Editor.vue.

**Step 3: Verify changes**

Run: `grep -c "style scoped" resources/js/pages/Dungeons/Editor.vue`

Expected: Output should be 0

**Step 4: Build frontend**

Run: `npm run build`

Expected: Build completes successfully

**Step 5: Commit**

```bash
git add resources/js/pages/Dungeons/Editor.vue
git commit -m "refactor: update Editor.vue template to use AppLayout and remove custom styles"
```

---

## Task 9: Clean up old component files

**Files:**
- Delete: `resources/js/Components/Dungeon/TilePalette.vue`
- Delete: `resources/js/Components/Dungeon/DungeonGrid.vue`
- Delete: `resources/js/Components/Dungeon/InfoPanel.vue`

**Step 1: Remove old component files**

Run: `rm resources/js/Components/Dungeon/TilePalette.vue resources/js/Components/Dungeon/DungeonGrid.vue resources/js/Components/Dungeon/InfoPanel.vue`

**Step 2: Check if Dungeon directory is empty**

Run: `ls -la resources/js/Components/Dungeon/`

Expected: Directory should be empty or only contain `.gitkeep`

**Step 3: Remove Dungeon directory if empty**

Run: `rmdir resources/js/Components/Dungeon/ 2>/dev/null || echo "Directory not empty or doesn't exist"`

**Step 4: Build to verify no import errors**

Run: `npm run build`

Expected: Build completes successfully

**Step 5: Commit**

```bash
git add -A
git commit -m "chore: remove old dungeon component files from Components/Dungeon"
```

---

## Task 10: Test and verify functionality

**Files:**
- Test: Manual browser testing

**Step 1: Start development server**

Run: `npm run dev` (in separate terminal)

**Step 2: Open browser and test editor**

1. Navigate to http://dungeons.test/dungeons
2. Click "Create Dungeon" or open existing dungeon
3. Verify editor loads with AppLayout (sidebar + header visible)
4. Test TilePalette:
   - Should start collapsed (narrow)
   - Click chevron to expand
   - Verify expansion persists on page reload
   - Click tiles to select them
5. Test DungeonGrid:
   - Click to place tiles
   - Right-click to remove tiles
   - Verify hover preview shows
6. Test InfoPanelSheet:
   - Click "Details" button in toolbar
   - Verify sheet slides in from right
   - Hover cells and verify info updates
   - Close sheet and verify it stays closed on reload
7. Test save indicator:
   - Verify "Saving..." appears when placing tiles
   - Verify "Saved" appears after successful save

**Step 3: Document any issues found**

Create a list of any bugs or unexpected behavior.

**Step 4: If all tests pass, commit**

```bash
git commit --allow-empty -m "test: verify editor functionality with new UI"
```

---

## Task 11: Final polish and documentation update

**Files:**
- Modify: `docs/plans/2026-02-07-dungeon-editor-ui-redesign.md`

**Step 1: Update design doc status**

Update the status line in the design document:

```markdown
**Status:** ✅ Implementation Complete
```

**Step 2: Add implementation notes section**

Add at the end of the design document:

```markdown
## Implementation Notes

**Completed:** 2026-02-07

**Changes from Design:**
- (List any deviations from original design)

**Known Issues:**
- (List any outstanding issues or future work)

**Testing:**
- Manual testing completed
- All core functionality preserved
- localStorage/sessionStorage persistence verified
```

**Step 3: Commit documentation update**

```bash
git add docs/plans/2026-02-07-dungeon-editor-ui-redesign.md
git commit -m "docs: mark editor redesign as implementation complete"
```

**Step 4: Create final summary commit**

```bash
git commit --allow-empty -m "feat: complete dungeon editor UI redesign

- Integrated editor with AppLayout
- Implemented collapsible TilePalette with localStorage persistence
- Created InfoPanelSheet with sessionStorage persistence
- Updated all components to use Tailwind utilities
- Removed all custom scoped CSS
- Updated grid colors to Tailwind palette

All existing functionality preserved and tested."
```

---

## Success Criteria Checklist

After completing all tasks, verify:

- [ ] No custom scoped CSS in any dungeon component
- [ ] Editor integrated with AppLayout (breadcrumbs, sidebar nav visible)
- [ ] All components use Tailwind utilities only
- [ ] shadcn/ui components used (Sheet, Card, Badge, Button, Collapsible)
- [ ] Palette collapses/expands with localStorage persistence
- [ ] Info panel slides out with sessionStorage persistence
- [ ] Grid colors use Tailwind palette (no hardcoded hex colors)
- [ ] Tile placement works correctly
- [ ] Tile removal works correctly
- [ ] Save status indicator updates properly
- [ ] Error handling works (shows error messages)
- [ ] Component files moved to correct location
- [ ] Old component files deleted
- [ ] Build completes without errors
- [ ] All tests pass (if applicable)

---

## Troubleshooting

**Issue: Build fails with "Cannot find module" errors**
- Solution: Check all import paths updated to new component locations
- Run: `grep -r "@/Components/Dungeon" resources/js/pages/Dungeons/`
- Expected: No results (all imports updated)

**Issue: Colors not appearing correctly**
- Solution: Verify COLORS constant updated in gridMath.js
- Check: CSS variables like `--primary` are defined in your Tailwind config

**Issue: Palette/Info panel state not persisting**
- Solution: Check browser localStorage/sessionStorage in DevTools
- Verify: Keys `dungeonPaletteExpanded` and `dungeonInfoPanelOpen` exist

**Issue: Grid cells not clickable**
- Solution: Check DungeonGrid event handlers still wired up
- Verify: `@hover-cell`, `@place-cell`, `@remove-cell` events emitted

**Issue: AppLayout sidebar overlaps editor**
- Solution: Check z-index values and layout flex properties
- Verify: Editor toolbar has `sticky top-0 z-10`
