<script setup>
import AppLayout from '../../../../Layouts/AppLayout.vue';
import PageHeader from '../../../../Components/App/PageHeader.vue';
import Card from '../../../../Components/App/Card.vue';
import FlashMessage from '../../../../Components/App/FlashMessage.vue';
import { Head, Link } from '@inertiajs/vue3';
import {
    BookOpen,
    Building2,
    CircleCheck,
    Clock,
    Contact,
    CreditCard,
    Hash,
    Landmark,
    Phone,
    UserCheck,
    UserX,
} from 'lucide-vue-next';
import { formatDate } from '@/utils/date.js';

const props = defineProps({
    form: Object,
    matchedStudent: Object,
});

const studentDetails = [
    { label: 'Phone', value: props.form.phone },
    { label: 'NID Number', value: props.form.nid },
];

const bankDetails = [
    { label: 'Bank Name', value: props.form.bank_name, icon: Landmark },
    { label: 'Branch Name', value: props.form.branch_name, icon: Building2 },
    { label: 'Account Holder', value: props.form.account_holder, icon: Contact },
    { label: 'Account Number', value: props.form.account_number, icon: CreditCard },
    { label: 'Routing Number', value: props.form.routing_number, icon: Hash },
];
</script>

<template>
    <AppLayout>
        <Head title="Bank Information Form" />

        <FlashMessage />

        <PageHeader title="Bank Information Form" :subtitle="`Form #${form.id}`">
            <template #actions>
                <Link
                    :href="route('app.forms.bank.index')"
                    class="inline-flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700"
                >
                    Back to Forms
                </Link>
            </template>
        </PageHeader>

        <div class="max-w-6xl space-y-6">
            <!-- Profile header -->
            <Card>
                <div class="flex flex-col gap-6 sm:flex-row sm:items-center">
                    <div
                        class="flex h-24 w-24 shrink-0 items-center justify-center rounded-2xl bg-indigo-50 text-2xl font-bold text-indigo-600 dark:bg-indigo-500/10 dark:text-indigo-300"
                    >
                        {{ form.student_name?.[0]?.toUpperCase() || '?' }}
                    </div>

                    <div class="min-w-0 flex-1">
                        <h2 class="text-xl font-bold text-gray-900 dark:text-gray-100">{{ form.student_name }}</h2>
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
                                <Phone class="h-3.5 w-3.5" />
                                {{ form.phone || '—' }}
                            </span>
                            <span
                                class="inline-flex items-center gap-1.5 rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-600 dark:bg-gray-700 dark:text-gray-300"
                            >
                                <Clock class="h-3.5 w-3.5" />
                                Submitted {{ formatDate(form.created_at) }}
                            </span>
                        </div>
                    </div>

                    <div v-if="matchedStudent" class="shrink-0">
                        <Link
                            :href="route('app.forms.bank.approve', form.id)"
                            method="post"
                            as="button"
                            class="inline-flex items-center gap-2 rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-green-700"
                        >
                            <CircleCheck class="h-4 w-4" />
                            Approve
                        </Link>
                    </div>
                </div>
            </Card>

            <!-- Matched student banner -->
            <div
                v-if="matchedStudent"
                class="flex items-center gap-3 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-800 dark:border-green-900 dark:bg-green-900/30 dark:text-green-300"
            >
                <UserCheck class="h-5 w-5 shrink-0" />
                <span>
                    Matched student record: <strong>{{ matchedStudent.name }}</strong> (Student #{{ matchedStudent.id }}). Approving will attach this bank information to the student record.
                </span>
            </div>
            <div
                v-else
                class="flex items-center gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-800 dark:border-red-900 dark:bg-red-900/30 dark:text-red-300"
            >
                <UserX class="h-5 w-5 shrink-0" />
                <span>
                    No student record matches this phone number. Approval is not possible until a matching student exists.
                </span>
            </div>

            <div class="grid gap-6 lg:grid-cols-3">
                <!-- Student information -->
                <Card title="Student Information">
                    <dl class="space-y-5">
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Student Name</dt>
                            <dd class="mt-1 text-sm font-medium text-gray-900 dark:text-gray-100">{{ form.student_name || '—' }}</dd>
                        </div>
                        <div v-for="detail in studentDetails" :key="detail.label">
                            <dt class="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">{{ detail.label }}</dt>
                            <dd class="mt-1.5 flex items-center gap-2 text-sm font-medium text-gray-900 dark:text-gray-100">
                                <Phone v-if="detail.label === 'Phone'" class="h-4 w-4 shrink-0 text-indigo-500" />
                                {{ detail.value || '—' }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Trade</dt>
                            <dd class="mt-1 text-sm font-medium text-gray-900 dark:text-gray-100">{{ form.trade?.name || '—' }}</dd>
                        </div>
                    </dl>
                </Card>

                <!-- Bank details -->
                <Card title="Bank Details" class="lg:col-span-2">
                    <dl class="grid gap-x-8 gap-y-5 sm:grid-cols-2">
                        <div v-for="detail in bankDetails" :key="detail.label">
                            <dt class="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">{{ detail.label }}</dt>
                            <dd class="mt-1.5 flex items-center gap-2 text-sm font-medium text-gray-900 dark:text-gray-100">
                                <component :is="detail.icon" class="h-4 w-4 shrink-0 text-indigo-500" />
                                {{ detail.value || '—' }}
                            </dd>
                        </div>
                    </dl>
                </Card>
            </div>
        </div>
    </AppLayout>
</template>
