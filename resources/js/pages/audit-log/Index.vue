<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { ScrollText } from 'lucide-vue-next';
import EmptyState from '@/components/admin/EmptyState.vue';
import PageHeader from '@/components/admin/PageHeader.vue';
import Pagination from '@/components/admin/Pagination.vue';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { useFilters } from '@/composables/useFilters';
import { formatDateTime } from '@/composables/useFormatters';
import type { Paginator } from '@/types/admin';

interface AuditLogItem {
    id: number;
    action: string;
    auditable_type: string;
    auditable_label: string;
    auditable_id: number;
    old_values?: Record<string, unknown> | null;
    new_values?: Record<string, unknown> | null;
    ip?: string | null;
    author: string;
    author_email?: string | null;
    created_at: string;
}

const props = defineProps<{
    logs: Paginator<AuditLogItem>;
    filters: { user_id?: string; action?: string; auditable_type?: string };
    users: { id: number; name: string }[];
    types: string[];
}>();

const { state, reset } = useFilters({
    user_id: props.filters.user_id ?? '',
    action: props.filters.action ?? '',
    auditable_type: props.filters.auditable_type ?? '',
});

function shortType(t: string): string {
    return t.split('\\').pop() ?? t;
}
</script>

<template>
    <Head title="Audit log" />

    <div class="space-y-5 p-4 sm:p-6">
        <PageHeader title="Audit log" description="Trag svih promjena na podacima sistema." />

        <div class="flex flex-wrap items-center gap-2 rounded-lg border border-border/60 bg-card p-3 shadow-sm">
            <Select v-model="state.action">
                <SelectTrigger class="w-40"><SelectValue placeholder="Sve akcije" /></SelectTrigger>
                <SelectContent>
                    <SelectItem value="created">Kreirano</SelectItem>
                    <SelectItem value="updated">Ažurirano</SelectItem>
                    <SelectItem value="deleted">Obrisano</SelectItem>
                    <SelectItem value="restored">Vraćeno</SelectItem>
                </SelectContent>
            </Select>
            <Select v-model="state.auditable_type">
                <SelectTrigger class="w-56"><SelectValue placeholder="Svi resursi" /></SelectTrigger>
                <SelectContent>
                    <SelectItem v-for="t in types" :key="t" :value="t">{{ shortType(t) }}</SelectItem>
                </SelectContent>
            </Select>
            <Select v-model="state.user_id">
                <SelectTrigger class="w-56"><SelectValue placeholder="Svi korisnici" /></SelectTrigger>
                <SelectContent>
                    <SelectItem v-for="u in users" :key="u.id" :value="String(u.id)">{{ u.name }}</SelectItem>
                </SelectContent>
            </Select>
            <button class="ml-auto text-xs text-muted-foreground underline" @click="reset">Resetuj filtere</button>
        </div>

        <div class="rounded-xl border border-border/60 bg-card shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="border-b border-border/60 bg-muted/40 text-left text-xs uppercase tracking-wider text-muted-foreground">
                        <tr>
                            <th class="px-4 py-3">Vrijeme</th>
                            <th class="px-4 py-3">Korisnik</th>
                            <th class="px-4 py-3">Akcija</th>
                            <th class="px-4 py-3">Resurs</th>
                            <th class="px-4 py-3">IP</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border/60">
                        <tr v-for="log in logs.data" :key="log.id" class="transition hover:bg-muted/40">
                            <td class="px-4 py-3 text-xs text-muted-foreground">{{ formatDateTime(log.created_at) }}</td>
                            <td class="px-4 py-3">
                                <p class="font-medium">{{ log.author }}</p>
                                <p v-if="log.author_email" class="text-xs text-muted-foreground">{{ log.author_email }}</p>
                            </td>
                            <td class="px-4 py-3 capitalize">{{ log.action }}</td>
                            <td class="px-4 py-3">{{ log.auditable_label }} #{{ log.auditable_id }}</td>
                            <td class="px-4 py-3 font-mono text-xs text-muted-foreground">{{ log.ip ?? '-' }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div v-if="logs.data.length === 0" class="p-6">
                <EmptyState :icon="ScrollText" title="Nema zapisa" />
            </div>
            <div class="px-4 pb-4">
                <Pagination :paginator="logs" />
            </div>
        </div>
    </div>
</template>
