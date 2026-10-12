<script setup>
import { ref, watch, onMounted } from 'vue'
import { router, usePage } from '@inertiajs/vue3'
import MainLayout from '../Layouts/MainLayout.vue'
import FormTambahDistribusiDokumen from './FormTambahDistribusiDokumen.vue'
import DetailDistribusiDokumen from './DetailDistribusiDokumen.vue'
import ImportExcelDistribusiDokumen from './ImportExcelDistribusiDokumen.vue'
import PreviewExportDistribusi from './PreviewExportDistDoc.vue'

const props = defineProps({
    distributions: { type: Array, default: () => [] },
    documents: { type: Array, default: () => [] },
    stats: { type: Object, default: () => ({ total: 0, email: 0, kurir: 0, penyerahanLangsung: 0 }) },
    filters: { type: Object, default: () => ({}) },
})

const page = usePage()

const showJenis = ref(false)
const showSarana = ref(false)
const query = ref(props.filters.q || '')
const selectedJenis = ref(props.filters.jenis || 'Jenis Distribusi')
const selectedSarana = ref(props.filters.sarana || 'Sarana')

const distributions = ref(props.distributions)
const documents = ref(props.documents)
watch(() => props.distributions, (value) => { distributions.value = value })
watch(() => props.documents, (value) => {
    documents.value = value
    checkDocumentParam()
})
watch(() => props.filters, (newFilters) => {
    query.value = newFilters?.q || ''
    selectedJenis.value = newFilters?.jenis || 'Jenis Distribusi'
    selectedSarana.value = newFilters?.sarana || 'Sarana'
}, { deep: true })

const jenisOptions = ['Hardcopy', 'Softcopy']
const saranaOptions = ['Email', 'Kurir', 'Penyerahan Langsung']

const applyFilters = () => {
    router.get('/distribusi', {
        q: query.value || undefined,
        jenis: selectedJenis.value !== 'Jenis Distribusi' ? selectedJenis.value : undefined,
        sarana: selectedSarana.value !== 'Sarana' ? selectedSarana.value : undefined,
    }, { preserveState: true, replace: true })
}

let searchTimer
watch(query, () => {
    clearTimeout(searchTimer)
    searchTimer = setTimeout(() => applyFilters(), 350)
})

const selectJenis = (value) => {
    selectedJenis.value = value
    showJenis.value = false
    applyFilters()
}

const selectSarana = (value) => {
    selectedSarana.value = value
    showSarana.value = false
    applyFilters()
}

const resetFilters = () => {
    selectedJenis.value = 'Jenis Distribusi'
    selectedSarana.value = 'Sarana'
    query.value = ''
    applyFilters()
}

const showModal = ref(false)
const editingDistribution = ref(null)

const checkDocumentParam = () => {
    if (typeof window === 'undefined') return
    const params = new URLSearchParams(window.location.search)
    const docId = params.get('document_id')
    if (docId && props.documents && props.documents.length > 0) {
        const found = props.documents.find(d => String(d.id) === String(docId))
        if (found) {
            editingDistribution.value = {
                document_id: found.id,
                nomor_dokumen: found.nomor,
                nama_informasi_dokumen: found.nama,
                kategori: found.kategori,
                jenis: '',
                sarana: '',
                pelaksana: '',
                penerima: '',
                keterangan: '',
            }
            showModal.value = true
        }
    }
}

onMounted(() => {
    checkDocumentParam()
})

const openTambah = () => {
    editingDistribution.value = null
    showModal.value = true
}

const openEdit = (distribution) => {
    editingDistribution.value = distribution
    showModal.value = true
}

const closeModal = () => {
    showModal.value = false
    editingDistribution.value = null
    if (typeof window !== 'undefined' && window.location.search.includes('document_id')) {
        const url = new URL(window.location.href)
        url.searchParams.delete('document_id')
        window.history.replaceState({}, '', url.pathname + (url.search ? url.search : ''))
    }
}

const exportPdf = () => {
    const params = new URLSearchParams()
    if (selectedJenis.value !== 'Jenis Distribusi') params.set('jenis', selectedJenis.value)
    if (selectedSarana.value !== 'Sarana') params.set('sarana', selectedSarana.value)
    window.location.href = `/distribusi-export?${params.toString()}`
}

const showDetailModal = ref(false)
const viewingDistribution = ref(null)

const openDetail = (distribution) => {
    viewingDistribution.value = distribution
    showDetailModal.value = true
}

const closeDetailModal = () => {
    showDetailModal.value = false
}

const showImportModal = ref(false)
const openImportModal = () => { showImportModal.value = true }
const closeImportModal = () => { showImportModal.value = false }

