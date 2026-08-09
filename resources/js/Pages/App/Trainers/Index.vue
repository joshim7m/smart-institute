<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import PageHeader from '@/Components/App/PageHeader.vue';
import Card from '@/Components/App/Card.vue';
import Pagination from '@/Components/App/Pagination.vue';
import DeleteButton from '@/Components/App/DeleteButton.vue';
import FlashMessage from '@/Components/App/FlashMessage.vue';
import StatusBadge from '@/Components/App/StatusBadge.vue';
import { Eye, Pencil } from 'lucide-vue-next';
import ActionLink from '@/Components/App/ActionLink.vue';

const props = defineProps({
    trainers: { type: Object, required: true },
    filters: { type: Object, default: () => ({}) },
});

const search = ref(props.filters.search ?? '');

let timer;
const handleSearch = () => {
    clearTimeout(timer);
    timer = setTimeout(() => {
        router.get(route('app.trainers.index'), { search: search.value }, { preserveState: true, preserveScroll: true, replace: true });
    }, 300);
};
</script>

<template>
    <AppLayout>
        <Head title="Trainers" />

        <FlashMessage />

        <PageHeader title="Trainers" subtitle="Manage institute trainers">
            <template #actions>
                <Link
                    :href="route('app.trainers.create')"
                    class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700"
                >
                    Add New
                </Link>
            </template>
        </PageHeader>

        <Card>
            <div class="mb-4">
                <input
                    v-model="search"
                    type="search"
                    placeholder="Search trainers..."
                    class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100 dark:placeholder-gray-400 sm:max-w-xs"
                    @input="handleSearch"
                />
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-800/50">
                        <tr>
                            <th class="w-12 px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">#</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Name</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Phone</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Trade</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Qualification</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Status</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800 dark:text-gray-100">
                        <tr v-for="(trainer, index) in trainers.data" :key="trainer.id">
                            <td class="px-4 py-3 text-sm text-gray-500 dark:text-gray-400">{{ (trainers.current_page - 1) * trainers.per_page + index + 1 }}</td>
                            <td class="px-4 py-3 text-sm font-medium text-gray-900 dark:text-gray-100">{{ trainer.user?.name ?? '—' }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ trainer.user?.phone ?? '—' }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ trainer.trade?.name ?? '—' }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ trainer.qualification ?? '—' }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">
                                <StatusBadge :status="trainer.is_active ? 'active' : 'inactive'" />
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">
                                <div class="flex items-center gap-2">
                                    <ActionLink :href="route('app.trainers.show', trainer.id)" label="View" color="blue"><Eye class="h-4 w-4" /></ActionLink>
                                    <ActionLink :href="route('app.trainers.edit', trainer.id)" label="Edit" color="amber"><Pencil class="h-4 w-4" /></ActionLink>
                                    <DeleteButton :href="route('app.trainers.destroy', trainer.id)" />
                                </div>
                            </td>
                        </tr>
                        <tr v-if="trainers.data.length === 0">
                            <td colspan="7" class="px-4 py-3 text-sm text-gray-500 dark:text-gray-400">No trainers found.</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <Pagination :links="trainers.links" />
        </Card>
    </AppLayout>
</template>
