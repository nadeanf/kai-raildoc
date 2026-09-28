<script setup>
import { computed, ref } from 'vue'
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
    // Format sama seperti yang dikirim DokumenController (nomor, nama, tanggal, retensi, dst.)
    documents: { type: Array, default: () => [] },
    // Format sama seperti yang dikirim DistribusiController (tanggal, nama, kategori, jenis, dst.)
    distributions: { type: Array, default: () => [] },
})

// Card yang sedang dipilih (default: Total Dokumen). null = tabel disembunyikan
const selected = ref('document')

// CATATAN: nilai filter ('Internal', 'Email', dst.) harus sama persis dengan
// backing value di app/Enums/Lingkup.php dan app/Enums/SaranaDistribusi.php
const cards = computed(() => [
    {
        key: 'document',
        group: 'dokumen',
        value: props.stats.documents?.total ?? 0,
        label: 'Total Dokumen',
        tableTitle: 'Semua Dokumen',
        filter: () => true,
    },
    {
        key: 'internal',
        group: 'dokumen',
        value: props.stats.documents?.internal ?? 0,
        label: 'Dokumen Internal',
        tableTitle: 'Dokumen Internal',
        filter: (d) => d.lingkup === 'Internal',
    },
    {
        key: 'external',
        group: 'dokumen',
        value: props.stats.documents?.eksternal ?? 0,
        label: 'Dokumen Eksternal',
        tableTitle: 'Dokumen Eksternal',
        filter: (d) => d.lingkup === 'Eksternal',
    },
    {
        key: 'distribution',
        group: 'distribusi',
        value: props.stats.distributions?.total ?? 0,
        label: 'Total Distribusi',
        tableTitle: 'Semua Distribusi',
        filter: () => true,
    },
    {
        key: 'email',
        group: 'distribusi',
        value: props.stats.distributions?.email ?? 0,
        label: 'Via Email',
        tableTitle: 'Distribusi Via Email',
        filter: (d) => d.sarana === 'Email',
    },
    {
        key: 'courier',
        group: 'distribusi',
        value: props.stats.distributions?.kurir ?? 0,
        label: 'Via Kurir',
        tableTitle: 'Distribusi Via Kurir',
        filter: (d) => d.sarana === 'Kurir',
    },
    {
        key: 'direct',
        group: 'distribusi',
        value: props.stats.distributions?.penyerahanLangsung ?? 0,
        label: 'Via Penyerahan Langsung',
        tableTitle: 'Distribusi Via Penyerahan Langsung',
        filter: (d) => d.sarana === 'Penyerahan Langsung',
    },
])

const activeCard = computed(() => cards.value.find((c) => c.key === selected.value) ?? null)

// Membaca field bersarang seperti 'document.nomor'
function cellValue(row, col) {
    const value = col.key.split('.').reduce((obj, k) => obj?.[k], row)
    if (col.format) return col.format(value)
    return value ?? '-'
}

// Kolom tabel: key = nama field dari model Laravel
const documentColumns = [
    { label: 'Nomor Dokumen', key: 'nomor' },
    { label: 'Nama Dokumen', key: 'nama' },
    { label: 'Kategori Dokumen', key: 'kategori' },
    { label: 'Jenis Dokumen', key: 'jenis' },
    { label: 'Klasifikasi', key: 'klasifikasi' },
    { label: 'Versi', key: 'versi' },
    { label: 'Tanggal Rilis', key: 'tanggal' },
    { label: 'Status', key: 'status' },
    { label: 'Masa Retensi', key: 'retensi' },
]

const distributionColumns = [
    { label: 'Tanggal Distribusi', key: 'tanggal' },
    { label: 'Nama Dokumen', key: 'nama' },
    { label: 'Kategori', key: 'kategori' },
    { label: 'Jenis Distribusi', key: 'jenis' },
    { label: 'Pelaksana', key: 'pelaksana' },
    { label: 'Pihak Penerima', key: 'penerima' },
    { label: 'Sarana Distribusi', key: 'sarana' },
    { label: 'Keterangan', key: 'keterangan' },
]

