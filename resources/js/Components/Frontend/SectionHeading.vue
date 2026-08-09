<script setup>
defineProps({
    eyebrow: { type: String, default: '' },
    title: { type: String, required: true },
    highlight: { type: String, default: '' },
    subtitle: { type: String, default: '' },
    align: { type: String, default: 'center' }, // 'center' | 'left'
});
</script>

<template>
    <div v-reveal :class="align === 'center' ? 'mx-auto max-w-2xl text-center' : 'max-w-2xl'">
        <p v-if="eyebrow" class="eyebrow">{{ eyebrow }}</p>
        <h2 class="mt-4 font-display text-2xl font-bold tracking-tight text-navy sm:text-3xl lg:text-4xl">
            <template v-if="highlight">
                <span>{{ title }} </span><span class="gradient-text">{{ highlight }}</span>
            </template>
            <template v-else>{{ title }}</template>
        </h2>
        <p v-if="subtitle" class="mt-4 leading-relaxed text-slate-600">{{ subtitle }}</p>
    </div>
</template>
