<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { Banknote, Download, FileSpreadsheet, FileText, Plus, Trash2 } from 'lucide-vue-next';
import { computed, ref } from 'vue';
import ConfirmDialog from '@/components/admin/ConfirmDialog.vue';
import EmptyState from '@/components/admin/EmptyState.vue';
import FilterBar from '@/components/admin/FilterBar.vue';
import IsplataFormModal from '@/components/admin/IsplataFormModal.vue';
import PageHeader from '@/components/admin/PageHeader.vue';
import Pagination from '@/components/admin/Pagination.vue';
import StatCard from '@/components/admin/StatCard.vue';
import StatusBadge from '@/components/admin/StatusBadge.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { useFilters } from '@/composables/useFilters';
import { formatDate, formatMoney } from '@/composables/useFormatters';
import type { Isplata, Korisnik, Paginator } from '@/types/admin';

const props = defineProps<{
    isplate: Paginator<Isplata>;
    filters: Record<string, string>;
    totals: { iznos: number; broj: number };
    korisnici: Korisnik[];
}>();

const { state, reset } = useFilters({
    search: props.filters.search ?? '',
    tip: props.filters.tip ?? '',
    nacin: props.filters.nacin ?? '',
    from: props.filters.from ?? '',
    to: props.filters.to ?? '',
    korisnik_id: props.filters.korisnik_id ?? '',
});

const exportQuery = computed(() => {
    const params = new URLSearchParams();
    Object.entries(state).forEach(([k, v]) => {
        if (v) params.set(k, String(v));
    });
    return params.toString() ? '?' + params.toString() : '';
});

const newOpen = ref(false);
const deleteOpen = ref(false);
const toDelete = ref<Isplata | null>(null);

function askDelete(i: Isplata) {
    toDelete.value = i;
    deleteOpen.value = true;
}

function confirmDelete() {
    if (!toDelete.value) return;
    router.delete(`/isplate/${toDelete.value.id}`, {
        preserveScroll: true,
        onFinish: () => {
            deleteOpen.value = false;
            toDelete.value = null;
        },
    });
}
</script>

<template>
    <Head title="Isplate" />

    <div class="space-y-5 p-4 sm:p-6">
        <PageHeader title="Isplate" description="Spiskovi i evidencija isplata starosne naknade.">
            <template #actions>
                <Button as-child variant="outline" size="sm">
                    <Link :href="`/isplate/export/pdf${exportQuery}`" :as="'a'" target="_blank">
                        <FileText class="size-4" /> PDF
                    </Link>
                </Button>
                <Button as-child variant="outline" size="sm">
                    <a :href="`/isplate/export/txt${exportQuery}`"><Download class="size-4" /> TXT (pošta)</a>
                </Button>
                <Button as-child variant="outline" size="sm">
                    <a :href="`/isplate/export/excel${exportQuery}`"><FileSpreadsheet class="size-4" /> Excel</a>
                </Button>
                <Button @click="newOpen = true"><Plus class="size-4" /> Nova isplata</Button>
            </template>
        </PageHeader>

        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
            <StatCard label="Filtriranih" :value="totals.broj" :icon="Banknote" />
            <StatCard label="Suma (filtrirano)" :value="formatMoney(totals.iznos)" :icon="Banknote" tone="success" />
        </div>

        <FilterBar v-model:search="state.search" placeholder="Korisnik, JMBG..." @reset="reset">
            <Select v-model="state.tip">
                <SelectTrigger class="w-32"><SelectValue placeholder="Tip" /></SelectTrigger>
                <SelectContent>
                    <SelectItem value="redovna">Redovna</SelectItem>
                    <SelectItem value="razlika">Razlika</SelectItem>
                    <SelectItem value="dodatna">Dodatna</SelectItem>
                </SelectContent>
            </Select>
            <Select v-model="state.nacin">
                <SelectTrigger class="w-32"><SelectValue placeholder="Način" /></SelectTrigger>
                <SelectContent>
                    <SelectItem value="banka">Banka</SelectItem>
                    <SelectItem value="posta">Pošta</SelectItem>
                </SelectContent>
            </Select>
            <Input v-model="state.from" type="date" class="w-36" />
            <Input v-model="state.to" type="date" class="w-36" />
        </FilterBar>

        <div class="rounded-xl border border-border/60 bg-card shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="border-b border-border/60 bg-muted/40 text-left text-xs uppercase tracking-wider text-muted-foreground">
                        <tr>
                            <th class="px-4 py-3">Datum</th>
                            <th class="px-4 py-3">Korisnik</th>
                            <th class="px-4 py-3">JMBG</th>
                            <th class="px-4 py-3">Općina</th>
                            <th class="px-4 py-3">Tip</th>
                            <th class="px-4 py-3">Način</th>
                            <th class="px-4 py-3">Spisak</th>
                            <th class="px-4 py-3 text-right">Iznos</th>
                            <th class="w-1"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border/60">
                        <tr v-for="i in isplate.data" :key="i.id" class="transition hover:bg-muted/40">
                            <td class="px-4 py-3">{{ formatDate(i.datum_isplate) }}</td>
                            <td class="px-4 py-3">
                                <Link :href="`/korisnici/${i.korisnik?.id}`" class="hover:underline">
                                    {{ i.korisnik?.ime }} {{ i.korisnik?.prezime }}
                                </Link>
                            </td>
                            <td class="px-4 py-3 font-mono text-xs">{{ i.korisnik?.jmbg }}</td>
                            <td class="px-4 py-3">{{ i.korisnik?.opstina ?? '-' }}</td>
                            <td class="px-4 py-3"><StatusBadge :kod="i.tip_isplate" /></td>
                            <td class="px-4 py-3"><StatusBadge :kod="i.nacin_isplate" /></td>
                            <td class="px-4 py-3 text-muted-foreground">{{ i.broj_spiska ?? '-' }}</td>
                            <td class="px-4 py-3 text-right font-medium">{{ formatMoney(i.iznos) }}</td>
                            <td class="px-4 py-3">
                                <Button size="icon" variant="ghost" class="size-8 text-destructive hover:bg-destructive/10" @click="askDelete(i)">
                                    <Trash2 class="size-4" />
                                </Button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div v-if="isplate.data.length === 0" class="p-6">
                <EmptyState :icon="Banknote" title="Nema isplata po zadatim filterima" />
            </div>
            <div class="px-4 pb-4">
                <Pagination :paginator="isplate" />
            </div>
        </div>

        <IsplataFormModal v-model:open="newOpen" :korisnici="korisnici" />
        <ConfirmDialog v-model:open="deleteOpen" title="Obrisati isplatu?" confirm-label="Obriši" @confirm="confirmDelete" />
    </div>
</template>
