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
    <header class="sticky top-0 z-30 border-b border-slate-200 bg-white/95 backdrop-blur">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
            <Link href="/" class="flex items-center gap-2.5">
                <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-indigo-600 font-display text-lg font-extrabold text-white shadow-soft">
                    SI
                </div>
                <span class="font-display text-lg font-bold tracking-tight text-slate-900">
                    {{ page.props.institute?.name ?? 'Smart Institute' }}
                </span>
            </Link>

            <nav class="hidden items-center gap-1 md:flex">
                <Link
                    v-for="item in nav"
                    :key="item.route"
                    :href="route(item.route)"
                    class="group relative rounded-lg px-3 py-2 text-sm font-medium transition hover:text-indigo-600"
                    :class="route().current(item.route) ? 'text-indigo-600' : 'text-slate-600'"
                >
                    {{ item.label }}
                    <span
                        class="absolute inset-x-3 -bottom-0.5 h-0.5 origin-left scale-x-0 rounded-full bg-indigo-600 transition-transform duration-300 group-hover:scale-x-100"
                        :class="route().current(item.route) ? 'scale-x-100' : ''"
                    ></span>
                </Link>
                <Link href="/admission" class="ml-3 btn-primary">
                    Admission
                </Link>
            </nav>

            <div class="flex items-center gap-2 md:hidden">
                <Link href="/admission" class="btn-primary px-3.5 py-2">Admission</Link>
                <button
                    class="flex h-11 w-11 items-center justify-center rounded-lg text-slate-700 transition hover:bg-slate-100"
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
