<script setup>
import AppLayout from '../../../../Layouts/AppLayout.vue';
import PageHeader from '../../../../Components/App/PageHeader.vue';
import FlashMessage from '../../../../Components/App/FlashMessage.vue';
import InputError from '../../../../Components/InputError.vue';
import InputLabel from '../../../../Components/InputLabel.vue';
import FileUpload from '../../../../Components/App/FileUpload.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const form = useForm({
    title: '',
    slug: '',
    description: '',
    duration: '',
    level: '',
    cycle: '4th Cycle',
    image: null,
    is_active: true,
});

const submit = () => {
    form.post(route('app.web.courses.store'), {
        preserveScroll: true,
        forceFormData: true,
    });
};
</script>

<template>
    <AppLayout>
        <Head title="Create Course" />

        <FlashMessage />

        <PageHeader title="Create Course" subtitle="Add a new website course.">
            <template #actions>
                <Link :href="route('app.web.courses.index')" class="inline-flex items-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700">
                    Back to Courses
                </Link>
            </template>
        </PageHeader>

        <form @submit.prevent="submit" class="max-w-2xl">
            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <div class="space-y-6 px-6 py-5">
                    <div>
                        <InputLabel for="title" value="Title" />
                        <input id="title" v-model="form.title" type="text" required class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100 dark:placeholder-gray-400" />
                        <InputError class="mt-2" :message="form.errors.title" />
                    </div>

                    <div>
                        <InputLabel for="slug" value="Slug" />
                        <input id="slug" v-model="form.slug" type="text" placeholder="Leave blank to auto-generate" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100 dark:placeholder-gray-400" />
                        <InputError class="mt-2" :message="form.errors.slug" />
                    </div>

                    <div>
                        <InputLabel for="description" value="Description" />
                        <textarea id="description" v-model="form.description" rows="5" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100 dark:placeholder-gray-400"></textarea>
                        <InputError class="mt-2" :message="form.errors.description" />
                    </div>

                    <div class="grid gap-6 sm:grid-cols-3">
                        <div>
                            <InputLabel for="duration" value="Duration" />
                            <input id="duration" v-model="form.duration" type="text" placeholder="e.g. 6 months" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100 dark:placeholder-gray-400" />
                            <InputError class="mt-2" :message="form.errors.duration" />
                        </div>

                        <div>
                            <InputLabel for="level" value="Level" />
                            <input id="level" v-model="form.level" type="text" placeholder="e.g. Level 3" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100 dark:placeholder-gray-400" />
                            <InputError class="mt-2" :message="form.errors.level" />
                        </div>

                        <div>
                            <InputLabel for="cycle" value="Cycle" />
                            <input id="cycle" v-model="form.cycle" type="text" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100 dark:placeholder-gray-400" />
                            <InputError class="mt-2" :message="form.errors.cycle" />
                        </div>

                        <div>
                            <InputLabel for="image" value="Image" />
                            <FileUpload v-model="form.image" :max-size-mb="2" class="mt-1" />
                            <InputError class="mt-2" :message="form.errors.image" />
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
                    <Link :href="route('app.web.courses.index')" class="inline-flex items-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700">
                        Cancel
                    </Link>
                    <button type="submit" :disabled="form.processing" class="inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700 disabled:opacity-50">
                        Create Course
                    </button>
                </div>
            </div>
        </form>
    </AppLayout>
</template>
