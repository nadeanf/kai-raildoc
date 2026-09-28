<script setup>
import { computed } from 'vue'
import { Link } from '@inertiajs/vue3'
import MainLayout from '../Layouts/MainLayout.vue'

const props = defineProps({
    stats: {
        type: Object,
        default: () => ({
            documents: { total: 0, internal: 0, eksternal: 0 },
            distributions: { total: 0, email: 0, kurir: 0, penyerahanLangsung: 0 },
        }),
    },
})

const stats = computed(() => [
    { value: props.stats.documents?.total ?? 0, label: 'Total Dokumen', type: 'document', href: '/dokumen' },
    { value: props.stats.documents?.internal ?? 0, label: 'Dokumen Internal', type: 'internal', href: '/dokumen?lingkup=Internal' },
    { value: props.stats.documents?.eksternal ?? 0, label: 'Dokumen Eksternal', type: 'external', href: '/dokumen?lingkup=Eksternal' },
    { value: props.stats.distributions?.total ?? 0, label: 'Total Distribusi', type: 'distribution', href: '/distribusi' },
    { value: props.stats.distributions?.email ?? 0, label: 'Via Email', type: 'email', href: '/distribusi?sarana=Email' },
    { value: props.stats.distributions?.kurir ?? 0, label: 'Via Kurir', type: 'courier', href: '/distribusi?sarana=Kurir' },
    { value: props.stats.distributions?.penyerahanLangsung ?? 0, label: 'Via Penyerahan Langsung', type: 'direct', href: '/distribusi?sarana=Penyerahan+Langsung' },
])
</script>

