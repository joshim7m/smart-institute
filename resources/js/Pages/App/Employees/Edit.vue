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
    employee: { type: Object, required: true },
});

const form = useForm({
    name: props.employee.name ?? '',
    name_bn: props.employee.name_bn ?? '',
    employee_code: props.employee.employee_code ?? '',
    designation: props.employee.designation ?? '',
    department: props.employee.department ?? '',
    joining_date: props.employee.joining_date ?? '',
    is_active: props.employee.is_active ?? true,
    detail: {
        father_name: props.employee.detail?.father_name ?? '',
        mother_name: props.employee.detail?.mother_name ?? '',
        address: props.employee.detail?.address ?? '',
        date_of_birth: props.employee.detail?.date_of_birth ?? '',
        religion: props.employee.detail?.religion ?? '',
        nationality: props.employee.detail?.nationality ?? '',
        nid: props.employee.detail?.nid ?? '',
    },
});

const submit = () => {
    form.patch(route('app.employees.update', props.employee.id));
};
</script>

<template>
    <AppLayout>
        <Head title="Edit Employee" />

        <PageHeader title="Edit Employee" :subtitle="employee.name">
            <template #actions>
                <Link :href="route('app.employees.index')" class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700">
                    Back
                </Link>
            </template>
        </PageHeader>

        <form @submit.prevent="submit" class="space-y-6">
            <Card title="Employee Information">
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
                        <InputLabel for="employee_code" value="Employee Code" />
                        <TextInput id="employee_code" v-model="form.employee_code" type="text" class="mt-1 block w-full" />
                        <InputError :message="form.errors.employee_code" class="mt-2" />
                    </div>
                    <div>
                        <InputLabel for="designation" value="Designation" />
                        <TextInput id="designation" v-model="form.designation" type="text" class="mt-1 block w-full" />
                        <InputError :message="form.errors.designation" class="mt-2" />
                    </div>
                    <div>
                        <InputLabel for="department" value="Department" />
                        <TextInput id="department" v-model="form.department" type="text" class="mt-1 block w-full" />
                        <InputError :message="form.errors.department" class="mt-2" />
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
                        <InputLabel for="nid" value="NID" />
                        <TextInput id="nid" v-model="form.detail.nid" type="text" class="mt-1 block w-full" />
                    </div>
                </div>
            </Card>

            <div>
                <PrimaryButton :disabled="form.processing">Update Employee</PrimaryButton>
            </div>
        </form>
    </AppLayout>
</template>
