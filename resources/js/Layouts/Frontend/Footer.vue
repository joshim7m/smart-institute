<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { Mail, MapPin, Phone } from 'lucide-vue-next';

const page = usePage();

const nav = [
    { label: 'Home', route: 'home' },
    { label: 'Courses', route: 'courses' },
    { label: 'About', route: 'about' },
    { label: 'Gallery', route: 'gallery' },
    { label: 'Notices', route: 'notice' },
    { label: 'Events', route: 'events' },
    { label: 'Contact', route: 'contact' },
];

const programs = [
    { label: 'Admission', route: 'front.forms.admission' },
    { label: 'Trainer Application', route: 'front.forms.trainer' },
    { label: 'Bank Information', route: 'front.forms.bank' },
];
</script>

<template>
    <footer class="bg-slate-950 text-slate-300">
        <div class="mx-auto grid max-w-7xl gap-10 px-4 py-14 sm:px-6 md:grid-cols-2 lg:grid-cols-4 lg:px-8">
            <div>
                <div class="flex items-center gap-2.5">
                    <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-indigo-600 font-display text-lg font-extrabold text-white">SI</div>
                    <span class="font-display text-lg font-bold tracking-tight text-white">
                        {{ page.props.institute?.name ?? 'Smart Institute' }}
                    </span>
                </div>
                <p class="mt-4 text-sm leading-relaxed text-slate-400">
                    {{ page.props.institute?.detail?.description ?? 'NSDA Training Provider management platform for skill development in Bangladesh.' }}
                </p>
                <div v-if="page.props.socialLinks?.length" class="mt-5 flex gap-2.5">
                    <a
                        v-for="link in page.props.socialLinks"
                        :key="link.id"
                        :href="link.url"
                        target="_blank"
                        rel="noopener"
                        class="rounded-lg bg-slate-800/80 px-3 py-1.5 text-sm font-medium text-slate-300 transition hover:bg-indigo-600 hover:text-white"
                    >
                        {{ link.platform }}
                    </a>
                </div>
            </div>

            <div>
                <h3 class="text-sm font-semibold uppercase tracking-wider text-white">Quick Links</h3>
                <div class="mt-4 grid grid-cols-1 gap-2 text-sm">
                    <Link v-for="item in nav" :key="item.route" :href="route(item.route)" class="text-slate-400 transition hover:text-white">
                        {{ item.label }}
                    </Link>
                </div>
            </div>

            <div>
                <h3 class="text-sm font-semibold uppercase tracking-wider text-white">Apply</h3>
                <div class="mt-4 grid grid-cols-1 gap-2 text-sm">
                    <Link v-for="item in programs" :key="item.route" :href="route(item.route)" class="text-slate-400 transition hover:text-white">
                        {{ item.label }}
                    </Link>
                </div>
            </div>

            <div>
                <h3 class="text-sm font-semibold uppercase tracking-wider text-white">Contact</h3>
                <div class="mt-4 space-y-3 text-sm text-slate-400">
                    <p v-if="page.props.institute?.phone" class="flex items-center gap-2.5">
                        <Phone class="h-4 w-4 shrink-0 text-indigo-400" />
                        {{ page.props.institute.phone }}
                    </p>
                    <p v-if="page.props.institute?.email" class="flex items-center gap-2.5">
                        <Mail class="h-4 w-4 shrink-0 text-indigo-400" />
                        {{ page.props.institute.email }}
                    </p>
                    <p v-if="page.props.institute?.address" class="flex items-start gap-2.5">
                        <MapPin class="mt-0.5 h-4 w-4 shrink-0 text-indigo-400" />
                        <span>{{ page.props.institute.address }}</span>
                    </p>
                </div>
            </div>
        </div>

        <div class="border-t border-slate-800 py-5 text-center text-sm text-slate-500">
            © {{ new Date().getFullYear() }} {{ page.props.institute?.name ?? 'Smart Institute' }}. All rights reserved.
        </div>
    </footer>
</template>
