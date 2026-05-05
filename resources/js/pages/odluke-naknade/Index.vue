<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { Plus, ScrollText } from 'lucide-vue-next';
import { ref } from 'vue';
import EmptyState from '@/components/admin/EmptyState.vue';
import OdlukaNaknadeFormModal from '@/components/admin/OdlukaNaknadeFormModal.vue';
import PageHeader from '@/components/admin/PageHeader.vue';
import Pagination from '@/components/admin/Pagination.vue';
import { Button } from '@/components/ui/button';
import { formatDate, formatMoney } from '@/composables/useFormatters';
import type { OdlukaNaknade, Paginator } from '@/types/admin';

defineProps<{
    odluke: Paginator<OdlukaNaknade>;
}>();

const newOpen = ref(false);
</script>

<template>
    <Head title="Odluke naknade" />

    <div class="space-y-5 p-4 sm:p-6">
        <PageHeader title="Odluke o naknadi" description="Globalne odluke koje definišu iznos naknade. Donošenje odluke ažurira aktivne korisnike i bilježi razlike isplata.">
            <template #actions>
                <Button @click="newOpen = true"><Plus class="size-4" /> Nova odluka</Button>
            </template>
        </PageHeader>

        <div class="rounded-xl border border-border/60 bg-card shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="border-b border-border/60 bg-muted/40 text-left text-xs uppercase tracking-wider text-muted-foreground">
                        <tr>
                            <th class="px-4 py-3">Broj odluke</th>
                            <th class="px-4 py-3">Datum odluke</th>
                            <th class="px-4 py-3">Važi od</th>
                            <th class="px-4 py-3 text-right">Iznos</th>
                            <th class="px-4 py-3">Opis</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border/60">
                        <tr v-for="o in odluke.data" :key="o.id" class="transition hover:bg-muted/40">
                            <td class="px-4 py-3 font-medium">{{ o.broj_odluke }}</td>
                            <td class="px-4 py-3">{{ formatDate(o.datum_odluke) }}</td>
                            <td class="px-4 py-3">{{ formatDate(o.vazi_od) }}</td>
                            <td class="px-4 py-3 text-right font-medium">{{ formatMoney(o.iznos) }}</td>
                            <td class="px-4 py-3 text-muted-foreground">{{ o.opis ?? '-' }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div v-if="odluke.data.length === 0" class="p-6">
                <EmptyState :icon="ScrollText" title="Nema odluka" />
            </div>
            <div class="px-4 pb-4">
                <Pagination :paginator="odluke" />
            </div>
        </div>

        <OdlukaNaknadeFormModal v-model:open="newOpen" />
    </div>
</template>
