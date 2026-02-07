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
