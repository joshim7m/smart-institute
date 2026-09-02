<script setup>
import AppLayout from '../../../../Layouts/AppLayout.vue';
import PageHeader from '../../../../Components/App/PageHeader.vue';
import FlashMessage from '../../../../Components/App/FlashMessage.vue';
import InputError from '../../../../Components/InputError.vue';
import InputLabel from '../../../../Components/InputLabel.vue';
import FileUpload from '../../../../Components/App/FileUpload.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ArrowDown, ArrowUp, ListPlus, Plus, Trash2 } from 'lucide-vue-next';

const props = defineProps({
    course: Object,
});

const form = useForm({
    title: props.course.title ?? '',
    slug: props.course.slug ?? '',
    description: props.course.description ?? '',
    duration: props.course.duration ?? '',
    level: props.course.level ?? '',
    cycle: props.course.cycle ?? '4th Cycle',
    image: null,
    is_active: props.course.is_active,
    modules: (props.course.modules ?? []).map((module) => ({
        title: module.title ?? '',
        topics: (module.topics ?? []).map((topic) => ({ title: topic.title ?? '' })),
    })),
});

const addModule = () => form.modules.push({ title: '', topics: [] });
const removeModule = (index) => form.modules.splice(index, 1);

const addTopic = (moduleIndex) => form.modules[moduleIndex].topics.push({ title: '' });
const removeTopic = (moduleIndex, topicIndex) => form.modules[moduleIndex].topics.splice(topicIndex, 1);

const moveModule = (index, dir) => {
    const target = index + dir;
    if (target < 0 || target >= form.modules.length) return;
    const [removed] = form.modules.splice(index, 1);
    form.modules.splice(target, 0, removed);
};

const moveTopic = (moduleIndex, topicIndex, dir) => {
    const target = topicIndex + dir;
    const topics = form.modules[moduleIndex].topics;
    if (target < 0 || target >= topics.length) return;
    const [removed] = topics.splice(topicIndex, 1);
    topics.splice(target, 0, removed);
};

const submit = () => {
    form.patch(route('app.web.courses.update', props.course.id), {
        preserveScroll: true,
        forceFormData: true,
    });
};
</script>

