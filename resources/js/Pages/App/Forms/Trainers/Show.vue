<script setup>
import AppLayout from '../../../../Layouts/AppLayout.vue';
import PageHeader from '../../../../Components/App/PageHeader.vue';
import Card from '../../../../Components/App/Card.vue';
import FlashMessage from '../../../../Components/App/FlashMessage.vue';
import StatusBadge from '../../../../Components/App/StatusBadge.vue';
import { Head, Link } from '@inertiajs/vue3';
import { BookOpen, CircleCheck, CircleX, Clock, FileImage, Mail, MapPin, Phone } from 'lucide-vue-next';
import { formatDate } from '@/utils/date.js';

const props = defineProps({
    form: Object,
});

const docUrl = (src) => {
    if (!src) return '';
    return src.startsWith('http') || src.startsWith('/') ? src : '/storage/' + src;
};

const personalDetails = [
    { label: 'Date of Birth', value: props.form.date_of_birth ? formatDate(props.form.date_of_birth) : '' },
    { label: 'NID Number', value: props.form.nid },
    { label: 'Qualification', value: props.form.qualification },
    { label: 'Experience', value: props.form.experience },
];

const documents = [
    { label: 'Photo', src: props.form.photo_path, contain: false },
    { label: 'NID Document', src: props.form.nid_path, contain: false },
    { label: 'Signature', src: props.form.signature_path, contain: true },
];
</script>

