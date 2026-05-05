<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { Banknote, FileCheck2, FileText, ScrollText, TrendingUp, Users } from 'lucide-vue-next';
import EmptyState from '@/components/admin/EmptyState.vue';
import PageHeader from '@/components/admin/PageHeader.vue';
import StatCard from '@/components/admin/StatCard.vue';
import StatusBadge from '@/components/admin/StatusBadge.vue';
import { formatDate, formatDateTime, formatMoney } from '@/composables/useFormatters';

interface Stats {
    aktivni_korisnici: number;
    ukupno_korisnika: number;
    otvoreni_predmeti: number;
    odobreni_ovog_mjeseca: number;
    ukupno_isplaceno: number;
    isplaceno_ovog_mjeseca: number;
}

interface PredmetItem {
    id: number;
    datum_podnosenja: string;
    korisnik?: { ime: string; prezime: string; jmbg: string };
    status?: { kod: string; naziv: string };
}

interface AuditItem {
    id: number;
    action: string;
    auditable: string;
    auditable_id: number;
    author: string;
    created_at: string;
}

defineProps<{
    stats: Stats;
    recentPredmeti: PredmetItem[];
    recentAudit: AuditItem[];
}>();
</script>

<template>
    <Head title="Početna" />

    <div class="space-y-6 p-4 sm:p-6">
        <PageHeader
            title="Dashboard"
            description="Pregled statusa starosne naknade i posljednjih aktivnosti."
        />

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            <StatCard label="Aktivni korisnici" :value="stats.aktivni_korisnici" :hint="`${stats.ukupno_korisnika} ukupno`" :icon="Users" tone="success" />
            <StatCard label="Otvoreni predmeti" :value="stats.otvoreni_predmeti" :icon="FileText" tone="info" />
            <StatCard label="Odobreni ovog mjeseca" :value="stats.odobreni_ovog_mjeseca" :icon="FileCheck2" tone="success" />
            <StatCard label="Ukupno isplaćeno" :value="formatMoney(stats.ukupno_isplaceno)" :icon="Banknote" />
            <StatCard label="Isplaćeno ovog mjeseca" :value="formatMoney(stats.isplaceno_ovog_mjeseca)" :icon="TrendingUp" tone="warning" />
            <StatCard label="Audit zapisa" :value="recentAudit.length" :icon="ScrollText" hint="Posljednje aktivnosti" />
        </div>

        <div class="grid gap-4 lg:grid-cols-2">
            <section class="rounded-xl border border-border/60 bg-card shadow-sm">
                <header class="flex items-center justify-between border-b border-border/60 px-4 py-3">
                    <h2 class="text-sm font-semibold">Posljednji predmeti</h2>
                    <Link href="/predmeti" class="text-xs text-primary hover:underline">Svi predmeti</Link>
                </header>
                <div v-if="recentPredmeti.length === 0" class="p-4">
                    <EmptyState :icon="FileText" title="Nema predmeta" description="Kreirajte prvi predmet za korisnika." />
                </div>
                <ul v-else class="divide-y divide-border/60">
                    <li v-for="p in recentPredmeti" :key="p.id" class="flex items-center justify-between gap-3 px-4 py-3 text-sm">
                        <div class="min-w-0">
                            <Link :href="`/predmeti/${p.id}`" class="block truncate font-medium hover:underline">
                                {{ p.korisnik?.ime }} {{ p.korisnik?.prezime }}
                            </Link>
                            <p class="text-xs text-muted-foreground">JMBG {{ p.korisnik?.jmbg }} · podnesen {{ formatDate(p.datum_podnosenja) }}</p>
                        </div>
                        <StatusBadge :kod="p.status?.kod" :label="p.status?.naziv" />
                    </li>
                </ul>
            </section>

            <section class="rounded-xl border border-border/60 bg-card shadow-sm">
                <header class="flex items-center justify-between border-b border-border/60 px-4 py-3">
                    <h2 class="text-sm font-semibold">Posljednje aktivnosti</h2>
                    <Link href="/audit-log" class="text-xs text-primary hover:underline">Audit log</Link>
                </header>
                <ul v-if="recentAudit.length" class="divide-y divide-border/60">
                    <li v-for="a in recentAudit" :key="a.id" class="px-4 py-3 text-sm">
                        <p class="font-medium">
                            <span class="capitalize">{{ a.action }}</span>
                            <span class="text-muted-foreground"> · {{ a.auditable }} #{{ a.auditable_id }}</span>
                        </p>
                        <p class="text-xs text-muted-foreground">{{ a.author }} · {{ formatDateTime(a.created_at) }}</p>
                    </li>
                </ul>
                <div v-else class="p-4">
                    <EmptyState :icon="ScrollText" title="Nema zabilježenih aktivnosti" />
                </div>
            </section>
        </div>
    </div>
</template>
