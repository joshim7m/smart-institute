<script setup>
import { usePage } from '@inertiajs/vue3';
import Footer from './Frontend/Footer.vue';
import Header from './Frontend/Header.vue';

const page = usePage();
</script>

<template>
    <div class="flex min-h-screen flex-col bg-white text-slate-900">
        <Header />

        <Transition name="page" mode="out-in" appear>
            <main :key="page.component" class="flex-1">
                <div v-if="page.props.flash?.success || page.props.flash?.error" class="mx-auto max-w-7xl px-4 pt-4 sm:px-6 lg:px-8">
                    <div
                        v-if="page.props.flash.success"
                        class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800"
                    >
                        {{ page.props.flash.success }}
                    </div>
                    <div
                        v-if="page.props.flash.error"
                        class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-800"
                    >
                        {{ page.props.flash.error }}
                    </div>
                </div>
                <slot />
            </main>
        </Transition>

        <Footer />
    </div>
</template>
