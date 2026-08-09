<script setup>
import { Link, usePage } from '@inertiajs/vue3';

const page = usePage();
const instituteName = page.props.institute?.name ?? 'Smart Institute';
</script>

<template>
    <div
        class="flex min-h-screen flex-col items-center bg-gray-100 pt-6 sm:justify-center sm:pt-0 dark:bg-gray-900"
    >
        <div class="text-center">
            <Link href="/" class="text-2xl font-bold text-gray-900 dark:text-gray-100">
                {{ instituteName }}
            </Link>
            <div class="mt-2">
                <Link href="/" class="text-sm font-medium text-indigo-600 hover:text-indigo-700 dark:text-indigo-400 dark:hover:text-indigo-300">
                    &larr; Back to home
                </Link>
            </div>
        </div>

        <div
            class="mt-6 w-full overflow-hidden bg-white px-6 py-4 shadow-md sm:max-w-md sm:rounded-lg dark:bg-gray-800 dark:text-gray-100"
        >
            <slot />
        </div>
    </div>
</template>
