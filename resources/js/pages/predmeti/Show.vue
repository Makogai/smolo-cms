<script setup lang="ts">
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { ArrowLeft, Banknote, Download, FileCheck2, FileText, Gavel, Plus, Trash2 } from 'lucide-vue-next';
import { ref } from 'vue';
import ConfirmDialog from '@/components/admin/ConfirmDialog.vue';
import DokumentUploader from '@/components/admin/DokumentUploader.vue';
import EmptyState from '@/components/admin/EmptyState.vue';
import IsplataFormModal from '@/components/admin/IsplataFormModal.vue';
import PageHeader from '@/components/admin/PageHeader.vue';
import RjesenjeFormModal from '@/components/admin/RjesenjeFormModal.vue';
import StatusBadge from '@/components/admin/StatusBadge.vue';
import { Button } from '@/components/ui/button';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { formatDate, formatMoney } from '@/composables/useFormatters';
import type { Predmet, StatusPredmeta } from '@/types/admin';

const props = defineProps<{
    predmet: Predmet;
    statuses: StatusPredmeta[];
}>();

const newRjesenjeOpen = ref(false);
const newIsplataOpen = ref(false);
const dokToDelete = ref<number | null>(null);
const deleteDokOpen = ref(false);
const deletePredmetOpen = ref(false);

const statusForm = useForm({ status_predmeta_id: props.predmet.status_predmeta_id });
const generatePostDocForm = useForm({});

function changeStatus() {
    statusForm.patch(`/predmeti/${props.predmet.id}/status`, { preserveScroll: true });
}

function askDeleteDok(id: number) {
    dokToDelete.value = id;
    deleteDokOpen.value = true;
}

function confirmDeleteDok() {
    if (dokToDelete.value === null) return;
    router.delete(`/dokumenta/${dokToDelete.value}`, {
        preserveScroll: true,
        onFinish: () => {
            deleteDokOpen.value = false;
            dokToDelete.value = null;
        },
    });
}

function destroyPredmet() {
    router.delete(`/predmeti/${props.predmet.id}`);
}

function generatePostDoc() {
    generatePostDocForm.post(`/predmeti/${props.predmet.id}/dokumenta/generate-posta`, {
        preserveScroll: true,
    });
}
</script>

