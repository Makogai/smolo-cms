<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { Plus, FileText } from 'lucide-vue-next';
import { ref } from 'vue';
import EmptyState from '@/components/admin/EmptyState.vue';
import FilterBar from '@/components/admin/FilterBar.vue';
import PageHeader from '@/components/admin/PageHeader.vue';
import Pagination from '@/components/admin/Pagination.vue';
import PredmetFormModal from '@/components/admin/PredmetFormModal.vue';
import StatusBadge from '@/components/admin/StatusBadge.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { useFilters } from '@/composables/useFilters';
import { formatDate } from '@/composables/useFormatters';
import type { Korisnik, Paginator, Predmet, StatusPredmeta } from '@/types/admin';

const props = defineProps<{
    predmeti: Paginator<Predmet>;
    filters: { search?: string; status_id?: string; from?: string; to?: string };
    statuses: StatusPredmeta[];
    korisnici: Korisnik[];
}>();

const modalOpen = ref(false);

const { state, reset } = useFilters({
    search: props.filters.search ?? '',
    status_id: props.filters.status_id ?? '',
    from: props.filters.from ?? '',
    to: props.filters.to ?? '',
});
</script>

<template>
    <Head title="Predmeti" />

    <div class="space-y-5 p-4 sm:p-6">
        <PageHeader title="Predmeti" description="Postupci po zahtjevima korisnika.">
            <template #actions>
                <Button @click="modalOpen = true"><Plus class="size-4" /> Novi predmet</Button>
            </template>
        </PageHeader>

        <FilterBar v-model:search="state.search" placeholder="Korisnik, JMBG ili broj predmeta..." @reset="reset">
            <Select v-model="state.status_id">
                <SelectTrigger class="w-44"><SelectValue placeholder="Svi statusi" /></SelectTrigger>
                <SelectContent>
                    <SelectItem v-for="s in statuses" :key="s.id" :value="String(s.id)">{{ s.naziv }}</SelectItem>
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
                            <th class="px-4 py-3 font-medium">#</th>
                            <th class="px-4 py-3 font-medium">Korisnik</th>
                            <th class="px-4 py-3 font-medium">JMBG</th>
                            <th class="px-4 py-3 font-medium">Općina</th>
                            <th class="px-4 py-3 font-medium">Datum podnošenja</th>
                            <th class="px-4 py-3 font-medium">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border/60">
                        <tr v-for="p in predmeti.data" :key="p.id" class="transition hover:bg-muted/40">
                            <td class="px-4 py-3 font-medium">
                                <Link :href="`/predmeti/${p.id}`" class="hover:underline">#{{ p.id }}</Link>
                            </td>
                            <td class="px-4 py-3">{{ p.korisnik?.ime }} {{ p.korisnik?.prezime }}</td>
                            <td class="px-4 py-3 font-mono text-xs">{{ p.korisnik?.jmbg }}</td>
                            <td class="px-4 py-3">{{ p.korisnik?.opstina ?? '-' }}</td>
                            <td class="px-4 py-3">{{ formatDate(p.datum_podnosenja) }}</td>
                            <td class="px-4 py-3"><StatusBadge :kod="p.status?.kod" :label="p.status?.naziv" /></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div v-if="predmeti.data.length === 0" class="p-6">
                <EmptyState :icon="FileText" title="Nema predmeta" />
            </div>
            <div class="px-4 pb-4">
                <Pagination :paginator="predmeti" />
            </div>
        </div>

        <PredmetFormModal v-model:open="modalOpen" :statuses="statuses" :korisnici="korisnici" />
    </div>
</template>
