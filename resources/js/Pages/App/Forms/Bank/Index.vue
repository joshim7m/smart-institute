<script setup>
import AppLayout from '../../../../Layouts/AppLayout.vue';
import PageHeader from '../../../../Components/App/PageHeader.vue';
import Pagination from '../../../../Components/App/Pagination.vue';
import FlashMessage from '../../../../Components/App/FlashMessage.vue';
import { Head } from '@inertiajs/vue3';
import { Eye } from 'lucide-vue-next';
import ActionLink from '@/Components/App/ActionLink.vue';
import { formatDate } from '@/utils/date.js';
import { useDebouncedSearch } from '@/composables/useDebouncedSearch.js';

const props = defineProps({
    forms: Object,
    filters: { type: Object, default: () => ({}) },
});

const { search, onInput } = useDebouncedSearch('app.forms.bank.index', props.filters?.search);
</script>

<template>
    <AppLayout>
        <Head title="Bank Information Forms" />

        <FlashMessage />

        <PageHeader title="Bank Information Forms" subtitle="Review student bank information submissions." />

        <div class="mb-4">
            <input
                type="search"
                v-model="search"
                @input="onInput"
                placeholder="Search..."
                class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100 dark:placeholder-gray-400 sm:max-w-xs"
            />
        </div>

        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-800">
                        <tr>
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
                        <tr v-for="(form, index) in forms.data" :key="form.id">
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
                            <td colspan="7" class="px-4 py-8 text-center text-sm text-gray-500 dark:text-gray-400">No bank information forms found.</td>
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
