<script setup>
import AppLayout from '../../../Layouts/AppLayout.vue';
import PageHeader from '../../../Components/App/PageHeader.vue';
import Card from '../../../Components/App/Card.vue';
import FlashMessage from '../../../Components/App/FlashMessage.vue';
import InputError from '../../../Components/InputError.vue';
import InputLabel from '../../../Components/InputLabel.vue';
import { Head, useForm } from '@inertiajs/vue3';

const props = defineProps({
    user: Object,
});

const form = useForm({
    name: props.user.name,
    phone: props.user.phone,
    photo: props.user.user_detail?.photo ?? '',
    current_password: '',
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.patch(route('app.profile.update'), {
        preserveScroll: true,
        onSuccess: () => form.reset('current_password', 'password', 'password_confirmation'),
    });
};
</script>

<template>
    <AppLayout>
        <Head title="My Profile" />

        <FlashMessage />

        <PageHeader title="My Profile" subtitle="Update your profile information and password." />

        <form @submit.prevent="submit" class="max-w-2xl space-y-6">
            <Card title="Profile Information">
                <div class="space-y-6">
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
                        <InputLabel for="photo" value="Photo" />
                        <input id="photo" v-model="form.photo" type="text" placeholder="Path to profile photo" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100 dark:placeholder-gray-400" />
                        <InputError class="mt-2" :message="form.errors.photo" />
                    </div>
                </div>
            </Card>

            <Card title="Update Password">
                <div class="space-y-6">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Leave the password fields blank to keep your current password.</p>

                    <div>
                        <InputLabel for="current_password" value="Current Password" />
                        <input id="current_password" v-model="form.current_password" type="password" autocomplete="current-password" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100 dark:placeholder-gray-400" />
                        <InputError class="mt-2" :message="form.errors.current_password" />
                    </div>

                    <div>
                        <InputLabel for="password" value="New Password" />
                        <input id="password" v-model="form.password" type="password" autocomplete="new-password" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100 dark:placeholder-gray-400" />
                        <InputError class="mt-2" :message="form.errors.password" />
                    </div>

                    <div>
                        <InputLabel for="password_confirmation" value="Confirm New Password" />
                        <input id="password_confirmation" v-model="form.password_confirmation" type="password" autocomplete="new-password" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100 dark:placeholder-gray-400" />
                        <InputError class="mt-2" :message="form.errors.password_confirmation" />
                    </div>
                </div>
            </Card>

            <div class="flex justify-end">
                <button type="submit" :disabled="form.processing" class="inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700 disabled:opacity-50">
                    Save Changes
                </button>
            </div>
        </form>
    </AppLayout>
</template>