<template>
    <Head :title="`Predmet #${predmet.id}`" />

    <div class="space-y-5 p-4 sm:p-6">
        <Link href="/predmeti" class="inline-flex items-center gap-1 text-xs text-muted-foreground hover:text-foreground">
            <ArrowLeft class="size-3.5" /> Nazad na predmete
        </Link>

        <PageHeader :title="`Predmet #${predmet.id}`" :description="`Podnesen ${formatDate(predmet.datum_podnosenja)}`">
            <template #actions>
                <StatusBadge :kod="predmet.status?.kod" :label="predmet.status?.naziv" />
                <Button variant="destructive" size="sm" @click="deletePredmetOpen = true">
                    <Trash2 class="size-4" /> Obriši
                </Button>
            </template>
        </PageHeader>

        <div class="grid gap-4 lg:grid-cols-3">
            <section class="rounded-xl border border-border/60 bg-card p-4 shadow-sm">
                <h2 class="text-sm font-semibold">Korisnik</h2>
                <div class="mt-3 space-y-2 text-sm">
                    <p>
                        <Link :href="`/korisnici/${predmet.korisnik?.id}`" class="font-medium hover:underline">
                            {{ predmet.korisnik?.ime }} {{ predmet.korisnik?.prezime }}
                        </Link>
                    </p>
                    <p class="font-mono text-xs text-muted-foreground">JMBG {{ predmet.korisnik?.jmbg }}</p>
                    <p class="text-xs text-muted-foreground">{{ predmet.korisnik?.adresa }}, {{ predmet.korisnik?.opstina }}</p>
                    <p class="pt-2 text-xs text-muted-foreground">Iznos naknade: <span class="font-medium text-foreground">{{ formatMoney(predmet.korisnik?.iznos_naknade) }}</span></p>
                </div>
            </section>

            <section class="rounded-xl border border-border/60 bg-card p-4 shadow-sm">
                <h2 class="text-sm font-semibold">Status predmeta</h2>
                <div class="mt-3 flex flex-col gap-2">
                    <Select :model-value="String(statusForm.status_predmeta_id)" @update:model-value="(v) => (statusForm.status_predmeta_id = Number(v))">
                        <SelectTrigger><SelectValue /></SelectTrigger>
                        <SelectContent>
                            <SelectItem v-for="s in statuses" :key="s.id" :value="String(s.id)">{{ s.naziv }}</SelectItem>
                        </SelectContent>
                    </Select>
                    <Button size="sm" :disabled="statusForm.processing || statusForm.status_predmeta_id === predmet.status_predmeta_id" @click="changeStatus">
                        Promijeni status
                    </Button>
                </div>
                <p v-if="predmet.napomena" class="mt-3 rounded-md bg-muted/40 px-3 py-2 text-xs text-muted-foreground">
                    {{ predmet.napomena }}
                </p>
            </section>

            <section class="rounded-xl border border-border/60 bg-card p-4 shadow-sm">
                <h2 class="text-sm font-semibold">Rješenje</h2>
                <div v-if="predmet.rjesenje" class="mt-3 space-y-2 text-sm">
                    <p class="font-medium">{{ predmet.rjesenje.broj_rjesenja }}</p>
                    <StatusBadge :kod="predmet.rjesenje.tip" />
                    <p class="text-xs text-muted-foreground">Donijeto {{ formatDate(predmet.rjesenje.datum_donosenja) }}</p>
                    <p v-if="predmet.rjesenje.datum_vazenja" class="text-xs text-muted-foreground">Važi do {{ formatDate(predmet.rjesenje.datum_vazenja) }}</p>
                    <Button as-child size="sm" variant="outline" class="mt-1">
                        <a :href="`/rjesenja/${predmet.rjesenje.id}`" target="_blank"><Download class="size-3.5" /> PDF rješenja</a>
                    </Button>
                </div>
                <div v-else class="mt-3">
                    <Button size="sm" @click="newRjesenjeOpen = true"><Gavel class="size-4" /> Donesi rješenje</Button>
                </div>
            </section>
        </div>

        <section class="rounded-xl border border-border/60 bg-card p-4 shadow-sm">
            <header class="mb-3 flex items-center justify-between">
                <h2 class="text-sm font-semibold">Dokumenti <span class="ml-2 text-xs font-normal text-muted-foreground">{{ (predmet.dokumenti ?? []).length }}</span></h2>
                <Button size="sm" variant="outline" :disabled="generatePostDocForm.processing" @click="generatePostDoc">
                    <FileCheck2 class="size-4" /> Generiši dokument za poštu
                </Button>
            </header>
            <DokumentUploader :predmet-id="predmet.id" />
            <div v-if="(predmet.dokumenti ?? []).length === 0" class="mt-3">
                <EmptyState :icon="FileText" title="Još nema uploadovanih dokumenata" />
            </div>
            <ul v-else class="mt-3 divide-y divide-border/60">
                <li v-for="d in predmet.dokumenti ?? []" :key="d.id" class="flex items-center justify-between gap-3 py-2 text-sm">
                    <div class="min-w-0">
                        <p class="truncate font-medium">{{ d.naziv_fajla }}</p>
                        <p class="text-xs text-muted-foreground">{{ formatDate(d.datum_uploada) }} · {{ d.mime_type ?? 'fajl' }}</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <StatusBadge :kod="d.tip_dokumenta" />
                        <Button as-child size="sm" variant="outline">
                            <a :href="`/dokumenta/${d.id}/download`"><Download class="size-3.5" /></a>
                        </Button>
                        <Button size="icon" variant="ghost" class="size-8 text-destructive hover:bg-destructive/10" @click="askDeleteDok(d.id)">
                            <Trash2 class="size-4" />
                        </Button>
                    </div>
                </li>
            </ul>
        </section>

        <section class="rounded-xl border border-border/60 bg-card p-4 shadow-sm">
            <header class="mb-3 flex items-center justify-between">
                <h2 class="text-sm font-semibold">Isplate uz ovaj predmet</h2>
                <Button size="sm" @click="newIsplataOpen = true"><Plus class="size-4" /> Nova isplata</Button>
            </header>
            <div v-if="(predmet.isplate ?? []).length === 0">
                <EmptyState :icon="Banknote" title="Nema isplata" />
            </div>
            <table v-else class="w-full text-sm">
                <thead class="text-left text-xs uppercase tracking-wider text-muted-foreground">
                    <tr><th class="py-2">Datum</th><th class="py-2">Tip</th><th class="py-2">Način</th><th class="py-2">Spisak</th><th class="py-2 text-right">Iznos</th></tr>
                </thead>
                <tbody class="divide-y divide-border/60">
                    <tr v-for="i in predmet.isplate ?? []" :key="i.id">
                        <td class="py-2">{{ formatDate(i.datum_isplate) }}</td>
                        <td class="py-2"><StatusBadge :kod="i.tip_isplate" /></td>
                        <td class="py-2"><StatusBadge :kod="i.nacin_isplate" /></td>
                        <td class="py-2 text-muted-foreground">{{ i.broj_spiska ?? '-' }}</td>
                        <td class="py-2 text-right font-medium">{{ formatMoney(i.iznos) }}</td>
                    </tr>
                </tbody>
            </table>
        </section>

        <RjesenjeFormModal v-model:open="newRjesenjeOpen" :predmet-id="predmet.id" />
        <IsplataFormModal v-model:open="newIsplataOpen" :preset-korisnik-id="predmet.korisnik?.id ?? 0" :preset-predmet-id="predmet.id" />
        <ConfirmDialog v-model:open="deleteDokOpen" title="Obrisati dokument?" confirm-label="Obriši" @confirm="confirmDeleteDok" />
        <ConfirmDialog
            v-model:open="deletePredmetOpen"
            title="Obrisati predmet?"
            description="Predmet i pripadajuća rješenja će biti označeni kao obrisani."
            confirm-label="Obriši"
            @confirm="destroyPredmet"
        />
    </div>
</template>
