<template>
    <div
        class="w-full space-y-6 animate-in fade-in slide-in-from-bottom-4 duration-500"
    >
        <div
            class="flex flex-col md:flex-row md:items-center justify-between gap-4"
        >
            <div>
                <h1
                    class="text-2xl font-bold text-slate-900 dark:text-white tracking-tight"
                >
                    Manajemen Pengguna
                </h1>
                <p
                    class="text-xs text-slate-500 dark:text-slate-400 font-medium mt-1"
                >
                    Kelola hak akses, status akun, dan data privasi anggota tim
                    Anda.
                </p>
            </div>

            <div class="flex items-center gap-2.5 w-full md:w-auto justify-end">
                <button
                    @click="massExport"
                    class="flex items-center justify-center gap-1.5 px-4 py-2.5 text-xs font-semibold rounded-xl bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-800 hover:bg-slate-50 dark:hover:bg-slate-800/60 shadow-sm transition-all active:scale-95"
                >
                    <ArrowUpTrayIcon class="h-4 w-4 text-slate-400" />
                    <span>Export</span>
                </button>

                <button
                    @click="isCreateModalOpen = true"
                    class="flex items-center justify-center gap-2 bg-gradient-to-tr from-indigo-600 to-violet-500 hover:from-indigo-700 hover:to-violet-600 text-white px-5 py-2.5 rounded-xl text-sm font-semibold shadow-sm transition-all active:scale-95"
                >
                    <PlusIcon class="h-4.5 w-4.5" />
                    <span>Tambah Pengguna</span>
                </button>
            </div>
        </div>

        <div
            class="w-full bg-white dark:bg-slate-900 p-4 rounded-xl border border-slate-200/60 dark:border-slate-800/50 shadow-sm relative h-18 flex items-center z-20"
        >
            <div
                v-if="selectedUsers.length > 0"
                class="w-full flex items-center justify-between animate-in fade-in slide-in-from-top-4 duration-300"
            >
                <div class="flex items-center gap-3">
                    <span
                        class="text-xs font-bold bg-indigo-50 dark:bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 px-3 py-1.5 rounded-lg"
                    >
                        {{ selectedUsers.length }} Terpilih
                    </span>
                </div>

                <div class="flex items-center gap-2">
                    <button
                        @click="massEdit"
                        class="flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold rounded-lg bg-slate-50 dark:bg-slate-800 text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-700 hover:bg-slate-100 transition-all"
                    >
                        <PencilSquareIcon class="h-4 w-4 text-slate-400" />
                        <span>Mass Edit</span>
                    </button>
                    <button
                        @click="massDelete"
                        class="flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold rounded-lg bg-rose-50 dark:bg-rose-950/20 text-rose-600 dark:text-rose-400 border border-rose-200/60 dark:border-rose-900/40 hover:bg-rose-100/70 transition-all"
                    >
                        <TrashIcon class="h-4 w-4" />
                        <span>Mass Delete</span>
                    </button>
                </div>
            </div>

            <div
                v-else
                class="w-full flex flex-col sm:flex-row items-center gap-3 animate-in fade-in duration-300"
            >
                <div class="relative w-full sm:w-72">
                    <span
                        class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none"
                    >
                        <MagnifyingGlassIcon class="h-4 w-4 text-slate-400" />
                    </span>
                    <input
                        v-model="searchQuery"
                        type="text"
                        placeholder="Cari nama atau email..."
                        class="w-full text-xs pl-9 pr-4 py-2.5 bg-slate-50/60 dark:bg-slate-950/40 border border-slate-200 dark:border-slate-800 rounded-xl text-slate-700 dark:text-slate-300 placeholder-slate-400 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all"
                    />
                </div>

                <div class="relative w-full sm:w-44">
                    <button
                        @click="isStatusDropdownOpen = !isStatusDropdownOpen"
                        class="w-full flex items-center justify-between text-xs pl-9 pr-3.5 py-2.5 bg-slate-50/60 dark:bg-slate-950/40 border border-slate-200 dark:border-slate-800 rounded-xl text-slate-600 dark:text-slate-400 hover:border-slate-300 dark:hover:border-slate-700 transition-all focus:outline-none bg-white dark:bg-slate-900"
                    >
                        <span
                            class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none"
                        >
                            <FunnelIcon class="h-4 w-4 text-slate-400" />
                        </span>
                        <span class="font-medium">{{ statusLabel }}</span>
                        <ChevronDownIcon
                            class="h-3.5 w-3.5 text-slate-400 transition-transform duration-200"
                            :class="{
                                'rotate-180 text-indigo-500':
                                    isStatusDropdownOpen,
                            }"
                        />
                    </button>

                    <Transition
                        enter-active-class="transition duration-100 ease-out"
                        enter-from-class="transform scale-95 opacity-0"
                        enter-to-class="transform scale-100 opacity-100"
                        leave-active-class="transition duration-75 ease-in"
                        leave-from-class="transform scale-100 opacity-100"
                        leave-to-class="transform scale-95 opacity-0"
                    >
                        <div
                            v-if="isStatusDropdownOpen"
                            class="absolute left-0 mt-2 w-full bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-xl shadow-xl py-1 z-40 text-slate-700 dark:text-slate-300 origin-top"
                        >
                            <button
                                @click="selectStatus('')"
                                class="w-full text-left px-4 py-2.5 text-xs hover:bg-slate-50 dark:hover:bg-slate-800/60 transition font-medium"
                                :class="{
                                    'text-indigo-600 dark:text-indigo-400 font-bold bg-indigo-50/40 dark:bg-indigo-500/5':
                                        statusFilter === '',
                                }"
                            >
                                <span>All Status</span>
                            </button>

                            <button
                                @click="selectStatus('active')"
                                class="w-full text-left px-4 py-2.5 text-xs hover:bg-slate-50 dark:hover:bg-slate-800/60 transition font-medium"
                                :class="{
                                    'text-indigo-600 dark:text-indigo-400 font-bold bg-indigo-50/40 dark:bg-indigo-500/5':
                                        statusFilter === 'active',
                                }"
                            >
                                <span>Aktif</span>
                            </button>

                            <button
                                @click="selectStatus('inactive')"
                                class="w-full text-left px-4 py-2.5 text-xs hover:bg-slate-50 dark:hover:bg-slate-800/60 transition font-medium"
                                :class="{
                                    'text-indigo-600 dark:text-indigo-400 font-bold bg-indigo-50/40 dark:bg-indigo-500/5':
                                        statusFilter === 'inactive',
                                }"
                            >
                                <span>Disabled</span>
                            </button>
                        </div>
                    </Transition>
                </div>
            </div>
        </div>

        <div
            class="bg-white dark:bg-slate-900 rounded-xl shadow-sm border border-slate-200/60 dark:border-slate-800/50 overflow-hidden z-10 relative"
        >
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr
                            class="bg-slate-50/75 dark:bg-slate-800/60 border-b border-slate-200/60 dark:border-slate-800/50"
                        >
                            <th class="p-4 w-12 text-center">
                                <input
                                    type="checkbox"
                                    :checked="isAllSelected"
                                    @change="toggleSelectAll"
                                    class="w-4 h-4 rounded border-slate-300 dark:border-slate-700 text-indigo-600 focus:ring-indigo-500 cursor-pointer transition-all"
                                />
                            </th>
                            <th
                                class="p-4 text-[11px] uppercase tracking-wider font-bold text-slate-500 dark:text-slate-400"
                            >
                                Nama
                            </th>
                            <th
                                class="p-4 text-[11px] uppercase tracking-wider font-bold text-slate-500 dark:text-slate-400"
                            >
                                Email
                            </th>
                            <th
                                class="p-4 text-[11px] uppercase tracking-wider font-bold text-slate-500 dark:text-slate-400"
                            >
                                Status
                            </th>
                        </tr>
                    </thead>
                    <tbody
                        class="divide-y divide-slate-100 dark:divide-slate-800/50"
                    >
                        <tr
                            v-for="user in users"
                            :key="user.id"
                            @click="viewUserDetail(user.id)"
                            class="group hover:bg-slate-50/70 dark:hover:bg-slate-800/40 transition-colors duration-150 even:bg-slate-50/20 dark:even:bg-slate-800/10 cursor-pointer"
                        >
                            <td class="p-4 text-center" @click.stop>
                                <input
                                    type="checkbox"
                                    v-model="selectedUsers"
                                    :value="user.id"
                                    class="w-4 h-4 rounded border-slate-300 dark:border-slate-700 text-indigo-600 focus:ring-indigo-500 cursor-pointer transition-all"
                                />
                            </td>
                            <td class="p-4">
                                <div class="flex items-center gap-3">
                                    <div class="relative">
                                        <img
                                            :src="
                                                'https://ui-avatars.com/api/?background=6366f1&color=fff&bold=true&name=' +
                                                user.name
                                            "
                                            class="w-8 h-8 rounded-lg object-cover border border-slate-200 dark:border-slate-700"
                                        />
                                        <div
                                            v-if="user.is_active"
                                            class="absolute -bottom-0.5 -right-0.5 w-2.5 h-2.5 bg-emerald-500 border border-white dark:border-slate-900 rounded-full"
                                        ></div>
                                    </div>
                                    <span
                                        class="font-semibold text-slate-800 dark:text-slate-200 tracking-tight text-sm group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors"
                                    >
                                        {{ user.name }}
                                    </span>
                                </div>
                            </td>
                            <td
                                class="p-4 text-sm font-medium text-slate-500 dark:text-slate-400"
                            >
                                {{ user.email }}
                            </td>
                            <td class="p-4">
                                <span
                                    :class="
                                        user.is_active
                                            ? 'bg-emerald-100/70 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400'
                                            : 'bg-rose-100/70 text-rose-700 dark:bg-rose-500/10 dark:text-rose-400'
                                    "
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[11px] font-semibold"
                                >
                                    {{ user.is_active ? "Aktif" : "Non-Aktif" }}
                                </span>
                            </td>
                        </tr>

                        <tr v-if="users.length === 0">
                            <td
                                colspan="4"
                                class="p-8 text-center text-slate-400 text-sm font-medium italic"
                            >
                                Belum ada data pengguna yang terdaftar.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <Teleport to="body">
            <Transition
                enter-active-class="transition duration-300 ease-out"
                enter-from-class="opacity-0"
                enter-to-class="opacity-100"
                leave-active-class="transition duration-200 ease-in"
                leave-from-class="opacity-100"
                leave-to-class="opacity-0"
            >
                <div
                    v-if="isCreateModalOpen"
                    class="fixed inset-0 bg-slate-900/40 dark:bg-black/60 backdrop-blur-sm z-50 flex items-center justify-center p-4"
                >
                    <div
                        class="bg-white dark:bg-slate-900 w-full max-w-md rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-2xl overflow-hidden transform transition-all animate-in zoom-in-95 duration-200"
                    >
                        <div
                            class="p-6 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between"
                        >
                            <div>
                                <h3
                                    class="text-base font-bold text-slate-900 dark:text-white tracking-tight"
                                >
                                    Tambah Anggota Tim
                                </h3>
                                <p
                                    class="text-[11px] text-slate-400 font-medium mt-0.5"
                                >
                                    Daftarkan pengguna baru ke dalam ekosistem
                                    platform.
                                </p>
                            </div>
                            <button
                                @click="isCreateModalOpen = false"
                                class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 transition-all"
                            >
                                <XMarkIcon class="h-5 w-5" />
                            </button>
                        </div>

                        <form
                            @submit.prevent="submitCreateUser"
                            class="p-6 space-y-4"
                        >
                            <div class="space-y-1.5">
                                <label
                                    class="text-[11px] uppercase tracking-wider font-bold text-slate-400 dark:text-slate-500"
                                    >Nama Lengkap</label
                                >
                                <input
                                    v-model="form.name"
                                    type="text"
                                    required
                                    class="w-full text-xs px-3.5 py-2.5 bg-slate-50/60 dark:bg-slate-950/40 border border-slate-200 dark:border-slate-800 rounded-xl text-slate-700 dark:text-slate-300 placeholder-slate-400 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all"
                                    placeholder="Masukkan nama lengkap..."
                                />
                                <p
                                    v-if="form.errors.name"
                                    class="text-[11px] text-rose-500 font-medium animate-pulse"
                                >
                                    {{ form.errors.name }}
                                </p>
                            </div>

                            <div class="space-y-1.5">
                                <label
                                    class="text-[11px] uppercase tracking-wider font-bold text-slate-400 dark:text-slate-500"
                                    >Alamat Email</label
                                >
                                <input
                                    v-model="form.email"
                                    type="email"
                                    required
                                    class="w-full text-xs px-3.5 py-2.5 bg-slate-50/60 dark:bg-slate-950/40 border border-slate-200 dark:border-slate-800 rounded-xl text-slate-700 dark:text-slate-300 placeholder-slate-400 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all"
                                    placeholder="contoh: ardy@sina.com"
                                />
                                <p
                                    v-if="form.errors.email"
                                    class="text-[11px] text-rose-500 font-medium animate-pulse"
                                >
                                    {{ form.errors.email }}
                                </p>
                            </div>

                            <div class="space-y-1.5">
                                <label
                                    class="text-[11px] uppercase tracking-wider font-bold text-slate-400 dark:text-slate-500"
                                    >Password Sementara</label
                                >
                                <input
                                    v-model="form.password"
                                    type="password"
                                    required
                                    class="w-full text-xs px-3.5 py-2.5 bg-slate-50/60 dark:bg-slate-950/40 border border-slate-200 dark:border-slate-800 rounded-xl text-slate-700 dark:text-slate-300 placeholder-slate-400 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all"
                                    placeholder="Minimal 8 karakter..."
                                />
                                <p
                                    v-if="form.errors.password"
                                    class="text-[11px] text-rose-500 font-medium animate-pulse"
                                >
                                    {{ form.errors.password }}
                                </p>
                            </div>

                            <div
                                class="flex items-center justify-end gap-2 pt-4 border-t border-slate-100 dark:border-slate-800 mt-6"
                            >
                                <button
                                    type="button"
                                    @click="isCreateModalOpen = false"
                                    class="px-4 py-2 text-xs font-semibold rounded-xl bg-slate-50 dark:bg-slate-800 text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-700 transition-all"
                                >
                                    Batal
                                </button>
                                <button
                                    type="submit"
                                    :disabled="form.processing"
                                    class="px-4 py-2 text-xs font-semibold rounded-xl bg-gradient-to-tr from-indigo-600 to-violet-500 text-white shadow-md shadow-indigo-500/25 transition-all disabled:opacity-50"
                                >
                                    {{
                                        form.processing
                                            ? "Menyimpan..."
                                            : "Simpan Pengguna"
                                    }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </Transition>
        </Teleport>
    </div>
</template>

<script setup>
import { ref, computed } from "vue";
import { router, useForm } from "@inertiajs/vue3";
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import {
    PlusIcon,
    MagnifyingGlassIcon,
    FunnelIcon,
    TrashIcon,
    PencilSquareIcon,
    ArrowUpTrayIcon,
    ChevronDownIcon,
    XMarkIcon,
} from "@heroicons/vue/24/outline";

const props = defineProps({
    users: Array,
});

// --- STATE MANAGEMENT MODAL ---
const isCreateModalOpen = ref(false);

// --- INERTIA FORM STATE ---
const form = useForm({
    name: "",
    email: "",
    password: "", // Opsional, atau bisa di-generate otomatis di backend
    is_active: true,
});

// --- SUBMIT METHOD ---
const submitCreateUser = () => {
    form.post("/users", {
        preserveScroll: true,
        onSuccess: () => {
            isCreateModalOpen.value = false; // Tutup modal jika sukses
            form.reset(); // Kosongkan inputan form
        },
    });
};

defineOptions({ layout: AuthenticatedLayout });

// --- STATE MANAGEMENT ---
const searchQuery = ref("");
const statusFilter = ref("");
const isStatusDropdownOpen = ref(false);
const selectedUsers = ref([]);

// --- REVISI: Menambahkan Computed Property statusLabel yang Sempat Hilang ---
const statusLabel = computed(() => {
    if (statusFilter.value === "active") return "Aktif";
    if (statusFilter.value === "inactive") return "Disabled";
    return "All Status";
});

// --- LOGIKA BULK ACTION ---
const isAllSelected = computed(() => {
    return (
        props.users.length > 0 &&
        selectedUsers.value.length === props.users.length
    );
});

const toggleSelectAll = (event) => {
    if (event.target.checked) {
        selectedUsers.value = props.users.map((user) => user.id);
    } else {
        selectedUsers.value = [];
    }
};

const selectStatus = (value) => {
    statusFilter.value = value;
    isStatusDropdownOpen.value = false;
};

// --- ACTION METHODS ---
const viewUserDetail = (userId) => {
    router.visit(`/users/${userId}`);
};

const massEdit = () => {
    alert("Melakukan mass edit untuk ID: " + selectedUsers.value.join(", "));
};

const massExport = () => {
    alert("Mengekspor data untuk ID: " + selectedUsers.value.join(", "));
};

const massDelete = () => {
    if (
        confirm(
            `Apakah Anda yakin ingin menghapus ${selectedUsers.value.length} pengguna terpilih?`,
        )
    ) {
        alert("Menghapus ID: " + selectedUsers.value.join(", "));
        selectedUsers.value = [];
    }
};
</script>
