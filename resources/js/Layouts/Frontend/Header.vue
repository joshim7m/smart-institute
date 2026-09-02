<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { onBeforeUnmount, onMounted, ref } from 'vue';
import { Mail, MapPin, Menu, Phone } from 'lucide-vue-next';
import MobileMenu from './MobileMenu.vue';

const page = usePage();
const mobileOpen = ref(false);
const scrolled = ref(false);

const nav = [
    { label: 'Home', route: 'home' },
    { label: 'Courses', route: 'courses' },
    { label: 'About', route: 'about' },
    { label: 'Gallery', route: 'gallery' },
    { label: 'Notices', route: 'notice' },
    { label: 'Events', route: 'events' },
    { label: 'Contact', route: 'contact' },
];

const onScroll = () => {
    scrolled.value = window.scrollY > 8;
};

onMounted(() => window.addEventListener('scroll', onScroll, { passive: true }));
onBeforeUnmount(() => window.removeEventListener('scroll', onScroll));

const isActive = (routeName) => route().current(routeName);
</script>

<template>
    <header class="sticky top-0 z-30">
        <!-- Utility bar -->
        <div class="hidden bg-slate-950 text-slate-300 md:block">
            <div class="mx-auto flex h-9 max-w-7xl items-center justify-between px-4 text-xs sm:px-6 lg:px-8">
                <div class="flex items-center gap-5">
                    <a v-if="page.props.institute?.phone" :href="`tel:${page.props.institute.phone}`" class="flex items-center gap-1.5 transition hover:text-white">
                        <Phone class="h-3.5 w-3.5" />
                        {{ page.props.institute.phone }}
                    </a>
                    <a v-if="page.props.institute?.email" :href="`mailto:${page.props.institute.email}`" class="hidden items-center gap-1.5 transition hover:text-white sm:flex">
                        <Mail class="h-3.5 w-3.5" />
                        {{ page.props.institute.email }}
                    </a>
                </div>
                <span class="flex items-center gap-1.5 font-medium">
                    <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-[#EC4899]"></span>
                    NSDA Certified Training Provider
                </span>
            </div>
        </div>

        <!-- Main bar -->
        <div
            class="border-b border-slate-100 bg-white/95 backdrop-blur transition-shadow duration-300"
            :class="scrolled ? 'shadow-lift' : ''"
        >
            <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
                <Link href="/" class="flex items-center gap-2.5">
                    <img
                        v-if="page.props.institute?.logo"
                        :src="page.props.institute.logo"
                        :alt="page.props.institute?.name ?? 'Smart Institute'"
                        class="h-10 w-auto max-w-40 object-contain"
                    />
                    <template v-else>
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-[#EC4899] to-[#A855F7] font-display text-lg font-extrabold text-white shadow-pink-glow">
                            SI
                        </div>
                        <span class="flex flex-col leading-tight">
                            <span class="font-display text-base font-bold tracking-tight text-brand sm:text-lg">
                                {{ page.props.institute?.name ?? 'Smart Institute' }}
                            </span>
                            <span class="hidden text-[11px] font-medium uppercase tracking-wider text-slate-400 sm:block">Skill Development</span>
                        </span>
                    </template>
                </Link>

                <nav class="hidden items-center gap-1 lg:flex">
                    <Link
                        v-for="item in nav"
                        :key="item.route"
                        :href="route(item.route)"
                        class="group relative rounded-full px-3 py-2 text-sm font-medium transition hover:text-brand"
                        :class="isActive(item.route) ? 'text-brand' : 'text-slate-700'"
                    >
                        {{ item.label }}
                        <span
                            class="absolute inset-x-3 -bottom-0.5 h-0.5 origin-left scale-x-0 rounded-full bg-gradient-to-r from-[#EC4899] to-[#A855F7] transition-transform duration-300 group-hover:scale-x-100"
                            :class="isActive(item.route) ? 'scale-x-100' : ''"
                        ></span>
                    </Link>
                    <Link href="/admission" class="btn-primary ml-3">
                        Admission
                    </Link>
                </nav>

                <div class="flex items-center gap-2 lg:hidden">
                    <Link href="/admission" class="btn-primary px-4 py-2">Admission</Link>
                    <button
                        class="flex h-11 w-11 items-center justify-center rounded-full text-slate-700 transition hover:bg-brand/10 hover:text-brand"
                        :aria-label="mobileOpen ? 'Close menu' : 'Open menu'"
                        @click="mobileOpen = true"
                    >
                        <Menu class="h-6 w-6" />
                    </button>
                </div>
            </div>
        </div>

        <MobileMenu :open="mobileOpen" :nav="nav" @close="mobileOpen = false" />
    </header>
</template>
