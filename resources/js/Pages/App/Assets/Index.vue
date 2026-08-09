<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { Pencil } from 'lucide-vue-next';
import AppLayout from '@/Layouts/AppLayout.vue';
import PageHeader from '@/Components/App/PageHeader.vue';
import FlashMessage from '@/Components/App/FlashMessage.vue';
import Pagination from '@/Components/App/Pagination.vue';
import DeleteButton from '@/Components/App/DeleteButton.vue';
import ActionLink from '@/Components/App/ActionLink.vue';
import { formatDate } from '@/utils/date.js';
import { useDebouncedSearch } from '@/composables/useDebouncedSearch.js';

const props = defineProps({
    assets: { type: Object, required: true },
    filters: { type: Object, default: () => ({}) },
});

const { search, onInput } = useDebouncedSearch('app.assets.index', props.filters?.search);

const formatMoney = (value) =>
    value === null || value === undefined || value === ''
        ? '—'
        : Number(value).toLocaleString(undefined, { maximumFractionDigits: 2 });
</script>

<template>
    <AppLayout>
        <Head title="Assets" />

        <PageHeader title="Assets" subtitle="Manage institute assets and equipment">
            <template #actions>
                <Link
                    :href="route('app.assets.create')"
                    class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700"
                >
                    Add New Asset
                </Link>
            </template>
        </PageHeader>

        <FlashMessage />

        <div class="rounded-xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100">
            <div class="border-b border-gray-200 px-4 py-3 dark:border-gray-700">
                <div class="max-w-sm">
                    <input
                        v-model="search"
                        type="text"
                        placeholder="Search by name..."
                        class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100 dark:placeholder-gray-400"
                        @input="onInput"
                    />
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-800/50">
                        <tr>
                            <th class="w-12 px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">#</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Name</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Type</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Quantity</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Purchase Price</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Current Value</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Date Purchased</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800 dark:text-gray-100">
                        <tr v-for="(asset, index) in assets.data" :key="asset.id">
                            <td class="px-4 py-3 text-sm text-gray-500 dark:text-gray-400">{{ (assets.current_page - 1) * assets.per_page + index + 1 }}</td>
                            <td class="px-4 py-3 text-sm font-medium text-gray-900 dark:text-gray-100">{{ asset.name }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ asset.type || '—' }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ asset.quantity }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ formatMoney(asset.purchase_price) }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ formatMoney(asset.current_value) }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ formatDate(asset.purchase_date) }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">
                                <div class="flex items-center gap-2">
                                    <ActionLink :href="route('app.assets.edit', asset.id)" label="Edit" color="amber"><Pencil class="h-4 w-4" /></ActionLink>
                                    <DeleteButton :href="route('app.assets.destroy', asset.id)" />
                                </div>
                            </td>
                        </tr>
                        <tr v-if="!assets.data.length">
                            <td colspan="8" class="px-4 py-8 text-center text-sm text-gray-500 dark:text-gray-400">No assets found.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <Pagination :links="assets.links" />
    </AppLayout>
</template>
