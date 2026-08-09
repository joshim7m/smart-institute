<script setup>
import PageHero from '@/Components/Frontend/PageHero.vue';
import FrontendLayout from '@/Layouts/FrontendLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { ArrowRight, Clock } from 'lucide-vue-next';

defineProps({
    courses: { type: Object, default: null },
});

const imageUrl = (path) =>
    path && (path.startsWith('http') || path.startsWith('/')) ? path : '/storage/' + path;

const truncate = (text, length = 110) =>
    text ? (text.length > length ? text.slice(0, length) + '…' : text) : '';
</script>

<template>
    <FrontendLayout>
        <Head title="Courses" />

        <PageHero
            eyebrow="Skill Development"
            title="Our Courses"
            subtitle="Browse our short-term skill development courses and start your journey today."
        />

        <section class="section-pad">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div v-if="courses.data.length" class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                    <Link
                        v-for="(course, index) in courses.data"
                        :key="course.id"
                        :href="route('courses.show', course.slug)"
                        v-reveal="index * 80"
                        class="group card overflow-hidden p-0"
                    >
                        <div class="relative aspect-video overflow-hidden bg-slate-100">
                            <img
                                v-if="course.image"
                                :src="imageUrl(course.image)"
                                :alt="course.title"
                                class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                            />
                            <div v-else class="flex h-full w-full items-center justify-center bg-brand-50 font-display text-4xl font-extrabold text-brand-300">SI</div>
                            <span v-if="course.duration" class="absolute left-3 top-3 inline-flex items-center gap-1.5 rounded-full bg-white px-3 py-1 text-xs font-semibold text-brand shadow-sm">
                                <Clock class="h-3.5 w-3.5" />
                                {{ course.duration }}
                            </span>
                        </div>
                        <div class="p-5">
                            <h2 class="font-display font-bold tracking-tight text-navy transition group-hover:text-brand">{{ course.title }}</h2>
                            <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ truncate(course.description) }}</p>
                            <span class="mt-4 inline-flex items-center gap-1 text-sm font-semibold text-brand">
                                View Course
                                <ArrowRight class="h-4 w-4 transition-transform group-hover:translate-x-1" />
                            </span>
                        </div>
                    </Link>
                </div>
                <div v-else class="rounded-2xl border border-dashed border-slate-300 bg-white py-20 text-center text-slate-500">
                    No courses available right now.
                </div>

                <nav v-if="courses.links && courses.links.length > 3" class="mt-12 flex flex-wrap items-center justify-center gap-2">
                    <template v-for="(link, index) in courses.links" :key="index">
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
            </div>
        </section>
    </FrontendLayout>
</template>
