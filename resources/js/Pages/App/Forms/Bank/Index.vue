<script setup>
import AppLayout from '../../../../Layouts/AppLayout.vue';
import PageHeader from '../../../../Components/App/PageHeader.vue';
import Pagination from '../../../../Components/App/Pagination.vue';
import FlashMessage from '../../../../Components/App/FlashMessage.vue';
import { Head } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import { Eye, Download } from 'lucide-vue-next';
import ActionLink from '@/Components/App/ActionLink.vue';
import { formatDate } from '@/utils/date.js';
import { useDebouncedSearch } from '@/composables/useDebouncedSearch.js';

const props = defineProps({
    forms: Object,
    filters: { type: Object, default: () => ({}) },
    trades: { type: Array, default: () => [] },
});

const { search, onInput, applySearch } = useDebouncedSearch('app.forms.bank.index', props.filters?.search);
const tradeId = ref(props.filters?.trade_id ?? '');

const selected = ref(new Set());

const allSelected = computed(
    () => props.forms.data.length > 0 && props.forms.data.every((form) => selected.value.has(form.id)),
);
const someSelected = computed(() => selected.value.size > 0 && !allSelected.value);

const toggleRow = (id) => {
    const next = new Set(selected.value);
    next.has(id) ? next.delete(id) : next.add(id);
    selected.value = next;
};

const toggleAll = () => {
    const next = new Set(selected.value);
    const pageIds = props.forms.data.map((form) => form.id);
    if (allSelected.value) {
        pageIds.forEach((id) => next.delete(id));
    } else {
        pageIds.forEach((id) => next.add(id));
    }
    selected.value = next;
};

const clearSelection = () => {
    selected.value = new Set();
};

const onSearchInput = () => {
    clearSelection();
    onInput();
};

const setTrade = (event) => {
    tradeId.value = event.target.value;
    clearSelection();
    applySearch(tradeId.value ? { trade_id: tradeId.value } : {});
};

const exportUrl = computed(() => {
    const params = new URLSearchParams();
    if (selected.value.size > 0) {
        params.append('ids', [...selected.value].join(','));
    } else {
        if (tradeId.value) params.append('trade_id', tradeId.value);
        if (search.value) params.append('search', search.value);
    }
    return route('app.forms.bank.export') + (params.toString() ? '?' + params.toString() : '');
});
</script>

<template>
    <AppLayout>
        <Head title="Bank Information Forms" />

        <FlashMessage />

        <PageHeader title="Bank Information Forms" subtitle="Review student bank information submissions." />

        <div class="mb-4 flex flex-wrap items-center gap-2">
            <input
                type="search"
                v-model="search"
                @input="onSearchInput"
                placeholder="Search..."
                class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100 dark:placeholder-gray-400 sm:max-w-xs"
            />
            <select
                :value="tradeId"
                @change="setTrade"
                class="block rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100 sm:max-w-xs"
            >
                <option value="">All Trades</option>
                <option v-for="trade in trades" :key="trade.id" :value="trade.id">{{ trade.name }}</option>
            </select>
            <a
                :href="exportUrl"
                class="ml-auto inline-flex items-center gap-1.5 rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-100 dark:hover:bg-gray-700"
            >
                <Download class="h-4 w-4" />
                {{ selected.size > 0 ? `Export Selected (${selected.size})` : 'Export Excel' }}
            </a>
        </div>

        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-800">
                    <tr>
                        <th class="w-12 px-4 py-3">
                            <input
                                type="checkbox"
                                :checked="allSelected"
                                :indeterminate="someSelected"
                                @change="toggleAll"
                                class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900"
                                aria-label="Select all rows"
                            />
                        </th>
                        <th class="w-12 px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">#</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Student Name</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Phone</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Bank Name</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Account Number</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Submitted</th>
                            <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800 dark:text-gray-100">
                        <tr
                            v-for="(form, index) in forms.data"
                            :key="form.id"
                            :class="selected.has(form.id) ? 'bg-indigo-50 dark:bg-indigo-900/20' : ''"
                        >
                            <td class="px-4 py-3">
                                <input
                                    type="checkbox"
                                    :checked="selected.has(form.id)"
                                    @change="toggleRow(form.id)"
                                    class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900"
                                    :aria-label="`Select ${form.student_name}`"
                                />
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-500 dark:text-gray-400">{{ (forms.current_page - 1) * forms.per_page + index + 1 }}</td>
                            <td class="px-4 py-3 text-sm font-medium text-gray-900 dark:text-gray-100">{{ form.student_name }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ form.phone }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ form.bank_name }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ form.account_number }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ formatDate(form.created_at) }}</td>
                            <td class="px-4 py-3 text-right">
                                <ActionLink :href="route('app.forms.bank.show', form.id)" label="View" color="blue">
                                    <Eye class="h-4 w-4" />
                                </ActionLink>
                            </td>
                        </tr>
                        <tr v-if="forms.data.length === 0">
                            <td colspan="8" class="px-4 py-8 text-center text-sm text-gray-500 dark:text-gray-400">No bank information forms found.</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="border-t border-gray-200 px-4 py-3 dark:border-gray-700">
                <Pagination :links="forms.links" />
            </div>
        </div>
    </AppLayout>
</template>
