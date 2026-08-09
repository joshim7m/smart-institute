<script setup>
import InputError from '@/Components/InputError.vue';
import PageHero from '@/Components/Frontend/PageHero.vue';
import FrontendLayout from '@/Layouts/FrontendLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { ArrowRight, UploadCloud } from 'lucide-vue-next';
import { ref } from 'vue';

defineProps({
    trades: { type: Array, default: () => [] },
});

const form = useForm({
    trade_id: '',
    name: '',
    name_bn: '',
    father_name: '',
    father_bn: '',
    mother_name: '',
    mother_bn: '',
    address: '',
    date_of_birth: '',
    religion: '',
    nationality: '',
    guardian_mobile: '',
    nid: '',
    photo: null,
    nid_image: null,
    signature: null,
});

const fileNames = ref({});

const setFile = (field, event) => {
    const file = event.target.files[0] ?? null;
    form[field] = file;
    fileNames.value[field] = file?.name ?? '';
};

const submit = () => {
    form.post(route('front.forms.admission.store'), {
        forceFormData: true,
        onSuccess: () => form.reset(),
    });
};
</script>

<template>
    <FrontendLayout>
        <Head title="Admission Form" />

        <PageHero
            eyebrow="Admissions"
            title="Admission Application"
            subtitle="Fill in the form below to apply for admission. It takes only a few minutes."
        />

        <section class="section-pad">
            <div class="mx-auto max-w-4xl px-4 pb-24 sm:px-6 sm:pb-0 lg:px-8">
                <form @submit.prevent="submit" class="space-y-6">
                    <!-- Trade -->
                    <div v-reveal="0" class="rounded-2xl border border-slate-100 bg-white p-6 shadow-card sm:p-8">
                        <div class="flex items-center gap-3">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-gradient-to-r from-[#EC4899] to-[#A855F7] font-display text-sm font-bold text-white shadow-pink-glow">1</span>
                            <h2 class="font-display text-lg font-bold tracking-tight text-navy">Select Trade</h2>
                        </div>
                        <div class="mt-6">
                            <label for="trade_id" class="field-label">Trade Program</label>
                            <select
                                id="trade_id"
                                v-model="form.trade_id"
                                required
                                class="field-input"
                            >
                                <option value="" disabled>Select a trade</option>
                                <option v-for="trade in trades" :key="trade.id" :value="trade.id">{{ trade.name }}</option>
                            </select>
                            <InputError class="mt-2" :message="form.errors.trade_id" />
                        </div>
                    </div>

                    <!-- Personal information -->
                    <div v-reveal="100" class="rounded-2xl border border-slate-100 bg-white p-6 shadow-card sm:p-8">
                        <div class="flex items-center gap-3">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-gradient-to-r from-[#EC4899] to-[#A855F7] font-display text-sm font-bold text-white shadow-pink-glow">2</span>
                            <h2 class="font-display text-lg font-bold tracking-tight text-navy">Personal Information</h2>
                        </div>
                        <div class="mt-6 grid gap-4 sm:grid-cols-2 sm:gap-5">
                            <div>
                                <label for="name" class="field-label">Full Name (English) *</label>
                                <input id="name" v-model="form.name" type="text" class="field-input" required autofocus />
                                <InputError class="mt-2" :message="form.errors.name" />
                            </div>
                            <div>
                                <label for="name_bn" class="field-label">Full Name (Bangla)</label>
                                <input id="name_bn" v-model="form.name_bn" type="text" class="field-input" />
                                <InputError class="mt-2" :message="form.errors.name_bn" />
                            </div>
                            <div>
                                <label for="father_name" class="field-label">Father's Name (English) *</label>
                                <input id="father_name" v-model="form.father_name" type="text" class="field-input" required />
                                <InputError class="mt-2" :message="form.errors.father_name" />
                            </div>
                            <div>
                                <label for="father_bn" class="field-label">Father's Name (Bangla)</label>
                                <input id="father_bn" v-model="form.father_bn" type="text" class="field-input" />
                                <InputError class="mt-2" :message="form.errors.father_bn" />
                            </div>
                            <div>
                                <label for="mother_name" class="field-label">Mother's Name (English) *</label>
                                <input id="mother_name" v-model="form.mother_name" type="text" class="field-input" required />
                                <InputError class="mt-2" :message="form.errors.mother_name" />
                            </div>
                            <div>
                                <label for="mother_bn" class="field-label">Mother's Name (Bangla)</label>
                                <input id="mother_bn" v-model="form.mother_bn" type="text" class="field-input" />
                                <InputError class="mt-2" :message="form.errors.mother_bn" />
                            </div>
                            <div class="sm:col-span-2">
                                <label for="address" class="field-label">Present Address *</label>
                                <textarea id="address" v-model="form.address" rows="3" required class="field-input"></textarea>
                                <InputError class="mt-2" :message="form.errors.address" />
                            </div>
                            <div>
                                <label for="date_of_birth" class="field-label">Date of Birth *</label>
                                <input id="date_of_birth" v-model="form.date_of_birth" type="date" required class="field-input" />
                                <InputError class="mt-2" :message="form.errors.date_of_birth" />
                            </div>
                            <div>
                                <label for="religion" class="field-label">Religion</label>
                                <input id="religion" v-model="form.religion" type="text" class="field-input" />
                                <InputError class="mt-2" :message="form.errors.religion" />
                            </div>
                            <div>
                                <label for="nationality" class="field-label">Nationality</label>
                                <input id="nationality" v-model="form.nationality" type="text" class="field-input" />
                                <InputError class="mt-2" :message="form.errors.nationality" />
                            </div>
                            <div>
                                <label for="guardian_mobile" class="field-label">Guardian Mobile *</label>
                                <input id="guardian_mobile" v-model="form.guardian_mobile" type="tel" class="field-input" required placeholder="01XXXXXXXXX" />
                                <InputError class="mt-2" :message="form.errors.guardian_mobile" />
                            </div>
                            <div>
                                <label for="nid" class="field-label">NID Number</label>
                                <input id="nid" v-model="form.nid" type="text" class="field-input" />
                                <InputError class="mt-2" :message="form.errors.nid" />
                            </div>
                        </div>
                    </div>

                    <!-- Documents -->
                    <div v-reveal="200" class="rounded-2xl border border-slate-100 bg-white p-6 shadow-card sm:p-8">
                        <div class="flex items-center gap-3">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-gradient-to-r from-[#EC4899] to-[#A855F7] font-display text-sm font-bold text-white shadow-pink-glow">3</span>
                            <h2 class="font-display text-lg font-bold tracking-tight text-navy">Documents</h2>
                        </div>
                        <div class="mt-6 grid gap-4 sm:grid-cols-3 sm:gap-5">
                            <div v-for="doc in [
                                { field: 'photo', label: 'Photo' },
                                { field: 'nid_image', label: 'NID Image' },
                                { field: 'signature', label: 'Signature' },
                            ]" :key="doc.field">
                                <label :for="doc.field" class="field-label">{{ doc.label }}</label>
                                <div class="relative rounded-xl border-2 border-dashed border-slate-200 p-5 text-center transition hover:border-brand/50 hover:bg-brand/5">
                                    <input
                                        :id="doc.field"
                                        type="file"
                                        accept="image/jpeg,image/png,image/webp"
                                        class="absolute inset-0 h-full w-full cursor-pointer opacity-0"
                                        @change="setFile(doc.field, $event)"
                                    />
                                    <div class="flex flex-col items-center gap-1.5">
                                        <UploadCloud class="h-6 w-6 text-brand" />
                                        <p class="max-w-full truncate text-sm font-medium text-slate-700">
                                            {{ fileNames[doc.field] || 'Choose file' }}
                                        </p>
                                        <p class="text-xs text-slate-500">JPG, PNG or WEBP · max 2MB</p>
                                    </div>
                                </div>
                                <InputError class="mt-2" :message="form.errors[doc.field]" />
                            </div>
                        </div>
                    </div>

                    <!-- Submit (desktop) -->
                    <div class="hidden justify-end sm:flex">
                        <button type="submit" :disabled="form.processing" class="btn-primary" :class="{ 'opacity-60': form.processing }">
                            <template v-if="form.processing">Submitting…</template>
                            <template v-else>
                                Submit Application
                                <ArrowRight class="h-4 w-4" />
                            </template>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Sticky submit (mobile) -->
            <div class="fixed inset-x-0 bottom-0 z-20 border-t border-slate-100 bg-white/95 p-3 backdrop-blur sm:hidden">
                <button type="button" :disabled="form.processing" class="btn-primary w-full" :class="{ 'opacity-60': form.processing }" @click="submit">
                    <template v-if="form.processing">Submitting…</template>
                    <template v-else>Submit Application</template>
                </button>
            </div>
        </section>
    </FrontendLayout>
</template>
