<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { computed } from 'vue';
import PageHeader from '@/Components/App/PageHeader.vue';
import Card from '@/Components/App/Card.vue';
import InputLabel from '@/Components/InputLabel.vue';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';

const props = defineProps({
    trade: { type: Object, required: true },
    trainers: { type: Array, default: () => [] },
});

const currentDetail = computed(() => props.trade.tradeDetail ?? null);

const form = useForm({
    trainer_id: currentDetail.value?.trainer_id ?? '',
});

const submit = () => {
    if (currentDetail.value) {
        form.put(route('app.trades.detail.update', { trade: props.trade.id, detail: currentDetail.value.id }));
    } else {
        form.post(route('app.trades.detail.store', props.trade.id));
    }
};
</script>

<template>
    <AppLayout>
        <Head :title="`Assign Trainer - ${trade.name}`" />

        <PageHeader title="Trade Detail" :subtitle="trade.name">
            <template #actions>
                <Link :href="route('app.trades.show', trade.id)" class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700">
                    Back
                </Link>
            </template>
        </PageHeader>

        <Card title="Assigned Trainer">
            <p v-if="currentDetail" class="mb-4 text-sm text-gray-600 dark:text-gray-300">
                Current trainer:
                <span class="font-semibold text-gray-900 dark:text-gray-100">{{ currentDetail.trainer?.user?.name ?? '—' }}</span>
            </p>
            <p v-else class="mb-4 text-sm text-gray-600 dark:text-gray-300">No trainer assigned to this trade yet.</p>

            <form @submit.prevent="submit" class="space-y-6">
                <div class="max-w-md">
                    <InputLabel for="trainer_id" value="Trainer" />
                    <select
                        id="trainer_id"
                        v-model="form.trainer_id"
                        class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100"
                    >
                        <option value="">Select a trainer</option>
                        <option v-for="trainer in trainers" :key="trainer.id" :value="trainer.id">
                            {{ trainer.user?.name }} ({{ trainer.user?.phone ?? '—' }})
                        </option>
                    </select>
                    <InputError :message="form.errors.trainer_id" class="mt-2" />
                </div>

                <PrimaryButton :disabled="form.processing">
                    {{ currentDetail ? 'Update Trainer' : 'Assign Trainer' }}
                </PrimaryButton>
            </form>
        </Card>
    </AppLayout>
</template>
