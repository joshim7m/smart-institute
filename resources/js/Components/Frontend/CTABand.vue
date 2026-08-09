<script setup>
import { Link } from '@inertiajs/vue3';
import { ArrowRight } from 'lucide-vue-next';

defineProps({
    eyebrow: { type: String, default: 'Admissions Open' },
    title: { type: String, default: 'Shape your career with us' },
    subtitle: { type: String, default: 'Admissions are open for the current session. Apply now to secure your seat in our practical skill-development programs.' },
    primaryLabel: { type: String, default: 'Apply for Admission' },
    primaryRoute: { type: String, default: 'front.forms.admission' },
    secondaryLabel: { type: String, default: 'Explore Courses' },
    secondaryRoute: { type: String, default: 'courses' },
});
</script>

<template>
    <section class="bg-slate-950">
        <div v-reveal class="mx-auto max-w-7xl px-4 py-16 text-center sm:px-6 sm:py-20 lg:px-8">
            <p class="text-[11px] font-semibold uppercase tracking-eyebrow text-indigo-400">{{ eyebrow }}</p>
            <h2 class="mx-auto mt-3 max-w-2xl font-display text-2xl font-bold tracking-tight text-white sm:text-4xl">
                {{ title }}
            </h2>
            <p class="mx-auto mt-4 max-w-2xl leading-relaxed text-slate-400">{{ subtitle }}</p>
            <div class="mt-8 flex flex-col justify-center gap-3 sm:flex-row sm:gap-4">
                <Link :href="route(primaryRoute)" class="btn-primary group">
                    {{ primaryLabel }}
                    <ArrowRight class="h-4 w-4 transition-transform duration-300 group-hover:translate-x-1" />
                </Link>
                <Link :href="route(secondaryRoute)" class="group inline-flex items-center justify-center gap-2 rounded-lg border border-slate-700 bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white transition hover:border-slate-500 hover:bg-slate-800">
                    {{ secondaryLabel }}
                    <ArrowRight class="h-4 w-4 transition-transform duration-300 group-hover:translate-x-1" />
                </Link>
            </div>
        </div>
    </section>
</template>
