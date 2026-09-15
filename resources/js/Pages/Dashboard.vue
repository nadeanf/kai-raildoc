<script setup>
import { Link } from '@inertiajs/vue3'
import MainLayout from '../Layouts/MainLayout.vue'

const stats = [
    {
        value: 'XX',
        label: 'Total Dokumen',
        type: 'document',
    },
    {
        value: 'XX',
        label: 'Dokumen Internal',
        type: 'internal',
    },
    {
        value: 'XX',
        label: 'Dokumen Eksternal',
        type: 'external',
    },
    {
        value: 'XX',
        label: 'Total Distribusi',
        type: 'distribution',
    },
    {
        value: 'XX',
        label: 'Via Email',
        type: 'email',
    },
    {
        value: 'XX',
        label: 'Via Kurir',
        type: 'courier',
    },
    {
        value: 'XX',
        label: 'Via Penyerahan Langsung',
        type: 'direct',
    },
]
</script>

<template>
    <MainLayout>

        <!-- Welcome Card -->
        <section class="h-[199px] rounded-[15px] bg-[#464995] px-[22px] pt-[18px] text-white">

            <h2 class="text-[20px] font-bold leading-[27px]">
                Selamat Datang!
            </h2>

            <p class="mt-[14px] max-w-[690px] text-[11px] font-normal leading-[18px] text-[#F5F5FF]">
                Sistem Manajemen Dokumen (SMD) digunakan untuk membantu pengelolaan
                dokumen secara terstruktur, mulai dari pencatatan hingga pemantauan dokumen.
            </p>

            <!-- Action Buttons -->
            <div class="mt-[27px] flex gap-[16px]">

                <Link
                    href="/dokumen"
                    class="h-[47px] w-[158px] rounded-[7px] bg-[#5871C8] flex items-center gap-[11px] px-[13px] hover:bg-[#657bd0] transition"
                >
                    <span class="w-[29px] h-[29px] rounded-[6px] bg-[#6D82D3] flex items-center justify-center">
                        <svg
                            width="17"
                            height="19"
                            viewBox="0 0 24 24"
                            fill="none"
                        >
                            <path
                                d="M6 3H14L19 8V21H6C4.89543 21 4 20.1046 4 19V5C4 3.89543 4 3 6 3Z"
                                stroke="white"
                                stroke-width="1.7"
                                stroke-linejoin="round"
                            />
                            <path
                                d="M14 3V8H19"
                                stroke="white"
                                stroke-width="1.7"
                                stroke-linejoin="round"
                            />
                        </svg>
                    </span>

                    <span class="text-[11px] font-bold">
                        Daftar Dokumen
                    </span>
                </Link>

                <Link
                    href="/distribusi"
                    class="h-[47px] w-[179px] rounded-[7px] bg-[#FF9A68] flex items-center gap-[11px] px-[13px] hover:bg-[#ffa97e] transition"
                >
                    <span class="w-[29px] h-[29px] rounded-[6px] bg-[#FFA97C] flex items-center justify-center">
                        <svg
                            width="18"
                            height="18"
                            viewBox="0 0 24 24"
                            fill="none"
                        >
                            <path
                                d="M4 7L12 13L20 7"
                                stroke="white"
                                stroke-width="1.7"
                                stroke-linejoin="round"
                            />
                            <rect
                                x="4"
                                y="5"
                                width="16"
                                height="14"
                                rx="2"
                                stroke="white"
                                stroke-width="1.7"
                            />
                        </svg>
                    </span>

                    <span class="text-[11px] font-bold">
                        Distribusi Dokumen
                    </span>
                </Link>

            </div>
        </section>


        <!-- Statistics -->
        <section class="mt-[15px]">

            <!-- Baris 1 -->
            <div class="grid grid-cols-3 gap-[26px]">

                <div
                    v-for="stat in stats.slice(0, 3)"
                    :key="stat.label"
                    class="h-[84px] rounded-[12px] border border-[#DEDEDE] bg-white flex items-center px-[27px]"
                >
                    <div class="w-[39px] h-[39px] rounded-[8px] bg-[#DCE2F4] flex items-center justify-center shrink-0">

                        <!-- Document -->
                        <svg
                            v-if="stat.type === 'document'"
                            width="21"
                            height="22"
                            viewBox="0 0 24 24"
                            fill="none"
                        >
                            <path
                                d="M6 3H14L19 8V21H6C4.89543 21 4 20.1046 4 19V5C4 3.89543 4 3 6 3Z"
                                stroke="#464995"
                                stroke-width="1.7"
                                stroke-linejoin="round"
                            />
                            <path
                                d="M14 3V8H19"
                                stroke="#464995"
                                stroke-width="1.7"
                            />
                        </svg>

                        <!-- Internal -->
                        <svg
                            v-if="stat.type === 'internal'"
                            width="21"
                            height="22"
                            viewBox="0 0 24 24"
                            fill="none"
                        >
                            <rect
                                x="4"
                                y="3"
                                width="16"
                                height="18"
                                rx="2"
                                stroke="#464995"
                                stroke-width="1.7"
                            />
                            <path
                                d="M8 8H16M8 12H16M8 16H13"
                                stroke="#464995"
                                stroke-width="1.7"
                                stroke-linecap="round"
                            />
                        </svg>

                        <!-- External -->
                        <svg
                            v-if="stat.type === 'external'"
                            width="21"
                            height="21"
                            viewBox="0 0 24 24"
                            fill="none"
                        >
                            <circle
                                cx="12"
                                cy="12"
                                r="9"
                                stroke="#464995"
                                stroke-width="1.7"
                            />
                            <path
                                d="M3 12H21M12 3C14.2 5.4 15.3 8.4 15.3 12C15.3 15.6 14.2 18.6 12 21C9.8 18.6 8.7 15.6 8.7 12C8.7 8.4 9.8 5.4 12 3Z"
                                stroke="#464995"
                                stroke-width="1.7"
                            />
                        </svg>

                    </div>

                    <div class="ml-[18px]">
                        <p class="text-[16px] font-bold leading-[20px] text-[#464995]">
                            {{ stat.value }}
                        </p>

                        <p class="text-[12px] font-normal leading-[18px] text-[#4F525A]">
                            {{ stat.label }}
                        </p>
                    </div>
                </div>

            </div>


            <!-- Baris 2 -->
            <div class="grid grid-cols-4 gap-[17px] mt-[14px]">

                <div
                    v-for="stat in stats.slice(3)"
                    :key="stat.label"
                    class="h-[97px] rounded-[12px] border border-[#DEDEDE] bg-white flex items-center px-[27px]"
                >

                    <div class="w-[39px] h-[39px] rounded-[8px] bg-[#DCE2F4] flex items-center justify-center shrink-0">

                        <!-- Distribution -->
                        <svg
                            v-if="stat.type === 'distribution'"
                            width="21"
                            height="21"
                            viewBox="0 0 24 24"
                            fill="none"
                        >
                            <path
                                d="M4 8L12 4L20 8L12 12L4 8Z"
                                stroke="#464995"
                                stroke-width="1.7"
                                stroke-linejoin="round"
                            />
                            <path
                                d="M4 12L12 16L20 12M4 16L12 20L20 16"
                                stroke="#464995"
                                stroke-width="1.7"
                                stroke-linejoin="round"
                            />
                        </svg>

                        <!-- Email -->
                        <svg
                            v-if="stat.type === 'email'"
                            width="21"
                            height="21"
                            viewBox="0 0 24 24"
                            fill="none"
                        >
                            <rect
                                x="3"
                                y="5"
                                width="18"
                                height="14"
                                rx="2"
                                stroke="#464995"
                                stroke-width="1.7"
                            />
                            <path
                                d="M4 7L12 13L20 7"
                                stroke="#464995"
                                stroke-width="1.7"
                            />
                        </svg>

                        <!-- Courier -->
                        <svg
                            v-if="stat.type === 'courier'"
                            width="22"
                            height="21"
                            viewBox="0 0 24 24"
                            fill="none"
                        >
                            <path
                                d="M3 7H15V17H3V7Z"
                                stroke="#464995"
                                stroke-width="1.7"
                            />
                            <path
                                d="M15 10H19L21 13V17H15V10Z"
                                stroke="#464995"
                                stroke-width="1.7"
                                stroke-linejoin="round"
                            />
                            <circle
                                cx="7"
                                cy="18"
                                r="2"
                                stroke="#464995"
                                stroke-width="1.7"
                            />
                            <circle
                                cx="18"
                                cy="18"
                                r="2"
                                stroke="#464995"
                                stroke-width="1.7"
                            />
                        </svg>

                        <!-- Direct -->
                        <svg
                            v-if="stat.type === 'direct'"
                            width="21"
                            height="21"
                            viewBox="0 0 24 24"
                            fill="none"
                        >
                            <path
                                d="M5 5H19V19H5V5Z"
                                stroke="#464995"
                                stroke-width="1.7"
                                stroke-linejoin="round"
                            />
                            <path
                                d="M8 12H16M12 8L16 12L12 16"
                                stroke="#464995"
                                stroke-width="1.7"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            />
                        </svg>

                    </div>

                    <div class="ml-[14px]">
                        <p class="text-[16px] font-bold leading-[20px] text-[#464995]">
                            {{ stat.value }}
                        </p>

                        <p class="text-[12px] font-normal leading-[17px] text-[#4F525A] max-w-[105px]">
                            {{ stat.label }}
                        </p>
                    </div>

                </div>

            </div>

        </section>

    </MainLayout>
</template>