<script setup>
import PageHero from '@/Components/Frontend/PageHero.vue';
import FrontendLayout from '@/Layouts/FrontendLayout.vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import { computed, onBeforeUnmount, onMounted, ref, watch } from 'vue';
import { ChevronLeft, ChevronRight, X } from 'lucide-vue-next';

const props = defineProps({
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

const lightboxIndex = ref(null);

const photoList = computed(() => props.photos?.data ?? []);

const showNext = () => {
    if (lightboxIndex.value === null) return;
    lightboxIndex.value = (lightboxIndex.value + 1) % photoList.value.length;
};

const showPrev = () => {
    if (lightboxIndex.value === null) return;
    lightboxIndex.value = (lightboxIndex.value - 1 + photoList.value.length) % photoList.value.length;
};

const closeLightbox = () => {
    lightboxIndex.value = null;
};

const onKeydown = (event) => {
    if (lightboxIndex.value === null) return;
    if (event.key === 'Escape') closeLightbox();
    if (event.key === 'ArrowRight') showNext();
    if (event.key === 'ArrowLeft') showPrev();
};

onMounted(() => window.addEventListener('keydown', onKeydown));
onBeforeUnmount(() => window.removeEventListener('keydown', onKeydown));

watch(lightboxIndex, (value) => {
    document.body.style.overflow = value === null ? '' : 'hidden';
});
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
                        class="rounded-full px-5 py-2 text-sm font-medium transition"
                        :class="!activeCategory ? 'bg-gradient-to-r from-[#EC4899] to-[#A855F7] text-white shadow-pink-glow' : 'bg-brand-100 text-brand-700 hover:bg-brand-200'"
                    >
                        All
                    </Link>
                    <Link
                        v-for="category in categories"
                        :key="category.id"
                        :href="route('gallery', { category: category.id })"
                        preserve-scroll
                        class="rounded-full px-5 py-2 text-sm font-medium transition"
                        :class="activeCategory === String(category.id) ? 'bg-gradient-to-r from-[#EC4899] to-[#A855F7] text-white shadow-pink-glow' : 'bg-brand-100 text-brand-700 hover:bg-brand-200'"
                    >
                        {{ category.name }}
                        <span v-if="category.galleries_count" class="ml-1 text-xs opacity-70">({{ category.galleries_count }})</span>
                    </Link>
                </div>

                <div v-if="photos.data.length" class="mt-10 grid grid-cols-2 gap-3 sm:grid-cols-3 sm:gap-5 lg:grid-cols-4">
                    <div v-for="(photo, index) in photos.data" :key="photo.id" v-reveal="index * 60" class="group relative cursor-pointer overflow-hidden rounded-2xl bg-slate-100 shadow-card" @click="lightboxIndex = index">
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

        <Teleport to="body">
            <Transition name="lightbox">
                <div
                    v-if="lightboxIndex !== null && photoList[lightboxIndex]"
                    class="fixed inset-0 z-[100] flex flex-col items-center justify-center bg-slate-950/90 p-4 backdrop-blur-sm sm:p-8"
                    @click.self="closeLightbox"
                >
                    <button
                        @click="closeLightbox"
                        class="absolute right-5 top-5 z-10 rounded-full bg-white/10 p-2.5 text-white transition hover:bg-white/25"
                        aria-label="Close"
                    >
                        <X class="h-6 w-6" />
                    </button>

                    <button
                        v-if="photoList.length > 1"
                        @click="showPrev"
                        class="absolute left-4 top-1/2 z-10 -translate-y-1/2 rounded-full bg-white/10 p-3 text-white transition hover:bg-white/25"
                        aria-label="Previous image"
                    >
                        <ChevronLeft class="h-7 w-7" />
                    </button>

                    <img
                        :src="imageUrl(photoList[lightboxIndex].image)"
                        :alt="photoList[lightboxIndex].title"
                        class="max-h-[78vh] max-w-full rounded-xl object-contain shadow-2xl"
                    />

                    <button
                        v-if="photoList.length > 1"
                        @click="showNext"
                        class="absolute right-4 top-1/2 z-10 -translate-y-1/2 rounded-full bg-white/10 p-3 text-white transition hover:bg-white/25"
                        aria-label="Next image"
                    >
                        <ChevronRight class="h-7 w-7" />
                    </button>

                    <div class="mt-4 text-center text-white">
                        <p class="text-sm font-semibold">{{ photoList[lightboxIndex].title }}</p>
                        <p v-if="photoList[lightboxIndex].category" class="mt-0.5 text-xs text-slate-300">{{ photoList[lightboxIndex].category.name }}</p>
                        <p class="mt-2 text-xs text-slate-400">{{ lightboxIndex + 1 }} / {{ photoList.length }}</p>
                    </div>
                </div>
            </Transition>
        </Teleport>
    </FrontendLayout>
</template>

<style scoped>
.lightbox-enter-active,
.lightbox-leave-active {
    transition: opacity 0.25s ease;
}
.lightbox-enter-from,
.lightbox-leave-to {
    opacity: 0;
}
</style>
