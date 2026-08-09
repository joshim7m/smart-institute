<script setup>
import InputError from '@/Components/InputError.vue';
import PageHero from '@/Components/Frontend/PageHero.vue';
import FrontendLayout from '@/Layouts/FrontendLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { ArrowRight } from 'lucide-vue-next';

defineProps({
    trades: { type: Array, default: () => [] },
});

const form = useForm({
    trade_id: '',
    student_name: '',
    phone: '',
    nid: '',
    bank_name: '',
    branch_name: '',
    account_holder: '',
    account_number: '',
    routing_number: '',
});

const submit = () => {
    form.post(route('front.forms.bank.store'), {
        onSuccess: () => form.reset(),
    });
};
</script>

<template>
    <FrontendLayout>
        <Head title="Bank Information" />

        <PageHero
            eyebrow="Stipends"
            title="Student Bank Information"
            subtitle="Provide your bank details so we can disburse stipends and payments directly to your account."
        />

        <section class="section-pad">
            <div class="mx-auto max-w-3xl px-4 pb-24 sm:px-6 sm:pb-0 lg:px-8">
                <form @submit.prevent="submit" v-reveal class="rounded-2xl border border-slate-200 bg-white p-6 shadow-soft sm:p-8">
                    <div class="grid gap-4 sm:gap-5">
                        <div>
                            <label for="trade_id" class="field-label">Select Trade *</label>
                            <select id="trade_id" v-model="form.trade_id" required class="field-input">
                                <option value="" disabled>Select a trade</option>
                                <option v-for="trade in trades" :key="trade.id" :value="trade.id">{{ trade.name }}</option>
                            </select>
                            <InputError class="mt-2" :message="form.errors.trade_id" />
                        </div>
                        <div>
                            <label for="student_name" class="field-label">Student Name *</label>
                            <input id="student_name" v-model="form.student_name" type="text" class="field-input" required autofocus />
                            <InputError class="mt-2" :message="form.errors.student_name" />
                        </div>
                        <div>
                            <label for="phone" class="field-label">Phone *</label>
                            <input id="phone" v-model="form.phone" type="tel" class="field-input" required placeholder="01XXXXXXXXX" />
                            <InputError class="mt-2" :message="form.errors.phone" />
                        </div>
                        <div>
                            <label for="nid" class="field-label">NID Number</label>
                            <input id="nid" v-model="form.nid" type="text" class="field-input" />
                            <InputError class="mt-2" :message="form.errors.nid" />
                        </div>
                        <div class="grid gap-4 sm:grid-cols-2 sm:gap-5">
                            <div>
                                <label for="bank_name" class="field-label">Bank Name *</label>
                                <input id="bank_name" v-model="form.bank_name" type="text" class="field-input" required />
                                <InputError class="mt-2" :message="form.errors.bank_name" />
                            </div>
                            <div>
                                <label for="branch_name" class="field-label">Branch Name *</label>
                                <input id="branch_name" v-model="form.branch_name" type="text" class="field-input" required />
                                <InputError class="mt-2" :message="form.errors.branch_name" />
                            </div>
                            <div>
                                <label for="account_holder" class="field-label">Account Holder *</label>
                                <input id="account_holder" v-model="form.account_holder" type="text" class="field-input" required />
                                <InputError class="mt-2" :message="form.errors.account_holder" />
                            </div>
                            <div>
                                <label for="account_number" class="field-label">Account Number *</label>
                                <input id="account_number" v-model="form.account_number" type="text" class="field-input" required />
                                <InputError class="mt-2" :message="form.errors.account_number" />
                            </div>
                            <div>
                                <label for="routing_number" class="field-label">Routing Number</label>
                                <input id="routing_number" v-model="form.routing_number" type="text" class="field-input" />
                                <InputError class="mt-2" :message="form.errors.routing_number" />
                            </div>
                        </div>
                    </div>

                    <!-- Submit (desktop) -->
                    <div class="mt-8 hidden justify-end sm:flex">
                        <button type="submit" :disabled="form.processing" class="btn-primary" :class="{ 'opacity-60': form.processing }">
                            <template v-if="form.processing">Submitting…</template>
                            <template v-else>
                                Submit Information
                                <ArrowRight class="h-4 w-4" />
                            </template>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Sticky submit (mobile) -->
            <div class="fixed inset-x-0 bottom-0 z-20 border-t border-slate-200 bg-white/95 p-3 backdrop-blur sm:hidden">
                <button type="button" :disabled="form.processing" class="btn-primary w-full" :class="{ 'opacity-60': form.processing }" @click="submit">
                    <template v-if="form.processing">Submitting…</template>
                    <template v-else>Submit Information</template>
                </button>
            </div>
        </section>
    </FrontendLayout>
</template>
