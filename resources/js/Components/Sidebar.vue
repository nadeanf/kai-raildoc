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
        class="w-[222px] min-h-[497px] rounded-[15px] border border-[#DCDCDC] bg-white overflow-hidden"
    >
        <!-- User Profile -->
        <div
            class="h-[82px] px-[18px] flex items-center gap-[14px] border-b border-[#E1E1E1]"
        >
            <div
                class="w-[47px] h-[47px] rounded-full bg-[#D9D9E8] flex items-center justify-center text-[13px] font-bold text-[#464995] shrink-0"
            >
                AD
            </div>

            <div class="min-w-0">
                <h2
                    class="text-[12px] font-bold text-[#171717] leading-[18px]"
                >
                    Admin KAI
                </h2>

                <p
                    class="text-[9px] text-[#171717] leading-[15px] truncate"
                >
                    adminkai@gmail.com
                </p>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="px-[15px] pt-[14px]">

            <!-- ================= BERANDA ================= -->
            <Link
                href="/"
                :class="[
                    'group flex h-[59px] items-center gap-[12px] rounded-[8px] px-[13px] transition',
                    isActive('/')
                        ? 'bg-[#464995] text-white'
                        : 'text-[#555A63] hover:bg-[#F5F5FA]'
                ]"
            >
                <!-- Icon -->
                <div
                    :class="[
                        'w-[34px] h-[34px] rounded-[9px] flex items-center justify-center shrink-0 transition',
                        isActive('/')
                            ? 'bg-[#6470C1]'
                            : 'bg-transparent'
                    ]"
                >
                    <svg
                        width="19"
                        height="19"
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
                            'text-[12px] leading-[17px]',
                            isActive('/')
                                ? 'font-bold'
                                : 'font-semibold'
                        ]"
                    >
                        Beranda
                    </p>

                    <p
                        :class="[
                            'text-[8px] leading-[12px]',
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
                    'group flex h-[59px] items-center gap-[14px] rounded-[8px] px-[18px] transition',
                    isActive('/dokumen')
                        ? 'bg-[#464995] text-white'
                        : 'text-[#555A63] hover:bg-[#F5F5FA]'
                ]"
            >
                <!-- Icon -->
                <div
                    :class="[
                        'w-[34px] h-[34px] rounded-[9px] flex items-center justify-center shrink-0 transition',
                        isActive('/dokumen')
                            ? 'bg-[#6470C1]'
                            : 'bg-transparent'
                    ]"
                >
                    <svg
                        width="18"
                        height="20"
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

                <div>
                    <p
                        :class="[
                            'text-[12px] leading-[17px]',
                            isActive('/dokumen')
                                ? 'font-bold'
                                : 'font-semibold'
                        ]"
                    >
                        Daftar Dokumen
                    </p>

                    <p
                        :class="[
                            'text-[8px] leading-[12px]',
                            isActive('/dokumen')
                                ? 'text-[#E5E5FF]'
                                : 'text-[#9A9A9A]'
                        ]"
                    >
                        Internal & Eksternal
                    </p>
                </div>
            </Link>


            <!-- ================= DISTRIBUSI ================= -->
            <Link
                href="/distribusi"
                :class="[
                    'group flex h-[59px] items-center gap-[14px] rounded-[8px] px-[18px] transition',
                    isActive('/distribusi')
                        ? 'bg-[#464995] text-white'
                        : 'text-[#555A63] hover:bg-[#F5F5FA]'
                ]"
            >
                <!-- Icon -->
                <div
                    :class="[
                        'w-[34px] h-[34px] rounded-[9px] flex items-center justify-center shrink-0 transition',
                        isActive('/distribusi')
                            ? 'bg-[#6470C1]'
                            : 'bg-transparent'
                    ]"
                >
                    <svg
                        width="18"
                        height="20"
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

                <div>
                    <p
                        :class="[
                            'text-[12px] leading-[17px]',
                            isActive('/distribusi')
                                ? 'font-bold'
                                : 'font-semibold'
                        ]"
                    >
                        Distribusi Dokumen
                    </p>

                    <p
                        :class="[
                            'text-[8px] leading-[12px]',
                            isActive('/distribusi')
                                ? 'text-[#E5E5FF]'
                                : 'text-[#9A9A9A]'
                        ]"
                    >
                        Distribusi Dokumen
                    </p>
                </div>
            </Link>

        </nav>
    </aside>
</template>