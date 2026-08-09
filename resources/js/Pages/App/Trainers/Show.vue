<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import PageHeader from '@/Components/App/PageHeader.vue';
import Card from '@/Components/App/Card.vue';
import StatusBadge from '@/Components/App/StatusBadge.vue';
import Img from '@/Components/App/Img.vue';
import FlashMessage from '@/Components/App/FlashMessage.vue';

defineProps({
    trainer: { type: Object, required: true },
});

const rows = (trainer) => [
    { label: 'Phone', value: trainer.user?.phone },
    { label: 'Trade', value: trainer.trade?.name },
    { label: 'Qualification', value: trainer.qualification },
    { label: 'Joining Date', value: trainer.joining_date },
    { label: 'Father\'s Name', value: trainer.detail?.father_name },
    { label: 'Mother\'s Name', value: trainer.detail?.mother_name },
    { label: 'Present Address', value: trainer.detail?.present_address },
    { label: 'Permanent Address', value: trainer.detail?.permanent_address },
    { label: 'Date of Birth', value: trainer.detail?.date_of_birth },
    { label: 'Religion', value: trainer.detail?.religion },
    { label: 'Nationality', value: trainer.detail?.nationality },
    { label: 'Mobile', value: trainer.detail?.mobile },
    { label: 'NID', value: trainer.detail?.nid },
];
</script>

<template>
    <AppLayout>
        <Head :title="trainer.user?.name ?? 'Trainer'" />

        <FlashMessage />

        <PageHeader :title="trainer.user?.name ?? 'Trainer'" subtitle="Trainer details">
            <template #actions>
                <Link
                    :href="route('app.trainers.certificates.index', trainer.id)"
                    class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700"
                >
                    Certificates
                </Link>
                <Link
                    :href="route('app.trainers.bank.index', trainer.id)"
                    class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700"
                >
                    Bank Information
                </Link>
                <Link
                    :href="route('app.trainers.edit', trainer.id)"
                    class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700"
                >
                    Edit
                </Link>
            </template>
        </PageHeader>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            <Card title="Profile">
                <div class="flex items-center gap-4">
                    <Img :src="trainer.detail?.photo ?? ''" alt="Trainer photo" className="h-16 w-16 rounded-full object-cover" />
                    <div>
                        <div class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ trainer.user?.name ?? '—' }}</div>
                        <div class="text-sm text-gray-500 dark:text-gray-400">{{ trainer.user?.phone ?? '—' }}</div>
                        <div class="mt-1"><StatusBadge :status="trainer.is_active ? 'active' : 'inactive'" /></div>
                    </div>
                </div>

                <dl class="mt-6 divide-y divide-gray-100 dark:divide-gray-700">
                    <div v-for="row in rows(trainer)" :key="row.label" class="flex items-center justify-between py-3">
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ row.label }}</dt>
                        <dd class="text-sm text-gray-900 dark:text-gray-100">{{ row.value ?? '—' }}</dd>
                    </div>
                </dl>
            </Card>

            <Card title="Certificates">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-800/50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Name</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">File</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800 dark:text-gray-100">
                            <tr v-for="certificate in trainer.certificates" :key="certificate.id">
                                <td class="px-4 py-3 text-sm font-medium text-gray-900 dark:text-gray-100">{{ certificate.certificate_name }}</td>
                                <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">
                                    <a v-if="certificate.file_path" :href="'/storage/' + certificate.file_path" target="_blank" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300">View</a>
                                    <span v-else>—</span>
                                </td>
                            </tr>
                            <tr v-if="trainer.certificates.length === 0">
                                <td colspan="2" class="px-4 py-3 text-sm text-gray-500 dark:text-gray-400">No certificates found.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </Card>
        </div>

        <Card title="Bank Information" class="mt-6">
            <template v-if="trainer.bankInformation">
                <dl class="divide-y divide-gray-100 dark:divide-gray-700">
                    <div class="flex items-center justify-between py-3">
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Account Holder</dt>
                        <dd class="text-sm text-gray-900 dark:text-gray-100">{{ trainer.bankInformation.account_holder ?? '—' }}</dd>
                    </div>
                    <div class="flex items-center justify-between py-3">
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Bank Name</dt>
                        <dd class="text-sm text-gray-900 dark:text-gray-100">{{ trainer.bankInformation.bank_name ?? '—' }}</dd>
                    </div>
                    <div class="flex items-center justify-between py-3">
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Account Number</dt>
                        <dd class="text-sm text-gray-900 dark:text-gray-100">{{ trainer.bankInformation.account_number ?? '—' }}</dd>
                    </div>
                    <div class="flex items-center justify-between py-3">
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Routing Number</dt>
                        <dd class="text-sm text-gray-900 dark:text-gray-100">{{ trainer.bankInformation.routing_number ?? '—' }}</dd>
                    </div>
                    <div class="flex items-center justify-between py-3">
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Branch Name</dt>
                        <dd class="text-sm text-gray-900 dark:text-gray-100">{{ trainer.bankInformation.branch_name ?? '—' }}</dd>
                    </div>
                </dl>
            </template>
            <p v-else class="text-sm text-gray-500 dark:text-gray-400">No bank information available.</p>
        </Card>
    </AppLayout>
</template>
