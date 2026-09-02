<script setup>
import CTABand from '@/Components/Frontend/CTABand.vue';
import SectionHeading from '@/Components/Frontend/SectionHeading.vue';
import StatCard from '@/Components/Frontend/StatCard.vue';
import FrontendLayout from '@/Layouts/FrontendLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import {
    ArrowRight,
    Bell,
    BookOpen,
    CalendarDays,
    Clock,
    GraduationCap,
    MapPin,
    Users,
    UsersRound,
} from 'lucide-vue-next';
import { computed, onMounted, onUnmounted, ref } from 'vue';

const props = defineProps({
    sliders: { type: Array, default: () => [] },
    trades: { type: Array, default: () => [] },
    courses: { type: Array, default: () => [] },
    about: { type: Object, default: null },
    institute: { type: Object, default: null },
    notices: { type: Array, default: () => [] },
    events: { type: Array, default: () => [] },
    stats: { type: Object, default: null },
});

const active = ref(0);
let timer = null;

const next = () => {
    if (props.sliders.length) {
        active.value = (active.value + 1) % props.sliders.length;
    }
};

const prev = () => {
    if (props.sliders.length) {
        active.value = (active.value - 1 + props.sliders.length) % props.sliders.length;
    }
};

onMounted(() => {
    if (props.sliders.length > 1) {
        timer = setInterval(next, 6000);
    }
});

onUnmounted(() => clearInterval(timer));

const statItems = computed(() => [
    { label: 'Active Trades', value: props.stats?.trades ?? 0, icon: GraduationCap, tint: 'from-[#EC4899] to-[#A855F7]' },
    { label: 'Trainers', value: props.stats?.trainers ?? 0, icon: Users, tint: 'from-[#7B2CBF] to-[#9333EA]' },
    { label: 'Students', value: props.stats?.students ?? 0, icon: UsersRound, tint: 'from-[#FF6B35] to-[#FF8C42]' },
    { label: 'Established', value: props.stats?.established ?? '—', icon: CalendarDays, tint: 'from-emerald-500 to-teal-500' },
]);

const dateParts = (value) => {
    if (!value) return { day: '', month: '' };
    const d = new Date(value);
    return {
        day: d.toLocaleDateString('en-GB', { day: '2-digit' }),
        month: d.toLocaleDateString('en-GB', { month: 'short' }),
    };
};

const imageUrl = (path) =>
    path && (path.startsWith('http') || path.startsWith('/')) ? path : '/storage/' + path;

const formatDate = (value) =>
    value
        ? new Date(value).toLocaleDateString('en-GB', { day: 'numeric', month: 'short', year: 'numeric' })
        : '';

const truncate = (text, length = 120) =>
    text ? (text.length > length ? text.slice(0, length) + '…' : text) : '';
</script>

