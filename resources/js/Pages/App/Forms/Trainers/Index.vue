<script setup>
import AppLayout from '../../../../Layouts/AppLayout.vue';
import PageHeader from '../../../../Components/App/PageHeader.vue';
import Pagination from '../../../../Components/App/Pagination.vue';
import FlashMessage from '../../../../Components/App/FlashMessage.vue';
import StatusBadge from '../../../../Components/App/StatusBadge.vue';
import { Head, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import { Eye } from 'lucide-vue-next';
import ActionLink from '@/Components/App/ActionLink.vue';

const props = defineProps({
    forms: Object,
    filters: Object,
});

const statusOptions = [
    { label: 'All', value: '' },
    { label: 'Pending', value: 'pending' },
    { label: 'Approved', value: 'approved' },
    { label: 'Rejected', value: 'rejected' },
];

const search = ref(props.filters?.search ?? '');
const status = ref(props.filters?.status ?? '');

let timer;
const applyFilters = () => {
    router.get(
        route('app.forms.trainers.index'),
        {
            ...(status.value ? { status: status.value } : {}),
            ...(search.value ? { search: search.value } : {}),
        },
        { preserveState: true, preserveScroll: true, replace: true },
    );
};
const setStatus = (value) => {
    status.value = value;
    applyFilters();
};
</script>

<template>
    <AppLayout>
        <Head title="Trainer Applications" />

        <FlashMessage />

        <PageHeader title="Trainer Applications" subtitle="Review and process trainer application forms." />

        <div class="mb-4 flex flex-wrap items-center gap-2">
            <input
                type="search"
                v-model="search"
                @input="() => { clearTimeout(timer); timer = setTimeout(applyFilters, 300); }"
                placeholder="Search..."
                class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100 dark:placeholder-gray-400 sm:max-w-xs"
            />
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
        </div>

        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-800">
                        <tr>
                            <th class="w-12 px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">#</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Name</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Phone</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Trade</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Qualification</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Status</th>
                            <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800 dark:text-gray-100">
                        <tr v-for="(form, index) in forms.data" :key="form.id">
                            <td class="px-4 py-3 text-sm text-gray-500 dark:text-gray-400">{{ (forms.current_page - 1) * forms.per_page + index + 1 }}</td>
                            <td class="px-4 py-3 text-sm font-medium text-gray-900 dark:text-gray-100">{{ form.name }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ form.phone }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ form.trade?.name || '—' }}</td>
                            <td class="max-w-xs px-4 py-3 text-sm text-gray-600 dark:text-gray-300">
                                <span class="line-clamp-1">{{ form.qualification || '—' }}</span>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">
                                <StatusBadge :status="form.status" />
                            </td>
                            <td class="px-4 py-3 text-right">
                                <ActionLink :href="route('app.forms.trainers.show', form.id)" label="View" color="blue">
                                    <Eye class="h-4 w-4" />
                                </ActionLink>
                            </td>
                        </tr>
                        <tr v-if="forms.data.length === 0">
                            <td colspan="7" class="px-4 py-8 text-center text-sm text-gray-500 dark:text-gray-400">No applications found.</td>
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
