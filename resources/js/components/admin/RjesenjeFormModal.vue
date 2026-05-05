<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { watch } from 'vue';
import FormField from '@/components/admin/FormField.vue';
import { Button } from '@/components/ui/button';
import { Dialog, DialogContent, DialogDescription, DialogFooter, DialogHeader, DialogTitle } from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';

const props = defineProps<{
    open: boolean;
    predmetId: number;
}>();

const emit = defineEmits<{ 'update:open': [v: boolean] }>();

const form = useForm({
    predmet_id: 0,
    broj_rjesenja: '',
    tip: 'odobreno',
    datum_donosenja: new Date().toISOString().slice(0, 10),
    datum_vazenja: '' as string,
    obrazlozenje: '',
});

watch(
    () => props.open,
    (open) => {
        if (!open) return;
        form.reset();
        form.predmet_id = props.predmetId;
        form.tip = 'odobreno';
        form.datum_donosenja = new Date().toISOString().slice(0, 10);
        form.broj_rjesenja = `RJ-${new Date().getFullYear()}-${Math.floor(Math.random() * 9000 + 1000)}`;
        form.clearErrors();
    },
    { immediate: true },
);

function submit() {
    form.post('/rjesenja', {
        preserveScroll: true,
        onSuccess: () => emit('update:open', false),
    });
}
</script>

<template>
    <Dialog :open="props.open" @update:open="(v) => emit('update:open', v)">
        <DialogContent class="sm:max-w-2xl">
            <DialogHeader>
                <DialogTitle>Donesi rješenje</DialogTitle>
                <DialogDescription>
                    Status predmeta će biti automatski ažuriran (odobren / odbijen) i PDF rješenja generisan.
                </DialogDescription>
            </DialogHeader>
            <form class="grid gap-4 sm:grid-cols-2" @submit.prevent="submit">
                <FormField label="Broj rješenja" required :error="form.errors.broj_rjesenja">
                    <Input v-model="form.broj_rjesenja" maxlength="255" />
                </FormField>
                <FormField label="Tip" required :error="form.errors.tip">
                    <Select v-model="form.tip">
                        <SelectTrigger><SelectValue /></SelectTrigger>
                        <SelectContent>
                            <SelectItem value="odobreno">Odobreno</SelectItem>
                            <SelectItem value="odbijeno">Odbijeno</SelectItem>
                        </SelectContent>
                    </Select>
                </FormField>
                <FormField label="Datum donošenja" required :error="form.errors.datum_donosenja">
                    <Input v-model="form.datum_donosenja" type="date" />
                </FormField>
                <FormField label="Datum važenja" :error="form.errors.datum_vazenja" hint="Opcionalno">
                    <Input v-model="form.datum_vazenja" type="date" />
                </FormField>
                <FormField label="Obrazloženje" required :error="form.errors.obrazlozenje" class="sm:col-span-2">
                    <textarea v-model="form.obrazlozenje" rows="5" class="min-h-[110px] w-full rounded-md border border-input bg-transparent px-3 py-2 text-sm shadow-xs outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px]" />
                </FormField>
                <DialogFooter class="gap-2 sm:col-span-2">
                    <Button type="button" variant="outline" @click="emit('update:open', false)">Otkaži</Button>
                    <Button type="submit" :disabled="form.processing">Donesi rješenje</Button>
                </DialogFooter>
            </form>
        </DialogContent>
    </Dialog>
</template>
