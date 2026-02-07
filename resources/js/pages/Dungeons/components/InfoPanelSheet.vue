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
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { deriveProfiles, rotateSubgrid } from '@/Utils/gridMath';

type Tile = {
    id: number;
    name: string;
    subgrid: number[][];
    rotation?: number;
};

type GridCell = Tile | null;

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

const edgeProfiles = computed(() => {
    if (!cellData.value?.subgrid) return null;
    const rotated = rotateSubgrid(
        cellData.value.subgrid,
        cellData.value.rotation || 0,
    );
    return deriveProfiles(rotated);
});

function formatProfile(segments: string[]): string {
    return segments.map((s) => (s === 'open' ? '○' : '●')).join(' ');
}
</script>

<template>
    <Sheet :open="open" @update:open="(val) => emit('update:open', val)">
        <SheetContent side="right" class="w-[400px] px-4 py-6">
            <SheetHeader class="mb-4 px-0">
                <SheetTitle>Cell Details</SheetTitle>
                <SheetDescription>
                    Information about the selected grid cell
                </SheetDescription>
            </SheetHeader>

            <div class="space-y-3 text-sm">
                <!-- How It Works -->
                <div>
                    <div
                        class="mb-2 text-xs font-medium uppercase tracking-wide text-muted-foreground"
                    >
                        How It Works
                    </div>
                    <p class="leading-relaxed text-muted-foreground">
                        Each tile edge has a
                        <strong class="text-foreground">3-segment profile</strong>
                        — solid or open per segment. Tiles connect only when
                        adjacent profiles match exactly.
                    </p>
                </div>

                <!-- Edge Indicators Legend -->
                <div>
                    <div
                        class="mb-2 text-xs font-medium uppercase tracking-wide text-muted-foreground"
                    >
                        Edge Indicators
                    </div>
                    <div class="space-y-1.5">
                        <div class="flex items-center gap-2.5">
                            <div class="h-0.5 w-4 flex-shrink-0 rounded-full bg-green-500"></div>
                            <span class="text-muted-foreground"
                                >Connected — profiles match</span
                            >
                        </div>
                        <div class="flex items-center gap-2.5">
                            <div class="h-0.5 w-4 flex-shrink-0 rounded-full bg-red-500"></div>
                            <span class="text-muted-foreground"
                                >Conflict — profiles differ</span
                            >
                        </div>
                        <div class="flex items-center gap-2.5">
                            <div class="h-0.5 w-4 flex-shrink-0 rounded-full bg-gray-500"></div>
                            <span class="text-muted-foreground"
                                >Open — awaiting neighbor</span
                            >
                        </div>
                    </div>
                </div>

                <!-- Half-Tile Demo -->
                <div
                    class="rounded-md border border-amber-200 bg-amber-50/50 p-2.5 dark:border-amber-900 dark:bg-amber-950/20"
                >
                    <div
                        class="mb-1.5 text-xs font-medium uppercase tracking-wide text-amber-700 dark:text-amber-400"
                    >
                        Half-Tile Demo
                    </div>
                    <p class="leading-relaxed text-muted-foreground">
                        Try placing two
                        <strong class="text-foreground">Half Corridors</strong>
                        facing each other — they create one continuous passage
                        through the seam. Same for
                        <strong class="text-foreground">Half Rooms</strong>
                        extending to edges.
                    </p>
                </div>

                <!-- Profiles Explanation -->
                <div
                    class="rounded-md border border-amber-200 bg-amber-50/50 p-2.5 dark:border-amber-900 dark:bg-amber-950/20"
                >
                    <div
                        class="mb-1.5 text-xs font-medium uppercase tracking-wide text-amber-700 dark:text-amber-400"
                    >
                        Profiles
                    </div>
                    <p class="leading-relaxed text-muted-foreground">
                        Each edge is split into 3 segments. A segment is
                        <span class="text-amber-700 dark:text-amber-400">■ open</span>
                        if those sub-cells are all floor, otherwise
                        <span class="text-gray-700 dark:text-gray-400">■ solid</span>.
                        Two edges match iff all 3 segments agree.
                    </p>
                </div>

                <!-- Hovered/Selected Cell Info -->
                <div
                    v-if="!isEmpty && cellData && selectedCell"
                    class="mt-3 rounded-md border border-primary/40 bg-primary/5 p-2.5"
                >
                    <div
                        class="mb-1.5 text-xs font-medium uppercase tracking-wide text-primary"
                    >
                        Cell ({{ selectedCell.col }}, {{ selectedCell.row }})
                    </div>
                    <div class="mb-2 font-medium">
                        {{ cellData.name }}
                    </div>
                    <div class="font-mono space-y-1">
                        <div
                            v-for="dir in ['N', 'E', 'S', 'W']"
                            :key="dir"
                            class="flex items-center gap-2"
                        >
                            <span class="w-4 text-muted-foreground">{{ dir }}:</span>
                            <div class="flex gap-1">
                                <span
                                    v-for="(seg, i) in edgeProfiles?.[dir]"
                                    :key="i"
                                    class="inline-block h-2.5 w-2.5 rounded-sm border"
                                    :class="
                                        seg === 'open'
                                            ? 'border-amber-300 bg-amber-100 dark:border-amber-700 dark:bg-amber-900'
                                            : 'border-gray-800 bg-gray-700 dark:border-gray-400 dark:bg-gray-300'
                                    "
                                ></span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Empty State Prompt -->
                <div
                    v-if="!selectedCell"
                    class="text-center italic text-muted-foreground"
                >
                    Hover over a grid cell to see details
                </div>
            </div>
        </SheetContent>
    </Sheet>
</template>
