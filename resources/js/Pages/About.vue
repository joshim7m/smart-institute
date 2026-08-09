<script setup>
import PageHero from '@/Components/Frontend/PageHero.vue';
import SectionHeading from '@/Components/Frontend/SectionHeading.vue';
import FrontendLayout from '@/Layouts/FrontendLayout.vue';
import { Head } from '@inertiajs/vue3';
import { GraduationCap, HeartHandshake, Target } from 'lucide-vue-next';

defineProps({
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
        color: 'bg-gradient-to-br from-[#FFB84D] via-[#FF8C42] to-[#FF6B35] shadow-orange-glow',
    },
    {
        icon: HeartHandshake,
        title: 'Our Vision',
        text: 'To be the region’s most trusted training provider, known for quality, integrity and learner success.',
        color: 'bg-gradient-to-br from-emerald-500 to-emerald-700 shadow-green-glow',
    },
    {
        icon: GraduationCap,
        title: 'Our Values',
        text: 'Quality first, learner-centric teaching, modern facilities and continuous improvement in everything we do.',
        color: 'bg-gradient-to-br from-[#A855F7] via-[#EC4899] to-[#10B981] shadow-purple-glow',
    },
];
</script>

<template>
    <FrontendLayout>
        <Head title="About Us" />

        <PageHero
            eyebrow="Our Institute"
            :title="about?.title ?? 'About Us'"
            subtitle="Learn more about our institute, our trades and our mission."
        />

        <section v-if="about" class="section-pad">
            <div class="mx-auto grid max-w-7xl items-start gap-12 px-4 sm:px-6 lg:grid-cols-2 lg:px-8">
                <div v-reveal>
                    <img
                        v-if="about.image"
                        :src="imageUrl(about.image)"
                        :alt="about.title"
                        class="aspect-video w-full rounded-3xl object-cover shadow-card"
                    />
                    <div v-else class="flex aspect-video w-full items-center justify-center rounded-3xl bg-brand-50 font-display text-5xl font-extrabold text-brand-300">SI</div>
                </div>
                <div v-reveal="120" class="space-y-5 leading-relaxed text-slate-600">
                    <p class="whitespace-pre-line">{{ about.description }}</p>
                </div>
            </div>
        </section>

        <section class="section-pad section-soft">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <SectionHeading
                    eyebrow="Why We Exist"
                    title="Mission, Vision & Values"
                    subtitle="Everything we do is built around preparing learners for real, sustainable careers."
                />
                <div class="mt-10 grid gap-5 sm:mt-12 sm:grid-cols-2 sm:gap-6 lg:grid-cols-3">
                    <div v-for="(item, index) in values" :key="item.title" v-reveal="index * 100" class="card">
                        <div class="flex h-14 w-14 items-center justify-center rounded-2xl" :class="item.color">
                            <component :is="item.icon" class="h-7 w-7 text-white" />
                        </div>
                        <h3 class="mt-4 font-display text-lg font-bold tracking-tight text-navy">{{ item.title }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ item.text }}</p>
                    </div>
                </div>
            </div>
        </section>

        <section v-if="institute?.detail" class="section-pad">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <SectionHeading
                    eyebrow="Snapshot"
                    title="About the Institute"
                    subtitle="A quick overview of who we are and what we stand for."
                />
                <p class="mx-auto mt-8 max-w-3xl whitespace-pre-line text-center leading-relaxed text-slate-600">
                    {{ institute.detail.description }}
                </p>
                <dl class="mx-auto mt-10 grid max-w-4xl gap-5 sm:grid-cols-3">
                    <div v-reveal="0" v-if="institute.detail.established_date" class="rounded-2xl border border-slate-100 bg-white p-6 text-center shadow-card">
                        <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Established</dt>
                        <dd class="mt-2 font-display text-xl font-bold tracking-tight text-navy">{{ formatDate(institute.detail.established_date) }}</dd>
                    </div>
                    <div v-reveal="100" v-if="institute.detail.registration_number" class="rounded-2xl border border-slate-100 bg-white p-6 text-center shadow-card">
                        <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Registration No.</dt>
                        <dd class="mt-2 font-display text-xl font-bold tracking-tight text-navy">{{ institute.detail.registration_number }}</dd>
                    </div>
                    <div v-reveal="200" v-if="institute.phone" class="rounded-2xl border border-slate-100 bg-white p-6 text-center shadow-card">
                        <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Contact</dt>
                        <dd class="mt-2 font-display text-xl font-bold tracking-tight text-navy">{{ institute.phone }}</dd>
                    </div>
                </dl>
            </div>
        </section>

        <section v-if="trades.length" class="section-pad section-soft">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <SectionHeading
                    eyebrow="Our Programs"
                    title="Trades We Offer"
                    subtitle="Skill training programs currently offered by the institute."
                />
                <div class="mt-10 grid gap-5 sm:mt-12 sm:grid-cols-2 lg:grid-cols-4">
                    <div v-for="(trade, index) in trades" :key="trade.id" v-reveal="index * 80" class="card">
                        <div class="flex items-center justify-between gap-3">
                            <h3 class="font-display font-bold tracking-tight text-navy">{{ trade.name }}</h3>
                            <span v-if="trade.code" class="shrink-0 rounded-full border border-brand-100 bg-brand-50 px-2.5 py-0.5 text-xs font-semibold text-brand-700">{{ trade.code }}</span>
                        </div>
                        <p v-if="trade.duration" class="mt-3 text-sm text-slate-600">Duration: {{ trade.duration }}</p>
                        <p v-if="trade.start_date" class="mt-1 text-sm text-slate-600">Starts: {{ formatDate(trade.start_date) }}</p>
                    </div>
                </div>
            </div>
        </section>
    </FrontendLayout>
</template>
