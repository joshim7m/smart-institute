<script setup>
import AppLayout from '../../../../Layouts/AppLayout.vue';
import PageHeader from '../../../../Components/App/PageHeader.vue';
import Card from '../../../../Components/App/Card.vue';
import FlashMessage from '../../../../Components/App/FlashMessage.vue';
import StatusBadge from '../../../../Components/App/StatusBadge.vue';
import Img from '../../../../Components/App/Img.vue';
import { Head, Link } from '@inertiajs/vue3';

const props = defineProps({
    form: Object,
});

const formatDate = (date) => (date ? new Date(date).toLocaleDateString() : '—');

const details = [
    { label: 'Name', value: props.form.name },
    { label: 'Name (Bengali)', value: props.form.name_bn },
    { label: 'Father Name', value: props.form.father_name },
    { label: 'Father Name (Bengali)', value: props.form.father_bn },
    { label: 'Mother Name', value: props.form.mother_name },
    { label: 'Mother Name (Bengali)', value: props.form.mother_bn },
    { label: 'Address', value: props.form.address },
    { label: 'Date of Birth', value: formatDate(props.form.date_of_birth) },
    { label: 'Religion', value: props.form.religion },
    { label: 'Nationality', value: props.form.nationality },
    { label: 'Guardian Mobile', value: props.form.guardian_mobile },
    { label: 'NID', value: props.form.nid },
    { label: 'Trade', value: props.form.trade?.name },
    { label: 'Submitted', value: formatDate(props.form.created_at) },
];

const images = [
    { label: 'Photo', src: props.form.photo_path },
    { label: 'NID', src: props.form.nid_path },
    { label: 'Signature', src: props.form.signature_path },
];
</script>

<template>
    <AppLayout>
        <Head title="Admission Application" />

        <FlashMessage />

        <PageHeader :title="`Application - ${form.name}`" subtitle="Admission application details.">
            <template #actions>
                <Link :href="route('app.forms.admissions.index')" class="inline-flex items-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700">
                    Back to Applications
                </Link>
            </template>
        </PageHeader>

        <div class="max-w-3xl space-y-6">
            <div class="flex items-center gap-3">
                <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Status:</span>
                <StatusBadge :status="form.status" />
            </div>

            <Card title="Applicant Details">
                <dl class="grid gap-x-6 gap-y-4 sm:grid-cols-2">
                    <div v-for="detail in details" :key="detail.label">
                        <dt class="text-xs font-semibold uppercase tracking-wider text-gray-500">{{ detail.label }}</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ detail.value || '—' }}</dd>
                    </div>
                </dl>
            </Card>

            <Card v-if="images.some((image) => image.src)" title="Documents">
                <div class="flex flex-wrap gap-6">
                    <div v-for="image in images" :key="image.label">
                        <div v-if="image.src">
                            <div class="mb-1 text-xs font-semibold uppercase tracking-wider text-gray-500">{{ image.label }}</div>
                            <Img :src="image.src" :alt="image.label" class="h-32 w-48 rounded-lg object-cover" />
                        </div>
                    </div>
                </div>
            </Card>

            <div v-if="form.status === 'pending'" class="flex flex-wrap items-center gap-3">
                <Link
                    :href="route('app.forms.admissions.approve', form.id)"
                    method="post"
                    as="button"
                    class="inline-flex items-center rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white hover:bg-green-700"
                >
                    Approve
                </Link>
                <Link
                    :href="route('app.forms.admissions.reject', form.id)"
                    method="post"
                    as="button"
                    class="inline-flex items-center rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-700"
                >
                    Reject
                </Link>
            </div>
        </div>
    </AppLayout>
</template>
