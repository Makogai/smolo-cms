<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { ArrowLeft, Banknote, FileText, Pencil, Plus, Trash2 } from 'lucide-vue-next';
import { computed, ref } from 'vue';
import ConfirmDialog from '@/components/admin/ConfirmDialog.vue';
import EmptyState from '@/components/admin/EmptyState.vue';
import IsplataFormModal from '@/components/admin/IsplataFormModal.vue';
import KorisnikFormModal from '@/components/admin/KorisnikFormModal.vue';
import PageHeader from '@/components/admin/PageHeader.vue';
import PredmetFormModal from '@/components/admin/PredmetFormModal.vue';
import StatusBadge from '@/components/admin/StatusBadge.vue';
import { Button } from '@/components/ui/button';
import { formatDate, formatMoney } from '@/composables/useFormatters';
import type { Korisnik, StatusPredmeta } from '@/types/admin';

const props = defineProps<{
    korisnik: Korisnik;
    statuses: StatusPredmeta[];
}>();

const editOpen = ref(false);
const newPredmetOpen = ref(false);
const newIsplataOpen = ref(false);
const deleteOpen = ref(false);

const ukupnoIsplaceno = computed(() => (props.korisnik.isplate ?? []).reduce((sum, i) => sum + parseFloat(i.iznos), 0));

function destroy() {
    router.delete(`/korisnici/${props.korisnik.id}`);
}
</script>

<template>
    <Head :title="`${korisnik.ime} ${korisnik.prezime}`" />

    <div class="space-y-5 p-4 sm:p-6">
        <Link href="/korisnici" class="inline-flex items-center gap-1 text-xs text-muted-foreground hover:text-foreground">
            <ArrowLeft class="size-3.5" /> Nazad na korisnike
        </Link>

        <PageHeader
            :title="`${korisnik.ime} ${korisnik.prezime}`"
            :description="`JMBG ${korisnik.jmbg} · ${korisnik.opstina ?? 'Općina nije unesena'}`"
        >
            <template #actions>
                <StatusBadge :kod="korisnik.status_korisnika" />
                <Button variant="outline" @click="editOpen = true"><Pencil class="size-4" /> Uredi</Button>
                <Button variant="destructive" @click="deleteOpen = true"><Trash2 class="size-4" /> Obriši</Button>
            </template>
        </PageHeader>

        <div class="grid gap-4 lg:grid-cols-3">
            <section class="rounded-xl border border-border/60 bg-card p-4 shadow-sm lg:col-span-1">
                <h2 class="text-sm font-semibold">Detalji</h2>
                <dl class="mt-3 grid gap-y-2 text-sm">
                    <div class="flex justify-between gap-3"><dt class="text-muted-foreground">Ime</dt><dd>{{ korisnik.ime }}</dd></div>
                    <div class="flex justify-between gap-3"><dt class="text-muted-foreground">Prezime</dt><dd>{{ korisnik.prezime }}</dd></div>
                    <div class="flex justify-between gap-3"><dt class="text-muted-foreground">JMBG</dt><dd class="font-mono">{{ korisnik.jmbg }}</dd></div>
                    <div class="flex justify-between gap-3"><dt class="text-muted-foreground">Adresa</dt><dd class="text-right">{{ korisnik.adresa ?? '-' }}</dd></div>
                    <div class="flex justify-between gap-3"><dt class="text-muted-foreground">Općina</dt><dd>{{ korisnik.opstina ?? '-' }}</dd></div>
                    <div class="flex justify-between gap-3"><dt class="text-muted-foreground">Iznos naknade</dt><dd>{{ formatMoney(korisnik.iznos_naknade) }}</dd></div>
                    <div class="flex justify-between gap-3"><dt class="text-muted-foreground">Status</dt><dd><StatusBadge :kod="korisnik.status_korisnika" /></dd></div>
                </dl>
            </section>

            <section class="rounded-xl border border-border/60 bg-card p-4 shadow-sm lg:col-span-2">
                <header class="flex items-center justify-between">
                    <h2 class="text-sm font-semibold">Predmeti</h2>
                    <Button size="sm" @click="newPredmetOpen = true"><Plus class="size-4" /> Novi predmet</Button>
                </header>
                <div v-if="(korisnik.predmeti ?? []).length === 0" class="mt-3">
                    <EmptyState :icon="FileText" title="Nema predmeta" description="Pokrenite postupak za ovog korisnika." />
                </div>
                <ul v-else class="mt-3 divide-y divide-border/60">
                    <li v-for="p in korisnik.predmeti ?? []" :key="p.id" class="flex items-center justify-between gap-3 py-2 text-sm">
                        <div>
                            <Link :href="`/predmeti/${p.id}`" class="font-medium hover:underline">Predmet #{{ p.id }}</Link>
                            <p class="text-xs text-muted-foreground">Podnesen {{ formatDate(p.datum_podnosenja) }}</p>
                        </div>
                        <StatusBadge :kod="p.status?.kod" :label="p.status?.naziv" />
                    </li>
                </ul>
            </section>
        </div>

        <section class="rounded-xl border border-border/60 bg-card p-4 shadow-sm">
            <header class="flex items-center justify-between">
                <h2 class="text-sm font-semibold">Isplate <span class="ml-2 text-xs font-normal text-muted-foreground">Ukupno: {{ formatMoney(ukupnoIsplaceno) }}</span></h2>
                <Button size="sm" @click="newIsplataOpen = true"><Plus class="size-4" /> Nova isplata</Button>
            </header>
            <div v-if="(korisnik.isplate ?? []).length === 0" class="mt-3">
                <EmptyState :icon="Banknote" title="Nema isplata" />
            </div>
            <div v-else class="mt-3 overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="text-left text-xs uppercase tracking-wider text-muted-foreground">
                        <tr><th class="py-2">Datum</th><th class="py-2">Tip</th><th class="py-2">Način</th><th class="py-2">Spisak</th><th class="py-2 text-right">Iznos</th></tr>
                    </thead>
                    <tbody class="divide-y divide-border/60">
                        <tr v-for="i in korisnik.isplate ?? []" :key="i.id">
                            <td class="py-2">{{ formatDate(i.datum_isplate) }}</td>
                            <td class="py-2"><StatusBadge :kod="i.tip_isplate" /></td>
                            <td class="py-2"><StatusBadge :kod="i.nacin_isplate" /></td>
                            <td class="py-2 text-muted-foreground">{{ i.broj_spiska ?? '-' }}</td>
                            <td class="py-2 text-right font-medium">{{ formatMoney(i.iznos) }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <KorisnikFormModal v-model:open="editOpen" :korisnik="korisnik" />
        <PredmetFormModal v-model:open="newPredmetOpen" :statuses="statuses" :korisnik-id="korisnik.id" />
        <IsplataFormModal v-model:open="newIsplataOpen" :preset-korisnik-id="korisnik.id" />
        <ConfirmDialog
            v-model:open="deleteOpen"
            title="Obrisati korisnika?"
            description="Korisnik će biti označen kao obrisan (soft delete)."
            confirm-label="Obriši"
            @confirm="destroy"
        />
    </div>
</template>
