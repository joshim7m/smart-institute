<script setup>
import PageHero from '@/Components/Frontend/PageHero.vue';
import FrontendLayout from '@/Layouts/FrontendLayout.vue';
import { Head } from '@inertiajs/vue3';
import { Facebook, Globe, Instagram, Linkedin, Mail, MapPin, MessageCircle, Phone, Twitter, Youtube } from 'lucide-vue-next';

defineProps({
    institute: { type: Object, default: null },
    socialLinks: { type: Array, default: () => [] },
});

const platformIcons = {
    facebook: Facebook,
    youtube: Youtube,
    linkedin: Linkedin,
    instagram: Instagram,
    twitter: Twitter,
    whatsapp: MessageCircle,
};

const socialIcon = (platform) => platformIcons[platform?.toLowerCase()] ?? MessageCircle;

const socialTint = {
    facebook: 'bg-[#1877F2]/10 text-[#1877F2] hover:bg-[#1877F2] hover:text-white',
    youtube: 'bg-[#FF0000]/10 text-[#FF0000] hover:bg-[#FF0000] hover:text-white',
    linkedin: 'bg-[#0077B5]/10 text-[#0077B5] hover:bg-[#0077B5] hover:text-white',
    instagram: 'bg-[#EC4899]/10 text-[#EC4899] hover:bg-[#EC4899] hover:text-white',
    twitter: 'bg-[#1DA1F2]/10 text-[#1DA1F2] hover:bg-[#1DA1F2] hover:text-white',
    whatsapp: 'bg-[#25D366]/10 text-[#25D366] hover:bg-[#25D366] hover:text-white',
};

const socialTintFor = (platform) => socialTint[platform?.toLowerCase()] ?? 'bg-brand/10 text-brand hover:bg-brand hover:text-white';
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
                        <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-[#FFB84D] via-[#FF8C42] to-[#FF6B35] text-white shadow-orange-glow">
                            <Phone class="h-6 w-6" />
                        </div>
                        <h2 class="mt-4 text-xs font-semibold uppercase tracking-wider text-slate-500">Phone</h2>
                        <a :href="'tel:' + institute.phone" class="mt-1 font-semibold text-navy transition hover:text-brand">{{ institute.phone }}</a>
                    </div>

                    <div v-reveal="100" v-if="institute?.email" class="card flex flex-col items-center p-6 text-center">
                        <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-emerald-500 to-emerald-700 text-white shadow-green-glow">
                            <Mail class="h-6 w-6" />
                        </div>
                        <h2 class="mt-4 text-xs font-semibold uppercase tracking-wider text-slate-500">Email</h2>
                        <a :href="'mailto:' + institute.email" class="mt-1 font-semibold text-navy transition hover:text-brand">{{ institute.email }}</a>
                    </div>

                    <div v-reveal="200" v-if="institute?.address" class="card flex flex-col items-center p-6 text-center">
                        <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-[#A855F7] to-[#9333EA] text-white shadow-purple-glow">
                            <MapPin class="h-6 w-6" />
                        </div>
                        <h2 class="mt-4 text-xs font-semibold uppercase tracking-wider text-slate-500">Address</h2>
                        <p class="mt-1 font-semibold text-navy">{{ institute.address }}</p>
                    </div>
                </div>

                <div v-reveal="120" v-if="socialLinks.length" class="mt-14">
                    <h2 class="font-display text-xl font-bold tracking-tight text-navy sm:text-2xl">Follow Us</h2>
                    <div class="mt-4 flex flex-wrap gap-3">
                        <a
                            v-for="link in socialLinks"
                            :key="link.id"
                            :href="link.url"
                            target="_blank"
                            rel="noopener noreferrer"
                            :aria-label="link.platform"
                            class="flex h-11 w-11 items-center justify-center rounded-full shadow-sm transition hover:-translate-y-1 hover:scale-110 hover:shadow-lg"
                            :class="socialTintFor(link.platform)"
                        >
                            <component :is="socialIcon(link.platform)" class="h-5 w-5" />
                        </a>
                    </div>
                </div>

                <div v-if="institute?.website" class="mt-8 text-sm text-slate-600">
                    Visit our website:
                    <a :href="institute.website" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 font-semibold text-brand transition hover:text-brand-600">
                        {{ institute.website }}
                        <Globe class="h-4 w-4" />
                    </a>
                </div>
            </div>
        </section>
    </FrontendLayout>
</template>
