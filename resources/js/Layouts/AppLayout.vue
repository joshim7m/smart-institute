<script setup>
import { Link } from '@inertiajs/vue3';
import { usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import { Menu } from 'lucide-vue-next';
import DarkModeToggle from '@/Components/App/DarkModeToggle.vue';
import Dropdown from '@/Components/Dropdown.vue';
import DropdownLink from '@/Components/DropdownLink.vue';

const sidebarOpen = ref(false);
const page = usePage();
const user = computed(() => page.props.auth.user);

const can = (permission) => page.props.permissions?.includes(permission) ?? false;

const nav = [
    {
        section: 'Dashboard',
        items: [
            { label: 'Dashboard', route: 'app.dashboard' },
        ],
    },
    {
        section: 'Academic',
        items: [
            { label: 'Trades', route: 'app.trades.index', permission: 'trades.view' },
            { label: 'Trainers', route: 'app.trainers.index', permission: 'trainers.view' },
            { label: 'Students', route: 'app.students.index', permission: 'students.view' },
            { label: 'Employees', route: 'app.employees.index', permission: 'employees.view' },
        ],
    },
    {
        section: 'Finance',
        items: [
            { label: 'Assets', route: 'app.assets.index', permission: 'assets.view' },
            { label: 'Expense Categories', route: 'app.expense-categories.index', permission: 'expenses.view' },
            { label: 'Expenses', route: 'app.expenses.index', permission: 'expenses.view' },
        ],
    },
    {
        section: 'Institute',
        items: [
            { label: 'Institute Profile', route: 'app.institute.index', permission: 'institutes.view' },
        ],
    },
    {
        section: 'User Management',
        items: [
            { label: 'Users', route: 'app.users.index', permission: 'users.manage' },
            { label: 'Roles', route: 'app.roles.index', permission: 'roles.manage' },
        ],
    },
    {
        section: 'Website',
        items: [
            { label: 'Hero Sliders', route: 'app.web.hero.index', permission: 'web.hero' },
            { label: 'About', route: 'app.web.about.index', permission: 'web.about' },
            { label: 'Courses', route: 'app.web.courses.index', permission: 'web.courses' },
            { label: 'Gallery', route: 'app.web.gallery.index', permission: 'web.gallery' },
            { label: 'Events', route: 'app.web.events.index', permission: 'web.events' },
            { label: 'Notices', route: 'app.web.notice.index', permission: 'web.notice' },
            { label: 'Social Links', route: 'app.web.social-links.index', permission: 'web.social-links' },
        ],
    },
    {
        section: 'Forms',
        items: [
            { label: 'Admissions', route: 'app.forms.admissions.index', permission: 'forms.admissions' },
            { label: 'Trainer Applications', route: 'app.forms.trainers.index', permission: 'forms.trainers' },
            { label: 'Bank Information', route: 'app.forms.bank.index', permission: 'forms.bank' },
        ],
    },
    {
        section: 'System',
        items: [
            { label: 'Settings', route: 'app.settings.index', permission: 'settings.manage' },
        ],
    },
];

const isTrainer = computed(() => user.value?.user_type === 'trainer');

const filteredNav = computed(() => {
    if (isTrainer.value) {
        return [
            {
                section: 'Overview',
                items: [{ label: 'Dashboard', route: 'app.trainer.dashboard', permission: 'trainer' }],
            },
        ];
    }

    return nav
        .map((group) => ({
            ...group,
            items: group.items.filter((item) => !item.permission || can(item.permission)),
        }))
        .filter((group) => group.items.length > 0);
});
</script>

<template>
    <div class="min-h-screen bg-gray-100 dark:bg-gray-900">
        <aside
            class="fixed inset-y-0 left-0 z-40 w-64 transform bg-gray-900 transition-transform dark:bg-gray-950 lg:translate-x-0"
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
        >
            <div class="flex h-16 items-center gap-3 border-b border-gray-800 px-6">
                <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-indigo-600 font-bold text-white">SI</div>
                <div class="text-sm font-semibold text-white">Smart Institute</div>
            </div>

            <nav class="sidebar-nav h-[calc(100vh-4rem)] space-y-6 overflow-y-auto px-4 py-6">
                <div v-for="group in filteredNav" :key="group.section">
                    <div class="px-3 pb-2 text-xs font-semibold uppercase tracking-wider text-gray-500">{{ group.section }}</div>
                    <div class="space-y-1">
                        <Link
                            v-for="item in group.items"
                            :key="item.route"
                            :href="route(item.route)"
                            class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-gray-300 transition hover:bg-gray-800 hover:text-white"
                            :class="{ 'bg-gray-800 text-white': route().current(item.route) }"
                        >
                            {{ item.label }}
                        </Link>
                    </div>
                </div>
            </nav>
        </aside>

        <div v-if="sidebarOpen" class="fixed inset-0 z-30 bg-black/50 lg:hidden" @click="sidebarOpen = false"></div>

        <div class="lg:pl-64">
            <header
                class="sticky top-0 z-20 flex h-16 items-center justify-between gap-4 border-b border-gray-200 bg-white/95 px-4 backdrop-blur lg:px-8 dark:border-gray-700 dark:bg-gray-800/95"
            >
                <button
                    class="rounded-lg p-2 text-gray-600 hover:bg-gray-100 lg:hidden dark:text-gray-300 dark:hover:bg-gray-700"
                    @click="sidebarOpen = true"
                    aria-label="Open menu"
                >
                    <Menu class="h-6 w-6" />
                </button>

                <div class="hidden min-w-0 lg:block">
                    <div class="truncate text-sm font-semibold text-gray-900 dark:text-gray-100">Welcome back, {{ user?.name }}</div>
                    <div class="text-xs text-gray-500 dark:text-gray-400">Here's what's happening today.</div>
                </div>

                <div class="flex flex-1 items-center justify-end gap-3 lg:flex-none">
                    <DarkModeToggle />

                    <Dropdown align="right" width="48">
                        <template #trigger>
                            <button
                                class="flex h-9 w-9 items-center justify-center rounded-lg bg-indigo-600 text-sm font-semibold text-white transition hover:bg-indigo-700"
                                type="button"
                                aria-haspopup="menu"
                                aria-label="Account menu"
                            >
                                {{ user?.name?.[0]?.toUpperCase() }}
                            </button>
                        </template>
                        <template #content>
                            <DropdownLink :href="route('app.profile.edit')">Profile</DropdownLink>
                            <div class="border-t border-gray-200 dark:border-gray-700"></div>
                            <Link
                                :href="route('app.logout')"
                                method="post"
                                as="button"
                                class="block w-full px-4 py-2 text-start text-sm leading-5 text-red-600 transition duration-150 ease-in-out hover:bg-red-50 focus:bg-red-50 focus:outline-none dark:text-red-400 dark:hover:bg-red-500/10 dark:focus:bg-red-500/10"
                            >
                                Logout
                            </Link>
                        </template>
                    </Dropdown>
                </div>
            </header>

            <main class="p-4 lg:p-8">
                <slot />
            </main>
        </div>
    </div>
</template>
