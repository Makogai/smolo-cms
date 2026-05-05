<script setup lang="ts" generic="T">
import { Link } from '@inertiajs/vue3';
import { ChevronLeft, ChevronRight } from 'lucide-vue-next';
import type { Paginator } from '@/types/admin';

defineProps<{
    paginator: Paginator<T>;
}>();
</script>

<template>
    <div
        v-if="paginator.last_page > 1 || paginator.total > 0"
        class="flex flex-col-reverse items-center justify-between gap-3 border-t border-border/60 px-1 pt-3 sm:flex-row"
    >
        <p class="text-xs text-muted-foreground">
            Prikazano <span class="font-medium text-foreground">{{ paginator.from ?? 0 }}</span>
            - <span class="font-medium text-foreground">{{ paginator.to ?? 0 }}</span>
            od <span class="font-medium text-foreground">{{ paginator.total }}</span> zapisa
        </p>

        <nav v-if="paginator.last_page > 1" class="flex items-center gap-1">
            <template v-for="(link, i) in paginator.links" :key="`${link.label}-${i}`">
                <Link
                    v-if="link.url"
                    :href="link.url"
                    preserve-scroll
                    preserve-state
                    class="inline-flex h-8 min-w-8 items-center justify-center rounded-md border border-border/60 px-2 text-xs transition hover:bg-muted"
                    :class="link.active ? 'border-primary bg-primary text-primary-foreground hover:bg-primary' : 'text-muted-foreground'"
                >
                    <ChevronLeft v-if="i === 0" class="size-3.5" />
                    <ChevronRight v-else-if="i === paginator.links.length - 1" class="size-3.5" />
                    <span v-else>{{ link.label }}</span>
                </Link>
                <span
                    v-else
                    class="inline-flex h-8 min-w-8 items-center justify-center rounded-md border border-dashed border-border/40 px-2 text-xs text-muted-foreground/60"
                >
                    <ChevronLeft v-if="i === 0" class="size-3.5" />
                    <ChevronRight v-else-if="i === paginator.links.length - 1" class="size-3.5" />
                    <span v-else>{{ link.label }}</span>
                </span>
            </template>
        </nav>
    </div>
</template>
