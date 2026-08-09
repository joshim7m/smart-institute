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
    trades: { type: Array, default: () => [] },
});

const form = useForm({
    name: props.trainer.user?.name ?? '',
    phone: props.trainer.user?.phone ?? '',
    trade_id: props.trainer.trade_id ?? '',
    qualification: props.trainer.qualification ?? '',
    joining_date: props.trainer.joining_date ?? '',
    is_active: props.trainer.is_active ?? true,
    detail: {
        father_name: props.trainer.detail?.father_name ?? '',
        mother_name: props.trainer.detail?.mother_name ?? '',
        present_address: props.trainer.detail?.present_address ?? '',
        permanent_address: props.trainer.detail?.permanent_address ?? '',
        date_of_birth: props.trainer.detail?.date_of_birth ?? '',
        religion: props.trainer.detail?.religion ?? '',
        nationality: props.trainer.detail?.nationality ?? '',
        mobile: props.trainer.detail?.mobile ?? '',
        nid: props.trainer.detail?.nid ?? '',
    },
    bank: {
        account_holder: props.trainer.bankInformation?.account_holder ?? '',
        bank_name: props.trainer.bankInformation?.bank_name ?? '',
        account_number: props.trainer.bankInformation?.account_number ?? '',
        routing_number: props.trainer.bankInformation?.routing_number ?? '',
        branch_name: props.trainer.bankInformation?.branch_name ?? '',
    },
});

const submit = () => {
    form.patch(route('app.trainers.update', props.trainer.id));
};
</script>

<template>
    <AppLayout>
        <Head title="Edit Trainer" />

        <PageHeader title="Edit Trainer" :subtitle="trainer.user?.name">
            <template #actions>
                <Link :href="route('app.trainers.index')" class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700">
                    Back
                </Link>
            </template>
        </PageHeader>

        <form @submit.prevent="submit" class="space-y-6">
            <Card title="Trainer Information">
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <InputLabel for="name" value="Name" />
                        <TextInput id="name" v-model="form.name" type="text" class="mt-1 block w-full" autofocus />
                        <InputError :message="form.errors.name" class="mt-2" />
                    </div>

                    <div>
                        <InputLabel for="phone" value="Phone" />
                        <TextInput id="phone" v-model="form.phone" type="text" class="mt-1 block w-full" placeholder="01XXXXXXXXX" />
                        <InputError :message="form.errors.phone" class="mt-2" />
                    </div>

                    <div>
                        <InputLabel for="trade_id" value="Trade" />
                        <select
                            id="trade_id"
                            v-model="form.trade_id"
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100 dark:placeholder-gray-400"
                        >
                            <option value="">Select a trade</option>
                            <option v-for="trade in trades" :key="trade.id" :value="trade.id">{{ trade.name }}</option>
                        </select>
                        <InputError :message="form.errors.trade_id" class="mt-2" />
                    </div>

                    <div>
                        <InputLabel for="qualification" value="Qualification" />
                        <TextInput id="qualification" v-model="form.qualification" type="text" class="mt-1 block w-full" />
                        <InputError :message="form.errors.qualification" class="mt-2" />
                    </div>

                    <div>
                        <InputLabel for="joining_date" value="Joining Date" />
                        <TextInput id="joining_date" v-model="form.joining_date" type="date" class="mt-1 block w-full" />
                        <InputError :message="form.errors.joining_date" class="mt-2" />
                    </div>
                </div>

                <div class="mt-6 flex items-center gap-2">
                    <input id="is_active" v-model="form.is_active" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900" />
                    <InputLabel for="is_active" value="Active" />
                </div>
                <InputError :message="form.errors.is_active" class="mt-2" />
            </Card>

            <Card title="Personal Details">
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <InputLabel for="father_name" value="Father's Name" />
                        <TextInput id="father_name" v-model="form.detail.father_name" type="text" class="mt-1 block w-full" />
                    </div>
                    <div>
                        <InputLabel for="mother_name" value="Mother's Name" />
                        <TextInput id="mother_name" v-model="form.detail.mother_name" type="text" class="mt-1 block w-full" />
                    </div>
                    <div>
                        <InputLabel for="present_address" value="Present Address" />
                        <TextInput id="present_address" v-model="form.detail.present_address" type="text" class="mt-1 block w-full" />
                    </div>
                    <div>
                        <InputLabel for="permanent_address" value="Permanent Address" />
                        <TextInput id="permanent_address" v-model="form.detail.permanent_address" type="text" class="mt-1 block w-full" />
                    </div>
                    <div>
                        <InputLabel for="date_of_birth" value="Date of Birth" />
                        <TextInput id="date_of_birth" v-model="form.detail.date_of_birth" type="date" class="mt-1 block w-full" />
                    </div>
                    <div>
                        <InputLabel for="religion" value="Religion" />
                        <TextInput id="religion" v-model="form.detail.religion" type="text" class="mt-1 block w-full" />
                    </div>
                    <div>
                        <InputLabel for="nationality" value="Nationality" />
                        <TextInput id="nationality" v-model="form.detail.nationality" type="text" class="mt-1 block w-full" />
                    </div>
                    <div>
                        <InputLabel for="mobile" value="Mobile" />
                        <TextInput id="mobile" v-model="form.detail.mobile" type="text" class="mt-1 block w-full" />
                    </div>
                    <div>
                        <InputLabel for="nid" value="NID" />
                        <TextInput id="nid" v-model="form.detail.nid" type="text" class="mt-1 block w-full" />
                    </div>
                </div>
            </Card>

            <Card title="Bank Information">
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <InputLabel for="account_holder" value="Account Holder" />
                        <TextInput id="account_holder" v-model="form.bank.account_holder" type="text" class="mt-1 block w-full" />
                    </div>
                    <div>
                        <InputLabel for="bank_name" value="Bank Name" />
                        <TextInput id="bank_name" v-model="form.bank.bank_name" type="text" class="mt-1 block w-full" />
                    </div>
                    <div>
                        <InputLabel for="account_number" value="Account Number" />
                        <TextInput id="account_number" v-model="form.bank.account_number" type="text" class="mt-1 block w-full" />
                    </div>
                    <div>
                        <InputLabel for="routing_number" value="Routing Number" />
                        <TextInput id="routing_number" v-model="form.bank.routing_number" type="text" class="mt-1 block w-full" />
                    </div>
                    <div>
                        <InputLabel for="branch_name" value="Branch Name" />
                        <TextInput id="branch_name" v-model="form.bank.branch_name" type="text" class="mt-1 block w-full" />
                    </div>
                </div>
            </Card>

            <div>
                <PrimaryButton :disabled="form.processing">Update Trainer</PrimaryButton>
            </div>
        </form>
    </AppLayout>
</template>
