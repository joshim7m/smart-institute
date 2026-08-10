<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import {
    Facebook,
    Instagram,
    Linkedin,
    Mail,
    MapPin,
    MessageCircle,
    Phone,
    Twitter,
    Youtube,
} from 'lucide-vue-next';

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

const platformIcons = {
    facebook: Facebook,
    youtube: Youtube,
    linkedin: Linkedin,
    instagram: Instagram,
    twitter: Twitter,
    whatsapp: MessageCircle,
};

const socialIcon = (platform) => platformIcons[platform?.toLowerCase()] ?? MessageCircle;

const socialTint = {
    facebook: 'bg-[#1877F2]/10 text-[#1877F2] hover:bg-[#1877F2] hover:text-white',
    youtube: 'bg-[#FF0000]/10 text-[#FF0000] hover:bg-[#FF0000] hover:text-white',
    linkedin: 'bg-[#0077B5]/10 text-[#0077B5] hover:bg-[#0077B5] hover:text-white',
    instagram: 'bg-[#EC4899]/10 text-[#EC4899] hover:bg-[#EC4899] hover:text-white',
    twitter: 'bg-[#1DA1F2]/10 text-[#1DA1F2] hover:bg-[#1DA1F2] hover:text-white',
    whatsapp: 'bg-[#25D366]/10 text-[#25D366] hover:bg-[#25D366] hover:text-white',
};

const socialTintFor = (platform) => socialTint[platform?.toLowerCase()] ?? 'bg-brand/10 text-brand hover:bg-brand hover:text-white';
</script>

<template>
    <footer class="footer-gradient text-slate-600">
        <div class="relative overflow-hidden">
            <div class="pointer-events-none absolute -right-16 -top-16 h-56 w-56 rounded-full bg-purple-200/40 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-16 -left-16 h-56 w-56 rounded-full bg-pink-200/30 blur-3xl"></div>

            <div class="relative mx-auto grid max-w-7xl gap-10 px-4 py-14 sm:px-6 md:grid-cols-2 lg:grid-cols-4 lg:px-8">
                <div class="flex flex-col items-center text-center md:items-start md:text-left">
                    <div class="flex items-center gap-2.5">
                        <img
                            v-if="page.props.institute?.logo"
                            :src="page.props.institute.logo"
                            :alt="page.props.institute?.name ?? 'Smart Institute'"
                            class="h-10 w-auto max-w-40 object-contain grayscale"
                        />
                        <template v-else>
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-[#EC4899] to-[#A855F7] font-display text-lg font-extrabold text-white shadow-pink-glow">
                                SI
                            </div>
                            <span class="font-display text-lg font-bold tracking-tight text-brand">
                                {{ page.props.institute?.name ?? 'Smart Institute' }}
                            </span>
                        </template>
                    </div>
                    <p class="mt-4 text-sm leading-relaxed">
                        {{ page.props.institute?.detail?.description ?? 'NSDA Training Provider management platform for skill development in Bangladesh.' }}
                    </p>
                    <div v-if="page.props.socialLinks?.length" class="mt-5 flex flex-wrap justify-center gap-2.5 md:justify-start">
                        <a
                            v-for="link in page.props.socialLinks"
                            :key="link.id"
                            :href="link.url"
                            target="_blank"
                            rel="noopener"
                            :aria-label="link.platform"
                            class="flex h-10 w-10 items-center justify-center rounded-full shadow-sm transition hover:-translate-y-1 hover:scale-110 hover:shadow-lg"
                            :class="socialTintFor(link.platform)"
                        >
                            <component :is="socialIcon(link.platform)" class="h-5 w-5" />
                        </a>
                    </div>
                </div>

                <div class="flex flex-col items-center text-center md:items-start md:text-left">
                    <h3 class="border-b-2 border-brand-500 pb-2 text-base font-bold text-navy">Quick Links</h3>
                    <div class="mt-4 grid grid-cols-1 gap-2 text-sm">
                        <Link v-for="item in nav" :key="item.route" :href="route(item.route)" class="text-slate-600 transition hover:text-brand">
                            {{ item.label }}
                        </Link>
                    </div>
                </div>

                <div class="flex flex-col items-center text-center md:items-start md:text-left">
                    <h3 class="border-b-2 border-brand-500 pb-2 text-base font-bold text-navy">Apply</h3>
                    <div class="mt-4 grid grid-cols-1 gap-2 text-sm">
                        <Link v-for="item in programs" :key="item.route" :href="route(item.route)" class="text-slate-600 transition hover:text-brand">
                            {{ item.label }}
                        </Link>
                    </div>
                </div>

                <div class="flex flex-col items-center text-center md:items-start md:text-left">
                    <h3 class="border-b-2 border-brand-500 pb-2 text-base font-bold text-navy">Contact</h3>
                    <div class="mt-4 space-y-3 text-sm">
                        <p v-if="page.props.institute?.phone" class="flex items-center justify-center gap-2.5 md:justify-start">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-white shadow-sm">
                                <Phone class="h-4 w-4 text-brand" />
                            </span>
                            <span class="font-bold text-navy">{{ page.props.institute.phone }}</span>
                        </p>
                        <p v-if="page.props.institute?.email" class="flex items-center justify-center gap-2.5 md:justify-start">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-white shadow-sm">
                                <Mail class="h-4 w-4 text-brand" />
                            </span>
                            <span class="font-bold text-navy">{{ page.props.institute.email }}</span>
                        </p>
                        <p v-if="page.props.institute?.address" class="flex items-start justify-center gap-2.5 md:justify-start">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-white shadow-sm">
                                <MapPin class="h-4 w-4 text-brand" />
                            </span>
                            <span class="font-bold text-navy">{{ page.props.institute.address }}</span>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="relative border-t border-purple-100/60 py-5 text-center text-sm">
            {{
                page.props.institute?.copyright ||
                `© ${new Date().getFullYear()} ${page.props.institute?.name ?? 'Smart Institute'}. All rights reserved.`
            }}
        </div>
    </footer>
</template>
