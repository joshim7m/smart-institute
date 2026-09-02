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
    courses: Object,
    filters: { type: Object, default: () => ({}) },
});

const { search, onInput } = useDebouncedSearch('app.web.courses.index', props.filters?.search);
</script>

<template>
    <AppLayout>
        <Head title="Courses" />

        <FlashMessage />

        <PageHeader title="Courses" subtitle="Manage the website courses.">
            <template #actions>
                <Link :href="route('app.web.courses.create')" class="inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
                    Add Course
                </Link>
            </template>
        </PageHeader>

        <div class="mb-4">
            <input
                type="search"
                v-model="search"
                @input="onInput"
                placeholder="Search courses..."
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
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Slug</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Duration</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Level</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Cycle</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Status</th>
                            <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800 dark:text-gray-100">
                        <tr v-for="(course, index) in courses.data" :key="course.id">
                            <td class="px-4 py-3 text-sm text-gray-500 dark:text-gray-400">{{ (courses.current_page - 1) * courses.per_page + index + 1 }}</td>
                            <td class="px-4 py-3">
                                <Img :src="course.image" :alt="course.title" class="h-12 w-20 rounded-lg object-cover" />
                            </td>
                            <td class="px-4 py-3 text-sm font-medium text-gray-900 dark:text-gray-100">{{ course.title }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ course.slug }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ course.duration || '—' }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ course.level || '—' }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ course.cycle || '—' }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">
                                <StatusBadge :status="course.is_active ? 'active' : 'inactive'" />
                            </td>
                            <td class="px-4 py-3 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <ActionLink :href="route('app.web.courses.edit', course.id)" label="Edit" color="amber">
                                        <Pencil class="h-4 w-4" />
                                    </ActionLink>
                                    <DeleteButton :href="route('app.web.courses.destroy', course.id)" />
                                </div>
                            </td>
                        </tr>
                        <tr v-if="courses.data.length === 0">
                            <td colspan="9" class="px-4 py-8 text-center text-sm text-gray-500 dark:text-gray-400">No courses found.</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="border-t border-gray-200 px-4 py-3 dark:border-gray-700">
                <Pagination :links="courses.links" />
            </div>
        </div>
    </AppLayout>
</template>
