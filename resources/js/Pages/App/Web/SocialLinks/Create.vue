<script setup>
import AppLayout from '../../../../Layouts/AppLayout.vue';
import PageHeader from '../../../../Components/App/PageHeader.vue';
import FlashMessage from '../../../../Components/App/FlashMessage.vue';
import InputError from '../../../../Components/InputError.vue';
import InputLabel from '../../../../Components/InputLabel.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const form = useForm({
    platform: '',
    url: '',
    icon: '',
});

const submit = () => {
    form.post(route('app.web.social-links.store'), {
        preserveScroll: true,
    });
};
</script>

<template>
    <AppLayout>
        <Head title="Add Social Link" />

        <FlashMessage />

        <PageHeader title="Add Social Link" subtitle="Add a new social media link.">
            <template #actions>
                <Link :href="route('app.web.social-links.index')" class="inline-flex items-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700">
                    Back to Social Links
                </Link>
            </template>
        </PageHeader>

        <form @submit.prevent="submit" class="max-w-xl">
            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <div class="space-y-6 px-6 py-5">
                    <div>
                        <InputLabel for="platform" value="Platform" />
                        <input id="platform" v-model="form.platform" type="text" required placeholder="e.g. Facebook, Twitter" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100 dark:placeholder-gray-400" />
                        <InputError class="mt-2" :message="form.errors.platform" />
                    </div>

                    <div>
                        <InputLabel for="url" value="URL" />
                        <input id="url" v-model="form.url" type="url" required placeholder="https://..." class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100 dark:placeholder-gray-400" />
                        <InputError class="mt-2" :message="form.errors.url" />
                    </div>

                    <div>
                        <InputLabel for="icon" value="Icon" />
                        <input id="icon" v-model="form.icon" type="text" placeholder="Icon class or name" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100 dark:placeholder-gray-400" />
                        <InputError class="mt-2" :message="form.errors.icon" />
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 border-t border-gray-200 bg-gray-50 px-6 py-4 dark:border-gray-700 dark:bg-gray-800/50">
                    <Link :href="route('app.web.social-links.index')" class="inline-flex items-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700">
                        Cancel
                    </Link>
                    <button type="submit" :disabled="form.processing" class="inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700 disabled:opacity-50">
                        Add Link
                    </button>
                </div>
            </div>
        </form>
    </AppLayout>
</template>