<template>
    <AppLayout>
        <Head title="Edit Course" />

        <FlashMessage />

        <PageHeader title="Edit Course" subtitle="Update course details.">
            <template #actions>
                <Link :href="route('app.web.courses.index')" class="inline-flex items-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700">
                    Back to Courses
                </Link>
            </template>
        </PageHeader>

        <form @submit.prevent="submit" class="max-w-2xl">
            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <div class="space-y-6 px-6 py-5">
                    <div>
                        <InputLabel for="title" value="Title" />
                        <input id="title" v-model="form.title" type="text" required class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100 dark:placeholder-gray-400" />
                        <InputError class="mt-2" :message="form.errors.title" />
                    </div>

                    <div>
                        <InputLabel for="slug" value="Slug" />
                        <input id="slug" v-model="form.slug" type="text" placeholder="Leave blank to auto-generate" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100 dark:placeholder-gray-400" />
                        <InputError class="mt-2" :message="form.errors.slug" />
                    </div>

                    <div>
                        <InputLabel for="description" value="Description" />
                        <textarea id="description" v-model="form.description" rows="5" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100 dark:placeholder-gray-400"></textarea>
                        <InputError class="mt-2" :message="form.errors.description" />
                    </div>

                    <div class="grid gap-6 sm:grid-cols-3">
                        <div>
                            <InputLabel for="duration" value="Duration" />
                            <input id="duration" v-model="form.duration" type="text" placeholder="e.g. 6 months" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100 dark:placeholder-gray-400" />
                            <InputError class="mt-2" :message="form.errors.duration" />
                        </div>

                        <div>
                            <InputLabel for="level" value="Level" />
                            <input id="level" v-model="form.level" type="text" placeholder="e.g. Level 3" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100 dark:placeholder-gray-400" />
                            <InputError class="mt-2" :message="form.errors.level" />
                        </div>

                        <div>
                            <InputLabel for="cycle" value="Cycle" />
                            <input id="cycle" v-model="form.cycle" type="text" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100 dark:placeholder-gray-400" />
                            <InputError class="mt-2" :message="form.errors.cycle" />
                        </div>

                        <div>
                            <InputLabel for="image" value="Image" />
                            <FileUpload v-model="form.image" :preview="course.image" :max-size-mb="2" class="mt-1" />
                            <InputError class="mt-2" :message="form.errors.image" />
                        </div>
                    </div>

                    <div>
                        <label class="flex items-center gap-2">
                            <input v-model="form.is_active" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900" />
                            <span class="text-sm text-gray-700 dark:text-gray-300">Active</span>
                        </label>
                        <InputError class="mt-2" :message="form.errors.is_active" />
                    </div>

                    <div class="border-t border-gray-200 pt-6 dark:border-gray-700">
                        <div class="flex items-center justify-between gap-3">
                            <div>
                                <h3 class="text-base font-semibold text-gray-900 dark:text-gray-100">Course Outline</h3>
                                <p class="mt-0.5 text-sm text-gray-500 dark:text-gray-400">Organise the course into modules and topics.</p>
                            </div>
                            <button
                                type="button"
                                @click="addModule"
                                class="inline-flex shrink-0 items-center gap-1.5 rounded-lg bg-indigo-600 px-3 py-2 text-sm font-semibold text-white hover:bg-indigo-700"
                            >
                                <ListPlus class="h-4 w-4" />
                                Add Module
                            </button>
                        </div>

                        <InputError class="mt-2" :message="form.errors['modules']" />

                        <div v-if="form.modules.length" class="mt-4 space-y-4">
                            <div
                                v-for="(module, moduleIndex) in form.modules"
                                :key="moduleIndex"
                                class="rounded-xl border border-gray-200 bg-gray-50 dark:border-gray-700 dark:bg-gray-900/50"
                            >
                                <div class="flex items-center gap-2 p-3">
                                    <div class="flex flex-col">
                                        <button
                                            type="button"
                                            @click="moveModule(moduleIndex, -1)"
                                            :disabled="moduleIndex === 0"
                                            class="rounded p-0.5 text-gray-400 transition hover:text-indigo-600 disabled:cursor-not-allowed disabled:opacity-30"
                                            aria-label="Move module up"
                                        >
                                            <ArrowUp class="h-3.5 w-3.5" />
                                        </button>
                                        <button
                                            type="button"
                                            @click="moveModule(moduleIndex, 1)"
                                            :disabled="moduleIndex === form.modules.length - 1"
                                            class="rounded p-0.5 text-gray-400 transition hover:text-indigo-600 disabled:cursor-not-allowed disabled:opacity-30"
                                            aria-label="Move module down"
                                        >
                                            <ArrowDown class="h-3.5 w-3.5" />
                                        </button>
                                    </div>
                                    <span class="shrink-0 rounded-md bg-indigo-100 px-2 py-0.5 text-xs font-semibold text-indigo-700 dark:bg-indigo-500/20 dark:text-indigo-300">
                                        Module {{ moduleIndex + 1 }}
                                    </span>
                                    <input
                                        v-model="module.title"
                                        type="text"
                                        placeholder="Module title (e.g. Module 1: Introduction)"
                                        class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100 dark:placeholder-gray-400"
                                    />
                                    <button
                                        type="button"
                                        @click="removeModule(moduleIndex)"
                                        class="shrink-0 rounded-lg p-2 text-red-500 transition hover:bg-red-50 hover:text-red-600 dark:hover:bg-red-500/10"
                                        aria-label="Remove module"
                                    >
                                        <Trash2 class="h-4 w-4" />
                                    </button>
                                </div>

                                <div class="space-y-2 px-3 pb-3 pl-9">
                                    <div
                                        v-for="(topic, topicIndex) in module.topics"
                                        :key="topicIndex"
                                        class="flex items-center gap-2"
                                    >
                                        <div class="flex flex-col">
                                            <button
                                                type="button"
                                                @click="moveTopic(moduleIndex, topicIndex, -1)"
                                                :disabled="topicIndex === 0"
                                                class="rounded p-0.5 text-gray-400 transition hover:text-indigo-600 disabled:cursor-not-allowed disabled:opacity-30"
                                                aria-label="Move topic up"
                                            >
                                                <ArrowUp class="h-3 w-3" />
                                            </button>
                                            <button
                                                type="button"
                                                @click="moveTopic(moduleIndex, topicIndex, 1)"
                                                :disabled="topicIndex === module.topics.length - 1"
                                                class="rounded p-0.5 text-gray-400 transition hover:text-indigo-600 disabled:cursor-not-allowed disabled:opacity-30"
                                                aria-label="Move topic down"
                                            >
                                                <ArrowDown class="h-3 w-3" />
                                            </button>
                                        </div>
                                        <span class="w-6 shrink-0 text-right text-xs font-medium text-gray-400">{{ topicIndex + 1 }}.</span>
                                        <input
                                            v-model="topic.title"
                                            type="text"
                                            placeholder="Topic title"
                                            class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100 dark:placeholder-gray-400"
                                        />
                                        <button
                                            type="button"
                                            @click="removeTopic(moduleIndex, topicIndex)"
                                            class="shrink-0 rounded-lg p-1.5 text-red-500 transition hover:bg-red-50 hover:text-red-600 dark:hover:bg-red-500/10"
                                            aria-label="Remove topic"
                                        >
                                            <Trash2 class="h-4 w-4" />
                                        </button>
                                    </div>

                                    <button
                                        type="button"
                                        @click="addTopic(moduleIndex)"
                                        class="ml-9 inline-flex items-center gap-1.5 text-sm font-medium text-indigo-600 transition hover:text-indigo-700 dark:text-indigo-400"
                                    >
                                        <Plus class="h-4 w-4" />
                                        Add Topic
                                    </button>
                                </div>
                            </div>
                        </div>

                        <button
                            v-else
                            type="button"
                            @click="addModule"
                            class="mt-4 flex w-full items-center justify-center gap-2 rounded-xl border-2 border-dashed border-gray-300 px-4 py-6 text-sm font-medium text-gray-500 transition hover:border-indigo-400 hover:text-indigo-600 dark:border-gray-600"
                        >
                            <Plus class="h-4 w-4" />
                            Add your first module
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 border-t border-gray-200 bg-gray-50 px-6 py-4 dark:border-gray-700 dark:bg-gray-800/50">
                    <Link :href="route('app.web.courses.index')" class="inline-flex items-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700">
                        Cancel
                    </Link>
                    <button type="submit" :disabled="form.processing" class="inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700 disabled:opacity-50">
                        Update Course
                    </button>
                </div>
            </div>
        </form>
    </AppLayout>
</template>
