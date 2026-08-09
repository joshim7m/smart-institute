<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import PageHeader from '@/Components/App/PageHeader.vue';
import Card from '@/Components/App/Card.vue';
import StatusBadge from '@/Components/App/StatusBadge.vue';
import FlashMessage from '@/Components/App/FlashMessage.vue';

defineProps({
    student: { type: Object, required: true },
});
</script>

<template>
    <AppLayout>
        <Head :title="student.name" />

        <FlashMessage />

        <PageHeader :title="student.name" subtitle="Student details">
            <template #actions>
                <Link
                    :href="route('app.students.bank.index', student.id)"
                    class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700"
                >
                    Bank Information
                </Link>
                <Link
                    :href="route('app.students.edit', student.id)"
                    class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700"
                >
                    Edit
                </Link>
            </template>
        </PageHeader>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            <Card title="Student Information">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ student.name }}</div>
                        <div v-if="student.name_bn" class="text-sm text-gray-500 dark:text-gray-400">{{ student.name_bn }}</div>
                    </div>
                    <StatusBadge :status="student.is_active ? 'active' : 'inactive'" />
                </div>

                <dl class="mt-6 divide-y divide-gray-100 dark:divide-gray-700">
                    <div class="flex items-center justify-between py-3">
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Mobile</dt>
                        <dd class="text-sm text-gray-900 dark:text-gray-100">{{ student.mobile ?? '—' }}</dd>
                    </div>
                    <div class="flex items-center justify-between py-3">
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Trade</dt>
                        <dd class="text-sm text-gray-900 dark:text-gray-100">{{ student.trade?.name ?? '—' }}</dd>
                    </div>
                    <div class="flex items-center justify-between py-3">
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Joining Date</dt>
                        <dd class="text-sm text-gray-900 dark:text-gray-100">{{ student.joining_date ?? '—' }}</dd>
                    </div>
                </dl>
            </Card>

            <Card title="Personal Details">
                <dl class="divide-y divide-gray-100 dark:divide-gray-700">
                    <div class="flex items-center justify-between py-3">
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Father's Name</dt>
                        <dd class="text-sm text-gray-900 dark:text-gray-100">{{ student.detail?.father_name ?? '—' }}</dd>
                    </div>
                    <div class="flex items-center justify-between py-3">
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Mother's Name</dt>
                        <dd class="text-sm text-gray-900 dark:text-gray-100">{{ student.detail?.mother_name ?? '—' }}</dd>
                    </div>
                    <div class="flex items-center justify-between py-3">
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Address</dt>
                        <dd class="text-sm text-gray-900 dark:text-gray-100">{{ student.detail?.address ?? '—' }}</dd>
                    </div>
                    <div class="flex items-center justify-between py-3">
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Date of Birth</dt>
                        <dd class="text-sm text-gray-900 dark:text-gray-100">{{ student.detail?.date_of_birth ?? '—' }}</dd>
                    </div>
                    <div class="flex items-center justify-between py-3">
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Religion</dt>
                        <dd class="text-sm text-gray-900 dark:text-gray-100">{{ student.detail?.religion ?? '—' }}</dd>
                    </div>
                    <div class="flex items-center justify-between py-3">
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Nationality</dt>
                        <dd class="text-sm text-gray-900 dark:text-gray-100">{{ student.detail?.nationality ?? '—' }}</dd>
                    </div>
                    <div class="flex items-center justify-between py-3">
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Guardian Mobile</dt>
                        <dd class="text-sm text-gray-900 dark:text-gray-100">{{ student.detail?.guardian_mobile ?? '—' }}</dd>
                    </div>
                    <div class="flex items-center justify-between py-3">
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">NID</dt>
                        <dd class="text-sm text-gray-900 dark:text-gray-100">{{ student.detail?.nid ?? '—' }}</dd>
                    </div>
                </dl>
            </Card>
        </div>

        <Card title="Bank Information" class="mt-6">
            <template v-if="student.bankInformation">
                <dl class="divide-y divide-gray-100 dark:divide-gray-700">
                    <div class="flex items-center justify-between py-3">
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Account Holder</dt>
                        <dd class="text-sm text-gray-900 dark:text-gray-100">{{ student.bankInformation.account_holder ?? '—' }}</dd>
                    </div>
                    <div class="flex items-center justify-between py-3">
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Bank Name</dt>
                        <dd class="text-sm text-gray-900 dark:text-gray-100">{{ student.bankInformation.bank_name ?? '—' }}</dd>
                    </div>
                    <div class="flex items-center justify-between py-3">
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Account Number</dt>
                        <dd class="text-sm text-gray-900 dark:text-gray-100">{{ student.bankInformation.account_number ?? '—' }}</dd>
                    </div>
                    <div class="flex items-center justify-between py-3">
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Branch Name</dt>
                        <dd class="text-sm text-gray-900 dark:text-gray-100">{{ student.bankInformation.branch_name ?? '—' }}</dd>
                    </div>
                    <div class="flex items-center justify-between py-3">
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Routing Number</dt>
                        <dd class="text-sm text-gray-900 dark:text-gray-100">{{ student.bankInformation.routing_number ?? '—' }}</dd>
                    </div>
                </dl>
            </template>
            <p v-else class="text-sm text-gray-500 dark:text-gray-400">No bank information available.</p>
        </Card>
    </AppLayout>
</template>
