<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import PageHeader from '@/Components/App/PageHeader.vue';
import Card from '@/Components/App/Card.vue';
import TextInput from '@/Components/TextInput.vue';
import InputLabel from '@/Components/InputLabel.vue';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';

const props = defineProps({
    trainer: { type: Object, required: true },
});

const form = useForm({
    account_holder: '',
    bank_name: '',
    account_number: '',
    routing_number: '',
    branch_name: '',
});

const submit = () => {
    form.post(route('app.trainers.bank.store', props.trainer.id));
};
</script>

<template>
    <AppLayout>
        <Head title="Add Bank Information" />

        <PageHeader title="Add Bank Information" :subtitle="trainer.user?.name ?? 'Trainer'">
            <template #actions>
                <Link :href="route('app.trainers.bank.index', trainer.id)" class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700">
                    Back
                </Link>
            </template>
        </PageHeader>

        <Card>
            <form @submit.prevent="submit" class="space-y-6">
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <InputLabel for="account_holder" value="Account Holder" />
                        <TextInput id="account_holder" v-model="form.account_holder" type="text" class="mt-1 block w-full" autofocus />
                        <InputError :message="form.errors.account_holder" class="mt-2" />
                    </div>
                    <div>
                        <InputLabel for="bank_name" value="Bank Name" />
                        <TextInput id="bank_name" v-model="form.bank_name" type="text" class="mt-1 block w-full" />
                        <InputError :message="form.errors.bank_name" class="mt-2" />
                    </div>
                    <div>
                        <InputLabel for="account_number" value="Account Number" />
                        <TextInput id="account_number" v-model="form.account_number" type="text" class="mt-1 block w-full" />
                        <InputError :message="form.errors.account_number" class="mt-2" />
                    </div>
                    <div>
                        <InputLabel for="routing_number" value="Routing Number" />
                        <TextInput id="routing_number" v-model="form.routing_number" type="text" class="mt-1 block w-full" />
                        <InputError :message="form.errors.routing_number" class="mt-2" />
                    </div>
                    <div>
                        <InputLabel for="branch_name" value="Branch Name" />
                        <TextInput id="branch_name" v-model="form.branch_name" type="text" class="mt-1 block w-full" />
                        <InputError :message="form.errors.branch_name" class="mt-2" />
                    </div>
                </div>

                <PrimaryButton :disabled="form.processing">Save Bank Information</PrimaryButton>
            </form>
        </Card>
    </AppLayout>
</template>
