<script setup>
import { computed } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import PageHeader from '@/Components/App/PageHeader.vue';
import FlashMessage from '@/Components/App/FlashMessage.vue';
import Card from '@/Components/App/Card.vue';
import InputLabel from '@/Components/InputLabel.vue';
import InputError from '@/Components/InputError.vue';
import TextInput from '@/Components/TextInput.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';

const props = defineProps({
    institute: { type: Object, required: true },
    detail: { type: Object, default: null },
});

const detailData = computed(() => props.detail ?? props.institute.detail);

const form = useForm({
    name: props.institute.name,
    slug: props.institute.slug ?? '',
    phone: props.institute.phone ?? '',
    email: props.institute.email ?? '',
    address: props.institute.address ?? '',
    logo: props.institute.logo ?? '',
    website: props.institute.website ?? '',
    detail: {
        description: detailData.value?.description ?? '',
        established_date: detailData.value?.established_date ? String(detailData.value.established_date).slice(0, 10) : '',
        registration_number: detailData.value?.registration_number ?? '',
    },
});

const submit = () => {
    form.patch(route('app.institute.update', props.institute.id));
};
</script>

<template>
    <AppLayout>
        <Head :title="institute.name" />

        <PageHeader :title="institute.name" subtitle="Edit institute details">
            <template #actions>
                <Link
                    :href="route('app.institute.bank.index', institute.id)"
                    class="rounded-lg bg-gray-100 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-200 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-600"
                >
                    Bank Information
                </Link>
                <Link
                    :href="route('app.institute.docs.index', institute.id)"
                    class="rounded-lg bg-gray-100 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-200 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-600"
                >
                    Legal Documents
                </Link>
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
                        <TextInput id="name" type="text" class="mt-1 block w-full" v-model="form.name" autofocus />
                        <InputError class="mt-2" :message="form.errors.name" />
                    </div>

                    <div>
                        <InputLabel for="slug" value="Slug" />
                        <TextInput id="slug" type="text" class="mt-1 block w-full" v-model="form.slug" />
                        <InputError class="mt-2" :message="form.errors.slug" />
                    </div>

                    <div>
                        <InputLabel for="phone" value="Phone" />
                        <TextInput id="phone" type="text" class="mt-1 block w-full" v-model="form.phone" />
                        <InputError class="mt-2" :message="form.errors.phone" />
                    </div>

                    <div>
                        <InputLabel for="email" value="Email" />
                        <TextInput id="email" type="email" class="mt-1 block w-full" v-model="form.email" />
                        <InputError class="mt-2" :message="form.errors.email" />
                    </div>

                    <div>
                        <InputLabel for="logo" value="Logo" />
                        <TextInput id="logo" type="text" class="mt-1 block w-full" v-model="form.logo" />
                        <InputError class="mt-2" :message="form.errors.logo" />
                    </div>

                    <div>
                        <InputLabel for="website" value="Website" />
                        <TextInput id="website" type="url" class="mt-1 block w-full" v-model="form.website" />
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
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100"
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
                    Update Institute
                </PrimaryButton>
            </div>
        </form>
    </AppLayout>
</template>
