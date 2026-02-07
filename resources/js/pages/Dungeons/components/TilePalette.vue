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
