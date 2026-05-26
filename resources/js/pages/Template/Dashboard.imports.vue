<template>
    <div class="max-w-7xl mx-auto space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div
                class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"
            >
                <h3 class="text-sm font-semibold text-gray-400 uppercase">
                    Total Saldo
                </h3>
                <p class="text-2xl font-bold mt-2">Rp 15.250.000</p>
            </div>
        </div>
    </div>
</template>

<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";

// Beritahu Inertia untuk menggunakan AuthenticatedLayout sebagai pembungkus abadi
defineOptions({ layout: AuthenticatedLayout });
</script>