<template>
    <FrontendLayout>
        <Head title="Home" />

        <!-- HERO -->
        <section class="section-pad">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="relative overflow-hidden rounded-3xl shadow-lift ring-1 ring-slate-100">
                    <div v-if="sliders.length" class="relative">
                        <div
                            v-for="(slide, index) in sliders"
                            :key="slide.id"
                            class="absolute inset-0 transition-opacity duration-700"
                            :class="index === active ? 'opacity-100' : 'opacity-0'"
                        >
                            <img
                                :src="imageUrl(slide.image)"
                                :alt="slide.title"
                                class="h-full w-full object-cover transition-transform duration-[7000ms] ease-linear"
                                :class="index === active ? 'scale-110' : 'scale-100'"
                            />
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/95 via-slate-950/55 to-slate-950/20" />
                        </div>

                        <div class="relative flex min-h-[420px] flex-col justify-between sm:min-h-[520px]">
                            <div class="flex items-start justify-between p-4 sm:p-6">
                                <button
                                    @click="prev"
                                    class="rounded-full bg-white/10 p-2 text-white backdrop-blur transition hover:bg-white/25"
                                    aria-label="Previous slide"
                                >
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
                                </button>
                                <div class="flex items-center gap-2">
                                    <span
                                        v-for="(slide, index) in sliders"
                                        :key="slide.id"
                                        @click="active = index"
                                        class="h-2.5 cursor-pointer rounded-full transition-all"
                                        :class="index === active ? 'w-8 bg-gradient-to-r from-[#EC4899] to-[#A855F7]' : 'w-2.5 bg-white/40 hover:bg-white/70'"
                                        :aria-label="'Go to slide ' + (index + 1)"
                                    />
                                </div>
                                <button
                                    @click="next"
                                    class="rounded-full bg-white/10 p-2 text-white backdrop-blur transition hover:bg-white/25"
                                    aria-label="Next slide"
                                >
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                                </button>
                            </div>

                            <div class="pointer-events-none absolute inset-0 p-5 sm:p-10 lg:p-12">
                                <div
                                    v-if="sliders[active]"
                                    class="pointer-events-auto flex h-full flex-col justify-end max-w-2xl"
                                >
                                    <span class="inline-flex w-fit items-center gap-2 rounded-full bg-gradient-to-r from-[#EC4899] to-[#A855F7] px-4 py-1.5 text-xs font-semibold uppercase tracking-wider text-white shadow-pink-glow">
                                        <span class="h-2 w-2 animate-pulse rounded-full bg-white"></span>
                                        NSDA Training Provider
                                    </span>
                                    <h1 class="mt-4 font-display text-2xl font-extrabold tracking-tight text-white sm:text-4xl lg:text-5xl">
                                        {{ sliders[active].title }}
                                    </h1>
                                    <p v-if="sliders[active].subtitle" class="mt-3 text-base font-medium text-brand-100 sm:text-lg">{{ sliders[active].subtitle }}</p>
                                    <p v-if="sliders[active].description" class="mt-2 max-w-xl text-sm leading-relaxed text-slate-200 sm:text-base">
                                        {{ sliders[active].description }}
                                    </p>
                                    <div class="mt-6 flex flex-wrap gap-3">
                                        <Link
                                            v-if="sliders[active].button_url"
                                            :href="sliders[active].button_url"
                                            class="btn-primary"
                                        >
                                            {{ sliders[active].button_text || 'Learn More' }}
                                        </Link>
                                        <Link v-else href="/admission" class="btn-primary">
                                            Apply for Admission
                                        </Link>
                                        <Link href="/courses" class="inline-flex items-center justify-center gap-2 rounded-full border border-white/25 px-6 py-2.5 text-sm font-semibold text-white transition hover:border-white/50 hover:bg-white/10">
                                            View Courses
                                        </Link>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div v-else class="relative flex min-h-[280px] items-center justify-center bg-gradient-to-br from-[#7B2CBF] to-[#EC4899] p-8 text-center">
                        <h1 class="font-display text-3xl font-extrabold tracking-tight text-white sm:text-5xl">Welcome to Our Institute</h1>
                    </div>

                    <!-- STATS -->
                    <div v-if="stats" class="relative border-t border-slate-100 bg-white">
                        <div class="pointer-events-none absolute -right-8 -top-10 h-40 w-40 rounded-full bg-gradient-to-br from-[#EC4899]/10 to-[#A855F7]/10 blur-2xl"></div>
                        <div class="pointer-events-none absolute -bottom-10 -left-8 h-40 w-40 rounded-full bg-gradient-to-br from-[#FF8C42]/10 to-[#EC4899]/10 blur-2xl"></div>
                        <div class="relative grid grid-cols-2 gap-1.5 p-4 sm:grid-cols-4 sm:gap-4 sm:p-6">
                            <StatCard v-for="(stat, index) in statItems" :key="stat.label" v-reveal="index * 100" :label="stat.label" :value="stat.value" :icon="stat.icon" :tint="stat.tint" />
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- OUR PROGRAMS -->
        <section v-if="courses.length" class="section-pad">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <SectionHeading
                    eyebrow="Our Programs"
                    title="Explore All Courses"
                    highlight="for Your Career"
                    subtitle="Hands-on, practical courses designed to build real-world skills for your career."
                />
                <div class="mt-8 grid gap-5 sm:mt-12 sm:grid-cols-2 sm:gap-6 lg:grid-cols-3">
                    <Link
                        v-for="(course, index) in courses"
                        :key="course.id"
                        :href="route('courses.show', course.slug)"
                        v-reveal="index * 80"
                        class="group flex flex-col overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-card transition duration-300 hover:-translate-y-1 hover:border-brand-100 hover:shadow-lift"
                    >
                        <div class="relative aspect-video w-full overflow-hidden bg-slate-100">
                            <img
                                v-if="course.image"
                                :src="imageUrl(course.image)"
                                :alt="course.title"
                                class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                            />
                            <div v-else class="flex h-full w-full items-center justify-center bg-gradient-to-br from-brand-50 to-lavender font-display text-4xl font-extrabold text-brand-300">SI</div>
                            <span v-if="course.modules_count" class="absolute bottom-3 right-3 inline-flex items-center gap-1 rounded-full bg-slate-950/70 px-2.5 py-1 text-[11px] font-medium text-white backdrop-blur">
                                {{ course.modules_count }} modules
                            </span>
                        </div>
                        <div class="flex flex-1 flex-col p-4 sm:p-5">
                            <h3 class="line-clamp-2 font-display text-base font-bold leading-snug tracking-tight text-navy transition group-hover:text-brand sm:text-lg">
                                {{ course.title }}
                            </h3>
                            <div class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-2 text-sm font-medium text-slate-600">
                                <span v-if="course.level" class="inline-flex items-center gap-1.5">
                                    <GraduationCap class="h-4 w-4 text-brand" />
                                    {{ course.level }}
                                </span>
                                <span v-if="course.cycle" class="inline-flex items-center gap-1.5">
                                    <CalendarDays class="h-4 w-4 text-brand" />
                                    {{ course.cycle }}
                                </span>
                                <span v-if="course.duration" class="inline-flex items-center gap-1.5">
                                    <Clock class="h-4 w-4 text-brand" />
                                    {{ course.duration }}
                                </span>
                                <span v-if="course.modules_count" class="inline-flex items-center gap-1.5">
                                    <BookOpen class="h-4 w-4 text-brand" />
                                    {{ course.modules_count }} modules
                                </span>
                            </div>
                            <span class="mt-auto inline-flex items-center gap-1.5 pt-4 text-sm font-semibold text-brand">
                                View Course
                                <ArrowRight class="h-4 w-4 transition-transform duration-300 group-hover:translate-x-1" />
                            </span>
                        </div>
                    </Link>
                </div>
                <div class="mt-10 text-center">
                    <Link :href="route('courses')" class="btn-outline">
                        View All Courses
                        <ArrowRight class="h-4 w-4" />
                    </Link>
                </div>
            </div>
        </section>

        <!-- ABOUT PREVIEW -->
        <section v-if="about" class="section-pad bg-gradient-to-b from-cream to-lavender">
            <div class="mx-auto grid max-w-7xl items-center gap-12 px-4 sm:px-6 lg:grid-cols-2 lg:px-8">
                <div v-reveal class="relative">
                    <img
                        v-if="about.image"
                        :src="imageUrl(about.image)"
                        :alt="about.title"
                        class="aspect-video w-full rounded-3xl object-cover shadow-card"
                    />
                    <div v-else class="flex aspect-video w-full items-center justify-center rounded-3xl bg-brand-50 font-display text-5xl font-extrabold text-brand-300">SI</div>
                    <div v-if="stats?.established" class="absolute -bottom-6 -right-4 hidden rounded-full bg-gradient-to-r from-[#FF6B35] to-[#EC4899] px-6 py-4 text-white shadow-orange-glow sm:block lg:-right-6">
                        <p class="font-display text-2xl font-extrabold leading-none">{{ stats.established }}</p>
                        <p class="mt-1 text-xs font-medium uppercase tracking-wider text-white/80">Established</p>
                    </div>
                </div>
                <div v-reveal="120">
                    <SectionHeading align="left" eyebrow="About Us" :title="about.title" />
                    <p class="mt-6 leading-relaxed text-slate-600">{{ truncate(about.description, 320) }}</p>
                    <div class="mt-6 flex flex-wrap gap-2">
                        <span class="rounded-full border border-brand-100 bg-brand-50 px-3 py-1.5 text-xs font-semibold text-brand-700">Practical Training</span>
                        <span class="rounded-full border border-emerald-500/20 bg-emerald-500/10 px-3 py-1.5 text-xs font-semibold text-emerald-600">NSDA Certified</span>
                        <span class="rounded-full border border-orange-200 bg-flame-50 px-3 py-1.5 text-xs font-semibold text-flame-600">Expert Trainers</span>
                        <span class="rounded-full border border-teal-200 bg-teal-50 px-3 py-1.5 text-xs font-semibold text-teal-600">Modern Facilities</span>
                    </div>
                    <Link :href="route('about')" class="btn-outline mt-8">
                        Learn More About Us
                        <ArrowRight class="h-4 w-4" />
                    </Link>
                </div>
            </div>
        </section>

        <!-- EVENTS -->
        <section v-if="events.length" class="section-pad section-soft">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <SectionHeading
                    eyebrow="Stay Updated"
                    title="Upcoming Events"
                    subtitle="Seminars, workshops and activities happening at our institute."
                />
                <div class="mt-10 grid gap-5 sm:mt-12 sm:gap-6 lg:grid-cols-3">
                    <article v-for="(event, index) in events" :key="event.id" v-reveal="index * 100" class="card flex flex-col overflow-hidden">
                        <div class="relative aspect-video w-full overflow-hidden bg-slate-100">
                            <img
                                v-if="event.image"
                                :src="imageUrl(event.image)"
                                :alt="event.title"
                                class="h-full w-full object-cover transition duration-500 hover:scale-105"
                            />
                            <div v-else class="flex h-full w-full items-center justify-center bg-gradient-to-br from-[#EC4899]/10 to-[#A855F7]/10 font-display text-4xl font-extrabold text-brand-300">SI</div>
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/45 to-transparent" />
                            <div class="absolute bottom-3 left-3 flex h-16 w-16 flex-col items-center justify-center rounded-2xl bg-white/95 text-navy shadow-card backdrop-blur">
                                <span class="font-display text-xl font-extrabold leading-none">{{ dateParts(event.date).day }}</span>
                                <span class="text-[11px] font-semibold uppercase tracking-wider text-brand">{{ dateParts(event.date).month }}</span>
                            </div>
                        </div>
                        <div class="flex flex-1 flex-col p-5">
                            <h3 class="font-display text-lg font-bold tracking-tight text-navy">{{ event.title }}</h3>
                            <p class="mt-0.5 text-sm text-slate-500">{{ formatDate(event.date) }}</p>
                            <p class="mt-3 text-sm leading-relaxed text-slate-600">{{ truncate(event.description, 110) }}</p>
                            <p v-if="event.location" class="mt-auto flex items-center gap-2 pt-4 text-sm text-slate-500">
                                <MapPin class="h-4 w-4 text-brand" />
                                {{ event.location }}
                            </p>
                        </div>
                    </article>
                </div>
                <div class="mt-10 text-center">
                    <Link :href="route('events')" class="btn-outline">
                        All Events
                        <ArrowRight class="h-4 w-4" />
                    </Link>
                </div>
            </div>
        </section>

        <!-- NOTICES -->
        <section v-if="notices.length" class="section-pad">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
                    <SectionHeading
                        align="left"
                        eyebrow="Announcements"
                        title="Latest Notices"
                        subtitle="Official notices and updates from the institute."
                    />
                    <Link :href="route('notice')" class="hidden shrink-0 btn-ghost sm:inline-flex">
                        All Notices
                        <ArrowRight class="h-4 w-4" />
                    </Link>
                </div>
                <div class="mt-8 space-y-4 sm:mt-10">
                    <article
                        v-for="(notice, index) in notices"
                        :key="notice.id"
                        v-reveal="index * 60"
                        class="flex items-start gap-4 rounded-2xl border border-slate-100 bg-white p-5 shadow-card transition hover:-translate-y-0.5 hover:shadow-lift sm:p-6"
                    >
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-[#EC4899] to-[#A855F7] text-white shadow-pink-glow">
                            <Bell class="h-5 w-5" />
                        </div>
                        <div class="min-w-0 flex-1">
                            <h3 class="font-semibold text-navy">{{ notice.title }}</h3>
                            <p class="mt-1 text-sm leading-relaxed text-slate-600">{{ truncate(notice.description, 150) }}</p>
                        </div>
                        <span class="hidden shrink-0 rounded-full border border-brand-100 bg-brand-50 px-3 py-1 text-xs font-semibold text-brand-700 sm:block">
                            {{ formatDate(notice.published_date) }}
                        </span>
                    </article>
                </div>
                <div class="mt-8 text-center sm:hidden">
                    <Link :href="route('notice')" class="btn-ghost">
                        All Notices
                        <ArrowRight class="h-4 w-4" />
                    </Link>
                </div>
            </div>
        </section>

        <CTABand />
    </FrontendLayout>
</template>
