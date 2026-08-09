<script setup>
import PageHero from '@/Components/Frontend/PageHero.vue';
import FrontendLayout from '@/Layouts/FrontendLayout.vue';
import { Head } from '@inertiajs/vue3';
import { ArrowUpRight, Globe, Mail, MapPin, Phone } from 'lucide-vue-next';

defineProps({
    institute: { type: Object, default: null },
    socialLinks: { type: Array, default: () => [] },
});
</script>

<template>
    <FrontendLayout>
        <Head title="Contact" />

        <PageHero
            eyebrow="Get In Touch"
            title="Contact Us"
            subtitle="Questions about admissions, courses or training? Reach out — we're happy to help."
        />

        <section class="section-pad">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="grid gap-5 sm:grid-cols-3 sm:gap-6">
                    <div v-reveal="0" v-if="institute?.phone" class="card flex flex-col items-center p-6 text-center">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                            <Phone class="h-6 w-6" />
                        </div>
                        <h2 class="mt-4 text-xs font-semibold uppercase tracking-wider text-slate-500">Phone</h2>
                        <a :href="'tel:' + institute.phone" class="mt-1 font-semibold text-slate-900 transition hover:text-indigo-600">{{ institute.phone }}</a>
                    </div>

                    <div v-reveal="100" v-if="institute?.email" class="card flex flex-col items-center p-6 text-center">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                            <Mail class="h-6 w-6" />
                        </div>
                        <h2 class="mt-4 text-xs font-semibold uppercase tracking-wider text-slate-500">Email</h2>
                        <a :href="'mailto:' + institute.email" class="mt-1 font-semibold text-slate-900 transition hover:text-indigo-600">{{ institute.email }}</a>
                    </div>

                    <div v-reveal="200" v-if="institute?.address" class="card flex flex-col items-center p-6 text-center">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                            <MapPin class="h-6 w-6" />
                        </div>
                        <h2 class="mt-4 text-xs font-semibold uppercase tracking-wider text-slate-500">Address</h2>
                        <p class="mt-1 font-semibold text-slate-900">{{ institute.address }}</p>
                    </div>
                </div>

                <div v-reveal="120" v-if="socialLinks.length" class="mt-14">
                    <h2 class="font-display text-xl font-bold tracking-tight text-slate-900 sm:text-2xl">Follow Us</h2>
                    <div class="mt-4 flex flex-wrap gap-3">
                        <a
                            v-for="link in socialLinks"
                            :key="link.id"
                            :href="link.url"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center gap-2 rounded-lg bg-slate-950 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-600"
                        >
                            <span v-if="link.icon">{{ link.icon }}</span>
                            {{ link.platform }}
                            <ArrowUpRight class="h-4 w-4" />
                        </a>
                    </div>
                </div>

                <div v-if="institute?.website" class="mt-8 text-sm text-slate-600">
                    Visit our website:
                    <a :href="institute.website" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 font-semibold text-indigo-600 transition hover:text-indigo-700">
                        {{ institute.website }}
                        <Globe class="h-4 w-4" />
                    </a>
                </div>
            </div>
        </section>
    </FrontendLayout>
</template>
