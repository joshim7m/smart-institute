<script setup>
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
});

const form = useForm({
    document_name: '',
    file: null,
});

const submit = () => {
    form.post(route('app.institute.docs.store', props.institute.id), {
        forceFormData: true,
    });
};
</script>

<template>
    <AppLayout>
        <Head title="Add Legal Document" />

        <PageHeader title="Add Legal Document" :subtitle="institute.name">
            <template #actions>
                <Link
                    :href="route('app.institute.docs.index', institute.id)"
                    class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-700"
                >
                    Back to Documents
                </Link>
            </template>
        </PageHeader>

        <FlashMessage />

        <form @submit.prevent="submit">
            <Card title="Document Details">
                <div class="space-y-6">
                    <div>
                        <InputLabel for="document_name" value="Document Name" />
                        <TextInput
                            id="document_name"
                            type="text"
                            class="mt-1 block w-full max-w-lg"
                            v-model="form.document_name"
                            autofocus
                            placeholder="e.g. Trade License"
                        />
                        <InputError class="mt-2" :message="form.errors.document_name" />
                    </div>

                    <div>
                        <InputLabel for="file" value="File" />
                        <input
                            id="file"
                            type="file"
                            class="mt-1 block w-full max-w-lg text-sm text-gray-700 file:mr-4 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-indigo-600 hover:file:bg-indigo-100 dark:text-gray-300 dark:file:bg-indigo-500/10 dark:file:text-indigo-400 dark:hover:file:bg-indigo-500/20"
                            @input="form.file = $event.target.files[0]"
                        />
                        <InputError class="mt-2" :message="form.errors.file" />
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
                    Upload Document
                </PrimaryButton>
            </div>
        </form>
    </AppLayout>
</template>
