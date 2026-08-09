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

const form = useForm({
    name: '',
    type: '',
    purchase_date: '',
    purchase_price: '',
    current_value: '',
    quantity: 1,
    description: '',
});

const submit = () => {
    form.post(route('app.assets.store'));
};
</script>

<template>
    <AppLayout>
        <Head title="Create Asset" />

        <PageHeader title="Create Asset" subtitle="Add a new asset to the institute">
            <template #actions>
                <Link
                    :href="route('app.assets.index')"
                    class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-700"
                >
                    Back to Assets
                </Link>
            </template>
        </PageHeader>

        <FlashMessage />

        <form @submit.prevent="submit">
            <div class="rounded-xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100">
                <div class="grid grid-cols-1 gap-6 p-6 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <InputLabel for="name" value="Name" />
                        <TextInput
                            id="name"
                            type="text"
                            class="mt-1 block w-full"
                            v-model="form.name"
                            autofocus
                            placeholder="e.g. Laptop"
                        />
                        <InputError class="mt-2" :message="form.errors.name" />
                    </div>

                    <div>
                        <InputLabel for="type" value="Type" />
                        <TextInput id="type" type="text" class="mt-1 block w-full" v-model="form.type" placeholder="e.g. Electronics" />
                        <InputError class="mt-2" :message="form.errors.type" />
                    </div>

                    <div>
                        <InputLabel for="quantity" value="Quantity" />
                        <input
                            id="quantity"
                            type="number"
                            min="1"
                            v-model="form.quantity"
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100 dark:placeholder-gray-400"
                        />
                        <InputError class="mt-2" :message="form.errors.quantity" />
                    </div>

                    <div>
                        <InputLabel for="purchase_date" value="Date Purchased" />
                        <input
                            id="purchase_date"
                            type="date"
                            v-model="form.purchase_date"
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100 dark:placeholder-gray-400"
                        />
                        <InputError class="mt-2" :message="form.errors.purchase_date" />
                    </div>

                    <div>
                        <InputLabel for="purchase_price" value="Purchase Price" />
                        <input
                            id="purchase_price"
                            type="number"
                            step="0.01"
                            min="0"
                            v-model="form.purchase_price"
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100 dark:placeholder-gray-400"
                        />
                        <InputError class="mt-2" :message="form.errors.purchase_price" />
                    </div>

                    <div>
                        <InputLabel for="current_value" value="Current Value" />
                        <input
                            id="current_value"
                            type="number"
                            step="0.01"
                            min="0"
                            v-model="form.current_value"
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100 dark:placeholder-gray-400"
                        />
                        <InputError class="mt-2" :message="form.errors.current_value" />
                    </div>

                    <div class="sm:col-span-2">
                        <InputLabel for="description" value="Description" />
                        <textarea
                            id="description"
                            rows="4"
                            v-model="form.description"
                            placeholder="Optional details about the asset..."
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
                        Create Asset
                    </PrimaryButton>
                </div>
            </div>
        </form>
    </AppLayout>
</template>
