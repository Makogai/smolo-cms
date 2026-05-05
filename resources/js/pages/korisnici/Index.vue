<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { Pencil, Plus, Trash2, Users } from 'lucide-vue-next';
import { ref } from 'vue';
import ConfirmDialog from '@/components/admin/ConfirmDialog.vue';
import EmptyState from '@/components/admin/EmptyState.vue';
import FilterBar from '@/components/admin/FilterBar.vue';
import KorisnikFormModal from '@/components/admin/KorisnikFormModal.vue';
import PageHeader from '@/components/admin/PageHeader.vue';
import Pagination from '@/components/admin/Pagination.vue';
import StatusBadge from '@/components/admin/StatusBadge.vue';
import { Button } from '@/components/ui/button';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { useFilters } from '@/composables/useFilters';
import type { Korisnik, Paginator } from '@/types/admin';

const props = defineProps<{
    korisnici: Paginator<Korisnik>;
    filters: { search?: string; status?: string; opstina?: string };
    opstine: string[];
}>();

const { state, reset } = useFilters({
    search: props.filters.search ?? '',
    status: props.filters.status ?? '',
    opstina: props.filters.opstina ?? '',
});

const formOpen = ref(false);
const editing = ref<Korisnik | null>(null);
const deleteOpen = ref(false);
const toDelete = ref<Korisnik | null>(null);

function openCreate() {
    editing.value = null;
    formOpen.value = true;
}

function openEdit(k: Korisnik) {
    editing.value = k;
    formOpen.value = true;
}

function askDelete(k: Korisnik) {
    toDelete.value = k;
    deleteOpen.value = true;
}

function confirmDelete() {
    if (!toDelete.value) return;
    router.delete(`/korisnici/${toDelete.value.id}`, {
        preserveScroll: true,
        onFinish: () => {
            deleteOpen.value = false;
            toDelete.value = null;
        },
    });
}
</script>

<template>
    <Head title="Korisnici" />

    <div class="space-y-5 p-4 sm:p-6">
        <PageHeader title="Korisnici" description="Upravljanje korisnicima starosne naknade.">
            <template #actions>
                <Button @click="openCreate"><Plus class="size-4" /> Novi korisnik</Button>
            </template>
        </PageHeader>

        <FilterBar v-model:search="state.search" placeholder="Ime, prezime, JMBG, općina..." @reset="reset">
            <Select v-model="state.status">
                <SelectTrigger class="w-40"><SelectValue placeholder="Svi statusi" /></SelectTrigger>
                <SelectContent>
                    <SelectItem value="aktivan">Aktivan</SelectItem>
                    <SelectItem value="pasivan">Pasivan</SelectItem>
                </SelectContent>
            </Select>
            <Select v-model="state.opstina">
                <SelectTrigger class="w-48"><SelectValue placeholder="Sve općine" /></SelectTrigger>
                <SelectContent>
                    <SelectItem v-for="o in opstine" :key="o" :value="o">{{ o }}</SelectItem>
                </SelectContent>
            </Select>
        </FilterBar>

        <div class="rounded-xl border border-border/60 bg-card shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="border-b border-border/60 bg-muted/40 text-left text-xs uppercase tracking-wider text-muted-foreground">
                        <tr>
                            <th class="px-4 py-3 font-medium">Ime i prezime</th>
                            <th class="px-4 py-3 font-medium">JMBG</th>
                            <th class="px-4 py-3 font-medium">Općina</th>
                            <th class="px-4 py-3 font-medium">Status</th>
                            <th class="px-4 py-3 font-medium">Predmeti</th>
                            <th class="w-1 px-4 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border/60">
                        <tr v-for="k in korisnici.data" :key="k.id" class="transition hover:bg-muted/40">
                            <td class="px-4 py-3">
                                <Link :href="`/korisnici/${k.id}`" class="font-medium hover:underline">
                                    {{ k.ime }} {{ k.prezime }}
                                </Link>
                                <p class="text-xs text-muted-foreground">{{ k.adresa }}</p>
                            </td>
                            <td class="px-4 py-3 font-mono text-xs">{{ k.jmbg }}</td>
                            <td class="px-4 py-3">{{ k.opstina ?? '-' }}</td>
                            <td class="px-4 py-3"><StatusBadge :kod="k.status_korisnika" /></td>
                            <td class="px-4 py-3 text-muted-foreground">{{ k.predmeti_count ?? 0 }}</td>
                            <td class="px-4 py-3">
                                <div class="flex justify-end gap-1">
                                    <Button size="icon" variant="ghost" class="size-8" @click="openEdit(k)" title="Uredi">
                                        <Pencil class="size-4" />
                                    </Button>
                                    <Button size="icon" variant="ghost" class="size-8 text-destructive hover:bg-destructive/10" @click="askDelete(k)" title="Obriši">
                                        <Trash2 class="size-4" />
                                    </Button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div v-if="korisnici.data.length === 0" class="p-6">
                <EmptyState :icon="Users" title="Nema rezultata" description="Pokušajte resetovati filtere ili dodajte novog korisnika." />
            </div>
            <div class="px-4 pb-4">
                <Pagination :paginator="korisnici" />
            </div>
        </div>

        <KorisnikFormModal v-model:open="formOpen" :korisnik="editing" />
        <ConfirmDialog
            v-model:open="deleteOpen"
            title="Obrisati korisnika?"
            :description="`Korisnik ${toDelete?.ime ?? ''} ${toDelete?.prezime ?? ''} će biti označen kao obrisan (soft delete).`"
            confirm-label="Obriši"
            @confirm="confirmDelete"
        />
    </div>
</template>
