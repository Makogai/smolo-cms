<script setup lang="ts">
import { Label } from '@/components/ui/label';

defineProps<{
    label: string;
    error?: string | null;
    required?: boolean;
    hint?: string;
    for?: string;
}>();
</script>

<template>
    <div class="space-y-1.5">
        <Label :for="$props.for" class="text-xs font-medium uppercase tracking-wide text-muted-foreground">
            {{ label }}
            <span v-if="required" class="text-destructive">*</span>
        </Label>
        <slot />
        <p v-if="hint && !error" class="text-xs text-muted-foreground">{{ hint }}</p>
        <p v-if="error" class="text-xs text-destructive">{{ error }}</p>
    </div>
</template>
