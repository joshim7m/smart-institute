<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import PageHeader from '@/Components/App/PageHeader.vue';
import FlashMessage from '@/Components/App/FlashMessage.vue';
import Card from '@/Components/App/Card.vue';
import InputLabel from '@/Components/InputLabel.vue';
import InputError from '@/Components/InputError.vue';
import TextInput from '@/Components/TextInput.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';

const props = defineProps({
    institute: { type: Object, required: true },
});

const form = useForm({
    bank_name: '',
    branch_name: '',
    account_holder: '',
    account_number: '',
    routing_number: '',
});

const submit = () => {
    form.post(route('app.institute.bank.store', props.institute.id));
};
</script>

<template>
    <AppLayout>
        <Head title="Add Bank Information" />

        <PageHeader title="Add Bank Information" :subtitle="institute.name">
            <template #actions>
                <Link
                    :href="route('app.institute.bank.index', institute.id)"
                    class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-700"
                >
                    Back to Bank Information
                </Link>
            </template>
        </PageHeader>

        <FlashMessage />

        <form @submit.prevent="submit">
            <Card title="Bank Details">
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <InputLabel for="bank_name" value="Bank Name" />
                        <TextInput
                            id="bank_name"
                            type="text"
                            class="mt-1 block w-full"
                            v-model="form.bank_name"
                            autofocus
                            placeholder="e.g. Dutch-Bangla Bank"
                        />
                        <InputError class="mt-2" :message="form.errors.bank_name" />
                    </div>

                    <div>
                        <InputLabel for="branch_name" value="Branch Name" />
                        <TextInput id="branch_name" type="text" class="mt-1 block w-full" v-model="form.branch_name" placeholder="e.g. Mirpur" />
                        <InputError class="mt-2" :message="form.errors.branch_name" />
                    </div>

                    <div>
                        <InputLabel for="account_holder" value="Account Holder" />
                        <TextInput id="account_holder" type="text" class="mt-1 block w-full" v-model="form.account_holder" />
                        <InputError class="mt-2" :message="form.errors.account_holder" />
                    </div>

                    <div>
                        <InputLabel for="account_number" value="Account Number" />
                        <TextInput id="account_number" type="text" class="mt-1 block w-full" v-model="form.account_number" />
                        <InputError class="mt-2" :message="form.errors.account_number" />
                    </div>

                    <div>
                        <InputLabel for="routing_number" value="Routing Number" />
                        <TextInput id="routing_number" type="text" class="mt-1 block w-full" v-model="form.routing_number" />
                        <InputError class="mt-2" :message="form.errors.routing_number" />
                    </div>
                </div>
            </Card>

            <div class="mt-6 flex items-center justify-end gap-3">
                <SecondaryButton type="button" @click="form.reset()">Reset</SecondaryButton>
                <PrimaryButton
                    class="!bg-indigo-600 hover:!bg-indigo-700 focus:!bg-indigo-700 active:!bg-indigo-800"
                    :class="{ 'opacity-25': form.processing }"
                    :disabled="form.processing"
                >
                    Save Bank Information
                </PrimaryButton>
            </div>
        </form>
    </AppLayout>
</template>
