<script setup>
import AppLayout from '../../../Layouts/AppLayout.vue';
import PageHeader from '../../../Components/App/PageHeader.vue';
import Pagination from '../../../Components/App/Pagination.vue';
import DeleteButton from '../../../Components/App/DeleteButton.vue';
import FlashMessage from '../../../Components/App/FlashMessage.vue';
import StatusBadge from '../../../Components/App/StatusBadge.vue';
import { Head, Link } from '@inertiajs/vue3';
import { Pencil } from 'lucide-vue-next';
import ActionLink from '@/Components/App/ActionLink.vue';
import { useDebouncedSearch } from '@/composables/useDebouncedSearch.js';

const props = defineProps({
    users: Object,
    filters: Object,
});

const { search, onInput } = useDebouncedSearch('app.users.index', props.filters?.search);
</script>

<template>
    <AppLayout>
        <Head title="Users" />

        <FlashMessage />

        <PageHeader title="Users" subtitle="Manage system users and their roles.">
            <template #actions>
                <Link :href="route('app.users.create')" class="inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
                    Add User
                </Link>
            </template>
        </PageHeader>

        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100">
            <div class="border-b border-gray-200 px-4 py-3 dark:border-gray-700">
                <div class="max-w-sm">
                    <input
                        v-model="search"
                        type="text"
                        placeholder="Search by name or phone..."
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
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Phone</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Type</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Roles</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Status</th>
                            <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800 dark:text-gray-100">
                        <tr v-for="(user, index) in users.data" :key="user.id">
                            <td class="px-4 py-3 text-sm text-gray-500 dark:text-gray-400">{{ (users.current_page - 1) * users.per_page + index + 1 }}</td>
                            <td class="px-4 py-3 text-sm font-medium text-gray-900 dark:text-gray-100">{{ user.name }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ user.phone }}</td>
                            <td class="px-4 py-3 text-sm capitalize text-gray-900 dark:text-gray-100">{{ user.user_type }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ user.roles.map((role) => role.name).join(', ') }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">
                                <StatusBadge :status="user.is_active ? 'active' : 'inactive'" />
                            </td>
                            <td class="px-4 py-3 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <ActionLink :href="route('app.users.edit', user.id)" label="Edit" color="amber"><Pencil class="h-4 w-4" /></ActionLink>
                                    <DeleteButton :href="route('app.users.destroy', user.id)" />
                                </div>
                            </td>
                        </tr>
                        <tr v-if="users.data.length === 0">
                            <td colspan="7" class="px-4 py-8 text-center text-sm text-gray-500 dark:text-gray-400">No users found.</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="border-t border-gray-200 px-4 py-3 dark:border-gray-700">
                <Pagination :links="users.links" />
            </div>
        </div>
    </AppLayout>
</template>
