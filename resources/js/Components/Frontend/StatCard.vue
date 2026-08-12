<script setup>
import { onMounted, ref } from 'vue';

const props = defineProps({
    label: { type: String, required: true },
    value: { type: [String, Number], default: '' },
    icon: { type: [Object, Function], default: null },
    tint: { type: String, default: 'from-[#EC4899] to-[#A855F7]' },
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
    <div class="flex flex-col items-center gap-1.5 px-1 py-2 text-center sm:gap-2 sm:px-4 sm:py-1">
        <span v-if="icon" class="flex h-9 w-9 items-center justify-center rounded-full bg-gradient-to-br shadow-md sm:h-11 sm:w-11" :class="tint">
            <component :is="icon" class="h-4 w-4 text-white sm:h-5 sm:w-5" />
        </span>
        <span class="font-display text-xl font-extrabold tracking-tight text-navy sm:text-3xl">{{ display }}</span>
        <span class="text-[10px] font-semibold uppercase leading-tight tracking-wider text-slate-400 sm:text-xs sm:tracking-widest">{{ label }}</span>
    </div>
</template>
