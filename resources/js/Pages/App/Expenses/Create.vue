<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import PageHeader from '@/Components/App/PageHeader.vue';
import FlashMessage from '@/Components/App/FlashMessage.vue';
import InputLabel from '@/Components/InputLabel.vue';
import InputError from '@/Components/InputError.vue';
import TextInput from '@/Components/TextInput.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';

defineProps({
    categories: { type: Array, required: true },
});

const form = useForm({
    name: '',
    category_id: '',
    amount: '',
    expense_date: '',
    description: '',
    paid_by: '',
});

const submit = () => {
    form.post(route('app.expenses.store'));
};
</script>

<template>
    <AppLayout>
        <Head title="Create Expense" />

        <PageHeader title="Create Expense" subtitle="Record a new expense">
            <template #actions>
                <Link
                    :href="route('app.expenses.index')"
                    class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-700"
                >
                    Back to Expenses
                </Link>
            </template>
        </PageHeader>

        <FlashMessage />

        <form @submit.prevent="submit">
            <div class="rounded-xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100">
                <div class="grid grid-cols-1 gap-6 p-6 sm:grid-cols-2">
                    <div>
                        <InputLabel for="name" value="Name" />
                        <TextInput
                            id="name"
                            type="text"
                            class="mt-1 block w-full"
                            v-model="form.name"
                            autofocus
                            placeholder="e.g. Electricity bill"
                        />
                        <InputError class="mt-2" :message="form.errors.name" />
                    </div>

                    <div>
                        <InputLabel for="category_id" value="Category" />
                        <select
                            id="category_id"
                            v-model="form.category_id"
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100 dark:placeholder-gray-400"
                        >
                            <option value="" disabled>Select a category</option>
                            <option v-for="category in categories" :key="category.id" :value="category.id">
                                {{ category.name }}
                            </option>
                        </select>
                        <InputError class="mt-2" :message="form.errors.category_id" />
                    </div>

                    <div>
                        <InputLabel for="amount" value="Amount" />
                        <input
                            id="amount"
                            type="number"
                            step="0.01"
                            min="0"
                            v-model="form.amount"
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100 dark:placeholder-gray-400"
                        />
                        <InputError class="mt-2" :message="form.errors.amount" />
                    </div>

                    <div>
                        <InputLabel for="expense_date" value="Expense Date" />
                        <input
                            id="expense_date"
                            type="date"
                            v-model="form.expense_date"
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100 dark:placeholder-gray-400"
                        />
                        <InputError class="mt-2" :message="form.errors.expense_date" />
                    </div>

                    <div>
                        <InputLabel for="paid_by" value="Paid By" />
                        <TextInput id="paid_by" type="text" class="mt-1 block w-full" v-model="form.paid_by" placeholder="e.g. Accountant" />
                        <InputError class="mt-2" :message="form.errors.paid_by" />
                    </div>

                    <div class="sm:col-span-2">
                        <InputLabel for="description" value="Description" />
                        <textarea
                            id="description"
                            rows="4"
                            v-model="form.description"
                            placeholder="Optional notes about the expense..."
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100 dark:placeholder-gray-400"
                        ></textarea>
                        <InputError class="mt-2" :message="form.errors.description" />
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 border-t border-gray-200 px-6 py-4 dark:border-gray-700">
                    <SecondaryButton type="button" @click="form.reset()">Reset</SecondaryButton>
                    <PrimaryButton
                        class="!bg-indigo-600 hover:!bg-indigo-700 focus:!bg-indigo-700 active:!bg-indigo-800"
                        :class="{ 'opacity-25': form.processing }"
                        :disabled="form.processing"
                    >
                        Create Expense
                    </PrimaryButton>
                </div>
            </div>
        </form>
    </AppLayout>
</template>
