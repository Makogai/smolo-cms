<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { watch } from 'vue';
import FormField from '@/components/admin/FormField.vue';
import { Button } from '@/components/ui/button';
import { Dialog, DialogContent, DialogDescription, DialogFooter, DialogHeader, DialogTitle } from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import type { StatusPredmeta } from '@/types/admin';
import type { Korisnik } from '@/types/admin';

const props = defineProps<{
    open: boolean;
    statuses: StatusPredmeta[];
    korisnikId?: number | null;
    korisnici?: Korisnik[];
}>();

const emit = defineEmits<{ 'update:open': [v: boolean] }>();

const form = useForm({
    korisnik_id: 0,
    status_predmeta_id: 0,
    datum_podnosenja: new Date().toISOString().slice(0, 10),
    napomena: '' as string,
});

watch(
    () => props.open,
    (open) => {
        if (!open) return;
        form.reset();
        form.korisnik_id = props.korisnikId ?? 0;
        const otvoren = props.statuses.find((s) => s.kod === 'otvoren');
        form.status_predmeta_id = otvoren?.id ?? props.statuses[0]?.id ?? 0;
        form.datum_podnosenja = new Date().toISOString().slice(0, 10);
        form.clearErrors();
    },
    { immediate: true },
);

function submit() {
    form.post('/predmeti', {
        preserveScroll: true,
        onSuccess: () => emit('update:open', false),
    });
}
</script>

<template>
    <Dialog :open="props.open" @update:open="(v) => emit('update:open', v)">
        <DialogContent class="sm:max-w-lg">
            <DialogHeader>
                <DialogTitle>Novi predmet</DialogTitle>
                <DialogDescription>Pokrenite postupak za korisnika.</DialogDescription>
            </DialogHeader>
            <form class="grid gap-4" @submit.prevent="submit">
                <FormField v-if="!props.korisnikId" label="Korisnik" required :error="form.errors.korisnik_id">
                    <Select :model-value="String(form.korisnik_id)" @update:model-value="(v) => (form.korisnik_id = Number(v))">
                        <SelectTrigger><SelectValue placeholder="Odaberi korisnika" /></SelectTrigger>
                        <SelectContent>
                            <SelectItem v-for="k in (props.korisnici ?? [])" :key="k.id" :value="String(k.id)">
                                {{ k.ime }} {{ k.prezime }} - {{ k.jmbg }}
                            </SelectItem>
                        </SelectContent>
                    </Select>
                </FormField>
                <FormField label="Status" required :error="form.errors.status_predmeta_id">
                    <Select :model-value="String(form.status_predmeta_id)" @update:model-value="(v) => (form.status_predmeta_id = Number(v))">
                        <SelectTrigger><SelectValue placeholder="Odaberi status" /></SelectTrigger>
                        <SelectContent>
                            <SelectItem v-for="s in statuses" :key="s.id" :value="String(s.id)">{{ s.naziv }}</SelectItem>
                        </SelectContent>
                    </Select>
                </FormField>
                <FormField label="Datum podnošenja" required :error="form.errors.datum_podnosenja">
                    <Input v-model="form.datum_podnosenja" type="date" />
                </FormField>
                <FormField label="Napomena" :error="form.errors.napomena">
                    <textarea v-model="form.napomena" class="min-h-[90px] w-full rounded-md border border-input bg-transparent px-3 py-2 text-sm shadow-xs outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px]" />
                </FormField>
                <DialogFooter class="gap-2">
                    <Button type="button" variant="outline" @click="emit('update:open', false)">Otkaži</Button>
                    <Button type="submit" :disabled="form.processing">Kreiraj predmet</Button>
                </DialogFooter>
            </form>
        </DialogContent>
    </Dialog>
</template>
