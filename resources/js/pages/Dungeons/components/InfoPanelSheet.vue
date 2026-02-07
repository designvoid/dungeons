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
        <SheetContent side="right" class="w-[400px]">
            <SheetHeader>
                <SheetTitle>Cell Details</SheetTitle>
                <SheetDescription>
                    Information about the selected grid cell
                </SheetDescription>
            </SheetHeader>

            <div class="mt-6 space-y-6">
                <!-- Coordinates -->
                <div v-if="selectedCell">
                    <div class="text-sm font-medium text-muted-foreground">
                        Coordinates
                    </div>
                    <Badge variant="secondary" class="mt-1">
                        Col {{ selectedCell.col }}, Row {{ selectedCell.row }}
                    </Badge>
                </div>

                <!-- Placed Tile Info -->
                <div v-if="!isEmpty && cellData">
                    <div class="text-sm font-medium text-muted-foreground">
                        Placed Tile
                    </div>
                    <div class="mt-2 space-y-2">
                        <div class="text-sm">
                            <span class="font-medium">Name:</span>
                            {{ cellData.name }}
                        </div>
                        <div class="text-sm">
                            <span class="font-medium">Rotation:</span>
                            {{ (cellData.rotation || 0) * 90 }}°
                        </div>
                    </div>
                </div>

                <!-- Edge Indicators -->
                <Card v-if="!isEmpty && edgeProfiles" class="border-primary/20">
                    <CardHeader class="pb-3">
                        <CardTitle class="text-sm">Edge Profiles</CardTitle>
                    </CardHeader>
                    <CardContent class="space-y-2">
                        <div class="font-mono text-sm">
                            <div class="flex items-center justify-between">
                                <span class="font-medium">North:</span>
                                <span>{{ formatProfile(edgeProfiles.N) }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="font-medium">East:</span>
                                <span>{{ formatProfile(edgeProfiles.E) }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="font-medium">South:</span>
                                <span>{{ formatProfile(edgeProfiles.S) }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="font-medium">West:</span>
                                <span>{{ formatProfile(edgeProfiles.W) }}</span>
                            </div>
                        </div>
                        <div
                            class="mt-3 text-xs text-muted-foreground border-t pt-2"
                        >
                            ○ = open exit · ● = solid wall
                        </div>
                    </CardContent>
                </Card>

                <!-- Empty State -->
                <div
                    v-if="isEmpty"
                    class="rounded-lg border border-dashed p-4 text-center text-sm text-muted-foreground"
                >
                    This cell is empty. Select a tile from the palette, then
                    click here to place it.
                </div>

                <!-- How It Works -->
                <Card v-if="!selectedCell || isEmpty" class="bg-muted/50">
                    <CardHeader class="pb-3">
                        <CardTitle class="text-sm">How It Works</CardTitle>
                    </CardHeader>
                    <CardContent class="space-y-3 text-sm text-muted-foreground">
                        <div>
                            <span class="font-medium text-foreground"
                                >1. Select a tile</span
                            >
                            from the palette on the left
                        </div>
                        <div>
                            <span class="font-medium text-foreground"
                                >2. Choose rotation</span
                            >
                            if needed (0°, 90°, 180°, 270°)
                        </div>
                        <div>
                            <span class="font-medium text-foreground"
                                >3. Click a grid cell</span
                            >
                            to place the tile
                        </div>
                        <div>
                            <span class="font-medium text-foreground"
                                >4. Right-click</span
                            >
                            to remove a placed tile
                        </div>
                        <div class="mt-3 border-t pt-3 text-xs">
                            Tiles must connect properly — edges must match
                            adjacent tiles (open to open, solid to solid).
                        </div>
                    </CardContent>
                </Card>

                <!-- No Selection -->
                <div v-if="!selectedCell" class="text-sm text-muted-foreground">
                    Hover over a grid cell to see its details.
                </div>
            </div>
        </SheetContent>
    </Sheet>
</template>
