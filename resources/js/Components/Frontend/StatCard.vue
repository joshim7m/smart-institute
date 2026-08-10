<script setup>
import { onMounted, ref } from 'vue';

const props = defineProps({
    label: { type: String, required: true },
    value: { type: [String, Number], default: '' },
    icon: { type: [Object, Function], default: null },
});

const display = ref(typeof props.value === 'number' ? 0 : props.value);

onMounted(() => {
    if (typeof props.value !== 'number') return;
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        display.value = props.value;
        return;
    }
    const duration = 1200;
    const start = performance.now();
    const tick = (now) => {
        const progress = Math.min((now - start) / duration, 1);
        const eased = 1 - Math.pow(1 - progress, 3);
        display.value = Math.round(props.value * eased);
        if (progress < 1) requestAnimationFrame(tick);
    };
    requestAnimationFrame(tick);
});
</script>

<template>
    <div class="flex flex-col items-center gap-1.5 rounded-2xl bg-white px-3 py-4 text-center shadow-card transition hover:-translate-y-0.5 hover:shadow-lift sm:gap-2 sm:px-5 sm:py-6">
        <span v-if="icon" class="flex h-9 w-9 items-center justify-center rounded-full bg-gradient-to-br from-[#FFB84D] via-[#FF8C42] to-[#FF6B35] shadow-orange-glow sm:h-10 sm:w-10">
            <component :is="icon" class="h-4 w-4 text-white sm:h-5 sm:w-5" />
        </span>
        <span class="font-display text-2xl font-bold tracking-tight text-navy sm:text-3xl">{{ display }}</span>
        <span class="text-[11px] font-medium uppercase tracking-wider text-slate-500 sm:text-sm">{{ label }}</span>
    </div>
</template>
