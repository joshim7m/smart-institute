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
    trade: { type: Object, required: true },
});

const form = useForm({
    name: props.trade.name ?? '',
    slug: props.trade.slug ?? '',
    code: props.trade.code ?? '',
    duration: props.trade.duration ?? '',
    cycle: props.trade.cycle ?? '4th cycle',
    start_date: props.trade.start_date ?? '',
    end_date: props.trade.end_date ?? '',
    is_active: props.trade.is_active ?? true,
});

const submit = () => {
    form.patch(route('app.trades.update', props.trade.id));
};
</script>

<template>
    <AppLayout>
        <Head title="Edit Trade" />

        <PageHeader title="Edit Trade" :subtitle="trade.name">
            <template #actions>
                <Link :href="route('app.trades.index')" class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700">
                    Back
                </Link>
            </template>
        </PageHeader>

        <Card>
            <form @submit.prevent="submit" class="space-y-6">
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <InputLabel for="name" value="Name" />
                        <TextInput id="name" v-model="form.name" type="text" class="mt-1 block w-full" autofocus />
                        <InputError :message="form.errors.name" class="mt-2" />
                    </div>

                    <div>
                        <InputLabel for="slug" value="Slug" />
                        <TextInput id="slug" v-model="form.slug" type="text" class="mt-1 block w-full" placeholder="Leave blank to auto-generate" />
                        <InputError :message="form.errors.slug" class="mt-2" />
                    </div>

                    <div>
                        <InputLabel for="code" value="Code" />
                        <TextInput id="code" v-model="form.code" type="text" class="mt-1 block w-full" />
                        <InputError :message="form.errors.code" class="mt-2" />
                    </div>

                    <div>
                        <InputLabel for="duration" value="Duration" />
                        <TextInput id="duration" v-model="form.duration" type="text" class="mt-1 block w-full" />
                        <InputError :message="form.errors.duration" class="mt-2" />
                    </div>

                    <div>
                        <InputLabel for="cycle" value="Cycle" />
                        <TextInput id="cycle" v-model="form.cycle" type="text" class="mt-1 block w-full" />
                        <InputError :message="form.errors.cycle" class="mt-2" />
                    </div>

                    <div>
                        <InputLabel for="start_date" value="Start Date" />
                        <TextInput id="start_date" v-model="form.start_date" type="date" class="mt-1 block w-full" />
                        <InputError :message="form.errors.start_date" class="mt-2" />
                    </div>

                    <div>
                        <InputLabel for="end_date" value="End Date" />
                        <TextInput id="end_date" v-model="form.end_date" type="date" class="mt-1 block w-full" />
                        <InputError :message="form.errors.end_date" class="mt-2" />
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <input id="is_active" v-model="form.is_active" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900" />
                    <InputLabel for="is_active" value="Active" />
                </div>
                <InputError :message="form.errors.is_active" class="mt-2" />

                <div>
                    <PrimaryButton :disabled="form.processing">Update Trade</PrimaryButton>
                </div>
            </form>
        </Card>
    </AppLayout>
</template>
