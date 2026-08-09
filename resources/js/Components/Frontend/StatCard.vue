<script setup>
import { onMounted, ref } from 'vue';

const props = defineProps({
    label: { type: String, required: true },
    value: { type: [String, Number], default: '' },
    icon: { type: Object, default: null },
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
    <div class="flex flex-col items-center gap-2 rounded-2xl bg-white/10 px-4 py-5 text-center backdrop-blur">
        <span v-if="icon" class="flex h-10 w-10 items-center justify-center rounded-full bg-gradient-to-br from-[#FFB84D] via-[#FF8C42] to-[#FF6B35] shadow-orange-glow">
            <component :is="icon" class="h-5 w-5 text-white" />
        </span>
        <span class="font-display text-2xl font-bold tracking-tight text-white sm:text-3xl">{{ display }}</span>
        <span class="text-xs font-medium uppercase tracking-wider text-white/80 sm:text-sm">{{ label }}</span>
    </div>
</template>