const columns = computed(() =>
    activeCard.value?.group === 'distribusi' ? distributionColumns : documentColumns,
)

const rows = computed(() => {
    if (!activeCard.value) return []
    const source = activeCard.value.group === 'distribusi' ? props.distributions : props.documents
    return source.filter(activeCard.value.filter)
})

function selectCard(key) {
    // Klik card yang sudah aktif = tutup tabel (sama seperti tombol X)
    selected.value = selected.value === key ? null : key
}

function closeTable() {
    selected.value = null
}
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

            <!-- Dokumen -->
            <p class="mb-[8px] text-[11px] font-normal uppercase tracking-wide text-[#9A9DA6]">
                Dokumen &bull; Klik untuk lihat detail
            </p>

            <div class="grid grid-cols-3 gap-[28px]">

                <button
                    v-for="stat in cards.filter((c) => c.group === 'dokumen')"
                    :key="stat.key"
                    type="button"
                    @click="selectCard(stat.key)"
                    :class="[
                        'h-[110px] rounded-[14px] border flex items-center px-[30px] text-left transition cursor-pointer',
                        selected === stat.key
                            ? 'border-transparent bg-[#DDE1F0] shadow-md'
                            : 'border-[#DEDEDE] bg-white hover:border-[#464995] hover:shadow-sm hover:-translate-y-0.5',
                    ]"
                >
                    <div
                        :class="[
                            'w-[46px] h-[46px] rounded-[9px] flex items-center justify-center shrink-0',
                            selected === stat.key ? 'bg-[#C5CCE8]' : 'bg-[#DCE2F4]',
                        ]"
                    >

                        <!-- Document -->
                        <svg v-if="stat.key === 'document'" width="24" height="25" viewBox="0 0 24 24" fill="none">
                            <path
                                d="M6 3H14L19 8V21H6C4.89543 21 4 20.1046 4 19V5C4 3.89543 4 3 6 3Z"
                                stroke="#464995"
                                stroke-width="1.7"
                                stroke-linejoin="round"
                            />
                            <path d="M14 3V8H19" stroke="#464995" stroke-width="1.7" />
                        </svg>

                        <!-- Internal -->
                        <svg v-if="stat.key === 'internal'" width="24" height="25" viewBox="0 0 24 24" fill="none">
                            <rect x="4" y="3" width="16" height="18" rx="2" stroke="#464995" stroke-width="1.7" />
                            <path
                                d="M8 8H16M8 12H16M8 16H13"
                                stroke="#464995"
                                stroke-width="1.7"
                                stroke-linecap="round"
                            />
                        </svg>

                        <!-- External -->
                        <svg v-if="stat.key === 'external'" width="24" height="24" viewBox="0 0 24 24" fill="none">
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

                    <!-- Chevron untuk card yang aktif -->
                    <svg
                        v-if="selected === stat.key"
                        class="ml-auto"
                        width="18"
                        height="18"
                        viewBox="0 0 24 24"
                        fill="none"
                    >
                        <path
                            d="M6 15L12 9L18 15"
                            stroke="#464995"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        />
                    </svg>
                </button>

            </div>


            <!-- Distribusi -->
            <p class="mb-[8px] mt-[16px] text-[11px] font-normal uppercase tracking-wide text-[#9A9DA6]">
                Distribusi &bull; Klik untuk lihat detail
            </p>

            <div class="grid grid-cols-4 gap-[19px]">

                <button
                    v-for="stat in cards.filter((c) => c.group === 'distribusi')"
                    :key="stat.key"
                    type="button"
                    @click="selectCard(stat.key)"
                    :class="[
                        'h-[112px] rounded-[14px] border flex items-center px-[30px] text-left transition cursor-pointer',
                        selected === stat.key
                            ? 'border-transparent bg-[#DDE1F0] shadow-md'
                            : 'border-[#DEDEDE] bg-white hover:border-[#464995] hover:shadow-sm hover:-translate-y-0.5',
                    ]"
                >

                    <div
                        :class="[
                            'w-[46px] h-[46px] rounded-[9px] flex items-center justify-center shrink-0',
                            selected === stat.key ? 'bg-[#C5CCE8]' : 'bg-[#DCE2F4]',
                        ]"
                    >

                        <!-- Distribution -->
                        <svg v-if="stat.key === 'distribution'" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path d="M4 8L12 4L20 8L12 12L4 8Z" stroke="#464995" stroke-width="1.7" stroke-linejoin="round" />
                            <path
                                d="M4 12L12 16L20 12M4 16L12 20L20 16"
                                stroke="#464995"
                                stroke-width="1.7"
                                stroke-linejoin="round"
                            />
                        </svg>

                        <!-- Email -->
                        <svg v-if="stat.key === 'email'" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <rect x="3" y="5" width="18" height="14" rx="2" stroke="#464995" stroke-width="1.7" />
                            <path d="M4 7L12 13L20 7" stroke="#464995" stroke-width="1.7" />
                        </svg>

                        <!-- Courier -->
                        <svg v-if="stat.key === 'courier'" width="25" height="24" viewBox="0 0 24 24" fill="none">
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
                        <svg v-if="stat.key === 'direct'" width="24" height="24" viewBox="0 0 24 24" fill="none">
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

                    <svg
                        v-if="selected === stat.key"
                        class="ml-auto shrink-0"
                        width="18"
                        height="18"
                        viewBox="0 0 24 24"
                        fill="none"
                    >
                        <path
                            d="M6 15L12 9L18 15"
                            stroke="#464995"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        />
                    </svg>

                </button>

            </div>

        </section>


        <!-- Tabel Detail (mengikuti card yang dipilih) -->
        <section
            v-if="activeCard"
            class="mt-[18px] mb-[40px] overflow-hidden rounded-[14px] border border-[#DEDEDE] bg-white"
        >

            <!-- Header tabel -->
            <div class="flex items-center justify-between px-[12px] py-[10px]">
                <div class="flex items-center gap-[8px]">
                    <span class="h-[14px] w-[3px] rounded bg-[#8FA2E6]"></span>
                    <h3 class="text-[11px] font-semibold text-[#2F3140]">
                        {{ activeCard.tableTitle }}
                    </h3>
                </div>

                <button
                    type="button"
                    class="text-[#A0A3AB] hover:text-[#464995] transition"
                    aria-label="Tutup tabel"
                    @click="closeTable"
                >
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none">
                        <path d="M6 6L18 18M18 6L6 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                    </svg>
                </button>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-[11px] text-[#4F525A]">
                    <thead>
                        <tr class="border-y border-[#DEDEDE]">
                            <th class="w-[40px] border-r border-[#DEDEDE] px-[8px] py-[8px] text-left font-semibold text-[#2F3140]">
                                No.
                            </th>
                            <th
                                v-for="col in columns"
                                :key="col.key"
                                class="border-r border-[#DEDEDE] px-[8px] py-[8px] text-left font-semibold text-[#2F3140] last:border-r-0"
                            >
                                {{ col.label }}
                            </th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr
                            v-for="(row, index) in rows"
                            :key="row.id ?? index"
                            class="h-[21px] border-b border-[#DEDEDE] hover:bg-[#F7F8FD]"
                        >
                            <td class="border-r border-[#DEDEDE] px-[8px] py-[4px]">{{ index + 1 }}</td>
                            <td
                                v-for="col in columns"
                                :key="col.key"
                                class="border-r border-[#DEDEDE] px-[8px] py-[4px] last:border-r-0"
                            >
                                {{ cellValue(row, col) }}
                            </td>
                        </tr>
                        <!-- Kosong -->
                        <tr v-if="rows.length === 0">
                            <td
                                :colspan="columns.length + 1"
                                class="px-[8px] py-[16px] text-center text-[#9A9DA6]"
                            >
                                Belum ada data
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </section>

    </MainLayout>
</template>