<script setup>
import PageHero from '@/Components/Frontend/PageHero.vue';
import SectionHeading from '@/Components/Frontend/SectionHeading.vue';
import FrontendLayout from '@/Layouts/FrontendLayout.vue';
import { Head } from '@inertiajs/vue3';
import {
    BadgeCheck,
    CalendarDays,
    GraduationCap,
    HeartHandshake,
    Phone,
    Sparkles,
    Target,
    Users,
} from 'lucide-vue-next';

const props = defineProps({
    about: { type: Object, default: null },
    institute: { type: Object, default: null },
    trades: { type: Array, default: () => [] },
});

const imageUrl = (path) =>
    path && (path.startsWith('http') || path.startsWith('/')) ? path : '/storage/' + path;

const formatDate = (value) =>
    value
        ? new Date(value).toLocaleDateString('en-GB', { day: 'numeric', month: 'long', year: 'numeric' })
        : '';

const values = [
    {
        icon: Target,
        title: 'Our Mission',
        text: 'To deliver high-quality, practical skill training that prepares learners for real careers in the job market.',
        tint: 'bg-gradient-to-br from-[#FFB84D] via-[#FF8C42] to-[#FF6B35] shadow-orange-glow',
    },
    {
        icon: HeartHandshake,
        title: 'Our Vision',
        text: 'To be the region’s most trusted training provider, known for quality, integrity and learner success.',
        tint: 'bg-gradient-to-br from-emerald-500 to-emerald-700 shadow-green-glow',
    },
    {
        icon: GraduationCap,
        title: 'Our Values',
        text: 'Quality first, learner-centric teaching, modern facilities and continuous improvement in everything we do.',
        tint: 'bg-gradient-to-br from-[#A855F7] via-[#EC4899] to-[#10B981] shadow-purple-glow',
    },
];

const highlights = [
    { icon: GraduationCap, text: 'NSDA accredited training provider' },
    { icon: Users, text: 'Experienced and dedicated trainers' },
    { icon: Sparkles, text: 'Hands-on, practical skill development' },
    { icon: BadgeCheck, text: 'Recognised certification programs' },
];

const snapshot = [
    { icon: CalendarDays, tint: 'from-[#EC4899] to-[#A855F7]', label: 'Established', value: props.institute?.detail?.established_date ? formatDate(props.institute.detail.established_date) : '' },
    { icon: BadgeCheck, tint: 'from-[#FF6B35] to-[#FF8C42]', label: 'Registration No.', value: props.institute?.detail?.registration_number ?? '' },
    { icon: Phone, tint: 'from-emerald-500 to-teal-600', label: 'Contact', value: props.institute?.phone ?? '' },
].filter((s) => s.value);
</script>

