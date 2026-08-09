<script setup>
import AppLayout from '../../../Layouts/AppLayout.vue';
import PageHeader from '../../../Components/App/PageHeader.vue';
import FlashMessage from '../../../Components/App/FlashMessage.vue';
import InputError from '../../../Components/InputError.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    role: Object,
    permissions: Object,
});

const form = useForm({
    permissions: props.role.permissions.map((permission) => permission.name),
});

const submit = () => {
    form.patch(route('app.roles.update', props.role.id), {
        preserveScroll: true,
    });
};
</script>

<template>
    <AppLayout>
        <Head title="Edit Role" />

        <FlashMessage />

        <PageHeader title="Edit Role" :subtitle="`Role: ${role.name}`">
            <template #actions>
                <Link :href="route('app.roles.index')" class="inline-flex items-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700">
                    Back to Roles
                </Link>
            </template>
        </PageHeader>

        <form @submit.prevent="submit">
            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                    <h3 class="text-base font-semibold text-gray-900 dark:text-gray-100">Permissions</h3>
                    <p class="mt-1 text-sm text-gray-500">Select the permissions granted to this role.</p>
                </div>

                <div class="space-y-6 px-6 py-5">
                    <div v-for="(names, module) in permissions" :key="module" class="rounded-xl border border-gray-200 p-4 dark:border-gray-700">
                        <div class="mb-3 text-sm font-semibold capitalize text-gray-900 dark:text-gray-100">{{ module }}</div>
                        <div class="grid gap-2 sm:grid-cols-2 lg:grid-cols-3">
                            <label v-for="name in names" :key="name" class="flex items-center gap-2">
                                <input v-model="form.permissions" type="checkbox" :value="name" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" />
                                <span class="text-sm text-gray-700 dark:text-gray-300">{{ name }}</span>
                            </label>
                        </div>
                    </div>
                    <InputError :message="form.errors.permissions" />
                </div>

                <div class="flex items-center justify-end gap-3 border-t border-gray-200 bg-gray-50 px-6 py-4 dark:border-gray-700 dark:bg-gray-800/50">
                    <Link :href="route('app.roles.index')" class="inline-flex items-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700">
                        Cancel
                    </Link>
                    <button type="submit" :disabled="form.processing" class="inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700 disabled:opacity-50">
                        Update Role
                    </button>
                </div>
            </div>
        </form>
    </AppLayout>
</template>
