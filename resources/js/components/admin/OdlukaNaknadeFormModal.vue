<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { watch } from 'vue';
import FormField from '@/components/admin/FormField.vue';
import { Button } from '@/components/ui/button';
import { Dialog, DialogContent, DialogDescription, DialogFooter, DialogHeader, DialogTitle } from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';

const props = defineProps<{ open: boolean }>();
const emit = defineEmits<{ 'update:open': [v: boolean] }>();

const form = useForm({
    broj_odluke: '',
    datum_odluke: new Date().toISOString().slice(0, 10),
    iznos: '',
    vazi_od: new Date().toISOString().slice(0, 10),
    opis: '',
});

watch(
    () => props.open,
    (open) => {
        if (!open) return;
        form.reset();
        form.broj_odluke = `ON-${new Date().getFullYear()}-${Math.floor(Math.random() * 900 + 100)}`;
        form.datum_odluke = new Date().toISOString().slice(0, 10);
        form.vazi_od = new Date().toISOString().slice(0, 10);
        form.clearErrors();
    },
    { immediate: true },
);

function submit() {
    form.post('/odluke-naknade', {
        preserveScroll: true,
        onSuccess: () => emit('update:open', false),
    });
}
</script>

<template>
    <Dialog :open="props.open" @update:open="(v) => emit('update:open', v)">
        <DialogContent class="sm:max-w-2xl">
            <DialogHeader>
                <DialogTitle>Nova odluka o naknadi</DialogTitle>
                <DialogDescription>
                    Aktivnim korisnicima će se ažurirati iznos naknade i kreirati "razlika" isplate gdje je primjenjivo.
                </DialogDescription>
            </DialogHeader>
            <form class="grid gap-4 sm:grid-cols-2" @submit.prevent="submit">
                <FormField label="Broj odluke" required :error="form.errors.broj_odluke" class="sm:col-span-2">
                    <Input v-model="form.broj_odluke" maxlength="255" />
                </FormField>
                <FormField label="Datum odluke" required :error="form.errors.datum_odluke">
                    <Input v-model="form.datum_odluke" type="date" />
                </FormField>
                <FormField label="Važi od" required :error="form.errors.vazi_od">
                    <Input v-model="form.vazi_od" type="date" />
                </FormField>
                <FormField label="Iznos (KM)" required :error="form.errors.iznos" class="sm:col-span-2">
                    <Input v-model="form.iznos" type="number" step="0.01" min="0" />
                </FormField>
                <FormField label="Opis" :error="form.errors.opis" class="sm:col-span-2">
                    <textarea v-model="form.opis" rows="4" class="min-h-[90px] w-full rounded-md border border-input bg-transparent px-3 py-2 text-sm shadow-xs outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px]" />
                </FormField>
                <DialogFooter class="gap-2 sm:col-span-2">
                    <Button type="button" variant="outline" @click="emit('update:open', false)">Otkaži</Button>
                    <Button type="submit" :disabled="form.processing">Donesi i primijeni</Button>
                </DialogFooter>
            </form>
        </DialogContent>
    </Dialog>
</template>
