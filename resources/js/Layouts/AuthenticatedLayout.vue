<template>
    <div
        class="flex h-screen w-screen overflow-hidden bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-100 transition-colors duration-200"
    >
        <aside
            :class="isSidebarMinimized ? 'w-20' : 'w-64'"
            class="h-full bg-sky-600 dark:bg-sky-800 text-white flex flex-col justify-between transition-all duration-300 ease-in-out shrink-0 shadow-xl z-20"
        >
            <div>
                <div
                    class="h-16 flex items-center px-4 border-b border-sky-500 dark:border-sky-700 overflow-hidden"
                >
                    <div class="flex items-center space-x-3 min-w-max">
                        <div
                            class="bg-white p-2 rounded-lg shadow-md flex items-center justify-center w-10 h-10 shrink-0"
                        >
                            <img
                                src="/logo/android_192.webp"
                                alt="Logo"
                                class="w-8 h-8 object-contain"
                            />
                        </div>
                        <span
                            v-if="!isSidebarMinimized"
                            class="font-bold text-sm tracking-wide block truncate"
                            >PT SINA</span
                        >
                    </div>
                </div>

                <MenuLayout :isSidebarMinimized="isSidebarMinimized" />
            </div>
        </aside>

        <div class="flex-1 flex flex-col h-full overflow-hidden relative">
            <header
                class="h-16 bg-sky-500 dark:bg-sky-700 text-white flex items-center justify-between px-6 shrink-0 shadow-md z-10"
            >
                <div class="flex items-center space-x-3">
                    <button
                        @click="toggleSidebar"
                        class="p-2 rounded-lg hover:bg-sky-600 focus:outline-none"
                    >
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="h-6 w-6"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16"
                            />
                        </svg>
                    </button>
                    <h2 class="font-semibold text-lg hidden sm:block">
                        Financial Tracking
                    </h2>
                </div>
                <div class="flex items-center space-x-4">
                    <button
                        @click="cycleTheme"
                        class="px-3 py-1.5 rounded-lg bg-sky-600/50 text-xs font-medium capitalize"
                    >
                        {{ currentTheme }}
                    </button>
                    <span class="text-sm font-medium">{{ authUser.name }}</span>
                </div>
            </header>

            <main
                class="flex-1 overflow-y-auto p-6 bg-gray-50 dark:bg-gray-900"
            >
                <slot />
            </main>

            <footer
                class="h-12 bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700 flex items-center justify-between px-6 text-xs text-gray-400 shrink-0"
            >
                <div><span>SiPintar v1.0.0</span> &copy; 2026</div>
            </footer>
        </div>
    </div>
</template>

<script setup>
import { ref, computed, onMounted } from "vue";
import { usePage } from "@inertiajs/vue3";
// IMPORT BARU: Ambil komponen MenuLayout yang baru saja dibuat
import MenuLayout from "@/Layouts/MenuLayout.vue";

const page = usePage();
const authUser = computed(() => page.props.auth.user || { name: "Guest" });

const isSidebarMinimized = ref(false);
const currentTheme = ref(localStorage.getItem("theme") || "system");

const toggleSidebar = () => {
    isSidebarMinimized.value = !isSidebarMinimized.value;
};

const applyTheme = () => {
    const root = document.documentElement;
    if (
        currentTheme.value === "dark" ||
        (currentTheme.value === "system" &&
            window.matchMedia("(prefers-color-scheme: dark)").matches)
    ) {
        root.classList.add("dark");
    } else {
        root.classList.remove("dark");
    }
};

const cycleTheme = () => {
    currentTheme.value =
        currentTheme.value === "light"
            ? "dark"
            : currentTheme.value === "dark"
              ? "system"
              : "light";
    localStorage.setItem("theme", currentTheme.value);
    applyTheme();
};

onMounted(() => {
    applyTheme();
});
</script>
