<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { onBeforeUnmount, onMounted, watch } from 'vue';
import { ArrowRight, Mail, MapPin, Phone, X } from 'lucide-vue-next';

const props = defineProps({
    open: { type: Boolean, default: false },
    nav: { type: Array, default: () => [] },
});

const emit = defineEmits(['close']);

const page = usePage();

const onKeydown = (event) => {
    if (event.key === 'Escape') emit('close');
};

watch(
    () => props.open,
    (isOpen) => {
        document.body.style.overflow = isOpen ? 'hidden' : '';
    },
);

onMounted(() => window.addEventListener('keydown', onKeydown));
onBeforeUnmount(() => {
    window.removeEventListener('keydown', onKeydown);
    document.body.style.overflow = '';
});
</script>

<template>
    <Teleport to="body">
        <transition
            enter-active-class="transition-opacity duration-200"
            enter-from-class="opacity-0"
            enter-to-class="opacity-100"
            leave-active-class="transition-opacity duration-200"
            leave-from-class="opacity-100"
            leave-to-class="opacity-0"
        >
            <div v-if="open" class="fixed inset-0 z-40 bg-slate-950/60 backdrop-blur-sm lg:hidden" @click="emit('close')"></div>
        </transition>

        <transition
            enter-active-class="transition-transform duration-300 ease-out"
            enter-from-class="translate-x-full"
            enter-to-class="translate-x-0"
            leave-active-class="transition-transform duration-300 ease-in"
            leave-from-class="translate-x-0"
            leave-to-class="translate-x-full"
        >
            <div
                v-if="open"
                class="fixed inset-y-0 right-0 z-50 flex w-80 max-w-[85vw] flex-col bg-white shadow-lift lg:hidden"
            >
                <!-- Brand header -->
                <div class="flex h-16 shrink-0 items-center justify-between border-b border-slate-100 bg-gradient-to-r from-[#EC4899] to-[#A855F7] px-5">
                    <span class="flex items-center gap-2.5">
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-white/20 font-display text-base font-extrabold text-white">
                            {{ (page.props.institute?.name ?? 'Smart Institute').charAt(0) }}
                        </span>
                        <span class="font-display text-base font-bold tracking-tight text-white">
                            {{ page.props.institute?.name ?? 'Smart Institute' }}
                        </span>
                    </span>
                    <button
                        class="flex h-10 w-10 items-center justify-center rounded-full bg-white/15 text-white transition hover:bg-white/25"
                        aria-label="Close menu"
                        @click="emit('close')"
                    >
                        <X class="h-5 w-5" />
                    </button>
                </div>

                <!-- Nav -->
                <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-4">
                    <p class="px-3 py-1 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Navigate</p>
                    <Link
                        v-for="item in nav"
                        :key="item.route"
                        :href="route(item.route)"
                        class="group flex min-h-[48px] items-center justify-between rounded-xl px-4 text-base font-medium transition"
                        :class="route().current(item.route) ? 'bg-gradient-to-r from-[#EC4899] to-[#A855F7] text-white shadow-pink-glow' : 'text-slate-700 hover:bg-brand/10 hover:text-brand'"
                        @click="emit('close')"
                    >
                        {{ item.label }}
                        <ArrowRight class="h-4 w-4 opacity-0 transition group-hover:opacity-100" :class="route().current(item.route) ? 'opacity-100' : ''" />
                    </Link>

                    <Link
                        href="/admission"
                        class="btn-primary mt-3 flex min-h-[48px] w-full"
                        @click="emit('close')"
                    >
                        Apply for Admission
                    </Link>
                </nav>

                <!-- Contact -->
                <div class="shrink-0 space-y-2.5 border-t border-slate-100 bg-slate-50 px-5 py-4 text-sm text-slate-600">
                    <a v-if="page.props.institute?.phone" :href="`tel:${page.props.institute.phone}`" class="flex items-center gap-2.5 font-medium">
                        <Phone class="h-4 w-4 text-brand" />
                        {{ page.props.institute.phone }}
                    </a>
                    <a v-if="page.props.institute?.email" :href="`mailto:${page.props.institute.email}`" class="flex items-center gap-2.5">
                        <Mail class="h-4 w-4 text-brand" />
                        {{ page.props.institute.email }}
                    </a>
                    <p v-if="page.props.institute?.address" class="flex items-start gap-2.5">
                        <MapPin class="mt-0.5 h-4 w-4 shrink-0 text-brand" />
                        {{ page.props.institute.address }}
                    </p>
                </div>
            </div>
        </transition>
    </Teleport>
</template>
