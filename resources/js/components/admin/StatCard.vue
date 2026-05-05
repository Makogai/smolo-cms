<script setup lang="ts">
import type { LucideIcon } from 'lucide-vue-next';

defineProps<{
    label: string;
    value: string | number;
    hint?: string;
    icon?: LucideIcon;
    tone?: 'default' | 'success' | 'warning' | 'info';
}>();

const tones: Record<string, string> = {
    default: 'bg-muted text-foreground',
    success: 'bg-emerald-500/10 text-emerald-600 dark:text-emerald-400',
    warning: 'bg-amber-500/10 text-amber-600 dark:text-amber-400',
    info: 'bg-sky-500/10 text-sky-600 dark:text-sky-400',
};
</script>

<template>
    <div class="rounded-xl border border-border/60 bg-card p-4 shadow-sm transition hover:shadow-md">
        <div class="flex items-start justify-between gap-3">
            <div class="space-y-1">
                <p class="text-xs uppercase tracking-wider text-muted-foreground">{{ label }}</p>
                <p class="text-2xl font-semibold tracking-tight">{{ value }}</p>
                <p v-if="hint" class="text-xs text-muted-foreground">{{ hint }}</p>
            </div>
            <div
                v-if="icon"
                class="flex size-10 items-center justify-center rounded-lg"
                :class="tones[tone ?? 'default']"
            >
                <component :is="icon" class="size-5" />
            </div>
        </div>
    </div>
</template>
