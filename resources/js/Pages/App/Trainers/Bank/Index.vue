<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import PageHeader from '@/Components/App/PageHeader.vue';
import Card from '@/Components/App/Card.vue';
import FlashMessage from '@/Components/App/FlashMessage.vue';

const props = defineProps({
    trainer: { type: Object, required: true },
    bank: { type: Object, default: null },
});

const bankInfo = computed(() => props.bank ?? props.trainer.bankInformation ?? null);

const rows = computed(() => {
    if (!bankInfo.value) return [];
    return [
        { label: 'Account Holder', value: bankInfo.value.account_holder },
        { label: 'Bank Name', value: bankInfo.value.bank_name },
        { label: 'Account Number', value: bankInfo.value.account_number },
        { label: 'Routing Number', value: bankInfo.value.routing_number },
        { label: 'Branch Name', value: bankInfo.value.branch_name },
    ];
});
</script>

<template>
    <AppLayout>
        <Head :title="`Bank Information - ${trainer.user?.name ?? 'Trainer'}`" />

        <FlashMessage />

        <PageHeader title="Bank Information" :subtitle="trainer.user?.name">
            <template #actions>
                <Link
                    :href="route('app.trainers.bank.create', trainer.id)"
                    class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700"
                >
                    {{ bankInfo ? 'Edit' : 'Add New' }}
                </Link>
            </template>
        </PageHeader>

        <Card>
            <template v-if="bankInfo">
                <dl class="divide-y divide-gray-100 dark:divide-gray-700">
                    <div v-for="row in rows" :key="row.label" class="flex items-center justify-between py-3">
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ row.label }}</dt>
                        <dd class="text-sm text-gray-900 dark:text-gray-100">{{ row.value ?? '—' }}</dd>
                    </div>
                </dl>
            </template>
            <p v-else class="text-sm text-gray-500 dark:text-gray-400">No bank information saved yet.</p>
        </Card>
    </AppLayout>
</template>
