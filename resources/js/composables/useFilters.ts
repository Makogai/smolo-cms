import { router } from '@inertiajs/vue3';
import { reactive, watch } from 'vue';

type Filters = Record<string, unknown>;

export function useFilters<T extends Filters>(initial: T, only?: string[]) {
    const state = reactive({ ...initial }) as T;
    let timeout: ReturnType<typeof setTimeout> | null = null;

    const trigger = (immediate = false) => {
        if (timeout) {
            clearTimeout(timeout);
            timeout = null;
        }

        const fire = () => {
            const params: Record<string, string | number | boolean> = {};
            for (const [k, v] of Object.entries(state as Record<string, unknown>)) {
                if (v !== '' && v !== null && v !== undefined) {
                    params[k] = v as string | number | boolean;
                }
            }
            router.get(window.location.pathname, params, {
                preserveState: true,
                preserveScroll: true,
                replace: true,
                only,
            });
        };

        if (immediate) {
            fire();
        } else {
            timeout = setTimeout(fire, 350);
        }
    };

    watch(state, () => trigger(false), { deep: true });

    const reset = () => {
        for (const key of Object.keys(state as Record<string, unknown>)) {
            (state as Record<string, unknown>)[key] = '';
        }
        trigger(true);
    };

    return { state, reset, trigger };
}
