<template>
    <nav class="flex-1 py-6 space-y-6 overflow-y-auto no-scrollbar">
        <div>
            <div
                v-if="!isSidebarMinimized"
                class="px-3 text-[10px] font-black text-slate-500 uppercase tracking-[0.2em] mb-2.5"
            >
                Overview
            </div>
            <div v-else class="h-px bg-slate-800 mx-3 mb-4"></div>

            <div class="space-y-1">
                <Link
                    href="/dashboard"
                    :class="
                        $page.url === '/dashboard'
                            ? 'bg-indigo-600 text-white font-bold shadow-md shadow-indigo-600/20'
                            : 'text-slate-400 hover:bg-slate-800/50 hover:text-white font-medium'
                    "
                    class="group flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-200 text-sm"
                >
                    <HomeIcon class="h-4.5 w-4.5 shrink-0" />
                    <span v-if="!isSidebarMinimized" class="tracking-tight"
                        >Dashboard</span
                    >
                </Link>
            </div>
        </div>

        <div>
            <div
                v-if="!isSidebarMinimized"
                class="px-3 text-[10px] font-black text-slate-500 uppercase tracking-[0.2em] mb-2.5"
            >
                Application Setup
            </div>
            <div v-else class="h-px bg-slate-800 mx-3 mb-4"></div>

            <div class="space-y-1">
                <Link
                    href="/users"
                    :class="
                        $page.url.startsWith('/users')
                            ? 'bg-indigo-600 text-white font-bold shadow-md shadow-indigo-600/20'
                            : 'text-slate-400 hover:bg-slate-800/50 hover:text-white font-medium'
                    "
                    class="group flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-200 text-sm"
                >
                    <UsersIcon class="h-4.5 w-4.5 shrink-0" />
                    <span v-if="!isSidebarMinimized" class="tracking-tight"
                        >User Management</span
                    >
                </Link>

                <Link
                    href="/roles"
                    :class="
                        $page.url.startsWith('/roles')
                            ? 'bg-indigo-600 text-white font-bold shadow-md shadow-indigo-600/20'
                            : 'text-slate-400 hover:bg-slate-800/50 hover:text-white font-medium'
                    "
                    class="group flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-200 text-sm"
                >
                    <ShieldCheckIcon class="h-4.5 w-4.5 shrink-0" />
                    <span v-if="!isSidebarMinimized" class="tracking-tight"
                        >User Roles</span
                    >
                </Link>

                <Link
                    href="/activity-logs"
                    :class="
                        $page.url.startsWith('/activity-logs')
                            ? 'bg-indigo-600 text-white font-bold shadow-md shadow-indigo-600/20'
                            : 'text-slate-400 hover:bg-slate-800/50 hover:text-white font-medium'
                    "
                    class="group flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-200 text-sm"
                >
                    <ClockIcon class="h-4.5 w-4.5 shrink-0" />
                    <span v-if="!isSidebarMinimized" class="tracking-tight"
                        >Application Logs</span
                    >
                </Link>
            </div>
        </div>
    </nav>
</template>

<script setup>
import { Link } from "@inertiajs/vue3";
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

<style scoped>
.no-scrollbar::-webkit-scrollbar {
    display: none;
}
.no-scrollbar {
    -ms-overflow-style: none;
    scrollbar-width: none;
}
</style>
