<script setup lang="ts">
import { Search, X } from 'lucide-vue-next';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';

defineProps<{
    placeholder?: string;
}>();

const search = defineModel<string>('search', { default: '' });

const emit = defineEmits<{ reset: [] }>();
</script>

<template>
    <div class="flex flex-col gap-3 rounded-lg border border-border/60 bg-card p-3 shadow-sm sm:flex-row sm:items-center">
        <div class="relative flex-1">
            <Search class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-muted-foreground" />
            <Input
                v-model="search"
                :placeholder="placeholder ?? 'Pretraga...'"
                class="pl-9"
            />
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <slot />
            <Button type="button" variant="ghost" size="sm" @click="emit('reset')">
                <X class="size-3.5" /> Resetuj
            </Button>
        </div>
    </div>
</template>
