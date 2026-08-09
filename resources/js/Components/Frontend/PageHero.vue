<script setup>
defineProps({
    eyebrow: { type: String, default: '' },
    title: { type: String, required: true },
    subtitle: { type: String, default: '' },
});
</script>

<template>
    <section class="section-soft border-b border-purple-100/60">
        <div class="mx-auto max-w-7xl px-4 pb-14 pt-16 sm:px-6 sm:pb-16 sm:pt-24 lg:px-8">
            <p v-if="eyebrow" v-reveal="0" class="eyebrow">{{ eyebrow }}</p>
            <h1 v-reveal="80" class="mt-4 font-display text-3xl font-bold tracking-tight text-navy sm:text-4xl lg:text-5xl">
                {{ title }}
            </h1>
            <p v-if="subtitle" v-reveal="160" class="mt-4 max-w-2xl text-base leading-relaxed text-slate-600 sm:text-lg">
                {{ subtitle }}
            </p>
            <div v-reveal="240" class="mt-6 h-1.5 w-16 rounded-full bg-gradient-to-r from-[#EC4899] to-[#A855F7]"></div>
        </div>
    </section>
</template>
