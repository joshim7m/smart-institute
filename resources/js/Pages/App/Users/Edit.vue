<script setup>
import AppLayout from '../../../Layouts/AppLayout.vue';
import PageHeader from '../../../Components/App/PageHeader.vue';
import FlashMessage from '../../../Components/App/FlashMessage.vue';
import InputError from '../../../Components/InputError.vue';
import InputLabel from '../../../Components/InputLabel.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    user: Object,
    roles: Array,
});

const form = useForm({
    name: props.user.name,
    phone: props.user.phone,
    password: '',
    password_confirmation: '',
    role: props.user.roles?.[0]?.id ?? '',
    user_type: props.user.user_type,
    is_active: props.user.is_active,
});

const submit = () => {
    form.patch(route('app.users.update', props.user.id), {
        preserveScroll: true,
    });
};
</script>

<template>
    <AppLayout>
        <Head title="Edit User" />

        <FlashMessage />

        <PageHeader title="Edit User" subtitle="Update user details and role.">
            <template #actions>
                <Link :href="route('app.users.index')" class="inline-flex items-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-100 dark:hover:bg-gray-700">
                    Back to Users
                </Link>
            </template>
        </PageHeader>

        <form @submit.prevent="submit" class="max-w-2xl">
            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100">
                <div class="space-y-6 px-6 py-5">
                    <div>
                        <InputLabel for="name" value="Name" />
                        <input id="name" v-model="form.name" type="text" required class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100 dark:placeholder-gray-400" />
                        <InputError class="mt-2" :message="form.errors.name" />
                    </div>

                    <div>
                        <InputLabel for="phone" value="Phone" />
                        <input id="phone" v-model="form.phone" type="text" required placeholder="01XXXXXXXXX" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100 dark:placeholder-gray-400" />
                        <InputError class="mt-2" :message="form.errors.phone" />
                    </div>

                    <div>
                        <InputLabel for="password" value="Password" />
                        <input id="password" v-model="form.password" type="password" autocomplete="new-password" placeholder="Leave blank to keep current password" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100 dark:placeholder-gray-400" />
                        <InputError class="mt-2" :message="form.errors.password" />
                    </div>

                    <div>
                        <InputLabel for="password_confirmation" value="Confirm Password" />
                        <input id="password_confirmation" v-model="form.password_confirmation" type="password" autocomplete="new-password" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100 dark:placeholder-gray-400" />
                        <InputError class="mt-2" :message="form.errors.password_confirmation" />
                    </div>

                    <div class="grid gap-6 sm:grid-cols-2">
                        <div>
                            <InputLabel for="role" value="Role" />
                            <select id="role" v-model="form.role" required class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100 dark:placeholder-gray-400">
                                <option value="" disabled>Select a role</option>
                                <option v-for="role in roles" :key="role.id" :value="role.id">{{ role.name }}</option>
                            </select>
                            <InputError class="mt-2" :message="form.errors.role" />
                        </div>

                        <div>
                            <InputLabel for="user_type" value="User Type" />
                            <select id="user_type" v-model="form.user_type" required class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100 dark:placeholder-gray-400">
                                <option value="admin">Admin</option>
                                <option value="manager">Manager</option>
                                <option value="trainer">Trainer</option>
                            </select>
                            <InputError class="mt-2" :message="form.errors.user_type" />
                        </div>
                    </div>

                    <div>
                        <label class="flex items-center gap-2">
                            <input v-model="form.is_active" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900" />
                            <span class="text-sm text-gray-700 dark:text-gray-300">Active</span>
                        </label>
                        <InputError class="mt-2" :message="form.errors.is_active" />
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 border-t border-gray-200 bg-gray-50 px-6 py-4 dark:border-gray-700 dark:bg-gray-800/50">
                    <Link :href="route('app.users.index')" class="inline-flex items-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-100 dark:hover:bg-gray-700">
                        Cancel
                    </Link>
                    <button type="submit" :disabled="form.processing" class="inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700 disabled:opacity-50">
                        Update User
                    </button>
                </div>
            </div>
        </form>
    </AppLayout>
</template>