const showExportModal = ref(false)
const openExportModal = () => { showExportModal.value = true }
const closeExportModal = () => { showExportModal.value = false }

</script>

<template>
    <MainLayout>

        <!--STATISTIK -->
        <section class="grid grid-cols-4 gap-[20px]">

            <!-- Total Distribusi -->
            <div class="h-[106px] rounded-[13px] border border-[#DEDEDE] bg-white flex items-center px-[28px]">
                <div class="w-[48px] h-[48px] rounded-[9px] bg-[#DCE2F4] flex items-center justify-center shrink-0">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none">
                        <path
                            d="M4 7L12 3L20 7V17L12 21L4 17V7Z"
                            stroke="#464995"
                            stroke-width="1.7"
                            stroke-linejoin="round"
                        />
                        <path d="M4 7L12 11L20 7" stroke="#464995" stroke-width="1.7" stroke-linejoin="round" />
                        <path d="M12 11V21" stroke="#464995" stroke-width="1.7" />
                    </svg>
                </div>

                <div class="ml-[18px]">
                    <p class="text-[21px] font-bold leading-[25px] text-[#464995]">{{ stats.total }}</p>
                    <p class="text-[15px] leading-[21px] text-[#4F525A]">Total Distribusi</p>
                </div>
            </div>


            <!-- Via Email -->
            <div class="h-[106px] rounded-[13px] border border-[#DEDEDE] bg-white flex items-center px-[28px]">
                <div class="w-[48px] h-[48px] rounded-[9px] bg-[#DCE2F4] flex items-center justify-center shrink-0">
                    <svg width="25" height="25" viewBox="0 0 24 24" fill="none">
                        <rect x="3" y="5" width="18" height="14" rx="2" stroke="#464995" stroke-width="1.7" />
                        <path d="M4 7L12 13L20 7" stroke="#464995" stroke-width="1.7" stroke-linejoin="round" />
                    </svg>
                </div>

                <div class="ml-[18px]">
                    <p class="text-[21px] font-bold leading-[25px] text-[#464995]">{{ stats.email }}</p>
                    <p class="text-[15px] leading-[21px] text-[#4F525A]">Via Email</p>
                </div>
            </div>


            <!-- Via Kurir -->
            <div class="h-[106px] rounded-[13px] border border-[#DEDEDE] bg-white flex items-center px-[28px]">
                <div class="w-[48px] h-[48px] rounded-[9px] bg-[#DCE2F4] flex items-center justify-center shrink-0">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none">
                        <path
                            d="M3 7H15V17H3V7Z"
                            stroke="#464995"
                            stroke-width="1.7"
                            stroke-linejoin="round"
                        />
                        <path
                            d="M15 10H18L21 13V17H15V10Z"
                            stroke="#464995"
                            stroke-width="1.7"
                            stroke-linejoin="round"
                        />
                        <circle cx="7" cy="18" r="2" stroke="#464995" stroke-width="1.7" />
                        <circle cx="17" cy="18" r="2" stroke="#464995" stroke-width="1.7" />
                    </svg>
                </div>

                <div class="ml-[18px]">
                    <p class="text-[21px] font-bold leading-[25px] text-[#464995]">{{ stats.kurir }}</p>
                    <p class="text-[15px] leading-[21px] text-[#4F525A]">Via Kurir</p>
                </div>
            </div>


            <!-- Via Penyerahan Langsung -->
            <div class="h-[106px] rounded-[13px] border border-[#DEDEDE] bg-white flex items-center px-[28px]">
                <div class="w-[48px] h-[48px] rounded-[9px] bg-[#DCE2F4] flex items-center justify-center shrink-0">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none">
                        <path
                            d="M5 8L12 4L19 8V18L12 21L5 18V8Z"
                            stroke="#464995"
                            stroke-width="1.7"
                            stroke-linejoin="round"
                        />
                        <path d="M5 8L12 12L19 8" stroke="#464995" stroke-width="1.7" stroke-linejoin="round" />
                        <path d="M12 12V21" stroke="#464995" stroke-width="1.7" />
                    </svg>
                </div>

                <div class="ml-[18px]">
                    <p class="text-[21px] font-bold leading-[25px] text-[#464995]">{{ stats.penyerahanLangsung }}</p>
                    <p class="text-[15px] leading-[20px] text-[#4F525A]">
                        Via Penyerahan<br>
                        Langsung
                    </p>
                </div>
            </div>

        </section>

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

        <!-- TABEL DISTRIBUSI -->
        <section class="mt-[18px] rounded-[14px] border border-[#DEDEDE] bg-white overflow-visible">

            <!-- Toolbar -->
            <div class="h-[76px] px-[20px] flex items-center justify-between flex-wrap gap-[12px]">

                <!-- Filter kiri -->
                <div class="flex items-center gap-[10px] flex-wrap">

                    <!-- Search -->
                    <div class="w-[230px] h-[40px] rounded-[9px] border border-[#DCDCDC] bg-[#F8F8F8] flex items-center px-[14px]">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none">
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
                            selectedJenis === 'Jenis Distribusi' && selectedSarana === 'Sarana'
                                ? 'bg-[#464995] text-white'
                                : 'border border-[#DCDCDC] bg-[#F8F8F8] text-[#555A63]'
                        ]"
                    >
                        Semua
                    </button>


                    <!-- Hardcopy / Softcopy -->
                    <div class="relative">
                        <button
                            type="button"
                            @click="showJenis = !showJenis"
                            :class="[
                                'h-[40px] min-w-[92px] px-[14px] rounded-[9px] text-[13px] flex items-center justify-between gap-[8px]',
                                selectedJenis !== 'Jenis Distribusi'
                                    ? 'bg-[#464995] text-white'
                                    : 'border border-[#DCDCDC] bg-[#F8F8F8] text-[#555A63]'
                            ]"
                        >
                            <span>{{ selectedJenis }}</span>

                            <svg width="11" height="7" viewBox="0 0 8 5" fill="none">
                                <path
                                    d="M1 1L4 4L7 1"
                                    :stroke="selectedJenis !== 'Jenis Distribusi' ? '#FFFFFF' : '#777777'"
                                    stroke-width="1"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                />
                            </svg>
                        </button>

                        <div
                            v-if="showJenis"
                            class="absolute top-[44px] left-0 z-20 w-[92px] rounded-[7px] border border-[#DCDCDC] bg-white shadow-sm overflow-hidden"
                        >
                            <button
                                v-for="option in jenisOptions"
                                :key="option"
                                type="button"
                                @click="selectJenis(option)"
                                class="w-full h-[36px] px-[12px] text-left text-[12px] text-[#555A63] hover:bg-[#F5F5FA]"
                            >
                                {{ option }}
                            </button>
                        </div>
                    </div>


                    <!-- Sarana -->
                    <div class="relative">
                        <button
                            type="button"
                            @click="showSarana = !showSarana"
                            :class="[
                                'h-[40px] min-w-[92px] px-[14px] rounded-[9px] text-[13px] flex items-center justify-between gap-[8px]',
                                selectedSarana !== 'Sarana'
                                    ? 'bg-[#464995] text-white'
                                    : 'border border-[#DCDCDC] bg-[#F8F8F8] text-[#555A63]'
                            ]"
                        >
                            <span>{{ selectedSarana }}</span>

                            <svg width="11" height="7" viewBox="0 0 8 5" fill="none">
                                <path
                                    d="M1 1L4 4L7 1"
                                    :stroke="selectedSarana !== 'Sarana' ? '#FFFFFF' : '#777777'"
                                    stroke-width="1"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                />
                            </svg>
                        </button>

                        <div
                            v-if="showSarana"
                            class="absolute top-[44px] left-0 z-20 w-[160px] rounded-[7px] border border-[#DCDCDC] bg-white shadow-sm overflow-hidden"
                        >
                            <button
                                v-for="option in saranaOptions"
                                :key="option"
                                type="button"
                                @click="selectSarana(option)"
                                class="w-full h-[36px] px-[12px] text-left text-[12px] text-[#555A63] hover:bg-[#F5F5FA]"
                            >
                                {{ option }}
                            </button>
                        </div>
                    </div>

                </div>


                <!-- Tombol kanan -->
                <div class="flex items-center gap-[11px]">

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

                </div>

            </div>


            <!-- TABLE SCROLL GESER -->
            <div class="table-scroll px-[8px] pb-[20px] overflow-x-scroll">

                <table class="min-w-[1300px] w-full border-collapse table-fixed">

                    <thead>
                        <tr class="h-[58px]">

                            <th class="w-[42px] border border-[#E0E0E0] text-[13px] font-normal text-[#4F525A]">
                                No.
                            </th>

                            <th class="w-[104px] border border-[#E0E0E0] text-[13px] font-normal text-[#4F525A] px-[8px]">
                                Tanggal<br>Distribusi
                            </th>

                            <th class="w-[122px] border border-[#E0E0E0] text-[13px] font-normal text-[#4F525A] px-[8px]">
                                Nama<br>Dokumen
                            </th>

                            <th class="w-[100px] border border-[#E0E0E0] text-[13px] font-normal text-[#4F525A] px-[8px]">
                                Kategori
                            </th>

                            <th class="w-[108px] border border-[#E0E0E0] text-[13px] font-normal text-[#4F525A] px-[8px]">
                                Jenis<br>Distribusi
                            </th>

                            <th class="w-[102px] border border-[#E0E0E0] text-[13px] font-normal text-[#4F525A] px-[8px]">
                                Pelaksana
                            </th>

                            <th class="w-[102px] border border-[#E0E0E0] text-[13px] font-normal text-[#4F525A] px-[8px]">
                                Pihak<br>Penerima
                            </th>

                            <th class="w-[122px] border border-[#E0E0E0] text-[13px] font-normal text-[#4F525A] px-[8px]">
                                Sarana<br>Distribusi
                            </th>

                            <th class="w-[142px] border border-[#E0E0E0] text-[13px] font-normal text-[#4F525A] px-[8px]">
                                Keterangan
                            </th>

                            <th class="w-[102px] border border-[#E0E0E0] text-[13px] font-normal text-[#4F525A]">
                                Aksi
                            </th>

                        </tr>
                    </thead>


                    <tbody>

                        <!-- Data -->
                        <tr v-for="(distribution, index) in distributions" :key="distribution.id" class="h-[54px]">
                            <td class="border border-[#E0E0E0] text-center text-[13px]">
                                {{ index + 1 }}
                            </td>

                            <td class="border border-[#E0E0E0] text-[13px] px-[8px]">
                                {{ distribution.tanggal }}
                            </td>

                            <td class="border border-[#E0E0E0] text-[13px] px-[8px]">
                                {{ distribution.nama }}
                            </td>

                            <td class="border border-[#E0E0E0] text-[13px] px-[8px]">
                                {{ distribution.kategori }}
                            </td>

                            <td class="border border-[#E0E0E0] text-[13px] px-[8px]">
                                {{ distribution.jenis }}
                            </td>

                            <td class="border border-[#E0E0E0] text-[13px] px-[8px]">
                                {{ distribution.pelaksana }}
                            </td>

                            <td class="border border-[#E0E0E0] text-[13px] px-[8px]">
                                {{ distribution.penerima }}
                            </td>

                            <td class="border border-[#E0E0E0] text-[13px] px-[8px]">
                                {{ distribution.sarana }}
                            </td>

                            <td class="border border-[#E0E0E0] text-[13px] px-[8px]">
                                {{ distribution.keterangan }}
                            </td>

                            <td class="border border-[#E0E0E0] text-center">
                                <div class="flex items-center justify-center gap-[12px]">

                                    <!-- Lihat -->
                                    <button type="button" title="Lihat" @click="openDetail(distribution)">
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
                                    <button type="button" title="Edit" @click="openEdit(distribution)">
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

                                </div>
                            </td>
                        </tr>


                        <!-- Empty State -->
                        <tr v-if="distributions.length === 0">
                            <td colspan="9" class="h-[300px] border border-[#E0E0E0]"></td>
                        </tr>

                    </tbody>

                </table>

            </div>

        </section>

        <FormTambahDistribusiDokumen
            :show="showModal"
            :distribution="editingDistribution"
            :documents="documents"
            @close="closeModal"
            @saved="closeModal"
        />

        <DetailDistribusiDokumen
            :show="showDetailModal"
            :distribution="viewingDistribution"
            @close="closeDetailModal"
        />

        <ImportExcelDistribusiDokumen
            :show="showImportModal"
            @close="closeImportModal"
            @imported="closeImportModal"
        />

        <PreviewExportDistribusi
            :show="showExportModal"
            :distributions="distributions"
            @close="closeExportModal"
        />

    </MainLayout>
</template>

<style scoped>
.table-scroll {
    scrollbar-width: thin; 
}

.table-scroll::-webkit-scrollbar {
    height: 10px;
}

.table-scroll::-webkit-scrollbar-track {
    background: #F0F0F5;
    border-radius: 999px;
    margin: 0 20px;
}

.table-scroll::-webkit-scrollbar-thumb {
    background-color: #A6A6B4;
    border-radius: 999px;
}

.table-scroll::-webkit-scrollbar-thumb:hover {
    background-color: #90909F;
}

.table-scroll::-webkit-scrollbar-button:horizontal:decrement {
    display: block;
    width: 16px;
    height: 10px;
    background-color: transparent;
    background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="8" height="8" viewBox="0 0 8 8"><polygon points="6,1 6,7 1,4" fill="%23A6A6B4"/></svg>');
    background-repeat: no-repeat;
    background-position: center;
}

.table-scroll::-webkit-scrollbar-button:horizontal:increment {
    display: block;
    width: 16px;
    height: 10px;
    background-color: transparent;
    background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="8" height="8" viewBox="0 0 8 8"><polygon points="2,1 2,7 7,4" fill="%23A6A6B4"/></svg>');
    background-repeat: no-repeat;
    background-position: center;
}
</style>