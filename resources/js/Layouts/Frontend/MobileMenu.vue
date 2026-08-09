<script setup>
import { Link } from '@inertiajs/vue3';
import { onBeforeUnmount, onMounted, watch } from 'vue';

const props = defineProps({
    open: { type: Boolean, default: false },
    nav: { type: Array, default: () => [] },
});

const emit = defineEmits(['close']);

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
            <div v-if="open" class="fixed inset-0 z-40 bg-slate-950/50 backdrop-blur-sm md:hidden" @click="emit('close')"></div>
        </transition>

        <transition
            enter-active-class="transition-transform duration-300 ease-out"
            enter-from-class="-translate-x-full"
            enter-to-class="translate-x-0"
            leave-active-class="transition-transform duration-300 ease-in"
            leave-from-class="translate-x-0"
            leave-to-class="-translate-x-full"
        >
            <div
                v-if="open"
                class="fixed inset-y-0 left-0 z-50 flex w-80 max-w-[85vw] flex-col bg-white shadow-lift md:hidden"
            >
                <div class="flex h-16 items-center justify-between border-b border-slate-200 px-5">
                    <span class="font-display text-lg font-bold tracking-tight text-slate-900">Menu</span>
                    <button
                        class="flex h-11 w-11 items-center justify-center rounded-lg text-slate-500 transition hover:bg-slate-100"
                        aria-label="Close menu"
                        @click="emit('close')"
                    >
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-4">
                    <Link
                        v-for="item in nav"
                        :key="item.route"
                        :href="route(item.route)"
                        class="flex min-h-[48px] items-center rounded-lg px-4 text-base font-medium transition"
                        :class="route().current(item.route) ? 'bg-indigo-50 text-indigo-700' : 'text-slate-700 hover:bg-slate-50'"
                        @click="emit('close')"
                    >
                        {{ item.label }}
                    </Link>
                    <Link
                        href="/admission"
                        class="mt-3 flex min-h-[48px] items-center justify-center rounded-lg bg-indigo-600 px-4 text-base font-semibold text-white transition hover:bg-indigo-500"
                        @click="emit('close')"
                    >
                        Apply for Admission
                    </Link>
                </nav>

                <div class="border-t border-slate-200 px-5 py-4 text-sm text-slate-500">
                    <p v-if="$page.props.institute?.phone">Call us: {{ $page.props.institute.phone }}</p>
                    <p v-if="$page.props.institute?.email" class="mt-1">{{ $page.props.institute.email }}</p>
                </div>
            </div>
        </transition>
    </Teleport>
</template>
