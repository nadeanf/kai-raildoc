<script setup>
import { ref, watch } from 'vue'
import { router, usePage } from '@inertiajs/vue3'
import MainLayout from '../Layouts/MainLayout.vue'
import FormTambahDaftarDokumen from './FormTambahDaftarDokumen.vue'
import KonfirmasiHapus from './KonfirmasiHapus.vue'
import PreviewExportDafDoc from './PreviewExportDafDoc.vue'
import DetailDaftarDokumen from './DetailDaftarDokumen.vue'
import ImportExcelDaftarDokumen from './ImportExcelDaftarDokumen.vue'

const props = defineProps({
    documents: { type: Array, default: () => [] },
    stats: { type: Object, default: () => ({ total: 0, internal: 0, eksternal: 0 }) },
    filters: { type: Object, default: () => ({}) },
    retention_defaults: { type: Object, default: () => ({}) },
    retention_inactive_defaults: { type: Object, default: () => ({}) },
    retention_rules: { type: Array, default: () => [] },
})

const page = usePage()

const showLingkup = ref(false)
const showKategori = ref(false)
const query = ref(props.filters.q || '')
const selectedLingkup = ref(props.filters.lingkup || 'Semua')
const selectedKategori = ref(props.filters.kategori || 'Kategori')
const restoreMode = ref(Boolean(props.filters.trashed))

const documents = ref(props.documents)
watch(() => props.documents, (value) => { documents.value = value })
watch(() => props.filters, (newFilters) => {
    query.value = newFilters?.q || ''
    selectedLingkup.value = newFilters?.lingkup || 'Semua'
    selectedKategori.value = newFilters?.kategori || 'Kategori'
    restoreMode.value = Boolean(newFilters?.trashed)
}, { deep: true })

const goToDistribusi = (document) => {
    router.visit(`/distribusi?document_id=${document.id}`)
}

const lingkupOptions = ['Internal', 'Eksternal']
const kategoriOptions = ['Umum', 'Terbatas', 'Rahasia']

const applyFilters = (overrides = {}) => {
    router.get('/dokumen', {
        q: query.value || undefined,
        lingkup: selectedLingkup.value !== 'Semua' ? selectedLingkup.value : undefined,
        kategori: !['Kategori', 'Semua'].includes(selectedKategori.value) ? selectedKategori.value : undefined,
        trashed: restoreMode.value ? 1 : undefined,
        ...overrides,
    }, { preserveState: true, replace: true })
}

let searchTimer
watch(query, () => {
    clearTimeout(searchTimer)
    searchTimer = setTimeout(() => applyFilters(), 350)
})

const selectLingkup = (value) => {
    selectedLingkup.value = value
    showLingkup.value = false
    applyFilters()
}

const selectKategori = (value) => {
    selectedKategori.value = value
    showKategori.value = false
    applyFilters()
}

const resetFilters = () => {
    selectedLingkup.value = 'Semua'
    selectedKategori.value = 'Kategori'
    query.value = ''
    applyFilters({ q: undefined, lingkup: undefined, kategori: undefined })
}

const showModal = ref(false)
const editingDocument = ref(null)

const openTambah = () => {
    editingDocument.value = null
    showModal.value = true
}

const openEdit = (document) => {
    editingDocument.value = document
    showModal.value = true
}

const closeModal = () => {
    showModal.value = false
}

const showConfirmDelete = ref(false)
const documentToDelete = ref(null)

const destroyDocument = (document) => {
    documentToDelete.value = document
    showConfirmDelete.value = true
}

const confirmDelete = () => {
    router.delete(`/dokumen/${documentToDelete.value.id}`, {
        preserveScroll: true,
        onFinish: () => { showConfirmDelete.value = false },
    })
}

const cancelDelete = () => {
    showConfirmDelete.value = false
    documentToDelete.value = null
}

const restoreDocument = (document) => {
    router.post(`/dokumen/${document.id}/restore`, {}, { preserveScroll: true })
}

const toggleRestore = () => {
    restoreMode.value = !restoreMode.value
    applyFilters({ trashed: restoreMode.value ? 1 : undefined })
}

