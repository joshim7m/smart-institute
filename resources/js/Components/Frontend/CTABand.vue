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
    <section class="section-soft border-t border-purple-100/60">
        <div v-reveal class="mx-auto max-w-7xl px-4 py-16 text-center sm:px-6 sm:py-20 lg:px-8">
            <p class="eyebrow">{{ eyebrow }}</p>
            <h2 class="mx-auto mt-4 max-w-2xl font-display text-2xl font-bold tracking-tight text-navy sm:text-4xl">
                {{ title }}
            </h2>
            <p class="mx-auto mt-4 max-w-2xl leading-relaxed text-slate-600">{{ subtitle }}</p>
            <div class="mt-8 flex flex-col justify-center gap-3 sm:flex-row sm:gap-4">
                <Link :href="route(primaryRoute)" class="btn-primary group">
                    {{ primaryLabel }}
                    <ArrowRight class="h-4 w-4 transition-transform duration-300 group-hover:translate-x-1" />
                </Link>
                <Link :href="route(secondaryRoute)" class="btn-outline group">
                    {{ secondaryLabel }}
                    <ArrowRight class="h-4 w-4 transition-transform duration-300 group-hover:translate-x-1" />
                </Link>
            </div>
        </div>
    </section>
</template>
