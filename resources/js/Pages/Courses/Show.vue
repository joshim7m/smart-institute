<script setup>
import FrontendLayout from '@/Layouts/FrontendLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import {
    ArrowLeft,
    ArrowRight,
    Check,
    ChevronDown,
    Clock,
    ListOrdered,
    MapPin,
} from 'lucide-vue-next';
import { computed, ref } from 'vue';

const props = defineProps({
    course: { type: Object, required: true },
    related: { type: Array, default: () => [] },
});

const openModules = ref(0);

const toggleModule = (index) => {
    openModules.value = openModules.value === index ? null : index;
};

const imageUrl = (path) =>
    path && (path.startsWith('http') || path.startsWith('/')) ? path : '/storage/' + path;

const truncate = (text, length = 80) =>
    text ? (text.length > length ? text.slice(0, length) + '…' : text) : '';

const totalTopics = computed(() =>
    (props.course.modules ?? []).reduce((sum, m) => sum + (m.topics?.length ?? 0), 0)
);

const outlineMeta = computed(() => [
    { icon: ListOrdered, label: 'Modules', value: props.course.modules?.length ?? 0 },
    { icon: Check, label: 'Topics', value: totalTopics.value },
    { icon: Clock, label: 'Duration', value: props.course.duration || '—' },
].filter((i) => i.value !== '—'));
</script>