const backToDaftarAktif = () => {
    restoreMode.value = false
    applyFilters({ trashed: undefined })
}

const showExportModal = ref(false)

const openExportModal = () => {
    showExportModal.value = true
}

const closeExportModal = () => {
    showExportModal.value = false
}

const showImportModal = ref(false)

const openImportModal = () => {
    showImportModal.value = true
}

const closeImportModal = () => {
    showImportModal.value = false
}

const showDetailModal = ref(false)
const viewingDocument = ref(null)

const openDetail = (document) => {
    viewingDocument.value = document
    showDetailModal.value = true
}

const closeDetailModal = () => {
    showDetailModal.value = false
}

// ===== Edit Retensi Inaktif (mode Tidak Aktif) =====
const showEditInaktifModal = ref(false)
const editingInaktifDoc = ref(null)
const editInaktifValue = ref('')
const editInaktifProcessing = ref(false)

const openEditInaktif = (document) => {
    editingInaktifDoc.value = document
    editInaktifValue.value = document.masa_retensi_inaktif?.replace(' Tahun', '') || '2'
    showEditInaktifModal.value = true
}

const closeEditInaktifModal = () => {
    showEditInaktifModal.value = false
    editingInaktifDoc.value = null
    editInaktifValue.value = ''
}

const submitEditInaktif = () => {
    if (!editingInaktifDoc.value || !editInaktifValue.value) return
    editInaktifProcessing.value = true
    router.patch(`/dokumen/${editingInaktifDoc.value.id}/retensi-inaktif`, {
        masa_retensi_inaktif: editInaktifValue.value,
    }, {
        preserveScroll: true,
        onFinish: () => {
            editInaktifProcessing.value = false
            closeEditInaktifModal()
        },
    })
}

</script>

