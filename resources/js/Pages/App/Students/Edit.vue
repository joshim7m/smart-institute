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
    student: { type: Object, required: true },
    trades: { type: Array, default: () => [] },
});

const form = useForm({
    name: props.student.name ?? '',
    name_bn: props.student.name_bn ?? '',
    mobile: props.student.mobile ?? '',
    trade_id: props.student.trade_id ?? '',
    joining_date: props.student.joining_date ?? '',
    is_active: props.student.is_active ?? true,
    detail: {
        father_name: props.student.detail?.father_name ?? '',
        father_bn: props.student.detail?.father_bn ?? '',
        mother_name: props.student.detail?.mother_name ?? '',
        mother_bn: props.student.detail?.mother_bn ?? '',
        address: props.student.detail?.address ?? '',
        date_of_birth: props.student.detail?.date_of_birth ?? '',
        religion: props.student.detail?.religion ?? '',
        nationality: props.student.detail?.nationality ?? '',
        guardian_mobile: props.student.detail?.guardian_mobile ?? '',
        nid: props.student.detail?.nid ?? '',
    },
});

const submit = () => {
    form.patch(route('app.students.update', props.student.id));
};
</script>

<template>
    <AppLayout>
        <Head title="Edit Student" />

        <PageHeader title="Edit Student" :subtitle="student.name">
            <template #actions>
                <Link :href="route('app.students.index')" class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700">
                    Back
                </Link>
            </template>
        </PageHeader>

        <form @submit.prevent="submit" class="space-y-6">
            <Card title="Student Information">
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <InputLabel for="name" value="Name" />
                        <TextInput id="name" v-model="form.name" type="text" class="mt-1 block w-full" autofocus />
                        <InputError :message="form.errors.name" class="mt-2" />
                    </div>
                    <div>
                        <InputLabel for="name_bn" value="Name (Bengali)" />
                        <TextInput id="name_bn" v-model="form.name_bn" type="text" class="mt-1 block w-full" />
                        <InputError :message="form.errors.name_bn" class="mt-2" />
                    </div>
                    <div>
                        <InputLabel for="mobile" value="Mobile" />
                        <TextInput id="mobile" v-model="form.mobile" type="text" class="mt-1 block w-full" placeholder="01XXXXXXXXX" />
                        <InputError :message="form.errors.mobile" class="mt-2" />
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
                        <InputLabel for="father_bn" value="Father's Name (Bengali)" />
                        <TextInput id="father_bn" v-model="form.detail.father_bn" type="text" class="mt-1 block w-full" />
                    </div>
                    <div>
                        <InputLabel for="mother_name" value="Mother's Name" />
                        <TextInput id="mother_name" v-model="form.detail.mother_name" type="text" class="mt-1 block w-full" />
                    </div>
                    <div>
                        <InputLabel for="mother_bn" value="Mother's Name (Bengali)" />
                        <TextInput id="mother_bn" v-model="form.detail.mother_bn" type="text" class="mt-1 block w-full" />
                    </div>
                    <div class="sm:col-span-2">
                        <InputLabel for="address" value="Address" />
                        <TextInput id="address" v-model="form.detail.address" type="text" class="mt-1 block w-full" />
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
                        <InputLabel for="guardian_mobile" value="Guardian Mobile" />
                        <TextInput id="guardian_mobile" v-model="form.detail.guardian_mobile" type="text" class="mt-1 block w-full" />
                    </div>
                    <div>
                        <InputLabel for="nid" value="NID" />
                        <TextInput id="nid" v-model="form.detail.nid" type="text" class="mt-1 block w-full" />
                    </div>
                </div>
            </Card>

            <div>
                <PrimaryButton :disabled="form.processing">Update Student</PrimaryButton>
            </div>
        </form>
    </AppLayout>
</template>