<template>
    <FrontendLayout>
        <Head :title="course.title" />

        <!-- HERO -->
        <section class="section-soft border-b border-purple-100/60">
            <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 sm:py-14 lg:px-8">
                <Link :href="route('courses')" v-reveal class="inline-flex items-center gap-2 rounded-full text-sm font-semibold text-brand transition hover:text-brand-600">
                    <ArrowLeft class="h-4 w-4" />
                    Back to Courses
                </Link>

                <div class="mt-6 grid items-end gap-8 lg:grid-cols-3">
                    <div v-reveal="80" class="lg:col-span-2">
                        <span v-if="course.duration" class="inline-flex items-center gap-1.5 rounded-full bg-gradient-to-r from-[#EC4899] to-[#A855F7] px-3 py-1 text-sm font-semibold text-white shadow-pink-glow">
                            <Clock class="h-4 w-4" />
                            {{ course.duration }}
                        </span>
                        <h1 class="mt-4 font-display text-3xl font-bold leading-tight tracking-tight text-navy sm:text-4xl lg:text-5xl">
                            {{ course.title }}
                        </h1>
                        <p class="mt-4 flex items-center gap-2 text-sm text-slate-500">
                            <MapPin class="h-4 w-4" />
                            On-campus practical training · NSDA Certified
                        </p>
                    </div>
                    <div v-reveal="160" class="lg:justify-self-end">
                        <Link href="/admission" class="btn-enroll w-full lg:w-auto">Apply for Admission</Link>
                        <p class="mt-2 text-center text-xs text-slate-500 lg:text-right">Limited seats available</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- BODY -->
        <section class="section-pad">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="grid gap-10 lg:grid-cols-3">
                    <div class="lg:col-span-2">
                        <!-- IMAGE + QUICK FACTS -->
                        <div v-reveal>
                            <div class="overflow-hidden rounded-3xl bg-slate-100 shadow-card">
                                <img v-if="course.image" :src="imageUrl(course.image)" :alt="course.title" class="aspect-video w-full object-cover" />
                                <div v-else class="flex aspect-video w-full items-center justify-center bg-gradient-to-br from-brand-50 to-lavender font-display text-6xl font-extrabold text-brand-300">SI</div>
                            </div>

                            <div v-if="outlineMeta.length" class="mt-5 grid grid-cols-2 gap-3 sm:grid-cols-4">
                                <div
                                    v-for="(item, index) in outlineMeta"
                                    :key="item.label"
                                    v-reveal="60 + index * 40"
                                    class="rounded-2xl border border-slate-100 bg-white p-4 text-center shadow-sm"
                                >
                                    <item.icon class="mx-auto h-5 w-5 text-brand" />
                                    <p class="mt-2 truncate text-lg font-bold text-navy">{{ item.value }}</p>
                                    <p class="text-xs font-medium uppercase tracking-wider text-slate-400">{{ item.label }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- ABOUT -->
                        <div v-reveal="80" class="mt-10">
                            <h2 class="flex items-center gap-3 font-display text-xl font-bold tracking-tight text-navy sm:text-2xl">
                                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-[#EC4899] to-[#A855F7] text-white shadow-pink-glow">
                                    <ArrowRight class="h-5 w-5" />
                                </span>
                                About This Course
                            </h2>
                            <p class="mt-4 whitespace-pre-line leading-relaxed text-slate-600">{{ course.description }}</p>
                        </div>

                        <!-- OUTLINE -->
                        <div v-if="course.modules?.length" v-reveal="100" class="mt-12">
                            <div class="flex items-center justify-between gap-3">
                                <div class="flex items-center gap-3">
                                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-[#EC4899] to-[#A855F7] text-white shadow-pink-glow">
                                        <ListOrdered class="h-5 w-5" />
                                    </span>
                                    <h2 class="font-display text-xl font-bold tracking-tight text-navy sm:text-2xl">Course Outline</h2>
                                </div>
                                <span class="hidden rounded-full border border-brand-100 bg-brand-50 px-3 py-1 text-xs font-semibold text-brand-700 sm:inline-flex">
                                    {{ course.modules.length }} modules
                                </span>
                            </div>

                            <div class="mt-6 space-y-3">
                                <div
                                    v-for="(module, moduleIndex) in course.modules"
                                    :key="module.id ?? moduleIndex"
                                    class="overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-card transition"
                                >
                                    <button
                                        type="button"
                                        class="flex w-full items-center justify-between gap-3 p-4 text-left transition hover:bg-brand-50/60 sm:p-5"
                                        @click="toggleModule(moduleIndex)"
                                    >
                                        <div class="flex items-center gap-3">
                                            <span
                                                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg font-display text-sm font-extrabold text-white shadow-pink-glow transition"
                                                :class="openModules === moduleIndex ? 'bg-gradient-to-br from-[#EC4899] to-[#A855F7]' : 'bg-gradient-to-br from-[#FFB84D] to-[#FF6B35] shadow-orange-glow'"
                                            >
                                                {{ moduleIndex + 1 }}
                                            </span>
                                            <div class="min-w-0">
                                                <span class="block font-semibold text-navy">{{ module.title || `Module ${moduleIndex + 1}` }}</span>
                                                <span v-if="module.topics?.length" class="text-sm text-slate-500">{{ module.topics.length }} topic{{ module.topics.length > 1 ? 's' : '' }}</span>
                                            </div>
                                        </div>
                                        <ChevronDown
                                            class="h-5 w-5 shrink-0 text-slate-400 transition-transform duration-300"
                                            :class="openModules === moduleIndex ? 'rotate-180' : ''"
                                        />
                                    </button>

                                    <div v-show="openModules === moduleIndex">
                                        <ul class="space-y-3 border-t border-slate-100 px-4 py-5 sm:px-6">
                                            <li
                                                v-for="(topic, topicIndex) in module.topics ?? []"
                                                :key="topic.id ?? topicIndex"
                                                class="flex items-start gap-3"
                                            >
                                                <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-emerald-500/15 text-emerald-600">
                                                    <Check class="h-4 w-4" />
                                                </span>
                                                <span class="text-sm leading-relaxed text-slate-600">{{ topic.title }}</span>
                                                <span class="ml-auto hidden shrink-0 text-xs font-medium text-slate-300 sm:block">0{{ topicIndex + 1 }}</span>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- CTA -->
                        <div v-reveal="120" class="mt-12 overflow-hidden rounded-3xl bg-gradient-to-br from-[#EC4899] to-[#A855F7] p-6 text-white shadow-pink-glow sm:p-8">
                            <div class="flex flex-col items-start justify-between gap-6 sm:flex-row sm:items-center">
                                <div>
                                    <h2 class="font-display text-lg font-bold tracking-tight sm:text-xl">Ready to get started?</h2>
                                    <p class="mt-2 text-sm text-white/80">Admissions are open — secure your seat in this course today.</p>
                                </div>
                                <Link href="/admission" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-full bg-white px-6 py-3 text-sm font-semibold text-brand transition hover:-translate-y-0.5 hover:shadow-lg">
                                    Apply for Admission
                                    <ArrowRight class="h-4 w-4" />
                                </Link>
                            </div>
                        </div>
                    </div>

                    <!-- SIDEBAR -->
                    <aside v-if="related.length" v-reveal="140" class="space-y-4">
                        <h2 class="font-display text-lg font-bold tracking-tight text-navy">Related Courses</h2>
                        <Link
                            v-for="item in related"
                            :key="item.id"
                            :href="route('courses.show', item.slug)"
                            class="group flex gap-4 rounded-2xl border border-slate-100 bg-white p-3 shadow-card transition hover:-translate-y-0.5 hover:border-brand-100 hover:shadow-lift"
                        >
                            <div class="h-20 w-28 shrink-0 overflow-hidden rounded-xl bg-slate-100">
                                <img v-if="item.image" :src="imageUrl(item.image)" :alt="item.title" class="h-full w-full object-cover transition duration-500 group-hover:scale-105" />
                            </div>
                            <div class="min-w-0">
                                <h3 class="truncate font-semibold text-navy transition group-hover:text-brand">{{ item.title }}</h3>
                                <p v-if="item.duration" class="mt-1 flex items-center gap-1 text-sm font-medium text-brand">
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
