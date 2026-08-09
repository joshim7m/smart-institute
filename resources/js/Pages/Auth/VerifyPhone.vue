<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { inject } from 'vue';

const route = inject('route');

defineProps({
    status: {
        type: String,
    },
});

const form = useForm({
    phone: '',
    code: '',
});

const submit = () => {
    form.post(route('app.verify-phone.store'));
};
</script>

<template>
    <GuestLayout>
        <Head title="Verify Phone" />

        <div v-if="status" class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-800 dark:border-green-900 dark:bg-green-900/30 dark:text-green-300">
            {{ status }}
        </div>

        <div class="mb-4 text-sm text-gray-600 dark:text-gray-300">
            A verification code was sent to your phone. Enter your phone number and the code below to verify it. The code is logged by the development SMS provider, so check the application log for it.
        </div>

        <form @submit.prevent="submit">
            <div>
                <InputLabel for="phone" value="Phone" />

                <TextInput
                    id="phone"
                    type="tel"
                    class="mt-1 block w-full"
                    v-model="form.phone"
                    required
                    autofocus
                    autocomplete="username"
                    placeholder="01XXXXXXXXX"
                />

                <InputError class="mt-2" :message="form.errors.phone" />
            </div>

            <div class="mt-4">
                <InputLabel for="code" value="Verification Code" />

                <TextInput
                    id="code"
                    type="text"
                    inputmode="numeric"
                    pattern="[0-9]*"
                    maxlength="6"
                    class="mt-1 block w-full"
                    v-model="form.code"
                    required
                    placeholder="6 digit code"
                />

                <InputError class="mt-2" :message="form.errors.code" />
            </div>

            <div class="mt-4 flex items-center justify-end">
                <PrimaryButton
                    :class="{ 'opacity-25': form.processing }"
                    :disabled="form.processing"
                >
                    Verify Phone
                </PrimaryButton>
            </div>
        </form>
    </GuestLayout>
</template>
