<script setup>
import AppLayout from '../../../../Layouts/AppLayout.vue';
import PageHeader from '../../../../Components/App/PageHeader.vue';
import Card from '../../../../Components/App/Card.vue';
import FlashMessage from '../../../../Components/App/FlashMessage.vue';
import { Head, Link } from '@inertiajs/vue3';

const props = defineProps({
    form: Object,
    matchedStudent: Object,
});

const details = [
    { label: 'Student Name', value: props.form.student_name },
    { label: 'Phone', value: props.form.phone },
    { label: 'NID', value: props.form.nid },
    { label: 'Trade', value: props.form.trade?.name },
    { label: 'Bank Name', value: props.form.bank_name },
    { label: 'Branch Name', value: props.form.branch_name },
    { label: 'Account Holder', value: props.form.account_holder },
    { label: 'Account Number', value: props.form.account_number },
    { label: 'Routing Number', value: props.form.routing_number },
];
</script>

<template>
    <AppLayout>
        <Head title="Bank Information Form" />

        <FlashMessage />

        <PageHeader :title="`Form - ${form.student_name}`" subtitle="Student bank information details.">
            <template #actions>
                <Link :href="route('app.forms.bank.index')" class="inline-flex items-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700">
                    Back to Forms
                </Link>
            </template>
        </PageHeader>

        <div class="max-w-3xl space-y-6">
            <Card title="Bank Information Details">
                <dl class="grid gap-x-6 gap-y-4 sm:grid-cols-2">
                    <div v-for="detail in details" :key="detail.label">
                        <dt class="text-xs font-semibold uppercase tracking-wider text-gray-500">{{ detail.label }}</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ detail.value || '—' }}</dd>
                    </div>
                </dl>
            </Card>

            <Card v-if="matchedStudent" title="Matched Student Record">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-green-100 text-green-700 dark:bg-green-900/50 dark:text-green-300">✓</div>
                    <div>
                        <div class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ matchedStudent.name }}</div>
                        <div class="text-sm text-gray-500">Student #{{ matchedStudent.id }}</div>
                    </div>
                </div>
            </Card>

            <div v-else class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-800 dark:border-red-900 dark:bg-red-900/30 dark:text-red-300">
                No student record matches this phone number. Approval is not possible until a matching student exists.
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <Link
                    :href="route('app.forms.bank.approve', form.id)"
                    method="post"
                    as="button"
                    class="inline-flex items-center rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white hover:bg-green-700"
                >
                    Approve
                </Link>
            </div>
        </div>
    </AppLayout>
</template>
