<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import PageHeader from '@/Components/App/PageHeader.vue';
import FlashMessage from '@/Components/App/FlashMessage.vue';
import Card from '@/Components/App/Card.vue';
import Img from '@/Components/App/Img.vue';
import { formatDate } from '@/utils/date.js';

defineProps({
    institute: { type: Object, required: true },
});

const fileName = (path) => (path ? String(path).split('/').pop() : '—');
</script>

<template>
    <AppLayout>
        <Head :title="institute.name" />

        <PageHeader :title="institute.name" subtitle="Institute details">
            <template #actions>
                <Link
                    :href="route('app.institute.bank.index', institute.id)"
                    class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700"
                >
                    Bank Information
                </Link>
                <Link
                    :href="route('app.institute.docs.index', institute.id)"
                    class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700"
                >
                    Legal Documents
                </Link>
                <Link
                    :href="route('app.institute.edit', institute.id)"
                    class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700"
                >
                    Edit
                </Link>
            </template>
        </PageHeader>

        <FlashMessage />

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            <Card title="Institute Information">
                <div class="flex items-center gap-4">
                    <Img :src="institute.logo" alt="Institute logo" className="h-16 w-16 shrink-0 rounded-full object-cover" />
                    <div>
                        <div class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ institute.name }}</div>
                        <div class="text-sm text-gray-500 dark:text-gray-400">{{ institute.slug || '—' }}</div>
                    </div>
                </div>

                <dl class="mt-6 divide-y divide-gray-100 dark:divide-gray-700">
                    <div class="flex items-center justify-between py-3">
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Phone</dt>
                        <dd class="text-sm text-gray-900 dark:text-gray-100">{{ institute.phone || '—' }}</dd>
                    </div>
                    <div class="flex items-center justify-between py-3">
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Email</dt>
                        <dd class="text-sm text-gray-900 dark:text-gray-100">{{ institute.email || '—' }}</dd>
                    </div>
                    <div class="flex items-center justify-between py-3">
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Address</dt>
                        <dd class="text-sm text-gray-900 dark:text-gray-100">{{ institute.address || '—' }}</dd>
                    </div>
                    <div class="flex items-center justify-between py-3">
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Website</dt>
                        <dd class="text-sm text-gray-900 dark:text-gray-100">
                            <a
                                v-if="institute.website"
                                :href="institute.website"
                                target="_blank"
                                class="text-indigo-600 hover:underline dark:text-indigo-400"
                            >
                                {{ institute.website }}
                            </a>
                            <span v-else>—</span>
                        </dd>
                    </div>
                </dl>
            </Card>

            <Card title="Detail Information">
                <dl class="divide-y divide-gray-100 dark:divide-gray-700">
                    <div class="py-3">
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Description</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ institute.detail?.description || '—' }}</dd>
                    </div>
                    <div class="flex items-center justify-between py-3">
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Established Date</dt>
                        <dd class="text-sm text-gray-900 dark:text-gray-100">{{ formatDate(institute.detail?.established_date) }}</dd>
                    </div>
                    <div class="flex items-center justify-between py-3">
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Registration Number</dt>
                        <dd class="text-sm text-gray-900 dark:text-gray-100">{{ institute.detail?.registration_number || '—' }}</dd>
                    </div>
                </dl>
            </Card>
        </div>

        <Card title="Bank Information" class="mt-6">
            <template v-if="institute.bank_information">
                <dl class="divide-y divide-gray-100 dark:divide-gray-700">
                    <div class="flex items-center justify-between py-3">
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Account Holder</dt>
                        <dd class="text-sm text-gray-900 dark:text-gray-100">{{ institute.bank_information.account_holder || '—' }}</dd>
                    </div>
                    <div class="flex items-center justify-between py-3">
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Bank Name</dt>
                        <dd class="text-sm text-gray-900 dark:text-gray-100">{{ institute.bank_information.bank_name || '—' }}</dd>
                    </div>
                    <div class="flex items-center justify-between py-3">
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Branch</dt>
                        <dd class="text-sm text-gray-900 dark:text-gray-100">{{ institute.bank_information.branch_name || '—' }}</dd>
                    </div>
                    <div class="flex items-center justify-between py-3">
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Account Number</dt>
                        <dd class="text-sm text-gray-900 dark:text-gray-100">{{ institute.bank_information.account_number || '—' }}</dd>
                    </div>
                    <div class="flex items-center justify-between py-3">
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Routing Number</dt>
                        <dd class="text-sm text-gray-900 dark:text-gray-100">{{ institute.bank_information.routing_number || '—' }}</dd>
                    </div>
                </dl>
            </template>
            <p v-else class="text-sm text-gray-500 dark:text-gray-400">No bank information available.</p>
        </Card>

        <Card class="mt-6">
            <template #header>
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-semibold text-gray-900 dark:text-gray-100">Legal Documents</h3>
                    <Link
                        :href="route('app.institute.docs.index', institute.id)"
                        class="text-sm font-semibold text-indigo-600 hover:text-indigo-700 dark:text-indigo-400 dark:hover:text-indigo-300"
                    >
                        Manage →
                    </Link>
                </div>
            </template>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-800/50">
                        <tr>
                            <th class="w-12 px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">#</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Document Name</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">File</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Uploaded</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
                        <tr v-for="(doc, index) in institute.legal_documents" :key="doc.id">
                            <td class="px-4 py-3 text-sm text-gray-500 dark:text-gray-400">{{ index + 1 }}</td>
                            <td class="px-4 py-3 text-sm font-medium text-gray-900 dark:text-gray-100">{{ doc.document_name }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">
                                <a
                                    :href="'/storage/' + doc.file_path"
                                    target="_blank"
                                    class="text-indigo-600 hover:underline dark:text-indigo-400"
                                >
                                    {{ fileName(doc.file_path) }}
                                </a>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ formatDate(doc.created_at) }}</td>
                        </tr>
                        <tr v-if="!institute.legal_documents?.length">
                            <td colspan="4" class="px-4 py-8 text-center text-sm text-gray-500 dark:text-gray-400">No documents uploaded.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </Card>
    </AppLayout>
</template>
