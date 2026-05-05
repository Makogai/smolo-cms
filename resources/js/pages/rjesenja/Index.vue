<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { Download, Gavel } from 'lucide-vue-next';
import EmptyState from '@/components/admin/EmptyState.vue';
import FilterBar from '@/components/admin/FilterBar.vue';
import PageHeader from '@/components/admin/PageHeader.vue';
import Pagination from '@/components/admin/Pagination.vue';
import StatusBadge from '@/components/admin/StatusBadge.vue';
import { Button } from '@/components/ui/button';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { useFilters } from '@/composables/useFilters';
import { formatDate } from '@/composables/useFormatters';
import type { Paginator, Rjesenje } from '@/types/admin';

const props = defineProps<{
    rjesenja: Paginator<Rjesenje>;
    filters: { search?: string; tip?: string };
}>();

const { state, reset } = useFilters({
    search: props.filters.search ?? '',
    tip: props.filters.tip ?? '',
});
</script>

<template>
    <Head title="Rješenja" />

    <div class="space-y-5 p-4 sm:p-6">
        <PageHeader title="Rješenja" description="Zakonska rješenja po predmetima starosne naknade." />

        <FilterBar v-model:search="state.search" placeholder="Broj rješenja, korisnik, JMBG..." @reset="reset">
            <Select v-model="state.tip">
                <SelectTrigger class="w-40"><SelectValue placeholder="Svi tipovi" /></SelectTrigger>
                <SelectContent>
                    <SelectItem value="odobreno">Odobreno</SelectItem>
                    <SelectItem value="odbijeno">Odbijeno</SelectItem>
                </SelectContent>
            </Select>
        </FilterBar>

        <div class="rounded-xl border border-border/60 bg-card shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="border-b border-border/60 bg-muted/40 text-left text-xs uppercase tracking-wider text-muted-foreground">
                        <tr>
                            <th class="px-4 py-3">Broj rješenja</th>
                            <th class="px-4 py-3">Predmet</th>
                            <th class="px-4 py-3">Korisnik</th>
                            <th class="px-4 py-3">Datum donošenja</th>
                            <th class="px-4 py-3">Važi do</th>
                            <th class="px-4 py-3">Tip</th>
                            <th class="w-1"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border/60">
                        <tr v-for="r in rjesenja.data" :key="r.id" class="transition hover:bg-muted/40">
                            <td class="px-4 py-3 font-medium">{{ r.broj_rjesenja }}</td>
                            <td class="px-4 py-3">
                                <Link :href="`/predmeti/${r.predmet_id}`" class="hover:underline">#{{ r.predmet_id }}</Link>
                            </td>
                            <td class="px-4 py-3">{{ r.predmet?.korisnik?.ime }} {{ r.predmet?.korisnik?.prezime }}</td>
                            <td class="px-4 py-3">{{ formatDate(r.datum_donosenja) }}</td>
                            <td class="px-4 py-3">{{ r.datum_vazenja ? formatDate(r.datum_vazenja) : '-' }}</td>
                            <td class="px-4 py-3"><StatusBadge :kod="r.tip" /></td>
                            <td class="px-4 py-3">
                                <Button as-child size="sm" variant="outline">
                                    <a :href="`/rjesenja/${r.id}`" target="_blank"><Download class="size-3.5" /> PDF</a>
                                </Button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div v-if="rjesenja.data.length === 0" class="p-6">
                <EmptyState :icon="Gavel" title="Nema rješenja" description="Rješenja se donose iz detalja predmeta." />
            </div>
            <div class="px-4 pb-4">
                <Pagination :paginator="rjesenja" />
            </div>
        </div>
    </div>
</template>
