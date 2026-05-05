<script setup lang="ts">
import type { LucideIcon } from 'lucide-vue-next';

defineProps<{
    icon?: LucideIcon;
    title: string;
    description?: string;
}>();
</script>

<template>
    <div class="flex flex-col items-center justify-center gap-2 rounded-lg border border-dashed border-border/60 bg-muted/30 px-6 py-10 text-center">
        <div v-if="icon" class="flex size-10 items-center justify-center rounded-full bg-muted text-muted-foreground">
            <component :is="icon" class="size-5" />
        </div>
        <p class="text-sm font-medium">{{ title }}</p>
        <p v-if="description" class="max-w-sm text-xs text-muted-foreground">{{ description }}</p>
        <div class="mt-2"><slot /></div>
    </div>
</template>