<template>
    <FrontendLayout>
        <Head title="About Us" />

        <PageHero
            eyebrow="Our Institute"
            :title="about?.title ?? 'About Us'"
            subtitle="Discover who we are, the trades we teach, and the mission that drives us."
        />

        <!-- INTRO -->
        <section v-if="about" class="section-pad">
            <div class="mx-auto grid max-w-7xl items-center gap-10 px-4 sm:px-6 lg:grid-cols-2 lg:gap-14 lg:px-8">
                <div v-reveal class="relative">
                    <div class="overflow-hidden rounded-3xl shadow-card">
                        <img
                            v-if="about.image"
                            :src="imageUrl(about.image)"
                            :alt="about.title"
                            class="aspect-[4/3] w-full object-cover transition duration-700 hover:scale-105"
                        />
                        <div v-else class="flex aspect-[4/3] w-full items-center justify-center bg-gradient-to-br from-brand-50 to-lavender font-display text-6xl font-extrabold text-brand-300">SI</div>
                    </div>
                    <div
                        v-if="institute?.detail?.established_date"
                        class="absolute -bottom-5 right-4 rounded-2xl bg-gradient-to-r from-[#FF6B35] to-[#EC4899] px-5 py-4 text-white shadow-orange-glow sm:right-6"
                    >
                        <p class="font-display text-2xl font-extrabold leading-none">{{ formatDate(institute.detail.established_date).slice(-4) }}</p>
                        <p class="mt-1 text-xs font-medium uppercase tracking-wider text-white/80">Established</p>
                    </div>
                </div>

                <div v-reveal="120">
                    <span class="eyebrow">About Us</span>
                    <h2 class="mt-3 font-display text-2xl font-bold tracking-tight text-navy sm:text-3xl lg:text-4xl">{{ about.title }}</h2>
                    <p class="mt-4 whitespace-pre-line leading-relaxed text-slate-600">{{ about.description }}</p>

                    <ul class="mt-6 grid gap-3 sm:grid-cols-2">
                        <li
                            v-for="(item, index) in highlights"
                            :key="index"
                            class="flex items-start gap-3 rounded-xl border border-slate-100 bg-white p-3.5 shadow-sm"
                        >
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-gradient-to-br from-[#EC4899] to-[#A855F7] text-white shadow-pink-glow">
                                <component :is="item.icon" class="h-4 w-4" />
                            </span>
                            <span class="text-sm font-medium leading-snug text-navy">{{ item.text }}</span>
                        </li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- MISSION / VISION / VALUES -->
        <section class="section-pad section-soft">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <SectionHeading
                    eyebrow="Why We Exist"
                    title="Mission, Vision & Values"
                    subtitle="Everything we do is built around preparing learners for real, sustainable careers."
                />
                <div class="mt-10 grid gap-5 sm:mt-12 sm:grid-cols-2 sm:gap-6 lg:grid-cols-3">
                    <div v-for="(item, index) in values" :key="item.title" v-reveal="index * 100" class="card">
                        <div class="flex h-14 w-14 items-center justify-center rounded-2xl" :class="item.tint">
                            <component :is="item.icon" class="h-7 w-7 text-white" />
                        </div>
                        <h3 class="mt-4 font-display text-lg font-bold tracking-tight text-navy">{{ item.title }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ item.text }}</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- SNAPSHOT -->
        <section v-if="snapshot.length" class="section-pad">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <SectionHeading
                    eyebrow="Snapshot"
                    title="About the Institute"
                    subtitle="A quick overview of who we are and what we stand for."
                />
                <p v-if="institute?.detail?.description" class="mx-auto mt-8 max-w-3xl whitespace-pre-line text-center leading-relaxed text-slate-600">
                    {{ institute.detail.description }}
                </p>
                <div class="mx-auto mt-10 grid max-w-4xl gap-4 sm:grid-cols-3 sm:gap-6">
                    <div
                        v-for="(item, index) in snapshot"
                        :key="item.label"
                        v-reveal="index * 100"
                        class="card !p-0 overflow-hidden text-center"
                    >
                        <div class="flex items-center justify-center pt-6">
                            <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br text-white shadow-md" :class="item.tint">
                                <component :is="item.icon" class="h-6 w-6" />
                            </span>
                        </div>
                        <dt class="mt-3 px-6 text-xs font-semibold uppercase tracking-wider text-slate-500">{{ item.label }}</dt>
                        <dd class="px-6 pb-6 pt-2 font-display text-lg font-bold leading-snug tracking-tight text-navy sm:text-xl">{{ item.value }}</dd>
                    </div>
                </div>
            </div>
        </section>

        <!-- TRADES -->
        <section v-if="trades.length" class="section-pad section-soft">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <SectionHeading
                    eyebrow="Our Programs"
                    title="Trades We Offer"
                    subtitle="Skill training programs currently offered by the institute."
                />
                <div class="mt-10 grid gap-5 sm:mt-12 sm:grid-cols-2 lg:grid-cols-4">
                    <div v-for="(trade, index) in trades" :key="trade.id" v-reveal="index * 80" class="card flex flex-col">
                        <h3 class="font-display font-bold leading-snug tracking-tight text-navy">{{ trade.name }}</h3>
                        <div class="mt-4 flex flex-wrap gap-2 pt-1">
                            <span v-if="trade.code" class="inline-flex items-center rounded-full border border-brand-100 bg-brand-50 px-3 py-1 text-xs font-semibold text-brand-700">
                                <GraduationCap class="mr-1 h-3.5 w-3.5" /> {{ trade.code }}
                            </span>
                            <span v-if="trade.duration" class="inline-flex items-center rounded-full border border-slate-100 bg-slate-50 px-3 py-1 text-xs font-medium text-slate-600">
                                <CalendarDays class="mr-1 h-3.5 w-3.5" /> {{ trade.duration }}
                            </span>
                        </div>
                        <p v-if="trade.start_date" class="mt-3 pt-1 text-sm text-slate-600">Starts: {{ formatDate(trade.start_date) }}</p>
                    </div>
                </div>
            </div>
        </section>
    </FrontendLayout>
</template>