<template>
    <MainLayout>

        <!-- Statistik Dokumen -->
        <section v-if="!restoreMode" class="grid grid-cols-3 gap-[32px]">

            <!-- Total Dokumen -->
            <div class="h-[108px] rounded-[14px] border border-[#DEDEDE] bg-white flex items-center px-[34px]">
                <div class="w-[52px] h-[52px] rounded-[10px] bg-[#DCE2F4] flex items-center justify-center shrink-0">
                    <svg width="28" height="29" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M6 3H14L19 8V21H6C4.89543 21 4 20.1046 4 19V5C4 3.89543 4.89543 3 6 3Z"
                            stroke="#464995"
                            stroke-width="1.7"
                            stroke-linejoin="round"
                        />
                        <path d="M14 3V8H19" stroke="#464995" stroke-width="1.7" stroke-linejoin="round" />
                    </svg>
                </div>

                <div class="ml-[22px]">
                    <p class="text-[23px] font-bold leading-[27px] text-[#464995]">{{ stats.total }}</p>
                    <p class="text-[16px] leading-[22px] text-[#4F525A]">Total Dokumen</p>
                </div>
            </div>

            <!-- Dokumen Internal -->
            <div class="h-[108px] rounded-[14px] border border-[#DEDEDE] bg-white flex items-center px-[34px]">
                <div class="w-[52px] h-[52px] rounded-[10px] bg-[#DCE2F4] flex items-center justify-center shrink-0">
                    <svg width="28" height="29" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect x="4" y="3" width="16" height="18" rx="2" stroke="#464995" stroke-width="1.7" />
                        <path
                            d="M8 8H16M8 12H16M8 16H13"
                            stroke="#464995"
                            stroke-width="1.7"
                            stroke-linecap="round"
                        />
                    </svg>
                </div>

                <div class="ml-[22px]">
                    <p class="text-[23px] font-bold leading-[27px] text-[#464995]">{{ stats.internal }}</p>
                    <p class="text-[16px] leading-[22px] text-[#4F525A]">Dokumen Internal</p>
                </div>
            </div>

            <!-- Dokumen Eksternal -->
            <div class="h-[108px] rounded-[14px] border border-[#DEDEDE] bg-white flex items-center px-[34px]">
                <div class="w-[52px] h-[52px] rounded-[10px] bg-[#DCE2F4] flex items-center justify-center shrink-0">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="12" cy="12" r="9" stroke="#464995" stroke-width="1.7" />
                        <path d="M3 12H21" stroke="#464995" stroke-width="1.7" />
                        <path
                            d="M12 3C14.2 5.4 15.3 8.4 15.3 12C15.3 15.6 14.2 18.6 12 21C9.8 18.6 8.7 15.6 8.7 12C8.7 8.4 9.8 5.4 12 3Z"
                            stroke="#464995"
                            stroke-width="1.7"
                        />
                    </svg>
                </div>

                <div class="ml-[22px]">
                    <p class="text-[23px] font-bold leading-[27px] text-[#464995]">{{ stats.eksternal }}</p>
                    <p class="text-[16px] leading-[22px] text-[#4F525A]">Dokumen Eksternal</p>
                </div>
            </div>

        </section>

        <!-- Kembali ke Daftar Dokumen (tampilan tidak aktif) -->
        <button
            v-else
            type="button"
            @click="backToDaftarAktif"
            class="flex items-center gap-[8px] text-[14px] text-[#8A8D97] hover:text-[#555]"
        >
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
                <path d="M15 6L9 12L15 18" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
            Kembali ke Daftar Dokumen
        </button>

        <!-- Flash Message -->
        <div
            v-if="page.props.flash?.success"
            class="mt-[16px] rounded-[10px] bg-green-50 border border-green-200 px-[16px] py-[12px] text-[13px] font-medium text-green-700 flex items-center justify-between"
        >
            <span>{{ page.props.flash.success }}</span>
        </div>

        <!-- Error Message -->
        <div
            v-if="page.props.errors?.file || page.props.errors?.error"
            class="mt-[16px] rounded-[10px] bg-red-50 border border-red-200 px-[16px] py-[12px] text-[13px] font-medium text-red-700 flex items-center justify-between"
        >
            <span>{{ Array.isArray(page.props.errors?.file) ? page.props.errors.file.join(' | ') : (page.props.errors?.file || page.props.errors?.error) }}</span>
        </div>

        <!-- Tabel Dokumen -->
        <section class="mt-[18px] rounded-[14px] border border-[#DEDEDE] bg-white overflow-visible">

            <!-- Toolbar -->
            <div class="h-[76px] px-[20px] flex items-center justify-between flex-wrap gap-[12px]">

                <!-- Filter kiri -->
                <div class="flex items-center gap-[10px] flex-wrap">

                    <!-- Search -->
                    <div class="w-[230px] h-[40px] rounded-[9px] border border-[#DCDCDC] bg-[#F8F8F8] flex items-center px-[14px]">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="11" cy="11" r="7" stroke="#B9BDC7" stroke-width="1.7" />
                            <path d="M16 16L21 21" stroke="#B9BDC7" stroke-width="1.7" stroke-linecap="round" />
                        </svg>

                        <input
                            v-model="query"
                            type="text"
                            placeholder="Cari dokumen..."
                            class="ml-[10px] w-full bg-transparent outline-none border-none text-[13px] text-[#555] placeholder-[#B9BDC7]"
                        />
                    </div>


                    <!-- Semua -->
                    <button
                        type="button"
                        @click="resetFilters"
                        :class="[
                            'h-[40px] px-[22px] rounded-[9px] text-[13px] font-semibold',
                            selectedLingkup === 'Semua' && selectedKategori === 'Kategori'
                                ? 'bg-[#464995] text-white'
                                : 'border border-[#DCDCDC] bg-[#F8F8F8] text-[#555A63]'
                        ]"
                    >
                        Semua
                    </button>


                    <!-- Lingkup -->
                    <div class="relative">
                        <button
                            type="button"
                            @click="showLingkup = !showLingkup"
                            :class="[
                                'h-[40px] min-w-[92px] px-[14px] rounded-[9px] text-[13px] flex items-center justify-between gap-[8px]',
                                selectedLingkup !== 'Semua'
                                    ? 'bg-[#464995] text-white'
                                    : 'border border-[#DCDCDC] bg-[#F8F8F8] text-[#555A63]'
                            ]"
                        >
                            <span>{{ selectedLingkup === 'Semua' ? 'Lingkup' : selectedLingkup }}</span>

                            <svg width="11" height="7" viewBox="0 0 8 5" fill="none">
                                <path
                                    d="M1 1L4 4L7 1"
                                    :stroke="selectedLingkup !== 'Semua' ? '#FFFFFF' : '#777777'"
                                    stroke-width="1"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                />
                            </svg>
                        </button>

                        <div
                            v-if="showLingkup"
                            class="absolute top-[44px] left-0 z-20 w-[92px] rounded-[7px] border border-[#DCDCDC] bg-white shadow-sm overflow-hidden"
                        >
                            <button
                                v-for="option in lingkupOptions"
                                :key="option"
                                type="button"
                                @click="selectLingkup(option)"
                                class="w-full h-[36px] px-[12px] text-left text-[12px] text-[#555A63] hover:bg-[#F5F5FA]"
                            >
                                {{ option }}
                            </button>
                        </div>
                    </div>


                    <!-- Kategori -->
                    <div class="relative">
                        <button
                            type="button"
                            @click="showKategori = !showKategori"
                            :class="[
                                'h-[40px] min-w-[98px] px-[14px] rounded-[9px] text-[13px] flex items-center justify-between gap-[8px]',
                                selectedKategori !== 'Kategori'
                                    ? 'bg-[#464995] text-white'
                                    : 'border border-[#DCDCDC] bg-[#F8F8F8] text-[#555A63]'
                            ]"
                        >
                            <span>{{ selectedKategori }}</span>

                            <svg width="11" height="7" viewBox="0 0 8 5" fill="none">
                                <path
                                    d="M1 1L4 4L7 1"
                                    :stroke="selectedKategori !== 'Kategori' ? '#FFFFFF' : '#777777'"
                                    stroke-width="1"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                />
                            </svg>
                        </button>

                        <div
                            v-if="showKategori"
                            class="absolute top-[44px] left-0 z-20 w-[98px] rounded-[7px] border border-[#DCDCDC] bg-white shadow-sm overflow-hidden"
                        >
                            <button
                                v-for="option in kategoriOptions"
                                :key="option"
                                type="button"
                                @click="selectKategori(option)"
                                class="w-full h-[36px] px-[12px] text-left text-[12px] text-[#555A63] hover:bg-[#F5F5FA]"
                            >
                                {{ option }}
                            </button>
                        </div>
                    </div>

                </div>


                <!-- Tombol kanan -->
                <div v-if="!restoreMode" class="flex items-center gap-[11px]">

                    <!-- Tambah -->
                    <button
                        type="button"
                        @click="openTambah"
                        class="h-[40px] w-[122px] rounded-[9px] bg-[#8094D2] text-white text-[13px] font-semibold flex items-center justify-center gap-[8px]"
                    >
                        <span class="text-[19px] font-normal leading-none">+</span>
                        Tambah
                    </button>


                    <!-- Import Excel -->
                    <button
                        type="button"
                        @click="openImportModal"
                        class="h-[40px] w-[130px] rounded-[9px] bg-[#22C55E] text-white text-[13px] font-semibold flex items-center justify-center gap-[7px]"
                    >
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none">
                            <path
                                d="M6 3H14L19 8V21H6C4.89543 21 4 20.1046 4 19V5C4 3.89543 4.89543 3 6 3Z"
                                stroke="white"
                                stroke-width="1.7"
                                stroke-linejoin="round"
                            />
                            <path d="M14 3V8H19" stroke="white" stroke-width="1.7" stroke-linejoin="round" />
                            <path
                                d="M9 14L11 16L15 12"
                                stroke="white"
                                stroke-width="1.7"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            />
                        </svg>
                        Import Excel
                    </button>


                    <!-- Ekspor PDF -->
                    <button
                        type="button"
                        @click="openExportModal"
                        class="h-[40px] w-[122px] rounded-[9px] bg-[#FF9A68] text-white text-[13px] font-semibold flex items-center justify-center gap-[7px]"
                    >
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none">
                            <path d="M12 4V15" stroke="white" stroke-width="1.8" stroke-linecap="round" />
                            <path
                                d="M8 11L12 15L16 11"
                                stroke="white"
                                stroke-width="1.8"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            />
                            <path d="M5 19H19" stroke="white" stroke-width="1.8" stroke-linecap="round" />
                        </svg>
                        Ekspor PDF
                    </button>


                    <!-- Tidak Aktif -->
                    <button
                        type="button"
                        @click="toggleRestore"
                        class="h-[40px] w-[122px] rounded-[9px] bg-[#8A8D97] text-white text-[13px] font-semibold flex items-center justify-center gap-[7px]"
                    >
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none">
                            <path d="M12 3V11" stroke="white" stroke-width="1.8" stroke-linecap="round" />
                            <path
                                d="M7 5.5C5.15 6.9 4 9.1 4 11.5C4 15.6 7.35 19 11.5 19C15.65 19 19 15.6 19 11.5C19 9.1 17.85 6.9 16 5.5"
                                stroke="white"
                                stroke-width="1.8"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            />
                        </svg>
                        Tidak Aktif
                    </button>

                </div>

            </div>


            <!-- Table scroll menyamping -->
            <div class="table-scroll px-[8px] pb-[20px] overflow-x-scroll">

                <table class="min-w-[1450px] w-full border-collapse table-fixed">
                    <thead>
                        <tr class="h-[58px]">
                            <th class="w-[42px] border border-[#E0E0E0] text-[13px] font-normal text-[#4F525A]">
                                No.
                            </th>

                            <th class="w-[110px] border border-[#E0E0E0] text-[13px] font-normal text-[#4F525A] px-[8px]">
                                Nomor<br>Dokumen
                            </th>

                            <th class="w-[118px] border border-[#E0E0E0] text-[13px] font-normal text-[#4F525A] px-[8px]">
                                Nama<br>Dokumen
                            </th>

                            <th class="w-[118px] border border-[#E0E0E0] text-[13px] font-normal text-[#4F525A] px-[8px]">
                                Kategori<br>Dokumen
                            </th>

                            <th class="w-[90px] border border-[#E0E0E0] text-[13px] font-normal text-[#4F525A] px-[8px]">
                                Jenis<br>Dokumen
                            </th>

                            <th class="w-[112px] border border-[#E0E0E0] text-[13px] font-normal text-[#4F525A] px-[8px]">
                                Lingkup
                            </th>

                            <th class="w-[120px] border border-[#E0E0E0] text-[13px] font-normal text-[#4F525A] px-[8px]">
                                <template v-if="restoreMode">Klasifikasi</template>
                                <template v-else>Klasifikasi<br>Akses</template>
                            </th>

                            <th class="w-[80px] border border-[#E0E0E0] text-[13px] font-normal text-[#4F525A]">
                                Versi
                            </th>

                            <th class="w-[100px] border border-[#E0E0E0] text-[13px] font-normal text-[#4F525A] px-[8px]">
                                Tanggal<br>Rilis
                            </th>

                            <th class="w-[130px] border border-[#E0E0E0] text-[13px] font-normal text-[#4F525A] px-[8px]">
                                Status
                            </th>

                            <th class="w-[110px] border border-[#E0E0E0] text-[13px] font-normal text-[#4F525A] px-[8px]">
                                <template v-if="restoreMode">Masa Retensi<br>Inaktif</template>
                                <template v-else>Masa<br>Retensi</template>
                            </th>

                            <th class="w-[136px] border border-[#E0E0E0] text-[13px] font-normal text-[#4F525A]">
                                Aksi
                            </th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr v-for="(document, index) in documents" :key="document.id" class="h-[54px]">
                            <td class="border border-[#E0E0E0] text-center text-[13px]">
                                {{ index + 1 }}
                            </td>

                            <td class="border border-[#E0E0E0] text-[13px] px-[8px]">
                                {{ document.nomor }}
                            </td>

                            <td class="border border-[#E0E0E0] text-[13px] px-[8px]">
                                {{ document.nama }}
                            </td>

                            <td class="border border-[#E0E0E0] text-[13px] px-[8px]">
                                {{ document.kategori }}
                            </td>

                            <td class="border border-[#E0E0E0] text-[13px] px-[8px]">
                                {{ document.jenis }}
                            </td>

                            <td class="border border-[#E0E0E0] text-[13px] px-[8px]">
                                {{ document.lingkup }}
                            </td>

                            <td class="border border-[#E0E0E0] text-[13px] px-[8px]">
                                {{ document.klasifikasi }}
                            </td>

                            <td class="border border-[#E0E0E0] text-center text-[13px]">
                                {{ document.versi }}
                            </td>

                            <td class="border border-[#E0E0E0] text-center text-[13px]">
                                {{ document.tanggal }}
                            </td>

                            <td class="border border-[#E0E0E0] text-center text-[13px] px-[6px]">
                                <template v-if="restoreMode">
                                    <span
                                        v-if="document.is_inaktif_expired"
                                        class="inline-block px-[8px] py-[3px] rounded-full text-[11px] font-bold bg-[#FEECEC] text-[#C53030] whitespace-nowrap"
                                        title="Masa retensi inaktif telah berakhir. Dokumen siap dimusnahkan secara permanen."
                                    >
                                        Siap Dimusnahkan
                                    </span>
                                    <span
                                        v-else
                                        class="inline-block px-[8px] py-[3px] rounded-full text-[11px] font-bold bg-[#FFF8E6] text-[#B7791F] whitespace-nowrap"
                                        title="Dokumen sedang dalam masa simpan inaktif"
                                    >
                                        Masa Inaktif
                                    </span>
                                </template>
                                <template v-else>
                                    {{ document.status }}
                                </template>
                            </td>

                            <td class="border border-[#E0E0E0] text-center text-[13px] px-[6px]">
                                <template v-if="restoreMode">
                                    <span :title="document.tanggal_akhir_inaktif_formatted ? `Batas inaktif: ${document.tanggal_akhir_inaktif_formatted}` : ''">
                                        {{ document.masa_retensi_inaktif || document.retensi_inaktif || '2 Tahun' }}
                                    </span>
                                </template>
                                <template v-else>
                                    {{ document.retensi }}
                                </template>
                            </td>

                            <td class="border border-[#E0E0E0] text-center text-[13px]">
                                <div class="flex items-center justify-center gap-[12px]">
                                    <template v-if="!restoreMode">
                                        <!-- Lihat -->
                                        <button type="button" title="Lihat" @click="openDetail(document)">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                                                <path
                                                    d="M2.5 12C4.5 8.5 7.8 6.5 12 6.5C16.2 6.5 19.5 8.5 21.5 12C19.5 15.5 16.2 17.5 12 17.5C7.8 17.5 4.5 15.5 2.5 12Z"
                                                    stroke="#3D78E8"
                                                    stroke-width="1.8"
                                                />
                                                <circle cx="12" cy="12" r="2.5" stroke="#3D78E8" stroke-width="1.8" />
                                            </svg>
                                        </button>

                                        <!-- Edit -->
                                        <button type="button" title="Edit" @click="openEdit(document)">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                                                <path
                                                    d="M4 20H8L19 9L15 5L4 16V20Z"
                                                    stroke="#F0B900"
                                                    stroke-width="1.7"
                                                    stroke-linejoin="round"
                                                />
                                                <path d="M13.5 6.5L17.5 10.5" stroke="#F0B900" stroke-width="1.7" />
                                            </svg>
                                        </button>

                                        <!-- Distribusi -->
                                        <button
                                            type="button"
                                            title="Distribusi Dokumen"
                                            @click="goToDistribusi(document)"
                                            class="text-[#FF9A68] hover:text-[#e8834f] transition"
                                        >
                                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none">
                                                <path d="M4 7L12 13L20 7" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" />
                                                <rect x="4" y="5" width="16" height="14" rx="2" stroke="currentColor" stroke-width="1.8" />
                                            </svg>
                                        </button>

                                        <!-- Hapus -->
                                        <button type="button" title="Hapus ke Tidak Aktif" @click="destroyDocument(document)">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                                                <path d="M5 7H19" stroke="#EF4444" stroke-width="1.7" stroke-linecap="round" />
                                                <path
                                                    d="M9 7V5H15V7"
                                                    stroke="#EF4444"
                                                    stroke-width="1.7"
                                                    stroke-linecap="round"
                                                />
                                                <path
                                                    d="M7 7L8 20H16L17 7"
                                                    stroke="#EF4444"
                                                    stroke-width="1.7"
                                                    stroke-linejoin="round"
                                                />
                                            </svg>
                                        </button>
                                    </template>

                                    <!-- Mode Tidak Aktif -->
                                    <template v-else>
                                        <!-- Lihat -->
                                        <button type="button" title="Lihat Detail" @click="openDetail(document)">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                                                <path
                                                    d="M2.5 12C4.5 8.5 7.8 6.5 12 6.5C16.2 6.5 19.5 8.5 21.5 12C19.5 15.5 16.2 17.5 12 17.5C7.8 17.5 4.5 15.5 2.5 12Z"
                                                    stroke="#3D78E8"
                                                    stroke-width="1.8"
                                                />
                                                <circle cx="12" cy="12" r="2.5" stroke="#3D78E8" stroke-width="1.8" />
                                            </svg>
                                        </button>

                                        <!-- Edit Retensi Inaktif -->
                                        <button
                                            type="button"
                                            title="Edit Retensi Inaktif"
                                            @click="openEditInaktif(document)"
                                            class="w-[28px] h-[28px] rounded-[7px] bg-[#FFF8E6] hover:bg-[#ffeec2] flex items-center justify-center transition"
                                        >
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none">
                                                <path d="M4 20H8L19 9L15 5L4 16V20Z" stroke="#B7791F" stroke-width="1.8" stroke-linejoin="round"/>
                                                <path d="M13.5 6.5L17.5 10.5" stroke="#B7791F" stroke-width="1.8"/>
                                            </svg>
                                        </button>

                                        <!-- Hapus Permanen -->
                                        <button
                                            type="button"
                                            title="Hapus Permanen"
                                            @click="destroyDocument(document)"
                                            class="w-[28px] h-[28px] rounded-[7px] bg-[#FDE2E2] hover:bg-[#fed1d1] flex items-center justify-center transition"
                                        >
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none">
                                                <path d="M5 7H19" stroke="#EF4444" stroke-width="1.7" stroke-linecap="round" />
                                                <path
                                                    d="M9 7V5H15V7"
                                                    stroke="#EF4444"
                                                    stroke-width="1.7"
                                                    stroke-linecap="round"
                                                />
                                                <path
                                                    d="M7 7L8 20H16L17 7"
                                                    stroke="#EF4444"
                                                    stroke-width="1.7"
                                                    stroke-linejoin="round"
                                                />
                                            </svg>
                                        </button>
                                    </template>
                                </div>
                            </td>
                        </tr>

                        <!-- Empty State -->
                        <tr v-if="documents.length === 0">
                            <td colspan="12" class="h-[320px] border border-[#E0E0E0]"></td>
                        </tr>
                    </tbody>

                </table>

            </div>

        </section>

        <FormTambahDaftarDokumen
            :show="showModal"
            :document="editingDocument"
            :retention-defaults="retention_defaults"
            :retention-inactive-defaults="retention_inactive_defaults"
            :retention-rules="retention_rules"
            @close="closeModal"
            @saved="closeModal"
        />

        <KonfirmasiHapus
            :show="showConfirmDelete"
            :title="restoreMode ? 'Konfirmasi Hapus Permanen' : 'Konfirmasi Hapus'"
            :message="restoreMode
                ? `Yakin mau menghapus permanen dokumen '${documentToDelete?.nama}'? Dokumen dan data distribusi terkait akan dihapus selamanya dari sistem dan tidak dapat dipulihkan.`
                : `Yakin mau memindahkan dokumen '${documentToDelete?.nama}' ke daftar tidak aktif?`"
            @cancel="cancelDelete"
            @confirm="confirmDelete"
        />

        <PreviewExportDafDoc
            :show="showExportModal"
            :documents="documents"
            @close="closeExportModal"
        />

        <DetailDaftarDokumen
            :show="showDetailModal"
            :document="viewingDocument"
            @close="closeDetailModal"
        />

        <ImportExcelDaftarDokumen
            :show="showImportModal"
            @close="closeImportModal"
            @imported="closeImportModal"
        />

        <!-- Modal Edit Retensi Inaktif -->
        <div
            v-if="showEditInaktifModal"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm"
        >
            <div class="w-[380px] rounded-[14px] bg-white px-[30px] py-[28px] shadow-xl">
                <h3 class="text-[16px] font-bold text-[#1F2130] mb-[6px]">Edit Retensi Inaktif</h3>
                <p class="text-[12px] text-[#787B86] mb-[20px]">
                    Dokumen: <span class="font-semibold text-[#1F2130]">{{ editingInaktifDoc?.nama }}</span>
                </p>

                <div>
                    <label class="text-[12px] font-semibold text-[#1F2130]">Masa Retensi Inaktif (Tahun)</label>
                    <div class="mt-[6px] flex items-center rounded-[8px] border border-[#DCDCDC] bg-[#F8F9FA] px-[12px] focus-within:border-[#464995]">
                        <input
                            v-model="editInaktifValue"
                            type="number"
                            min="1"
                            max="100"
                            placeholder="cth. 3"
                            class="h-[40px] w-full bg-transparent text-[13px] font-bold text-[#1F2130] outline-none"
                        />
                        <span class="text-[13px] font-bold text-[#464995] shrink-0">Tahun</span>
                    </div>
                    <p class="mt-[4px] text-[11px] text-[#777]">Dihitung setelah masa retensi aktif berakhir</p>
                </div>

                <div class="mt-[20px] flex justify-end gap-[10px]">
                    <button
                        type="button"
                        @click="closeEditInaktifModal"
                        class="h-[36px] px-[18px] rounded-[8px] bg-[#EAEAEA] text-[12px] font-semibold text-[#555] hover:bg-[#dedede] transition"
                    >
                        Batal
                    </button>
                    <button
                        type="button"
                        @click="submitEditInaktif"
                        :disabled="editInaktifProcessing || !editInaktifValue"
                        class="h-[36px] px-[20px] rounded-[8px] bg-[#464995] text-[12px] font-semibold text-white hover:bg-[#5560ab] transition disabled:opacity-60"
                    >
                        Simpan
                    </button>
                </div>
            </div>
        </div>

    </MainLayout>
</template>

<style scoped>
.table-scroll {
    scrollbar-width: auto; 
}

.table-scroll::-webkit-scrollbar {
    height: 16px;
}

.table-scroll::-webkit-scrollbar-track {
    background: #FFFFFF;
    border: 1px solid #E3E3E8;
    border-radius: 2px;
}

.table-scroll::-webkit-scrollbar-thumb {
    background-color: #ACACB8;
    border-radius: 2px;
}

.table-scroll::-webkit-scrollbar-thumb:hover {
    background-color: #9494A2;
}

.table-scroll::-webkit-scrollbar-button:horizontal:decrement {
    display: block;
    width: 18px;
    height: 16px;
    background-color: #FFFFFF;
    border: 1px solid #E3E3E8;
    background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="8" height="8" viewBox="0 0 8 8"><polygon points="6,1 6,7 1,4" fill="%23888892"/></svg>');
    background-repeat: no-repeat;
    background-position: center;
}

.table-scroll::-webkit-scrollbar-button:horizontal:increment {
    display: none;
}
</style>