<template>
    <AppLayout>
        <Head title="Trainer Application" />

        <FlashMessage />

        <PageHeader title="Trainer Application" :subtitle="`Application #${form.id}`">
            <template #actions>
                <Link
                    :href="route('app.forms.trainers.index')"
                    class="inline-flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700"
                >
                    Back to Applications
                </Link>
            </template>
        </PageHeader>

        <div class="max-w-6xl space-y-6">
            <!-- Profile header -->
            <Card>
                <div class="flex flex-col gap-6 sm:flex-row sm:items-center">
                    <img
                        v-if="form.photo_path"
                        :src="docUrl(form.photo_path)"
                        :alt="form.name"
                        class="h-24 w-24 shrink-0 rounded-2xl object-cover ring-2 ring-indigo-500/20"
                    />
                    <div
                        v-else
                        class="flex h-24 w-24 shrink-0 items-center justify-center rounded-2xl bg-indigo-50 text-2xl font-bold text-indigo-600 dark:bg-indigo-500/10 dark:text-indigo-300"
                    >
                        {{ form.name?.[0]?.toUpperCase() || '?' }}
                    </div>

                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-3">
                            <h2 class="text-xl font-bold text-gray-900 dark:text-gray-100">{{ form.name }}</h2>
                            <StatusBadge :status="form.status" />
                        </div>
                        <div class="mt-3 flex flex-wrap items-center gap-2">
                            <span
                                class="inline-flex items-center gap-1.5 rounded-full bg-indigo-50 px-3 py-1 text-xs font-medium text-indigo-700 dark:bg-indigo-500/10 dark:text-indigo-300"
                            >
                                <BookOpen class="h-3.5 w-3.5" />
                                {{ form.trade?.name || 'No trade selected' }}
                            </span>
                            <span
                                class="inline-flex items-center gap-1.5 rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-600 dark:bg-gray-700 dark:text-gray-300"
                            >
                                <Clock class="h-3.5 w-3.5" />
                                Applied {{ formatDate(form.created_at) }}
                            </span>
                        </div>
                    </div>

                    <div v-if="form.status === 'pending'" class="flex shrink-0 flex-wrap gap-3">
                        <Link
                            :href="route('app.forms.trainers.approve', form.id)"
                            method="post"
                            as="button"
                            class="inline-flex items-center gap-2 rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-green-700"
                        >
                            <CircleCheck class="h-4 w-4" />
                            Approve
                        </Link>
                        <Link
                            :href="route('app.forms.trainers.reject', form.id)"
                            method="post"
                            as="button"
                            class="inline-flex items-center gap-2 rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-red-700"
                        >
                            <CircleX class="h-4 w-4" />
                            Reject
                        </Link>
                    </div>
                </div>
            </Card>

            <div class="grid gap-6 lg:grid-cols-3">
                <!-- Applicant details -->
                <Card title="Applicant Details" class="lg:col-span-2">
                    <dl class="grid gap-x-8 gap-y-5 sm:grid-cols-2">
                        <div v-for="detail in personalDetails" :key="detail.label">
                            <dt class="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">{{ detail.label }}</dt>
                            <dd class="mt-1 text-sm font-medium text-gray-900 dark:text-gray-100">{{ detail.value || '—' }}</dd>
                        </div>
                    </dl>

                    <div class="mt-5 border-t border-gray-100 pt-5 dark:border-gray-700">
                        <dt class="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Address</dt>
                        <dd class="mt-1.5 flex items-start gap-2 text-sm font-medium text-gray-900 dark:text-gray-100">
                            <MapPin class="mt-0.5 h-4 w-4 shrink-0 text-indigo-500" />
                            {{ form.address || '—' }}
                        </dd>
                    </div>

                    <div class="mt-5 grid gap-5 border-t border-gray-100 pt-5 dark:border-gray-700 sm:grid-cols-2">
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Phone</dt>
                            <dd class="mt-1.5 flex items-center gap-2 text-sm font-medium text-gray-900 dark:text-gray-100">
                                <Phone class="h-4 w-4 shrink-0 text-indigo-500" />
                                {{ form.phone || '—' }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Email</dt>
                            <dd class="mt-1.5 flex items-center gap-2 text-sm font-medium text-gray-900 dark:text-gray-100">
                                <Mail class="h-4 w-4 shrink-0 text-indigo-500" />
                                {{ form.email || '—' }}
                            </dd>
                        </div>
                    </div>
                </Card>

                <!-- Application info -->
                <div class="space-y-6">
                    <Card title="Application Info">
                        <dl class="space-y-4">
                            <div class="flex items-center justify-between gap-4">
                                <dt class="text-sm text-gray-500 dark:text-gray-400">Status</dt>
                                <dd><StatusBadge :status="form.status" /></dd>
                            </div>
                            <div class="flex items-center justify-between gap-4">
                                <dt class="text-sm text-gray-500 dark:text-gray-400">Trade</dt>
                                <dd class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ form.trade?.name || '—' }}</dd>
                            </div>
                            <div class="flex items-center justify-between gap-4">
                                <dt class="text-sm text-gray-500 dark:text-gray-400">Submitted</dt>
                                <dd class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ formatDate(form.created_at) }}</dd>
                            </div>
                            <div class="flex items-center justify-between gap-4">
                                <dt class="text-sm text-gray-500 dark:text-gray-400">Application ID</dt>
                                <dd class="text-sm font-medium text-gray-900 dark:text-gray-100">#{{ form.id }}</dd>
                            </div>
                        </dl>
                        <p
                            v-if="form.status === 'pending'"
                            class="mt-5 rounded-lg bg-yellow-50 px-3 py-2 text-xs text-yellow-800 dark:bg-yellow-500/10 dark:text-yellow-300"
                        >
                            Approving will create a trainer user account with the default password.
                        </p>
                    </Card>
                </div>
            </div>

            <!-- Documents -->
            <Card title="Documents">
                <div class="grid gap-5 sm:grid-cols-3">
                    <div v-for="doc in documents" :key="doc.label">
                        <div class="mb-1.5 flex items-center justify-between">
                            <span class="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">{{ doc.label }}</span>
                            <a
                                v-if="doc.src"
                                :href="docUrl(doc.src)"
                                target="_blank"
                                class="text-xs font-medium text-indigo-600 hover:underline dark:text-indigo-400"
                            >
                                View full
                            </a>
                        </div>
                        <a
                            v-if="doc.src"
                            :href="docUrl(doc.src)"
                            target="_blank"
                            class="group block overflow-hidden rounded-xl border border-gray-200 shadow-sm transition hover:border-indigo-300 hover:shadow-md dark:border-gray-700 dark:hover:border-indigo-500/50"
                        >
                            <img
                                :src="docUrl(doc.src)"
                                :alt="doc.label"
                                class="h-44 w-full transition-transform duration-300 group-hover:scale-[1.03]"
                                :class="doc.contain ? 'bg-white object-contain' : 'object-cover'"
                            />
                        </a>
                        <div
                            v-else
                            class="flex h-44 flex-col items-center justify-center gap-2 rounded-xl border-2 border-dashed border-gray-200 bg-gray-50 text-gray-400 dark:border-gray-700 dark:bg-gray-900/40 dark:text-gray-500"
                        >
                            <FileImage class="h-8 w-8" />
                            <span class="text-xs font-medium">Not provided</span>
                        </div>
                    </div>
                </div>
            </Card>
        </div>
    </AppLayout>
</template>
