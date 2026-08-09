<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import PageHeader from '@/Components/App/PageHeader.vue';
import Card from '@/Components/App/Card.vue';
import TextInput from '@/Components/TextInput.vue';
import InputLabel from '@/Components/InputLabel.vue';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';

const props = defineProps({
    trainer: { type: Object, required: true },
});

const form = useForm({
    certificate_name: '',
    file_path: null,
});

const submit = () => {
    form.post(route('app.trainers.certificates.store', props.trainer.id));
};
</script>

<template>
    <AppLayout>
        <Head title="Add Certificate" />

        <PageHeader title="Add Certificate" :subtitle="trainer.user?.name ?? 'Trainer'">
            <template #actions>
                <Link :href="route('app.trainers.certificates.index', trainer.id)" class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700">
                    Back
                </Link>
            </template>
        </PageHeader>

        <Card>
            <form @submit.prevent="submit" class="space-y-6">
                <div>
                    <InputLabel for="certificate_name" value="Certificate Name" />
                    <TextInput id="certificate_name" v-model="form.certificate_name" type="text" class="mt-1 block w-full" autofocus />
                    <InputError :message="form.errors.certificate_name" class="mt-2" />
                </div>

                <div>
                    <InputLabel for="file_path" value="Certificate File" />
                    <input
                        id="file_path"
                        type="file"
                        class="mt-1 block w-full text-sm text-gray-700 file:mr-3 file:rounded-lg file:border-0 file:bg-indigo-600 file:px-4 file:py-2 file:text-sm file:font-medium file:text-white hover:file:bg-indigo-700 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100 dark:placeholder-gray-400"
                        @input="form.file_path = $event.target.files[0]"
                    />
                    <InputError :message="form.errors.file_path" class="mt-2" />
                </div>

                <PrimaryButton :disabled="form.processing">Save Certificate</PrimaryButton>
            </form>
        </Card>
    </AppLayout>
</template>
