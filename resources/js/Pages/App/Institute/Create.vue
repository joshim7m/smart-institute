<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import PageHeader from '@/Components/App/PageHeader.vue';
import FlashMessage from '@/Components/App/FlashMessage.vue';
import Card from '@/Components/App/Card.vue';
import InputLabel from '@/Components/InputLabel.vue';
import InputError from '@/Components/InputError.vue';
import TextInput from '@/Components/TextInput.vue';
import FileUpload from '@/Components/App/FileUpload.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';

const form = useForm({
    name: '',
    slug: '',
    phone: '',
    email: '',
    address: '',
    logo: null,
    website: '',
    detail: {
        description: '',
        established_date: '',
        registration_number: '',
    },
});

const submit = () => {
    form.post(route('app.institute.store'), {
        forceFormData: true,
    });
};
</script>

<template>
    <AppLayout>
        <Head title="Create Institute" />

        <PageHeader title="Create Institute" subtitle="Add a new institute profile">
            <template #actions>
                <Link
                    :href="route('app.institute.index')"
                    class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-700"
                >
                    Back to Institutes
                </Link>
            </template>
        </PageHeader>

        <FlashMessage />

        <form @submit.prevent="submit">
            <Card title="Basic Information" class="mb-6">
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <InputLabel for="name" value="Name" />
                        <TextInput
                            id="name"
                            type="text"
                            class="mt-1 block w-full"
                            v-model="form.name"
                            autofocus
                            placeholder="e.g. Smart Institute"
                        />
                        <InputError class="mt-2" :message="form.errors.name" />
                    </div>

                    <div>
                        <InputLabel for="slug" value="Slug" />
                        <TextInput id="slug" type="text" class="mt-1 block w-full" v-model="form.slug" placeholder="Auto-generated if empty" />
                        <InputError class="mt-2" :message="form.errors.slug" />
                    </div>

                    <div>
                        <InputLabel for="phone" value="Phone" />
                        <TextInput id="phone" type="text" class="mt-1 block w-full" v-model="form.phone" placeholder="e.g. 01700000000" />
                        <InputError class="mt-2" :message="form.errors.phone" />
                    </div>

                    <div>
                        <InputLabel for="email" value="Email" />
                        <TextInput id="email" type="email" class="mt-1 block w-full" v-model="form.email" placeholder="e.g. info@example.com" />
                        <InputError class="mt-2" :message="form.errors.email" />
                    </div>

                    <div>
                        <InputLabel for="logo" value="Logo" />
                        <FileUpload v-model="form.logo" class="mt-1" />
                        <InputError class="mt-2" :message="form.errors.logo" />
                    </div>

                    <div>
                        <InputLabel for="website" value="Website" />
                        <TextInput id="website" type="url" class="mt-1 block w-full" v-model="form.website" placeholder="https://example.com" />
                        <InputError class="mt-2" :message="form.errors.website" />
                    </div>

                    <div class="sm:col-span-2">
                        <InputLabel for="address" value="Address" />
                        <textarea
                            id="address"
                            rows="3"
                            v-model="form.address"
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100 dark:placeholder-gray-400"
                        ></textarea>
                        <InputError class="mt-2" :message="form.errors.address" />
                    </div>
                </div>
            </Card>

            <Card title="Detail Information">
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <InputLabel for="detail_description" value="Description" />
                        <textarea
                            id="detail_description"
                            rows="4"
                            v-model="form.detail.description"
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100 dark:placeholder-gray-400"
                        ></textarea>
                        <InputError class="mt-2" :message="form.errors['detail.description']" />
                    </div>

                    <div>
                        <InputLabel for="detail_established_date" value="Established Date" />
                        <input
                            id="detail_established_date"
                            type="date"
                            v-model="form.detail.established_date"
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100 dark:placeholder-gray-400"
                        />
                        <InputError class="mt-2" :message="form.errors['detail.established_date']" />
                    </div>

                    <div>
                        <InputLabel for="detail_registration_number" value="Registration Number" />
                        <TextInput
                            id="detail_registration_number"
                            type="text"
                            class="mt-1 block w-full"
                            v-model="form.detail.registration_number"
                        />
                        <InputError class="mt-2" :message="form.errors['detail.registration_number']" />
                    </div>
                </div>
            </Card>

            <div class="mt-6 flex items-center justify-end gap-3">
                <SecondaryButton type="button" @click="form.reset()">Reset</SecondaryButton>
                <PrimaryButton
                    class="!bg-indigo-600 hover:!bg-indigo-700 focus:!bg-indigo-700 active:!bg-indigo-800"
                    :class="{ 'opacity-25': form.processing }"
                    :disabled="form.processing"
                >
                    Create Institute
                </PrimaryButton>
            </div>
        </form>
    </AppLayout>
</template>
