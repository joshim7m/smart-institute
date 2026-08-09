import { ref } from 'vue';
import { router } from '@inertiajs/vue3';

export const useDebouncedSearch = (name, initial = '') => {
    const search = ref(initial ?? '');
    let timer = null;

    const applySearch = (params = {}) => {
        router.get(
            route(name),
            { ...params, search: search.value },
            { preserveState: true, preserveScroll: true, replace: true },
        );
    };

    const onInput = () => {
        clearTimeout(timer);
        timer = setTimeout(applySearch, 300);
    };

    return { search, onInput, applySearch };
};
