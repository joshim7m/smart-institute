<script setup>
import PageHero from '@/Components/Frontend/PageHero.vue';
import FrontendLayout from '@/Layouts/FrontendLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { MapPin } from 'lucide-vue-next';

defineProps({
    upcoming: { type: Object, default: null },
    past: { type: Array, default: () => [] },
});

const imageUrl = (path) =>
    path && (path.startsWith('http') || path.startsWith('/')) ? path : '/storage/' + path;

const dateParts = (value) => {
    if (!value) return { day: '', month: '', full: '' };
    const d = new Date(value);
    return {
        day: d.toLocaleDateString('en-GB', { day: '2-digit' }),
        month: d.toLocaleDateString('en-GB', { month: 'short' }),
        full: d.toLocaleDateString('en-GB', { weekday: 'short', day: 'numeric', month: 'long', year: 'numeric' }),
    };
};

const truncate = (text, length = 120) =>
    text ? (text.length > length ? text.slice(0, length) + '…' : text) : '';
</script>

<template>
    <FrontendLayout>
        <Head title="Events" />

        <PageHero
            eyebrow="Campus Activities"
            title="Events"
            subtitle="Seminars, workshops and activities happening at our institute."
        />

        <section class="section-pad">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <h2 class="font-display text-xl font-bold tracking-tight text-navy sm:text-2xl">Upcoming Events</h2>

                <div v-if="upcoming.data.length" class="mt-6 grid gap-5 sm:mt-8 sm:grid-cols-2 sm:gap-6 lg:grid-cols-3">
                    <article v-for="(event, index) in upcoming.data" :key="event.id" v-reveal="index * 80" class="card flex flex-col overflow-hidden p-0">
                        <div v-if="event.image" class="relative aspect-video overflow-hidden bg-slate-100">
                            <img :src="imageUrl(event.image)" :alt="event.title" class="h-full w-full object-cover transition duration-500 group-hover:scale-105" />
                        </div>
                        <div class="flex flex-1 flex-col p-5">
                            <div class="flex items-center gap-3">
                                <div class="flex h-14 w-14 shrink-0 flex-col items-center justify-center rounded-2xl bg-gradient-to-br from-[#EC4899] to-[#A855F7] text-white shadow-pink-glow">
                                    <span class="font-display text-lg font-extrabold leading-none">{{ dateParts(event.date).day }}</span>
                                    <span class="text-[11px] font-semibold uppercase tracking-wider text-white/80">{{ dateParts(event.date).month }}</span>
                                </div>
                                <div>
                                    <h3 class="font-display text-lg font-bold tracking-tight text-navy">{{ event.title }}</h3>
                                    <p class="text-sm text-slate-500">{{ dateParts(event.date).full }}</p>
                                </div>
                            </div>
                            <p class="mt-4 text-sm leading-relaxed text-slate-600">{{ truncate(event.description) }}</p>
                            <p v-if="event.location" class="mt-auto flex items-center gap-2 pt-4 text-sm text-slate-500">
                                <MapPin class="h-4 w-4 text-brand" />
                                {{ event.location }}
                            </p>
                        </div>
                    </article>
                </div>
                <div v-else class="mt-6 rounded-2xl border border-dashed border-slate-300 bg-white py-16 text-center text-slate-500">
                    No upcoming events scheduled.
                </div>

                <nav v-if="upcoming.links && upcoming.links.length > 3" class="mt-10 flex flex-wrap items-center justify-center gap-2">
                    <template v-for="(link, index) in upcoming.links" :key="index">
                        <Link
                            v-if="link.url"
                            :href="link.url"
                            preserve-scroll
                            class="rounded-full px-4 py-2 text-sm font-medium transition"
                            :class="link.active ? 'bg-gradient-to-r from-[#EC4899] to-[#A855F7] text-white shadow-pink-glow' : 'border border-slate-200 bg-white text-slate-600 hover:border-brand/40 hover:text-brand'"
                        >
                            <span v-html="link.label" />
                        </Link>
                        <span v-else class="rounded-full border border-slate-200 bg-slate-50 px-4 py-2 text-sm text-slate-400">
                            <span v-html="link.label" />
                        </span>
                    </template>
                </nav>

                <template v-if="past.length">
                    <h2 class="mt-16 font-display text-xl font-bold tracking-tight text-navy sm:text-2xl">Past Events</h2>
                    <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                        <article v-for="(event, index) in past" :key="event.id" v-reveal="index * 60" class="card p-5">
                            <p class="text-xs font-semibold uppercase tracking-wider text-brand-500">{{ dateParts(event.date).month }} {{ dateParts(event.date).day }}</p>
                            <h3 class="mt-2 font-display font-bold tracking-tight text-navy">{{ event.title }}</h3>
                            <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ truncate(event.description, 100) }}</p>
                            <p v-if="event.location" class="mt-3 flex items-center gap-1.5 text-sm text-slate-500">
                                <MapPin class="h-3.5 w-3.5 text-brand" />
                                {{ event.location }}
                            </p>
                        </article>
                    </div>
                </template>
            </div>
        </section>
    </FrontendLayout>
</template>