<template>
    <MainLayout>

        <!-- Welcome Card -->
        <section class="h-[240px] rounded-[15px] bg-[#464995] px-[28px] pt-[24px] text-white">

            <h2 class="text-[30px] font-bold leading-[34px]">
                Selamat Datang!
            </h2>

            <p class="mt-[16px] max-w-[760px] text-[16px] font-normal leading-[22px] text-[#F5F5FF]">
                Sistem Manajemen Dokumen (SMD) digunakan untuk membantu pengelolaan dokumen secara terstruktur, mulai dari pencatatan hingga pemantauan dokumen.
            </p>

            <!-- Action Buttons -->
            <div class="mt-[30px] flex gap-[18px]">

                <Link
                    href="/dokumen"
                    class="h-[54px] w-[185px] rounded-[8px] bg-[#5871C8] flex items-center gap-[13px] px-[16px] hover:bg-[#657bd0] transition"
                >
                    <span class="w-[34px] h-[34px] rounded-[7px] bg-[#6D82D3] flex items-center justify-center">
                        <svg width="20" height="22" viewBox="0 0 24 24" fill="none">
                            <path
                                d="M6 3H14L19 8V21H6C4.89543 21 4 20.1046 4 19V5C4 3.89543 4 3 6 3Z"
                                stroke="white"
                                stroke-width="1.7"
                                stroke-linejoin="round"
                            />
                            <path d="M14 3V8H19" stroke="white" stroke-width="1.7" stroke-linejoin="round" />
                        </svg>
                    </span>

                    <span class="text-[13px] font-bold">
                        Daftar Dokumen
                    </span>
                </Link>

                <Link
                    href="/distribusi"
                    class="h-[54px] w-[208px] rounded-[8px] bg-[#FF9A68] flex items-center gap-[13px] px-[16px] hover:bg-[#ffa97e] transition"
                >
                    <span class="w-[34px] h-[34px] rounded-[7px] bg-[#FFA97C] flex items-center justify-center">
                        <svg width="21" height="21" viewBox="0 0 24 24" fill="none">
                            <path d="M4 7L12 13L20 7" stroke="white" stroke-width="1.7" stroke-linejoin="round" />
                            <rect x="4" y="5" width="16" height="14" rx="2" stroke="white" stroke-width="1.7" />
                        </svg>
                    </span>

                    <span class="text-[13px] font-bold">
                        Distribusi Dokumen
                    </span>
                </Link>

            </div>
        </section>


        <!-- Statistics -->
        <section class="mt-[18px]">

            <!-- Baris 1 -->
            <div class="grid grid-cols-3 gap-[28px]">

                <Link
                    v-for="stat in stats.slice(0, 3)"
                    :key="stat.label"
                    :href="stat.href"
                    class="h-[110px] rounded-[14px] border border-[#DEDEDE] bg-white flex items-center px-[30px] hover:border-[#464995] hover:shadow-sm hover:-translate-y-0.5 transition cursor-pointer"
                >
                    <div class="w-[46px] h-[46px] rounded-[9px] bg-[#DCE2F4] flex items-center justify-center shrink-0">

                        <!-- Document -->
                        <svg v-if="stat.type === 'document'" width="24" height="25" viewBox="0 0 24 24" fill="none">
                            <path
                                d="M6 3H14L19 8V21H6C4.89543 21 4 20.1046 4 19V5C4 3.89543 4 3 6 3Z"
                                stroke="#464995"
                                stroke-width="1.7"
                                stroke-linejoin="round"
                            />
                            <path d="M14 3V8H19" stroke="#464995" stroke-width="1.7" />
                        </svg>

                        <!-- Internal -->
                        <svg v-if="stat.type === 'internal'" width="24" height="25" viewBox="0 0 24 24" fill="none">
                            <rect x="4" y="3" width="16" height="18" rx="2" stroke="#464995" stroke-width="1.7" />
                            <path
                                d="M8 8H16M8 12H16M8 16H13"
                                stroke="#464995"
                                stroke-width="1.7"
                                stroke-linecap="round"
                            />
                        </svg>

                        <!-- External -->
                        <svg v-if="stat.type === 'external'" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <circle cx="12" cy="12" r="9" stroke="#464995" stroke-width="1.7" />
                            <path
                                d="M3 12H21M12 3C14.2 5.4 15.3 8.4 15.3 12C15.3 15.6 14.2 18.6 12 21C9.8 18.6 8.7 15.6 8.7 12C8.7 8.4 9.8 5.4 12 3Z"
                                stroke="#464995"
                                stroke-width="1.7"
                            />
                        </svg>

                    </div>

                    <div class="ml-[20px]">
                        <p class="text-[19px] font-bold leading-[23px] text-[#464995]">
                            {{ stat.value }}
                        </p>

                        <p class="text-[14px] font-normal leading-[20px] text-[#4F525A]">
                            {{ stat.label }}
                        </p>
                    </div>
                </Link>

            </div>


            <!-- Baris 2 -->
            <div class="grid grid-cols-4 gap-[19px] mt-[16px]">

                <Link
                    v-for="stat in stats.slice(3)"
                    :key="stat.label"
                    :href="stat.href"
                    class="h-[112px] rounded-[14px] border border-[#DEDEDE] bg-white flex items-center px-[30px] hover:border-[#464995] hover:shadow-sm hover:-translate-y-0.5 transition cursor-pointer"
                >

                    <div class="w-[46px] h-[46px] rounded-[9px] bg-[#DCE2F4] flex items-center justify-center shrink-0">

                        <!-- Distribution -->
                        <svg v-if="stat.type === 'distribution'" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path d="M4 8L12 4L20 8L12 12L4 8Z" stroke="#464995" stroke-width="1.7" stroke-linejoin="round" />
                            <path
                                d="M4 12L12 16L20 12M4 16L12 20L20 16"
                                stroke="#464995"
                                stroke-width="1.7"
                                stroke-linejoin="round"
                            />
                        </svg>

                        <!-- Email -->
                        <svg v-if="stat.type === 'email'" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <rect x="3" y="5" width="18" height="14" rx="2" stroke="#464995" stroke-width="1.7" />
                            <path d="M4 7L12 13L20 7" stroke="#464995" stroke-width="1.7" />
                        </svg>

                        <!-- Courier -->
                        <svg v-if="stat.type === 'courier'" width="25" height="24" viewBox="0 0 24 24" fill="none">
                            <path d="M3 7H15V17H3V7Z" stroke="#464995" stroke-width="1.7" />
                            <path
                                d="M15 10H19L21 13V17H15V10Z"
                                stroke="#464995"
                                stroke-width="1.7"
                                stroke-linejoin="round"
                            />
                            <circle cx="7" cy="18" r="2" stroke="#464995" stroke-width="1.7" />
                            <circle cx="18" cy="18" r="2" stroke="#464995" stroke-width="1.7" />
                        </svg>

                        <!-- Direct -->
                        <svg v-if="stat.type === 'direct'" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path d="M5 5H19V19H5V5Z" stroke="#464995" stroke-width="1.7" stroke-linejoin="round" />
                            <path
                                d="M8 12H16M12 8L16 12L12 16"
                                stroke="#464995"
                                stroke-width="1.7"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            />
                        </svg>

                    </div>

                    <div class="ml-[16px]">
                        <p class="text-[19px] font-bold leading-[23px] text-[#464995]">
                            {{ stat.value }}
                        </p>

                        <p class="text-[14px] font-normal leading-[19px] text-[#4F525A] max-w-[120px]">
                            {{ stat.label }}
                        </p>
                    </div>

                </Link>

            </div>

        </section>

    </MainLayout>
</template>