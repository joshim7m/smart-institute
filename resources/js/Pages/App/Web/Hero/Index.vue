<script setup>
import AppLayout from '../../../../Layouts/AppLayout.vue';
import PageHeader from '../../../../Components/App/PageHeader.vue';
import Pagination from '../../../../Components/App/Pagination.vue';
import DeleteButton from '../../../../Components/App/DeleteButton.vue';
import FlashMessage from '../../../../Components/App/FlashMessage.vue';
import StatusBadge from '../../../../Components/App/StatusBadge.vue';
import Img from '../../../../Components/App/Img.vue';
import { Head, Link } from '@inertiajs/vue3';
import { Pencil } from 'lucide-vue-next';
import ActionLink from '@/Components/App/ActionLink.vue';
import { useDebouncedSearch } from '@/composables/useDebouncedSearch.js';

const props = defineProps({
    sliders: Object,
    filters: { type: Object, default: () => ({}) },
});

const { search, onInput } = useDebouncedSearch('app.web.hero.index', props.filters?.search);
</script>

<template>
    <AppLayout>
        <Head title="Hero Sliders" />

        <FlashMessage />

        <PageHeader title="Hero Sliders" subtitle="Manage the homepage slider banners.">
            <template #actions>
                <Link :href="route('app.web.hero.create')" class="inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
                    Add Slider
                </Link>
            </template>
        </PageHeader>

        <div class="mb-4">
            <input
                type="search"
                v-model="search"
                @input="onInput"
                placeholder="Search sliders..."
                class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100 dark:placeholder-gray-400 sm:max-w-xs"
            />
        </div>

        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-800">
                        <tr>
                            <th class="w-12 px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">#</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Image</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Title</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Subtitle</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Sort Order</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Status</th>
                            <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800 dark:text-gray-100">
                        <tr v-for="(slider, index) in sliders.data" :key="slider.id">
                            <td class="px-4 py-3 text-sm text-gray-500 dark:text-gray-400">{{ (sliders.current_page - 1) * sliders.per_page + index + 1 }}</td>
                            <td class="px-4 py-3">
                                <Img :src="slider.image" :alt="slider.title" class="h-12 w-20 rounded-lg object-cover" />
                            </td>
                            <td class="px-4 py-3 text-sm font-medium text-gray-900 dark:text-gray-100">{{ slider.title || '—' }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ slider.subtitle || '—' }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ slider.sort_order }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">
                                <StatusBadge :status="slider.is_active ? 'active' : 'inactive'" />
                            </td>
                            <td class="px-4 py-3 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <ActionLink :href="route('app.web.hero.edit', slider.id)" label="Edit" color="amber">
                                        <Pencil class="h-4 w-4" />
                                    </ActionLink>
                                    <DeleteButton :href="route('app.web.hero.destroy', slider.id)" />
                                </div>
                            </td>
                        </tr>
                        <tr v-if="sliders.data.length === 0">
                            <td colspan="7" class="px-4 py-8 text-center text-sm text-gray-500 dark:text-gray-400">No sliders found.</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="border-t border-gray-200 px-4 py-3 dark:border-gray-700">
                <Pagination :links="sliders.links" />
            </div>
        </div>
    </AppLayout>
</template>
