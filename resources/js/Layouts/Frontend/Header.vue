<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { ref } from 'vue';
import { Menu } from 'lucide-vue-next';
import MobileMenu from './MobileMenu.vue';

const page = usePage();
const mobileOpen = ref(false);

const nav = [
    { label: 'Home', route: 'home' },
    { label: 'Courses', route: 'courses' },
    { label: 'About', route: 'about' },
    { label: 'Gallery', route: 'gallery' },
    { label: 'Notices', route: 'notice' },
    { label: 'Events', route: 'events' },
    { label: 'Contact', route: 'contact' },
];
</script>

<template>
    <header class="sticky top-0 z-30 border-b border-slate-100 bg-white/95 backdrop-blur">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
            <Link href="/" class="flex items-center gap-2.5">
                <img
                    v-if="page.props.institute?.logo"
                    :src="page.props.institute.logo"
                    :alt="page.props.institute?.name ?? 'Smart Institute'"
                    class="h-10 w-auto max-w-40 object-contain"
                />
                <template v-else>
                    <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-[#EC4899] to-[#A855F7] font-display text-lg font-extrabold text-white shadow-pink-glow">
                        SI
                    </div>
                    <span class="font-display text-lg font-bold tracking-tight text-brand">
                        {{ page.props.institute?.name ?? 'Smart Institute' }}
                    </span>
                </template>
            </Link>

            <nav class="hidden items-center gap-1 md:flex">
                <Link
                    v-for="item in nav"
                    :key="item.route"
                    :href="route(item.route)"
                    class="group relative rounded-full px-3 py-2 text-sm font-medium transition hover:text-brand"
                    :class="route().current(item.route) ? 'text-brand' : 'text-slate-700'"
                >
                    {{ item.label }}
                    <span
                        class="absolute inset-x-3 -bottom-0.5 h-0.5 origin-left scale-x-0 rounded-full bg-gradient-to-r from-[#EC4899] to-[#A855F7] transition-transform duration-300 group-hover:scale-x-100"
                        :class="route().current(item.route) ? 'scale-x-100' : ''"
                    ></span>
                </Link>
                <Link href="/admission" class="btn-primary ml-3">
                    Admission
                </Link>
            </nav>

            <div class="flex items-center gap-2 md:hidden">
                <Link href="/admission" class="btn-primary px-4 py-2">Admission</Link>
                <button
                    class="flex h-11 w-11 items-center justify-center rounded-full text-slate-700 transition hover:bg-brand/10"
                    :aria-label="mobileOpen ? 'Close menu' : 'Open menu'"
                    @click="mobileOpen = true"
                >
                    <Menu class="h-6 w-6" />
                </button>
            </div>
        </div>

        <MobileMenu :open="mobileOpen" :nav="nav" @close="mobileOpen = false" />
    </header>
</template>
