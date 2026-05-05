<script setup lang="ts">
import { computed } from 'vue';

const props = defineProps<{
    kod?: string | null;
    label?: string;
}>();

const palette: Record<string, string> = {
    otvoren: 'bg-gray-100 text-gray-800 border-gray-200 dark:bg-gray-800/60 dark:text-gray-100 dark:border-gray-700',
    dopuna: 'bg-yellow-100 text-yellow-900 border-yellow-200 dark:bg-yellow-900/40 dark:text-yellow-100 dark:border-yellow-800',
    odobren: 'bg-emerald-100 text-emerald-900 border-emerald-200 dark:bg-emerald-900/40 dark:text-emerald-100 dark:border-emerald-800',
    odobreno: 'bg-emerald-100 text-emerald-900 border-emerald-200 dark:bg-emerald-900/40 dark:text-emerald-100 dark:border-emerald-800',
    odbijen: 'bg-red-100 text-red-900 border-red-200 dark:bg-red-900/40 dark:text-red-100 dark:border-red-800',
    odbijeno: 'bg-red-100 text-red-900 border-red-200 dark:bg-red-900/40 dark:text-red-100 dark:border-red-800',
    pasivan: 'bg-slate-200 text-slate-700 border-slate-300 dark:bg-slate-800 dark:text-slate-200 dark:border-slate-700',
    aktivan: 'bg-emerald-100 text-emerald-900 border-emerald-200 dark:bg-emerald-900/40 dark:text-emerald-100 dark:border-emerald-800',
    redovna: 'bg-sky-100 text-sky-900 border-sky-200 dark:bg-sky-900/40 dark:text-sky-100 dark:border-sky-800',
    razlika: 'bg-amber-100 text-amber-900 border-amber-200 dark:bg-amber-900/40 dark:text-amber-100 dark:border-amber-800',
    dodatna: 'bg-violet-100 text-violet-900 border-violet-200 dark:bg-violet-900/40 dark:text-violet-100 dark:border-violet-800',
    posta: 'bg-orange-100 text-orange-900 border-orange-200 dark:bg-orange-900/40 dark:text-orange-100 dark:border-orange-800',
    banka: 'bg-cyan-100 text-cyan-900 border-cyan-200 dark:bg-cyan-900/40 dark:text-cyan-100 dark:border-cyan-800',
    licna_karta: 'bg-blue-100 text-blue-900 border-blue-200 dark:bg-blue-900/40 dark:text-blue-100 dark:border-blue-800',
    uvjerenje: 'bg-teal-100 text-teal-900 border-teal-200 dark:bg-teal-900/40 dark:text-teal-100 dark:border-teal-800',
    izjava: 'bg-fuchsia-100 text-fuchsia-900 border-fuchsia-200 dark:bg-fuchsia-900/40 dark:text-fuchsia-100 dark:border-fuchsia-800',
    rjesenje: 'bg-emerald-100 text-emerald-900 border-emerald-200 dark:bg-emerald-900/40 dark:text-emerald-100 dark:border-emerald-800',
};

const tone = computed(() => palette[(props.kod ?? '').toString()] ?? palette.otvoren);

const niceLabel = computed(() => {
    if (props.label) return props.label;
    const k = (props.kod ?? '').toString();
    if (!k) return '';
    return k.charAt(0).toUpperCase() + k.slice(1).replace(/_/g, ' ');
});
</script>

<template>
    <span
        class="inline-flex items-center gap-1.5 rounded-full border px-2.5 py-0.5 text-xs font-medium"
        :class="tone"
    >
        <span class="size-1.5 rounded-full bg-current opacity-70" aria-hidden="true" />
        {{ niceLabel }}
    </span>
</template>
