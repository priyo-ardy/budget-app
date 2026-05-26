<template>
    <div class="w-full space-y-6">
        <div class="flex justify-between items-center">
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                Manajemen Pengguna
            </h1>
            <button
                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-semibold transition"
            >
                + Tambah User
            </button>
        </div>

        <div
            class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden"
        >
            <table class="w-full text-left border-collapse">
                <thead
                    class="bg-gray-50 dark:bg-gray-700/50 text-gray-400 text-xs uppercase font-semibold"
                >
                    <tr>
                        <th class="p-4">Nama</th>
                        <th class="p-4">Email</th>
                        <th class="p-4">Status</th>
                        <th class="p-4">Aksi</th>
                    </tr>
                </thead>
                <tbody
                    class="divide-y divide-gray-100 dark:divide-gray-700 text-sm"
                >
                    <tr v-for="user in users" :key="user.id">
                        <td class="p-4 font-medium">{{ user.name }}</td>
                        <td class="p-4 text-gray-500 dark:text-gray-400">
                            {{ user.email }}
                        </td>
                        <td class="p-4">
                            <span
                                :class="
                                    user.is_active
                                        ? 'bg-green-100 text-green-800'
                                        : 'bg-red-100 text-red-800'
                                "
                                class="px-2 py-1 rounded text-xs font-semibold"
                            >
                                {{ user.is_active ? "Aktif" : "Non-Aktif" }}
                            </span>
                        </td>
                        <td class="p-4">
                            <button class="text-blue-600 hover:underline mr-3">
                                Edit
                            </button>
                            <button class="text-red-600 hover:underline">
                                Lock
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>

<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";

// Tangkap data kiriman dari UsersController
defineProps({
    users: Array,
});

// Ikat dengan layout utama
defineOptions({ layout: AuthenticatedLayout });
</script>
