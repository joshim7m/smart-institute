<script setup>
import { computed, ref } from 'vue';

const props = defineProps({
    modelValue: { type: [File, String], default: null },
    preview: { type: String, default: '' },
    accept: { type: String, default: 'image/*' },
    maxSizeMB: { type: Number, default: 2 },
});

const emit = defineEmits(['update:modelValue']);

const input = ref(null);
const isDragging = ref(false);
const error = ref('');
const objectUrl = ref('');

const selectedFile = computed(() => (props.modelValue instanceof File ? props.modelValue : null));
const previewSrc = computed(() => objectUrl.value || props.preview || '');

const resetObjectUrl = () => {
    if (objectUrl.value) {
        URL.revokeObjectURL(objectUrl.value);
        objectUrl.value = '';
    }
};

const handleFile = (file) => {
    if (!file) return;

    const isAllowedImage = file.type.startsWith('image/') || /\.(png|jpe?g|svg|webp|ico|gif)$/i.test(file.name);

    if (!isAllowedImage) {
        error.value = 'Please choose an image file.';
        return;
    }

    if (file.size > props.maxSizeMB * 1024 * 1024) {
        error.value = `Image must be ${props.maxSizeMB} MB or smaller.`;
        return;
    }

    error.value = '';
    resetObjectUrl();
    objectUrl.value = URL.createObjectURL(file);
    emit('update:modelValue', file);
};

const onInputChange = (event) => {
    handleFile(event.target.files?.[0]);
    event.target.value = '';
};

const onDrop = (event) => {
    isDragging.value = false;
    handleFile(event.dataTransfer.files?.[0]);
};

const clear = () => {
    resetObjectUrl();
    emit('update:modelValue', null);
};
</script>

<template>
    <div>
        <div
            @click="input?.click()"
            @dragover.prevent="isDragging = true"
            @dragleave.prevent="isDragging = false"
            @drop.prevent="onDrop"
            :class="[
                'group relative flex cursor-pointer flex-col items-center justify-center rounded-xl border-2 border-dashed p-6 text-center transition',
                isDragging
                    ? 'border-indigo-500 bg-indigo-50 dark:bg-indigo-500/10'
                    : 'border-gray-300 hover:border-indigo-400 hover:bg-gray-50 dark:border-gray-600 dark:hover:border-indigo-500 dark:hover:bg-gray-800',
            ]"
        >
            <input ref="input" type="file" :accept="accept" class="hidden" @change="onInputChange" />

            <template v-if="previewSrc">
                <img :src="previewSrc" alt="Logo preview" class="h-24 w-24 rounded-full object-cover shadow-sm" />
                <p class="mt-3 text-sm font-medium text-gray-700 dark:text-gray-200">Click or drag to replace</p>
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">PNG, JPG, SVG or WebP</p>
            </template>
            <template v-else>
                <div class="flex h-14 w-14 items-center justify-center rounded-full bg-indigo-50 dark:bg-indigo-500/10">
                    <svg
                        class="h-6 w-6 text-indigo-600 dark:text-indigo-400"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke-width="1.5"
                        stroke="currentColor"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M12 16.5V9.75m0 0 3 3m-3-3-3 3M6.75 19.5a4.5 4.5 0 0 1-1.41-8.775 5.25 5.25 0 0 1 10.233-2.33 3 3 0 0 1 3.758 3.848A3.752 3.752 0 0 1 18 19.5H6.75Z"
                        />
                    </svg>
                </div>
                <p class="mt-3 text-sm font-semibold text-gray-700 dark:text-gray-200">Click to upload or drag and drop</p>
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">PNG, JPG, SVG or WebP (max {{ maxSizeMB }} MB)</p>
            </template>
        </div>

        <div v-if="selectedFile" class="mt-2 flex items-center justify-between gap-3 text-sm">
            <span class="truncate text-gray-600 dark:text-gray-300">{{ selectedFile.name }}</span>
            <button
                type="button"
                class="shrink-0 font-medium text-red-600 hover:text-red-700 dark:text-red-400 dark:hover:text-red-300"
                @click="clear"
            >
                Remove
            </button>
        </div>

        <p v-if="error" class="mt-2 text-sm text-red-600 dark:text-red-400">{{ error }}</p>
    </div>
</template>
