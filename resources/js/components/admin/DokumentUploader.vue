<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { Upload } from 'lucide-vue-next';
import { ref } from 'vue';
import FormField from '@/components/admin/FormField.vue';
import { Button } from '@/components/ui/button';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';

const props = defineProps<{ predmetId: number }>();

const fileInput = ref<HTMLInputElement | null>(null);
const dragActive = ref(false);

const form = useForm({
    tip_dokumenta: 'licna_karta',
    file: null as File | null,
});

function pickFile() {
    fileInput.value?.click();
}

function onSelected(event: Event) {
    const target = event.target as HTMLInputElement;
    const file = target.files?.[0];
    if (file) form.file = file;
}

function onDrop(event: DragEvent) {
    dragActive.value = false;
    const file = event.dataTransfer?.files?.[0];
    if (file) form.file = file;
}

function submit() {
    if (!form.file) return;

    form.post(`/predmeti/${props.predmetId}/dokumenta`, {
        preserveScroll: true,
        forceFormData: true,
        onSuccess: () => {
            form.reset();
            if (fileInput.value) fileInput.value.value = '';
        },
    });
}
</script>

<template>
    <form class="grid gap-3 rounded-lg border border-border/60 bg-card p-4 shadow-sm sm:grid-cols-[1fr_auto] sm:items-end" @submit.prevent="submit">
        <div class="grid gap-3 sm:grid-cols-[200px_1fr]">
            <FormField label="Tip dokumenta" required :error="form.errors.tip_dokumenta">
                <Select v-model="form.tip_dokumenta">
                    <SelectTrigger><SelectValue /></SelectTrigger>
                    <SelectContent>
                        <SelectItem value="licna_karta">Lična karta</SelectItem>
                        <SelectItem value="uvjerenje">Uvjerenje</SelectItem>
                        <SelectItem value="izjava">Izjava</SelectItem>
                        <SelectItem value="rjesenje">Rješenje</SelectItem>
                    </SelectContent>
                </Select>
            </FormField>
            <FormField label="Fajl" required :error="form.errors.file" hint="PDF, JPG, PNG, DOC, DOCX (max 10 MB)">
                <div
                    class="flex cursor-pointer items-center gap-3 rounded-md border border-dashed bg-muted/30 px-3 py-2 text-sm transition"
                    :class="dragActive ? 'border-primary bg-primary/5' : 'border-input'"
                    @click="pickFile"
                    @dragover.prevent="dragActive = true"
                    @dragleave.prevent="dragActive = false"
                    @drop.prevent="onDrop"
                >
                    <Upload class="size-4 text-muted-foreground" />
                    <span class="truncate text-muted-foreground">
                        {{ form.file ? form.file.name : 'Klikni ili prevuci fajl ovdje...' }}
                    </span>
                </div>
                <input ref="fileInput" type="file" class="hidden" @change="onSelected" />
            </FormField>
        </div>
        <Button type="submit" :disabled="form.processing || !form.file">Upload</Button>
    </form>
</template>
