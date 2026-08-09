<script setup>
import AppLayout from '../../../Layouts/AppLayout.vue';
import PageHeader from '../../../Components/App/PageHeader.vue';
import Pagination from '../../../Components/App/Pagination.vue';
import FlashMessage from '../../../Components/App/FlashMessage.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    roles: Object,
});
</script>

<template>
    <AppLayout>
        <Head title="Roles" />

        <FlashMessage />

        <PageHeader title="Roles" subtitle="Manage roles and their permissions." />

        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-800/50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Name</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Permissions</th>
                            <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800 dark:text-gray-100">
                        <tr v-for="role in roles.data" :key="role.id">
                            <td class="px-4 py-3 text-sm font-medium text-gray-900 dark:text-gray-100">{{ role.name }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ role.permissions.length }}</td>
                            <td class="px-4 py-3 text-right">
                                <Link :href="route('app.roles.edit', role.id)" class="rounded-lg bg-indigo-50 px-3 py-1.5 text-xs font-semibold text-indigo-600 hover:bg-indigo-100 dark:bg-indigo-900/40 dark:text-indigo-300 dark:hover:bg-indigo-900/60">
                                    Edit
                                </Link>
                            </td>
                        </tr>
                        <tr v-if="roles.data.length === 0">
                            <td colspan="3" class="px-4 py-8 text-center text-sm text-gray-500">No roles found.</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="border-t border-gray-200 px-4 py-3 dark:border-gray-700">
                <Pagination :links="roles.links" />
            </div>
        </div>
    </AppLayout>
</template>
