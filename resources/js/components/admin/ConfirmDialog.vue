<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Dialog, DialogContent, DialogDescription, DialogFooter, DialogHeader, DialogTitle } from '@/components/ui/dialog';

const props = defineProps<{
    open: boolean;
    title: string;
    description?: string;
    confirmLabel?: string;
    cancelLabel?: string;
    busy?: boolean;
}>();

const emit = defineEmits<{
    'update:open': [value: boolean];
    confirm: [];
}>();

function close() {
    emit('update:open', false);
}
</script>

<template>
    <Dialog :open="props.open" @update:open="(v) => emit('update:open', v)">
        <DialogContent class="sm:max-w-md">
            <DialogHeader>
                <DialogTitle>{{ title }}</DialogTitle>
                <DialogDescription v-if="description">{{ description }}</DialogDescription>
            </DialogHeader>
            <DialogFooter class="gap-2 sm:gap-2">
                <Button type="button" variant="outline" :disabled="busy" @click="close">
                    {{ cancelLabel ?? 'Otkaži' }}
                </Button>
                <Button type="button" variant="destructive" :disabled="busy" @click="emit('confirm')">
                    {{ confirmLabel ?? 'Potvrdi' }}
                </Button>
            </DialogFooter>
        </DialogContent>
    </Dialog>
</template>
