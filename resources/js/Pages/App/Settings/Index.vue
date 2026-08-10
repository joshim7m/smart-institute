<script setup>
import { computed, ref } from 'vue';
import { Head, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import PageHeader from '@/Components/App/PageHeader.vue';
import FlashMessage from '@/Components/App/FlashMessage.vue';
import Card from '@/Components/App/Card.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import FileUpload from '@/Components/App/FileUpload.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';

const props = defineProps({
    settings: { type: Array, default: () => [] },
});

const findValue = (name) => props.settings.find((setting) => setting.name === name)?.value ?? '';

const siteName = ref(findValue('site_name'));
const copyrightText = ref(findValue('copyright_text'));
const logoPreview = computed(() => findValue('site_logo'));
const faviconPreview = computed(() => findValue('site_favicon'));

const sitePhone = ref(findValue('site_phone'));
const siteEmail = ref(findValue('site_email'));
const siteAddress = ref(findValue('site_address'));
const siteDescription = ref(findValue('site_description'));

const form = useForm({
    settings: [],
    logo: null,
    favicon: null,
});

const submit = () => {
    form.settings = [
        { name: 'site_name', value: siteName.value },
        { name: 'copyright_text', value: copyrightText.value },
        { name: 'site_phone', value: sitePhone.value },
        { name: 'site_email', value: siteEmail.value },
        { name: 'site_address', value: siteAddress.value },
        { name: 'site_description', value: siteDescription.value },
    ];

    form.post(route('app.settings.update'), {
        preserveScroll: true,
        forceFormData: true,
    });
};
</script>

<template>
    <AppLayout>
        <Head title="Settings" />

        <FlashMessage />

        <PageHeader title="Settings" subtitle="Manage branding and contact information shown on the public website." />

        <form @submit.prevent="submit">
            <Card class="mb-6">
                <template #header>
                    <div>
                        <h3 class="text-base font-semibold text-gray-900 dark:text-gray-100">Branding</h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            Logo and favicon used across the public website.
                        </p>
                    </div>
                </template>

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <InputLabel for="logo" value="Logo" />
                        <FileUpload v-model="form.logo" :preview="logoPreview" :max-size-mb="2" class="mt-1" />
                    </div>
                    <div>
                        <InputLabel for="favicon" value="Favicon" />
                        <FileUpload v-model="form.favicon" :preview="faviconPreview" :max-size-mb="0.5" class="mt-1" />
                    </div>
                </div>

                <div class="mt-6 grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <InputLabel for="site_name" value="Site Name" />
                        <TextInput id="site_name" type="text" class="mt-1 block w-full" v-model="siteName" />
                    </div>
                    <div>
                        <InputLabel for="copyright_text" value="Copyright Text" />
                        <input
                            id="copyright_text"
                            type="text"
                            v-model="copyrightText"
                            placeholder="© 2026 Smart Institute. All rights reserved."
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100 dark:placeholder-gray-400"
                        />
                    </div>
                </div>
            </Card>

            <Card class="mb-6">
                <template #header>
                    <div>
                        <h3 class="text-base font-semibold text-gray-900 dark:text-gray-100">Contact &amp; Details</h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            Contact information and details shown on the public website.
                        </p>
                    </div>
                </template>

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <InputLabel for="site_phone" value="Phone" />
                        <TextInput id="site_phone" type="tel" class="mt-1 block w-full" v-model="sitePhone" />
                    </div>
                    <div>
                        <InputLabel for="site_email" value="Email" />
                        <TextInput id="site_email" type="email" class="mt-1 block w-full" v-model="siteEmail" />
                    </div>
                    <div>
                        <InputLabel for="site_address" value="Address" />
                        <TextInput id="site_address" type="text" class="mt-1 block w-full" v-model="siteAddress" />
                    </div>
                    <div>
                        <InputLabel for="site_description" value="Description" />
                        <textarea
                            id="site_description"
                            rows="3"
                            v-model="siteDescription"
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100 dark:placeholder-gray-400"
                        ></textarea>
                    </div>
                </div>

                <div class="mt-6 flex items-center justify-end gap-3 border-t border-gray-100 pt-4 dark:border-gray-700">
                    <PrimaryButton
                        class="!bg-indigo-600 hover:!bg-indigo-700 focus:!bg-indigo-700 active:!bg-indigo-800"
                        :class="{ 'opacity-25': form.processing }"
                        :disabled="form.processing"
                    >
                        Save Settings
                    </PrimaryButton>
                </div>
            </Card>
        </form>
    </AppLayout>
</template>
