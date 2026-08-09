<script setup>
import PageHero from '@/Components/Frontend/PageHero.vue';
import FrontendLayout from '@/Layouts/FrontendLayout.vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

defineProps({
    categories: { type: Array, default: () => [] },
    photos: { type: Object, default: null },
});

const page = usePage();

const activeCategory = computed(() => {
    const url = new URL(page.url, window.location.origin);
    return url.searchParams.get('category');
});

const imageUrl = (path) =>
    path && (path.startsWith('http') || path.startsWith('/')) ? path : '/storage/' + path;
</script>

<template>
    <FrontendLayout>
        <Head title="Gallery" />

        <PageHero
            eyebrow="Campus Life"
            title="Gallery"
            subtitle="A look inside our institute — labs, classrooms, events and activities."
        />

        <section class="section-pad">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex flex-wrap items-center justify-center gap-2">
                    <Link
                        :href="route('gallery')"
                        preserve-scroll
                        class="rounded-full px-4 py-2 text-sm font-medium transition"
                        :class="!activeCategory ? 'bg-indigo-600 text-white shadow-soft' : 'border border-slate-200 bg-white text-slate-600 hover:border-indigo-300 hover:text-indigo-600'"
                    >
                        All
                    </Link>
                    <Link
                        v-for="category in categories"
                        :key="category.id"
                        :href="route('gallery', { category: category.id })"
                        preserve-scroll
                        class="rounded-full px-4 py-2 text-sm font-medium transition"
                        :class="activeCategory === String(category.id) ? 'bg-indigo-600 text-white shadow-soft' : 'border border-slate-200 bg-white text-slate-600 hover:border-indigo-300 hover:text-indigo-600'"
                    >
                        {{ category.name }}
                        <span v-if="category.galleries_count" class="ml-1 text-xs opacity-70">({{ category.galleries_count }})</span>
                    </Link>
                </div>

                <div v-if="photos.data.length" class="mt-10 grid grid-cols-2 gap-3 sm:grid-cols-3 sm:gap-5 lg:grid-cols-4">
                    <div v-for="(photo, index) in photos.data" :key="photo.id" v-reveal="index * 60" class="group relative overflow-hidden rounded-xl bg-slate-100 shadow-soft">
                        <img
                            :src="imageUrl(photo.image)"
                            :alt="photo.title"
                            class="aspect-square w-full object-cover transition duration-500 group-hover:scale-105"
                            loading="lazy"
                        />
                        <div class="absolute inset-0 flex flex-col justify-end bg-gradient-to-t from-slate-950/80 via-transparent to-transparent p-4 opacity-0 transition duration-300 group-hover:opacity-100">
                            <h2 class="text-sm font-semibold text-white">{{ photo.title }}</h2>
                            <p v-if="photo.category" class="mt-0.5 text-xs text-slate-300">{{ photo.category.name }}</p>
                        </div>
                    </div>
                </div>
                <div v-else class="mt-10 rounded-2xl border border-dashed border-slate-300 bg-white py-20 text-center text-slate-500">
                    No photos found in this category.
                </div>

                <nav v-if="photos.links && photos.links.length > 3" class="mt-12 flex flex-wrap items-center justify-center gap-2">
                    <template v-for="(link, index) in photos.links" :key="index">
                        <Link
                            v-if="link.url"
                            :href="link.url"
                            preserve-scroll
                            class="rounded-lg border px-3 py-2 text-sm font-medium transition"
                            :class="link.active ? 'border-indigo-600 bg-indigo-600 text-white' : 'border-slate-200 bg-white text-slate-600 hover:border-indigo-300 hover:text-indigo-600'"
                        >
                            <span v-html="link.label" />
                        </Link>
                        <span v-else class="rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-400">
                            <span v-html="link.label" />
                        </span>
                    </template>
                </nav>
            </div>
        </section>
    </FrontendLayout>
</template>
