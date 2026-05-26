<template>
    <nav class="p-4 space-y-1 overflow-y-auto flex-1">
        <div
            v-if="!isSidebarMinimized"
            class="px-3 text-[10px] font-bold text-sky-200 uppercase tracking-wider mt-4 mb-2"
        >
            Menu Utama
        </div>
        <hr v-else class="border-sky-500/40 my-4 mx-2" />

        <Link
            href="/dashboard"
            class="flex items-center space-x-3 px-3 py-2.5 rounded-lg hover:bg-sky-700 dark:hover:bg-sky-900 text-white transition font-medium text-sm"
        >
            <HomeIcon class="h-5 w-5 shrink-0" />
            <span v-if="!isSidebarMinimized">Dashboard</span>
        </Link>

        <div
            v-if="!isSidebarMinimized"
            class="px-3 text-[10px] font-bold text-sky-200 uppercase tracking-wider mt-5 mb-2"
        >
            Application Setup
        </div>
        <hr v-else class="border-sky-500/40 my-4 mx-2" />

        <Link
            href="/users"
            class="flex items-center space-x-3 px-3 py-2.5 rounded-lg hover:bg-sky-700 dark:hover:bg-sky-900 text-white transition font-medium text-sm"
        >
            <UsersIcon class="h-5 w-5 shrink-0" />
            <span v-if="!isSidebarMinimized">User Management</span>
        </Link>

        <Link
            href="/roles"
            class="flex items-center space-x-3 px-3 py-2.5 rounded-lg hover:bg-sky-700 dark:hover:bg-sky-900 text-white transition font-medium text-sm"
        >
            <ShieldCheckIcon class="h-5 w-5 shrink-0" />
            <span v-if="!isSidebarMinimized">User Roles</span>
        </Link>
        <Link
            href="/activity-logs"
            class="flex items-center space-x-3 px-3 py-2.5 rounded-lg hover:bg-sky-700 dark:hover:bg-sky-900 text-white transition font-medium text-sm"
        >
            <ClockIcon class="h-5 w-5 shrink-0" />
            <span v-if="!isSidebarMinimized">Applciation Logs</span>
        </Link>
    </nav>
</template>

<script setup>
import { Link } from "@inertiajs/vue3";

// 1. Import icon yang dibutuhkan dari tipe 'outline' atau 'solid'
import {
    HomeIcon,
    UsersIcon,
    ShieldCheckIcon,
    ClockIcon,
} from "@heroicons/vue/24/outline";

defineProps({
    isSidebarMinimized: {
        type: Boolean,
        required: true,
    },
});
</script>
