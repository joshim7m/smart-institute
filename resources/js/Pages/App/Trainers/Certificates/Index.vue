<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import PageHeader from '@/Components/App/PageHeader.vue';
import Card from '@/Components/App/Card.vue';
import DeleteButton from '@/Components/App/DeleteButton.vue';
import FlashMessage from '@/Components/App/FlashMessage.vue';

const props = defineProps({
    trainer: { type: Object, required: true },
    certificates: { type: Array, default: () => [] },
});

const certs = computed(() => (props.certificates.length ? props.certificates : props.trainer.certificates ?? []));
</script>

<template>
    <AppLayout>
        <Head :title="`Certificates - ${trainer.user?.name ?? 'Trainer'}`" />

        <FlashMessage />

        <PageHeader title="Certificates" :subtitle="trainer.user?.name">
            <template #actions>
                <Link
                    :href="route('app.trainers.certificates.create', trainer.id)"
                    class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700"
                >
                    Add New
                </Link>
            </template>
        </PageHeader>

        <Card>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-800/50">
                        <tr>
                            <th class="w-12 px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">#</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Certificate Name</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">File</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
                        <tr v-for="(certificate, index) in certs" :key="certificate.id">
                            <td class="px-4 py-3 text-sm text-gray-500 dark:text-gray-400">{{ index + 1 }}</td>
                            <td class="px-4 py-3 text-sm font-medium text-gray-900 dark:text-gray-100">{{ certificate.certificate_name }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">
                                <a v-if="certificate.file_path" :href="'/storage/' + certificate.file_path" target="_blank" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300">View</a>
                                <span v-else class="text-gray-500 dark:text-gray-400">—</span>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">
                                <div class="flex items-center gap-2">
                                    <DeleteButton
                                        :href="route('app.trainers.certificates.destroy', { trainer: trainer.id, certificate: certificate.id })"
                                        message="Are you sure you want to delete this certificate?"
                                    />
                                </div>
                            </td>
                        </tr>
                        <tr v-if="certs.length === 0">
                            <td colspan="4" class="px-4 py-3 text-sm text-gray-500 dark:text-gray-400">No certificates found.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </Card>
    </AppLayout>
</template>
