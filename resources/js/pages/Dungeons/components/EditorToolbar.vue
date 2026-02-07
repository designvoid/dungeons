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
