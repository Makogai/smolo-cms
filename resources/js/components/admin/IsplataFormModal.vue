<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { watch } from 'vue';
import FormField from '@/components/admin/FormField.vue';
import { Button } from '@/components/ui/button';
import { Dialog, DialogContent, DialogDescription, DialogFooter, DialogHeader, DialogTitle } from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import type { Korisnik } from '@/types/admin';

const props = defineProps<{
    open: boolean;
    korisnici?: Korisnik[];
    presetKorisnikId?: number | null;
    presetPredmetId?: number | null;
}>();

const emit = defineEmits<{ 'update:open': [v: boolean] }>();

const form = useForm({
    korisnik_id: 0,
    predmet_id: null as number | null,
    datum_isplate: new Date().toISOString().slice(0, 10),
    iznos: '',
    tip_isplate: 'redovna',
    broj_spiska: '',
    nacin_isplate: 'banka',
});

watch(
    () => props.open,
    (open) => {
        if (!open) return;
        form.reset();
        form.korisnik_id = props.presetKorisnikId ?? 0;
        form.predmet_id = props.presetPredmetId ?? null;
        form.datum_isplate = new Date().toISOString().slice(0, 10);
        form.tip_isplate = 'redovna';
        form.nacin_isplate = 'banka';
        form.clearErrors();
    },
    { immediate: true },
);

function submit() {
    form.post('/isplate', {
        preserveScroll: true,
        onSuccess: () => emit('update:open', false),
    });
}
</script>

<template>
    <Dialog :open="props.open" @update:open="(v) => emit('update:open', v)">
        <DialogContent class="sm:max-w-2xl">
            <DialogHeader>
                <DialogTitle>Nova isplata</DialogTitle>
                <DialogDescription>Evidentirajte uplatu korisniku starosne naknade.</DialogDescription>
            </DialogHeader>
            <form class="grid gap-4 sm:grid-cols-2" @submit.prevent="submit">
                <FormField v-if="!presetKorisnikId" label="Korisnik" required :error="form.errors.korisnik_id" class="sm:col-span-2">
                    <Select :model-value="String(form.korisnik_id)" @update:model-value="(v) => (form.korisnik_id = Number(v))">
                        <SelectTrigger><SelectValue placeholder="Odaberi korisnika" /></SelectTrigger>
                        <SelectContent>
                            <SelectItem v-for="k in korisnici ?? []" :key="k.id" :value="String(k.id)">
                                {{ k.ime }} {{ k.prezime }} - {{ k.jmbg }}
                            </SelectItem>
                        </SelectContent>
                    </Select>
                </FormField>
                <FormField label="Datum isplate" required :error="form.errors.datum_isplate">
                    <Input v-model="form.datum_isplate" type="date" />
                </FormField>
                <FormField label="Iznos (KM)" required :error="form.errors.iznos">
                    <Input v-model="form.iznos" type="number" step="0.01" min="0" />
                </FormField>
                <FormField label="Tip isplate" required :error="form.errors.tip_isplate">
                    <Select v-model="form.tip_isplate">
                        <SelectTrigger><SelectValue /></SelectTrigger>
                        <SelectContent>
                            <SelectItem value="redovna">Redovna</SelectItem>
                            <SelectItem value="razlika">Razlika</SelectItem>
                            <SelectItem value="dodatna">Dodatna</SelectItem>
                        </SelectContent>
                    </Select>
                </FormField>
                <FormField label="Način isplate" required :error="form.errors.nacin_isplate">
                    <Select v-model="form.nacin_isplate">
                        <SelectTrigger><SelectValue /></SelectTrigger>
                        <SelectContent>
                            <SelectItem value="banka">Banka</SelectItem>
                            <SelectItem value="posta">Pošta</SelectItem>
                        </SelectContent>
                    </Select>
                </FormField>
                <FormField label="Broj spiska" :error="form.errors.broj_spiska" class="sm:col-span-2">
                    <Input v-model="form.broj_spiska" maxlength="255" />
                </FormField>
                <DialogFooter class="gap-2 sm:col-span-2">
                    <Button type="button" variant="outline" @click="emit('update:open', false)">Otkaži</Button>
                    <Button type="submit" :disabled="form.processing">Sačuvaj</Button>
                </DialogFooter>
            </form>
        </DialogContent>
    </Dialog>
</template>
