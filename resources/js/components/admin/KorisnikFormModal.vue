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
    korisnik?: Korisnik | null;
}>();

const emit = defineEmits<{ 'update:open': [v: boolean] }>();

const form = useForm({
    ime: '',
    prezime: '',
    jmbg: '',
    adresa: '',
    opstina: '',
    status_korisnika: 'aktivan',
    iznos_naknade: '' as string,
});

watch(
    () => props.open,
    (open) => {
        if (!open) return;
        if (props.korisnik) {
            form.ime = props.korisnik.ime ?? '';
            form.prezime = props.korisnik.prezime ?? '';
            form.jmbg = props.korisnik.jmbg ?? '';
            form.adresa = props.korisnik.adresa ?? '';
            form.opstina = props.korisnik.opstina ?? '';
            form.status_korisnika = props.korisnik.status_korisnika ?? 'aktivan';
            form.iznos_naknade = props.korisnik.iznos_naknade ?? '';
        } else {
            form.reset();
            form.status_korisnika = 'aktivan';
        }
        form.clearErrors();
    },
    { immediate: true },
);

function submit() {
    if (props.korisnik) {
        form.put(`/korisnici/${props.korisnik.id}`, {
            preserveScroll: true,
            onSuccess: () => emit('update:open', false),
        });
    } else {
        form.post('/korisnici', {
            preserveScroll: true,
            onSuccess: () => emit('update:open', false),
        });
    }
}
</script>

<template>
    <Dialog :open="props.open" @update:open="(v) => emit('update:open', v)">
        <DialogContent class="sm:max-w-2xl">
            <DialogHeader>
                <DialogTitle>{{ korisnik ? 'Uredi korisnika' : 'Novi korisnik' }}</DialogTitle>
                <DialogDescription>Podaci o korisniku starosne naknade.</DialogDescription>
            </DialogHeader>

            <form class="grid gap-4 sm:grid-cols-2" @submit.prevent="submit">
                <FormField label="Ime" required :error="form.errors.ime">
                    <Input v-model="form.ime" maxlength="100" autofocus />
                </FormField>
                <FormField label="Prezime" required :error="form.errors.prezime">
                    <Input v-model="form.prezime" maxlength="100" />
                </FormField>
                <FormField label="JMBG" required hint="Tačno 13 cifara, jedinstven." :error="form.errors.jmbg" class="sm:col-span-2">
                    <Input v-model="form.jmbg" inputmode="numeric" maxlength="13" />
                </FormField>
                <FormField label="Adresa" :error="form.errors.adresa" class="sm:col-span-2">
                    <Input v-model="form.adresa" maxlength="255" />
                </FormField>
                <FormField label="Općina" :error="form.errors.opstina">
                    <Input v-model="form.opstina" maxlength="100" />
                </FormField>
                <FormField label="Status" required :error="form.errors.status_korisnika">
                    <Select v-model="form.status_korisnika">
                        <SelectTrigger><SelectValue placeholder="Status" /></SelectTrigger>
                        <SelectContent>
                            <SelectItem value="aktivan">Aktivan</SelectItem>
                            <SelectItem value="pasivan">Pasivan</SelectItem>
                        </SelectContent>
                    </Select>
                </FormField>
                <FormField label="Iznos naknade (KM)" :error="form.errors.iznos_naknade" class="sm:col-span-2">
                    <Input v-model="form.iznos_naknade" type="number" step="0.01" min="0" />
                </FormField>

                <DialogFooter class="sm:col-span-2 gap-2">
                    <Button type="button" variant="outline" @click="emit('update:open', false)">Otkaži</Button>
                    <Button type="submit" :disabled="form.processing">
                        {{ korisnik ? 'Sačuvaj' : 'Kreiraj' }}
                    </Button>
                </DialogFooter>
            </form>
        </DialogContent>
    </Dialog>
</template>
