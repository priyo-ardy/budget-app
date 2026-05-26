<template>
    <div
        class="flex h-screen w-screen overflow-hidden bg-[#F1F5F9] dark:bg-[#020617] text-slate-600 dark:text-slate-400 font-sans antialiased transition-colors duration-500"
    >
        <aside
            :class="isSidebarMinimized ? 'w-[88px] px-3' : 'w-72 px-4'"
            class="h-full py-6 bg-[#0F172A] dark:bg-[#090d16] text-slate-300 flex flex-col justify-between transition-all duration-500 ease-[cubic-bezier(0.4,0,0.2,1)] shrink-0 shadow-2xl z-30 relative"
        >
            <div class="flex flex-col h-full">
                <div class="h-16 flex items-center px-3 mb-4">
                    <div class="flex items-center gap-3.5">
                        <div
                            class="bg-gradient-to-tr from-indigo-500 to-violet-500 p-2.5 rounded-xl shadow-lg shadow-indigo-500/30 flex items-center justify-center w-10 h-10 shrink-0"
                        >
                            <img
                                src="/logo/android_192.webp"
                                alt="Logo"
                                class="w-5 h-5 object-contain brightness-0 invert"
                            />
                        </div>
                        <div
                            v-if="!isSidebarMinimized"
                            class="flex flex-col overflow-hidden animate-in fade-in duration-300"
                        >
                            <span
                                class="font-black text-base text-white tracking-tight"
                                >PT SINA<span class="text-indigo-400"
                                    >.</span
                                ></span
                            >
                            <span
                                class="text-[9px] uppercase tracking-[0.2em] font-bold text-slate-400 mt-0.5"
                                >Fintech Engine</span
                            >
                        </div>
                    </div>
                </div>

                <MenuLayout :isSidebarMinimized="isSidebarMinimized" />
            </div>

            <div class="px-3">
                <div
                    v-if="!isSidebarMinimized"
                    class="flex items-center gap-2.5 p-3 bg-slate-800/40 dark:bg-slate-800/20 rounded-xl border border-slate-700/30"
                >
                    <div
                        class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"
                    ></div>
                    <span
                        class="text-[10px] font-bold uppercase tracking-widest text-slate-400"
                        >Secured Platform</span
                    >
                </div>
            </div>
        </aside>

        <div class="flex-1 flex flex-col h-full overflow-hidden relative">
            <header
                class="h-20 bg-white dark:bg-[#0f172a] border-b border-slate-200 dark:border-slate-800/60 flex items-center justify-between px-8 shrink-0 shadow-sm z-20"
            >
                <div class="flex items-center gap-4">
                    <button
                        @click="toggleSidebar"
                        class="p-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200/60 dark:border-slate-800 text-slate-500 hover:text-indigo-600 dark:hover:text-indigo-400 transition-all active:scale-95"
                    >
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="h-5 w-5"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="2"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25H12"
                            />
                        </svg>
                    </button>
                    <h2
                        class="text-xs font-black text-slate-800 dark:text-white uppercase tracking-widest hidden sm:block"
                    >
                        System Terminal
                    </h2>
                </div>

                <div class="flex items-center gap-6">
                    <button
                        @click="cycleTheme"
                        class="flex items-center gap-2 px-3.5 py-2 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200/60 dark:border-slate-800 text-slate-500 hover:text-indigo-600 dark:hover:text-white transition-all text-xs font-bold uppercase tracking-wider"
                    >
                        <component
                            :is="themeIcon"
                            class="h-4 w-4 text-slate-400"
                        />
                        <span
                            class="text-[10px] tracking-widest text-slate-500"
                            >{{ currentTheme }}</span
                        >
                    </button>

                    <div
                        class="flex items-center gap-3.5 pl-6 border-l border-slate-200 dark:border-slate-800"
                    >
                        <div class="text-right hidden md:block">
                            <p
                                class="text-xs font-black text-slate-800 dark:text-white leading-none mb-1"
                            >
                                {{ authUser.name }}
                            </p>
                            <p
                                class="text-[10px] font-bold text-indigo-500 dark:text-indigo-400 uppercase tracking-tight"
                            >
                                Verified Client
                            </p>
                        </div>
                        <img
                            :src="
                                'https://ui-avatars.com/api/?background=6366f1&color=fff&bold=true&name=' +
                                authUser.name
                            "
                            alt="Avatar"
                            class="w-10 h-10 rounded-xl border border-slate-200 dark:border-slate-700 shadow-sm object-cover"
                        />
                    </div>
                </div>
            </header>

            <main
                class="flex-1 overflow-y-auto p-8 bg-[#F8FAFC] dark:bg-[#020617] scroll-smooth"
            >
                <slot />
            </main>

            <footer
                class="h-12 bg-white dark:bg-[#0f172a] border-t border-slate-200 dark:border-slate-800/60 flex items-center justify-between px-8 text-[11px] font-bold text-slate-400 uppercase tracking-wider shrink-0 z-10"
            >
                <div><span>SiPintar Hub</span> &copy; 2026</div>
                <div class="text-slate-300 dark:text-slate-600">
                    Secure Environment
                </div>
            </footer>
        </div>
    </div>
</template>

<script setup>
import { ref, computed, onMounted } from "vue";
import { usePage } from "@inertiajs/vue3";
import MenuLayout from "@/Components/MenuLayout.vue";
import {
    SunIcon,
    MoonIcon,
    ComputerDesktopIcon,
} from "@heroicons/vue/24/outline";

const page = usePage();
const authUser = computed(() => page.props.auth.user || { name: "Guest" });

const isSidebarMinimized = ref(false);
const currentTheme = ref(localStorage.getItem("theme") || "system");

const themeIcon = computed(() => {
    if (currentTheme.value === "light") return SunIcon;
    if (currentTheme.value === "dark") return MoonIcon;
    return ComputerDesktopIcon;
});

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
