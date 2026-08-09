<script setup>
import PageHero from '@/Components/Frontend/PageHero.vue';
import FrontendLayout from '@/Layouts/FrontendLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { Bell } from 'lucide-vue-next';

defineProps({
    notices: { type: Object, default: null },
});

const formatDate = (value) =>
    value
        ? new Date(value).toLocaleDateString('en-GB', { day: 'numeric', month: 'long', year: 'numeric' })
        : '';
</script>

<template>
    <FrontendLayout>
        <Head title="Notices" />

        <PageHero
            eyebrow="Announcements"
            title="Notices"
            subtitle="Official notices and announcements from the institute."
        />

        <section class="section-pad">
            <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
                <div v-if="notices.data.length" class="space-y-4">
                    <article
                        v-for="(notice, index) in notices.data"
                        :key="notice.id"
                        v-reveal="index * 80"
                        class="flex items-start gap-4 rounded-2xl border border-slate-100 bg-white p-5 shadow-card transition hover:-translate-y-0.5 hover:shadow-lift sm:p-6"
                    >
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-[#EC4899] to-[#A855F7] text-white shadow-pink-glow">
                            <Bell class="h-5 w-5" />
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                                <h2 class="font-display text-lg font-bold tracking-tight text-navy">{{ notice.title }}</h2>
                                <span class="shrink-0 self-start rounded-full border border-brand-100 bg-brand-50 px-3 py-1 text-xs font-semibold text-brand-700 sm:self-center">
                                    {{ formatDate(notice.published_date) }}
                                </span>
                            </div>
                            <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-slate-600">{{ notice.description }}</p>
                        </div>
                    </article>
                </div>
                <div v-else class="rounded-2xl border border-dashed border-slate-300 bg-white py-20 text-center text-slate-500">
                    No notices available right now.
                </div>

                <nav v-if="notices.links && notices.links.length > 3" class="mt-12 flex flex-wrap items-center justify-center gap-2">
                    <template v-for="(link, index) in notices.links" :key="index">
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
