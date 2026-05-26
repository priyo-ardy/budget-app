<template>
    <div class="w-full space-y-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                Application Activity Logs
            </h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                A log of all security activities and data modifications on the
                system.
            </p>
        </div>

        <div
            class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden"
        >
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead
                        class="bg-gray-50 dark:bg-gray-700/50 text-gray-400 text-xs uppercase font-semibold"
                    >
                        <tr>
                            <th class="p-4 w-20">No</th>
                            <th class="p-4 w-48">User</th>
                            <th class="p-4">Activity</th>
                            <th class="p-4 w-52">Description</th>
                            <th class="p-4 w-44">Times</th>
                        </tr>
                    </thead>
                    <tbody
                        class="divide-y divide-gray-100 dark:divide-gray-700 text-sm"
                    >
                        <tr
                            v-for="(log, index) in logs.data"
                            :key="log.id"
                            class="hover:bg-gray-50/50 dark:hover:bg-gray-700/20 transition"
                        >
                            <td class="p-4 font-medium text-gray-400">
                                {{ logs.from + index }}
                            </td>
                            <td
                                class="p-4 font-semibold text-gray-700 dark:text-gray-200"
                            >
                                {{ log.causer }}
                            </td>

                            <td class="p-4 text-gray-600 dark:text-gray-300">
                                <span
                                    :class="{
                                        'text-red-600 dark:text-red-400 font-medium':
                                            log.description.includes(
                                                'ditolak',
                                            ) ||
                                            log.description.includes(
                                                'terkunci',
                                            ),
                                        'text-green-600 dark:text-green-400 font-medium':
                                            log.description.includes(
                                                'berhasil',
                                            ),
                                    }"
                                >
                                    {{ log.description }}
                                </span>
                            </td>
                            <td class="p-4 text-xs">
                                <div
                                    v-if="log.properties"
                                    class="text-gray-400 space-y-0.5"
                                >
                                    <p v-if="log.properties.ip">
                                        IP:
                                        <code
                                            class="bg-gray-100 dark:bg-gray-900 px-1 py-0.5 rounded text-gray-600 dark:text-gray-400"
                                            >{{ log.properties.ip }}</code
                                        >
                                    </p>
                                    <p
                                        v-if="log.properties.attempt"
                                        class="text-orange-500"
                                    >
                                        Salah password:
                                        {{ log.properties.attempt }}x
                                    </p>
                                </div>
                                <span v-else class="text-gray-300">-</span>
                            </td>
                            <td
                                class="p-4 text-gray-500 dark:text-gray-400 whitespace-nowrap"
                            >
                                {{ log.created_at }}
                            </td>
                        </tr>
                        <tr v-if="logs.data.length === 0">
                            <td
                                colspan="5"
                                class="p-8 text-center text-gray-400"
                            >
                                Belum ada riwayat aktivitas yang tercatat.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div
                v-if="logs.links.length > 3"
                class="p-4 border-t border-gray-100 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-800/50 flex justify-center space-x-1"
            >
                <Link
                    v-for="(link, k) in logs.links"
                    :key="k"
                    :href="link.url ? link.url : '#'"
                    v-html="link.label"
                    class="px-3 py-1.5 rounded-lg text-xs font-medium transition"
                    :class="{
                        'bg-blue-600 text-white shadow': link.active,
                        'text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700':
                            !link.active && link.url,
                        'text-gray-300 dark:text-gray-600 cursor-not-allowed':
                            !link.url,
                    }"
                />
            </div>
        </div>
    </div>
</template>

<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Link } from "@inertiajs/vue3";

// Tangkap object pagination logs dari Laravel
defineProps({
    logs: Object,
});

defineOptions({ layout: AuthenticatedLayout });
</script>
