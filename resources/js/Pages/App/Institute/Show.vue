<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import PageHeader from '@/Components/App/PageHeader.vue';
import FlashMessage from '@/Components/App/FlashMessage.vue';
import Card from '@/Components/App/Card.vue';
import Img from '@/Components/App/Img.vue';

defineProps({
    institute: { type: Object, required: true },
});

const formatDate = (value) => (value ? String(value).slice(0, 10) : '—');
</script>

<template>
    <AppLayout>
        <Head :title="institute.name" />

        <PageHeader :title="institute.name" subtitle="Institute profile details">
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
                    :href="route('app.institute.edit', institute.id)"
                    class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700"
                >
                    Edit Institute
                </Link>
            </template>
        </PageHeader>

        <FlashMessage />

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            <Card class="lg:col-span-1">
                <template #header>
                    <h3 class="text-base font-semibold text-gray-900 dark:text-gray-100">Overview</h3>
                </template>
                <div class="space-y-4">
                    <div class="flex justify-center">
                        <Img :src="institute.logo" alt="Institute logo" className="h-28 w-28 rounded-full object-cover" />
                    </div>
                    <dl class="space-y-3 text-sm">
                        <div>
                            <dt class="font-medium text-gray-500 dark:text-gray-400">Name</dt>
                            <dd class="mt-0.5 text-gray-900 dark:text-gray-100">{{ institute.name }}</dd>
                        </div>
                        <div>
                            <dt class="font-medium text-gray-500 dark:text-gray-400">Slug</dt>
                            <dd class="mt-0.5 text-gray-900 dark:text-gray-100">{{ institute.slug || '—' }}</dd>
                        </div>
                        <div>
                            <dt class="font-medium text-gray-500 dark:text-gray-400">Phone</dt>
                            <dd class="mt-0.5 text-gray-900 dark:text-gray-100">{{ institute.phone || '—' }}</dd>
                        </div>
                        <div>
                            <dt class="font-medium text-gray-500 dark:text-gray-400">Email</dt>
                            <dd class="mt-0.5 text-gray-900 dark:text-gray-100">{{ institute.email || '—' }}</dd>
                        </div>
                        <div>
                            <dt class="font-medium text-gray-500 dark:text-gray-400">Website</dt>
                            <dd class="mt-0.5 text-gray-900 dark:text-gray-100">
                                <a v-if="institute.website" :href="institute.website" target="_blank" class="text-indigo-600 hover:underline dark:text-indigo-400">
                                    {{ institute.website }}
                                </a>
                                <span v-else>—</span>
                            </dd>
                        </div>
                        <div>
                            <dt class="font-medium text-gray-500 dark:text-gray-400">Address</dt>
                            <dd class="mt-0.5 text-gray-900 dark:text-gray-100">{{ institute.address || '—' }}</dd>
                        </div>
                    </dl>
                </div>
            </Card>

            <div class="space-y-6 lg:col-span-2">
                <Card title="Detail Information">
                    <dl class="grid grid-cols-1 gap-4 text-sm sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <dt class="font-medium text-gray-500 dark:text-gray-400">Description</dt>
                            <dd class="mt-0.5 text-gray-900 dark:text-gray-100">{{ institute.detail?.description || '—' }}</dd>
                        </div>
                        <div>
                            <dt class="font-medium text-gray-500 dark:text-gray-400">Established Date</dt>
                            <dd class="mt-0.5 text-gray-900 dark:text-gray-100">{{ formatDate(institute.detail?.established_date) }}</dd>
                        </div>
                        <div>
                            <dt class="font-medium text-gray-500 dark:text-gray-400">Registration Number</dt>
                            <dd class="mt-0.5 text-gray-900 dark:text-gray-100">{{ institute.detail?.registration_number || '—' }}</dd>
                        </div>
                    </dl>
                </Card>

                <Card title="Bank Information">
                    <dl v-if="institute.bank_information" class="grid grid-cols-1 gap-4 text-sm sm:grid-cols-2">
                        <div>
                            <dt class="font-medium text-gray-500 dark:text-gray-400">Bank Name</dt>
                            <dd class="mt-0.5 text-gray-900 dark:text-gray-100">{{ institute.bank_information.bank_name }}</dd>
                        </div>
                        <div>
                            <dt class="font-medium text-gray-500 dark:text-gray-400">Branch</dt>
                            <dd class="mt-0.5 text-gray-900 dark:text-gray-100">{{ institute.bank_information.branch_name || '—' }}</dd>
                        </div>
                        <div>
                            <dt class="font-medium text-gray-500 dark:text-gray-400">Account Holder</dt>
                            <dd class="mt-0.5 text-gray-900 dark:text-gray-100">{{ institute.bank_information.account_holder }}</dd>
                        </div>
                        <div>
                            <dt class="font-medium text-gray-500 dark:text-gray-400">Account Number</dt>
                            <dd class="mt-0.5 text-gray-900 dark:text-gray-100">{{ institute.bank_information.account_number }}</dd>
                        </div>
                        <div>
                            <dt class="font-medium text-gray-500 dark:text-gray-400">Routing Number</dt>
                            <dd class="mt-0.5 text-gray-900 dark:text-gray-100">{{ institute.bank_information.routing_number || '—' }}</dd>
                        </div>
                    </dl>
                    <p v-else class="text-sm text-gray-500 dark:text-gray-400">No bank information available.</p>
                    <div class="mt-4">
                        <Link
                            :href="route('app.institute.bank.index', institute.id)"
                            class="text-sm font-semibold text-indigo-600 hover:text-indigo-700 dark:text-indigo-400 dark:hover:text-indigo-300"
                        >
                            Manage Bank Information →
                        </Link>
                    </div>
                </Card>

                <Card title="Legal Documents">
                    <p v-if="institute.legal_documents?.length" class="text-sm text-gray-600 dark:text-gray-300">
                        {{ institute.legal_documents.length }} document(s) uploaded.
                    </p>
                    <p v-else class="text-sm text-gray-500 dark:text-gray-400">No legal documents uploaded.</p>
                    <div class="mt-4">
                        <Link
                            :href="route('app.institute.docs.index', institute.id)"
                            class="text-sm font-semibold text-indigo-600 hover:text-indigo-700 dark:text-indigo-400 dark:hover:text-indigo-300"
                        >
                            Manage Legal Documents →
                        </Link>
                    </div>
                </Card>
            </div>
        </div>
    </AppLayout>
</template>
