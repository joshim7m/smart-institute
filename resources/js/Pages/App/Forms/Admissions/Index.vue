<script setup>
import AppLayout from '../../../../Layouts/AppLayout.vue';
import PageHeader from '../../../../Components/App/PageHeader.vue';
import Pagination from '../../../../Components/App/Pagination.vue';
import FlashMessage from '../../../../Components/App/FlashMessage.vue';
import StatusBadge from '../../../../Components/App/StatusBadge.vue';
import { Head, router } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import { Eye, Download } from 'lucide-vue-next';
import ActionLink from '@/Components/App/ActionLink.vue';
import { formatDate } from '@/utils/date.js';

const props = defineProps({
    forms: Object,
    filters: Object,
    trades: Array,
});

const statusOptions = [
    { label: 'All', value: '' },
    { label: 'Pending', value: 'pending' },
    { label: 'Approved', value: 'approved' },
    { label: 'Rejected', value: 'rejected' },
];

const search = ref(props.filters?.search ?? '');
const status = ref(props.filters?.status ?? '');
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

let timer;
const applyFilters = () => {
    selected.value = new Set();
    router.get(
        route('app.forms.admissions.index'),
        {
            ...(status.value ? { status: status.value } : {}),
            ...(tradeId.value ? { trade_id: tradeId.value } : {}),
            ...(search.value ? { search: search.value } : {}),
        },
        { preserveState: true, preserveScroll: true, replace: true },
    );
};
const setStatus = (value) => {
    status.value = value;
    applyFilters();
};

const exportUrl = computed(() => {
    const params = new URLSearchParams();
    if (selected.value.size > 0) {
        params.append('ids', [...selected.value].join(','));
    } else {
        if (tradeId.value) params.append('trade_id', tradeId.value);
        if (status.value) params.append('status', status.value);
        if (search.value) params.append('search', search.value);
    }
    return route('app.forms.admissions.export') + (params.toString() ? '?' + params.toString() : '');
});
</script>

<template>
    <AppLayout>
        <Head title="Admission Applications" />

        <FlashMessage />

        <PageHeader title="Admission Applications" subtitle="Review and process student admission forms." />

        <div class="mb-4 flex flex-wrap items-center gap-2">
            <input
                type="search"
                v-model="search"
                @input="() => { clearTimeout(timer); timer = setTimeout(applyFilters, 300); }"
                placeholder="Search..."
                class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100 dark:placeholder-gray-400 sm:max-w-xs"
            />
            <select
                v-model="tradeId"
                @change="applyFilters"
                class="block rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100 sm:max-w-xs"
            >
                <option value="">All Trades</option>
                <option v-for="trade in trades" :key="trade.id" :value="trade.id">{{ trade.name }}</option>
            </select>
            <button
                v-for="option in statusOptions"
                :key="option.value"
                type="button"
                class="rounded-full px-4 py-1.5 text-sm font-medium transition"
                :class="status === option.value ? 'bg-indigo-600 text-white' : 'bg-white text-gray-700 border border-gray-300 hover:bg-gray-50 dark:bg-gray-800 dark:text-gray-100 dark:border-gray-600 dark:hover:bg-gray-700'"
                @click="setStatus(option.value)"
            >
                {{ option.label }}
            </button>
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
                                :aria-label="'Select all rows'"
                            />
                        </th>
                        <th class="w-12 px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">#</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Name</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Trade</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Guardian Mobile</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Submitted</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Status</th>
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
                                    :aria-label="`Select ${form.name}`"
                                />
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-500 dark:text-gray-400">{{ (forms.current_page - 1) * forms.per_page + index + 1 }}</td>
                            <td class="px-4 py-3 text-sm font-medium text-gray-900 dark:text-gray-100">{{ form.name }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ form.trade?.name || '—' }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ form.guardian_mobile || '—' }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ formatDate(form.created_at) }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">
                                <StatusBadge :status="form.status" />
                            </td>
                            <td class="px-4 py-3 text-right">
                                <ActionLink :href="route('app.forms.admissions.show', form.id)" label="View" color="blue">
                                    <Eye class="h-4 w-4" />
                                </ActionLink>
                            </td>
                        </tr>
                        <tr v-if="forms.data.length === 0">
                            <td colspan="8" class="px-4 py-8 text-center text-sm text-gray-500 dark:text-gray-400">No applications found.</td>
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
