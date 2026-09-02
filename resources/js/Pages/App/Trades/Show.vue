<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import PageHeader from '@/Components/App/PageHeader.vue';
import Card from '@/Components/App/Card.vue';
import StatusBadge from '@/Components/App/StatusBadge.vue';
import FlashMessage from '@/Components/App/FlashMessage.vue';

defineProps({
    trade: { type: Object, required: true },
});
</script>

<template>
    <AppLayout>
        <Head :title="trade.name" />

        <FlashMessage />

        <PageHeader :title="trade.name" subtitle="Trade details">
            <template #actions>
                <Link
                    :href="route('app.trades.edit', trade.id)"
                    class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700"
                >
                    Edit
                </Link>
                <Link
                    :href="route('app.trades.detail.index', trade.id)"
                    class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700"
                >
                    Assign Trainer
                </Link>
            </template>
        </PageHeader>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            <Card title="Trade Information">
                <dl class="divide-y divide-gray-100 dark:divide-gray-700">
                    <div class="flex items-center justify-between py-3">
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Slug</dt>
                        <dd class="text-sm text-gray-900 dark:text-gray-100">{{ trade.slug ?? '—' }}</dd>
                    </div>
                    <div class="flex items-center justify-between py-3">
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Code</dt>
                        <dd class="text-sm text-gray-900 dark:text-gray-100">{{ trade.code ?? '—' }}</dd>
                    </div>
                    <div class="flex items-center justify-between py-3">
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Duration</dt>
                        <dd class="text-sm text-gray-900 dark:text-gray-100">{{ trade.duration ?? '—' }}</dd>
                    </div>
                    <div class="flex items-center justify-between py-3">
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Cycle</dt>
                        <dd class="text-sm text-gray-900 dark:text-gray-100">{{ trade.cycle ?? '—' }}</dd>
                    </div>
                    <div class="flex items-center justify-between py-3">
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Start Date</dt>
                        <dd class="text-sm text-gray-900 dark:text-gray-100">{{ trade.start_date ?? '—' }}</dd>
                    </div>
                    <div class="flex items-center justify-between py-3">
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">End Date</dt>
                        <dd class="text-sm text-gray-900 dark:text-gray-100">{{ trade.end_date ?? '—' }}</dd>
                    </div>
                    <div class="flex items-center justify-between py-3">
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Status</dt>
                        <dd>
                            <StatusBadge :status="trade.is_active ? 'active' : 'inactive'" />
                        </dd>
                    </div>
                </dl>
            </Card>

            <Card title="Assigned Trainer">
                <template v-if="trade.trainer">
                    <div class="flex items-center gap-4">
                        <div class="flex h-12 w-12 items-center justify-center rounded-full bg-indigo-100 text-lg font-semibold text-indigo-700 dark:bg-indigo-900/50 dark:text-indigo-300">
                            {{ trade.trainer.user?.name?.[0]?.toUpperCase() ?? '?' }}
                        </div>
                        <div>
                            <div class="text-sm font-semibold text-gray-900 dark:text-gray-100">{{ trade.trainer.user?.name ?? '—' }}</div>
                            <div class="text-sm text-gray-500 dark:text-gray-400">{{ trade.trainer.user?.phone ?? '—' }}</div>
                        </div>
                    </div>
                    <div class="mt-4">
                        <Link
                            :href="route('app.trainers.show', trade.trainer.id)"
                            class="text-sm font-medium text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300"
                        >
                            View Trainer Profile
                        </Link>
                    </div>
                </template>
                <p v-else class="text-sm text-gray-500 dark:text-gray-400">No trainer assigned yet.</p>
            </Card>
        </div>

        <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-2">
            <Card title="Students">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-800/50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Name</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Mobile</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800 dark:text-gray-100">
                            <tr v-for="student in trade.students" :key="student.id">
                                <td class="px-4 py-3 text-sm font-medium text-gray-900 dark:text-gray-100">{{ student.name }}</td>
                                <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ student.mobile ?? '—' }}</td>
                            </tr>
                            <tr v-if="trade.students.length === 0">
                                <td colspan="2" class="px-4 py-3 text-sm text-gray-500 dark:text-gray-400">No students in this trade.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </Card>

            <Card title="Admission Forms">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-800/50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Student Name</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800 dark:text-gray-100">
                            <tr v-for="form in trade.admissionForms" :key="form.id">
                                <td class="px-4 py-3 text-sm font-medium text-gray-900 dark:text-gray-100">{{ form.student_name ?? form.name ?? '—' }}</td>
                                <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">
                                    <StatusBadge :status="form.status ?? 'pending'" />
                                </td>
                            </tr>
                            <tr v-if="trade.admissionForms.length === 0">
                                <td colspan="2" class="px-4 py-3 text-sm text-gray-500 dark:text-gray-400">No admission forms.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </Card>
        </div>
    </AppLayout>
</template>
