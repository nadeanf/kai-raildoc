<script setup>
import { Link, usePage } from '@inertiajs/vue3'
import { computed } from 'vue'

const page = usePage()

const currentPath = computed(() => page.url.split('?')[0])

const isActive = (path) => {
    return currentPath.value === path
}
</script>

<template>
    <aside
        class="w-[250px] min-h-[540px] rounded-[15px] border border-[#DCDCDC] bg-white overflow-hidden"
    >
        <!-- User Profile -->
        <div
            class="h-[100px] px-[20px] flex items-center gap-[16px] border-b border-[#E1E1E1]"
        >
            <div
                class="w-[56px] h-[56px] rounded-full bg-[#D9D9E8] flex items-center justify-center text-[15px] font-bold text-[#464995] shrink-0"
            >
                AD
            </div>

            <div class="min-w-0">
                <h2
                    class="text-[15px] font-bold text-[#171717] leading-[21px]"
                >
                    Admin KAI
                </h2>

                <p
                    class="text-[13px] text-[#171717] leading-[18px] truncate"
                >
                    adminkai@gmail.com
                </p>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="px-[15px] pt-[17px]">

            <!-- ================= BERANDA ================= -->
            <Link
                href="/"
                :class="[
                    'group flex h-[70px] items-center gap-[13px] rounded-[9px] px-[14px] transition',
                    isActive('/')
                        ? 'bg-[#464995] text-white'
                        : 'text-[#555A63] hover:bg-[#F5F5FA]'
                ]"
            >
                <!-- Icon -->
                <div
                    :class="[
                        'w-[42px] h-[42px] rounded-[10px] flex items-center justify-center shrink-0 transition',
                        isActive('/')
                            ? 'bg-[#6470C1]'
                            : 'bg-transparent'
                    ]"
                >
                    <svg
                        width="23"
                        height="23"
                        viewBox="0 0 24 24"
                        fill="none"
                        xmlns="http://www.w3.org/2000/svg"
                    >
                        <rect
                            x="4"
                            y="4"
                            width="6"
                            height="6"
                            rx="1"
                            :stroke="isActive('/') ? 'white' : '#777777'"
                            stroke-width="1.7"
                        />
                        <rect
                            x="14"
                            y="4"
                            width="6"
                            height="6"
                            rx="1"
                            :stroke="isActive('/') ? 'white' : '#777777'"
                            stroke-width="1.7"
                        />
                        <rect
                            x="4"
                            y="14"
                            width="6"
                            height="6"
                            rx="1"
                            :stroke="isActive('/') ? 'white' : '#777777'"
                            stroke-width="1.7"
                        />
                        <rect
                            x="14"
                            y="14"
                            width="6"
                            height="6"
                            rx="1"
                            :stroke="isActive('/') ? 'white' : '#777777'"
                            stroke-width="1.7"
                        />
                    </svg>
                </div>

                <div>
                    <p
                        :class="[
                            'text-[16px] leading-[20px]',
                            isActive('/')
                                ? 'font-bold'
                                : 'font-semibold'
                        ]"
                    >
                        Beranda
                    </p>

                    <p
                        :class="[
                            'text-[13px] leading-[15px]',
                            isActive('/')
                                ? 'text-[#E5E5FF]'
                                : 'text-[#9A9A9A]'
                        ]"
                    >
                        Beranda & Aktivitas
                    </p>
                </div>
            </Link>


            <!-- ================= DAFTAR DOKUMEN ================= -->
            <Link
                href="/dokumen"
                :class="[
                    'group flex h-[70px] items-center gap-[13px] rounded-[9px] px-[14px] transition',
                    isActive('/dokumen')
                        ? 'bg-[#464995] text-white'
                        : 'text-[#555A63] hover:bg-[#F5F5FA]'
                ]"
            >
                <!-- Icon -->
                <div
                    :class="[
                        'w-[42px] h-[42px] rounded-[10px] flex items-center justify-center shrink-0 transition',
                        isActive('/dokumen')
                            ? 'bg-[#6470C1]'
                            : 'bg-transparent'
                    ]"
                >
                    <svg
                        width="22"
                        height="24"
                        viewBox="0 0 24 24"
                        fill="none"
                        xmlns="http://www.w3.org/2000/svg"
                    >
                        <path
                            d="M6 3H14L19 8V21H6C4.89543 21 4 20.1046 4 19V5C4 3.89543 4.89543 3 6 3Z"
                            :stroke="isActive('/dokumen') ? 'white' : '#777777'"
                            stroke-width="1.7"
                            stroke-linejoin="round"
                        />

                        <path
                            d="M14 3V8H19"
                            :stroke="isActive('/dokumen') ? 'white' : '#777777'"
                            stroke-width="1.7"
                            stroke-linejoin="round"
                        />
                    </svg>
                </div>

                <div class="min-w-0">
                    <p
                        :class="[
                            'text-[16px] leading-[20px]',
                            isActive('/dokumen')
                                ? 'font-bold'
                                : 'font-semibold'
                        ]"
                    >
                        Daftar Dokumen
                    </p>

                    <p
                        :class="[
                            'text-[13px] leading-[15px]',
                            isActive('/dokumen')
                                ? 'text-[#E5E5FF]'
                                : 'text-[#9A9A9A]'
                        ]"
                    >
                        Internal & Eksternal
                    </p>
                </div>
            </Link>


            <!-- ================= DISTRIBUSI DOKUMEN ================= -->
            <Link
                href="/distribusi"
                :class="[
                    'group flex h-[70px] items-center gap-[13px] rounded-[9px] px-[14px] transition',
                    isActive('/distribusi')
                        ? 'bg-[#464995] text-white'
                        : 'text-[#555A63] hover:bg-[#F5F5FA]'
                ]"
            >
                <!-- Icon -->
                <div
                    :class="[
                        'w-[42px] h-[42px] rounded-[10px] flex items-center justify-center shrink-0 transition',
                        isActive('/distribusi')
                            ? 'bg-[#6470C1]'
                            : 'bg-transparent'
                    ]"
                >
                    <svg
                        width="22"
                        height="24"
                        viewBox="0 0 24 24"
                        fill="none"
                        xmlns="http://www.w3.org/2000/svg"
                    >
                        <path
                            d="M5 8.5L12 4L19 8.5V18L12 22L5 18V8.5Z"
                            :stroke="isActive('/distribusi') ? 'white' : '#777777'"
                            stroke-width="1.7"
                            stroke-linejoin="round"
                        />

                        <path
                            d="M5 8.5L12 13L19 8.5"
                            :stroke="isActive('/distribusi') ? 'white' : '#777777'"
                            stroke-width="1.7"
                            stroke-linejoin="round"
                        />

                        <path
                            d="M12 13V22"
                            :stroke="isActive('/distribusi') ? 'white' : '#777777'"
                            stroke-width="1.7"
                        />
                    </svg>
                </div>

                <div class="min-w-0">
                    <p
                        :class="[
                            'text-[16px] leading-[20px]',
                            isActive('/distribusi')
                                ? 'font-bold'
                                : 'font-semibold'
                        ]"
                    >
                        Distribusi Dokumen
                    </p>

                    <p
                        :class="[
                            'text-[13px] leading-[15px]',
                            isActive('/distribusi')
                                ? 'text-[#E5E5FF]'
                                : 'text-[#9A9A9A]'
                        ]"
                    >
                        Distribusi Dokumen
                    </p>
                </div>
            </Link>


            <!-- ================= PENGATURAN ================= -->
            <Link
                href="/pengaturan"
                :class="[
                    'group flex h-[70px] items-center gap-[13px] rounded-[9px] px-[14px] transition',
                    isActive('/pengaturan')
                        ? 'bg-[#464995] text-white'
                        : 'text-[#555A63] hover:bg-[#F5F5FA]'
                ]"
            >
                <!-- Icon -->
                <div
                    :class="[
                        'w-[42px] h-[42px] rounded-[10px] flex items-center justify-center shrink-0 transition',
                        isActive('/pengaturan')
                            ? 'bg-[#6470C1]'
                            : 'bg-transparent'
                    ]"
                >
                    <svg
                        width="22"
                        height="22"
                        viewBox="0 0 24 24"
                        fill="none"
                        xmlns="http://www.w3.org/2000/svg"
                    >
                        <circle
                            cx="12"
                            cy="12"
                            r="3"
                            :stroke="isActive('/pengaturan') ? 'white' : '#777777'"
                            stroke-width="1.7"
                        />
                        <path
                            d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"
                            :stroke="isActive('/pengaturan') ? 'white' : '#777777'"
                            stroke-width="1.7"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        />
                    </svg>
                </div>

                <div class="min-w-0">
                    <p
                        :class="[
                            'text-[16px] leading-[20px]',
                            isActive('/pengaturan')
                                ? 'font-bold'
                                : 'font-semibold'
                        ]"
                    >
                        Pengaturan
                    </p>

                    <p
                        :class="[
                            'text-[13px] leading-[15px]',
                            isActive('/pengaturan')
                                ? 'text-[#E5E5FF]'
                                : 'text-[#9A9A9A]'
                        ]"
                    >
                        Masa Retensi
                    </p>
                </div>
            </Link>

        </nav>
    </aside>
</template>