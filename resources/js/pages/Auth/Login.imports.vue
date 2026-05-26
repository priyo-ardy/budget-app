<template>
    <!-- Container Utama (Kartu Login) -->
    <div
        class="min-h-screen flex flex-col items-center justify-center bg-gray-100 relative"
    >
        <div
            class="w-full max-w-md bg-white rounded-xl shadow-2xl overflow-hidden p-8 space-y-6"
        >
            <!-- Bagian Logo dan Slogan -->
            <div class="text-center">
                <div
                    class="mx-auto h-32 w-32 rounded-full flex items-center justify-center mb-4"
                >
                    <img src="logo/android_192.webp" alt="Logo" class="w-32" />
                    <!-- <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-white" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg> -->
                </div>
                <h1 class="text-3xl font-bold text-gray-900">SiPintar</h1>
                <!-- Ganti Nama Aplikasi Anda -->
                <p class="text-sm text-gray-500 mt-2 font-medium">
                    Masuk untuk mengakses dashboard Anda
                </p>
            </div>

            <!-- Form Login (Menjalankan method post dari Inertia) -->
            <form @submit.prevent="submit" class="space-y-5">
                <!-- Input Email -->
                <div>
                    <label
                        for="email"
                        class="block text-sm font-medium text-gray-700"
                        >Username / Email</label
                    >
                    <div class="mt-1">
                        <input
                            id="email"
                            v-model="form.email"
                            type="text"
                            autofocus
                            autocomplete="off"
                            class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-150 ease-in-out"
                            :class="{ 'border-red-500': form.errors.email }"
                            placeholder="name@example.com"
                        />
                        <!-- Menampilkan Error dari Laravel -->
                        <p
                            v-if="form.errors.email"
                            class="mt-1 text-sm text-red-600"
                        >
                            {{ form.errors.email }}
                        </p>
                    </div>
                </div>

                <!-- Input Password -->
                <div>
                    <label
                        for="password"
                        class="block text-sm font-medium text-gray-700"
                        >Password</label
                    >
                    <div class="mt-1">
                        <input
                            id="password"
                            v-model="form.password"
                            type="password"
                            class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-150 ease-in-out"
                            :class="{ 'border-red-500': form.errors.password }"
                            placeholder="••••••••"
                        />
                        <p
                            v-if="form.errors.password"
                            class="mt-1 text-sm text-red-600"
                        >
                            {{ form.errors.password }}
                        </p>
                    </div>
                </div>

                <!-- Fitur Remember Me dan Forgot Password -->
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <input
                            id="remember"
                            v-model="form.remember"
                            type="checkbox"
                            class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded cursor-pointer"
                        />
                        <label
                            for="remember"
                            class="ml-2 block text-sm text-gray-900 cursor-pointer"
                        >
                            Remember me
                        </label>
                    </div>
                    <div class="text-sm">
                        <Link
                            href="/password/reset"
                            class="font-medium text-blue-600 hover:text-blue-500 transition"
                        >
                            Forgot password?
                        </Link>
                    </div>
                </div>

                <!-- Tombol Sign In (otomatis disabled saat loading) -->
                <div>
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-sm text-sm font-bold text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150 ease-in-out transform hover:-translate-y-0.5 disabled:opacity-50 disabled:cursor-not-allowed"
                    >
                        <span v-if="form.processing">Loading...</span>
                        <span v-else>SIGN IN</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Footer Halaman -->
        <div class="absolute bottom-5 w-full text-center">
            <p class="text-xs text-gray-400">
                <span class="font-semibold">SiPintar v1.0.0</span> &copy;
                {{ new Date().getFullYear() }} | Developed by
                <span class="text-gray-500">Nama Developer Anda</span>
            </p>
        </div>
    </div>
</template>

<script setup>
import { useForm, Link } from "@inertiajs/vue3";

// Menggunakan useForm untuk menangani state form, error handling, dan loading state
const form = useForm({
    email: "",
    password: "",
    remember: false,
});

const submit = () => {
    form.post("/", {
        onFinish: () => {
            form.reset("password");
        },
        onError: (errors) => {
            console.log("Login gagal:", errors);
        },
    });
};
</script>
