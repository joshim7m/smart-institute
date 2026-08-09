<script setup>
import FrontendLayout from '@/Layouts/FrontendLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { ArrowLeft, ArrowRight, Clock } from 'lucide-vue-next';

defineProps({
    course: { type: Object, required: true },
    related: { type: Array, default: () => [] },
});

const imageUrl = (path) =>
    path && (path.startsWith('http') || path.startsWith('/')) ? path : '/storage/' + path;

const truncate = (text, length = 80) =>
    text ? (text.length > length ? text.slice(0, length) + '…' : text) : '';
</script>

<template>
    <FrontendLayout>
        <Head :title="course.title" />

        <section class="border-b border-slate-200 bg-slate-50">
            <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 sm:py-16 lg:px-8">
                <Link :href="route('courses')" v-reveal class="inline-flex items-center gap-2 text-sm font-semibold text-indigo-600 transition hover:text-indigo-700">
                    <ArrowLeft class="h-4 w-4" />
                    Back to Courses
                </Link>
                <div class="mt-6 grid items-end gap-6 lg:grid-cols-3">
                    <div v-reveal="80" class="lg:col-span-2">
                        <span v-if="course.duration" class="inline-flex items-center gap-1.5 rounded-full border border-indigo-100 bg-indigo-50 px-3 py-1 text-sm font-semibold text-indigo-700">
                            <Clock class="h-4 w-4" />
                            {{ course.duration }}
                        </span>
                        <h1 class="mt-4 font-display text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">{{ course.title }}</h1>
                    </div>
                    <div v-reveal="160" class="hidden lg:block">
                        <Link href="/admission" class="btn-primary w-full">Apply for Admission</Link>
                    </div>
                </div>
            </div>
        </section>

        <section class="section-pad">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="grid gap-10 lg:grid-cols-3">
                    <div v-reveal class="lg:col-span-2">
                        <div class="overflow-hidden rounded-2xl bg-slate-100 shadow-card">
                            <img v-if="course.image" :src="imageUrl(course.image)" :alt="course.title" class="aspect-video w-full object-cover" />
                        </div>
                        <h2 class="mt-8 font-display text-xl font-bold tracking-tight text-slate-900">About This Course</h2>
                        <p class="mt-4 whitespace-pre-line leading-relaxed text-slate-600">{{ course.description }}</p>

                        <div v-reveal="100" class="mt-10 rounded-2xl bg-slate-50 p-6 sm:p-8">
                            <h2 class="font-display text-lg font-bold tracking-tight text-slate-900">Ready to get started?</h2>
                            <p class="mt-2 text-sm text-slate-600">Admissions are open — secure your seat in this course today.</p>
                            <Link href="/admission" class="btn-primary mt-5">
                                Apply for Admission
                                <ArrowRight class="h-4 w-4" />
                            </Link>
                        </div>
                    </div>

                    <aside v-if="related.length" v-reveal="120" class="space-y-4">
                        <h2 class="font-display text-lg font-bold tracking-tight text-slate-900">Related Courses</h2>
                        <Link
                            v-for="item in related"
                            :key="item.id"
                            :href="route('courses.show', item.slug)"
                            class="group flex gap-4 rounded-2xl border border-slate-200 bg-white p-3 shadow-soft transition hover:-translate-y-0.5 hover:shadow-card"
                        >
                            <div class="h-20 w-28 shrink-0 overflow-hidden rounded-xl bg-slate-100">
                                <img v-if="item.image" :src="imageUrl(item.image)" :alt="item.title" class="h-full w-full object-cover transition duration-500 group-hover:scale-105" />
                            </div>
                            <div class="min-w-0">
                                <h3 class="truncate font-semibold text-slate-900 transition group-hover:text-indigo-600">{{ item.title }}</h3>
                                <p v-if="item.duration" class="mt-1 flex items-center gap-1 text-sm font-medium text-indigo-600">
                                    <Clock class="h-3.5 w-3.5" />
                                    {{ item.duration }}
                                </p>
                                <p class="mt-2 line-clamp-2 text-sm text-slate-600">{{ truncate(item.description) }}</p>
                            </div>
                        </Link>
                    </aside>
                </div>
            </div>
        </section>
    </FrontendLayout>
</template>
