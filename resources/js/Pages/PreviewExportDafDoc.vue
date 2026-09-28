<script setup>
import { ref, computed } from 'vue'

const props = defineProps({
    show: { type: Boolean, default: false },
    documents: { type: Array, default: () => [] },
    noRef: { type: String, default: '' },
})

const emit = defineEmits(['close'])

const kategoriOptions = ['Semua', 'Umum', 'Terbatas', 'Rahasia']
const selectedKategori = ref('Semua')

const filteredDocuments = computed(() => {
    if (selectedKategori.value === 'Semua') return props.documents
    return props.documents.filter(doc => doc.kategori === selectedKategori.value)
})

const selectKategori = (value) => {
    selectedKategori.value = value
}

const close = () => {
    emit('close')
}

const exportPdf = () => {
    const params = new URLSearchParams()
    if (selectedKategori.value !== 'Semua') {
        params.set('kategori', selectedKategori.value)
    }
    window.location.href = `/dokumen-export?${params.toString()}`
}

const monthNames = [
    'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
]
const now = new Date()
const tanggalCetak = `${now.getDate()} ${monthNames[now.getMonth()]} ${now.getFullYear()}`

const romanMonths = ['', 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII']

// No. Ref: format nomor urut berdasarkan jumlah dokumen / bulan romawi / tahun
const referenceNumber = computed(() => {
    if (props.noRef) return props.noRef
    const count = filteredDocuments.value.length
    const seq = count > 0 ? count : 1
    const roman = romanMonths[now.getMonth() + 1] || 'I'
    return `${seq}/${roman}/${now.getFullYear()}`
})

const nomorFormulir = computed(() => {
    const map = {
        Umum: 'FR.SM/TI/004.001/10-2020',
        Terbatas: 'FR.SM/TI/004.002/10-2020',
        Rahasia: 'FR.SM/TI/004.003/10-2020',
        Semua: 'FR.SM/TI/004.001/10-2020',
    }
    return map[selectedKategori.value] || map.Umum
})

const badgeText = computed(() => {
    if (selectedKategori.value === 'Semua' || selectedKategori.value === 'Umum') return 'UMUM'
    return selectedKategori.value.toUpperCase()
})

const badgeColorStyle = computed(() => {
    switch (selectedKategori.value) {
        case 'Terbatas':
            return { color: '#b8860b', borderColor: '#b8860b' }
        case 'Rahasia':
            return { color: '#d32f2f', borderColor: '#d32f2f' }
        default:
            return { color: '#008000', borderColor: '#008000' }
    }
})

const formatDate = (dateStr) => {
    if (!dateStr) return '-'
    if (monthNames.some(name => dateStr.includes(name))) {
        return dateStr
    }
    if (dateStr.includes('/')) {
        const parts = dateStr.split('/')
        if (parts.length === 3) {
            const d = parseInt(parts[0], 10)
            const m = parseInt(parts[1], 10) - 1
            const y = parseInt(parts[2], 10)
            if (monthNames[m]) {
                return `${String(d).padStart(2, '0')} ${monthNames[m]} ${y}`
            }
        }
    }
    const d = new Date(dateStr)
    if (!isNaN(d.getTime())) {
        return `${String(d.getDate()).padStart(2, '0')} ${monthNames[d.getMonth()]} ${d.getFullYear()}`
    }
    return dateStr
}
</script>

<template>
    <div
        v-if="show"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/30 backdrop-blur-sm"
    >
        <div class="flex max-h-[92vh] w-[1020px] flex-col rounded-[14px] bg-white shadow-2xl">

            <!-- Header Modal -->
            <div class="flex items-center justify-between border-b border-[#E5E5E5] px-[28px] py-[16px]">
                <div>
                    <h2 class="text-[16px] font-bold text-[#1F2130]">Pratinjau Eksport Daftar Dokumen</h2>
                    <p class="mt-[2px] text-[12px] text-[#8A8D95]">Format layout cetak PDF Formulir Daftar Dokumen</p>
                </div>
                <button type="button" @click="close" class="text-[#8A8D95] hover:text-[#1F2130] transition">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                        <path d="M6 6L18 18M6 18L18 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                    </svg>
                </button>
            </div>

            <!-- Filter kategori -->
            <div class="flex items-center gap-[10px] px-[28px] py-[12px] bg-[#FAFBFD] border-b border-[#E5E5E5]">
                <span class="text-[13px] font-semibold text-[#1F2130]">Filter Kategori:</span>
                <button
                    v-for="option in kategoriOptions"
                    :key="option"
                    type="button"
                    @click="selectKategori(option)"
                    :class="[
                        'h-[30px] rounded-full px-[16px] text-[12px] font-medium border transition',
                        selectedKategori === option
                            ? 'bg-[#464995] border-[#464995] text-white'
                            : 'bg-white border-[#DCDCDC] text-[#555A63] hover:bg-[#F5F5FA]',
                    ]"
                >
                    {{ option }}
                </button>
            </div>

            <!-- Preview Sheet Container -->
            <div class="flex-1 overflow-auto bg-[#EBECEF] p-[24px]">
                <div class="mx-auto w-[930px] bg-white p-[24px] shadow border border-[#D0D3DC] font-sans text-[11px] text-[#111]">

                    <!-- Header Kop Surat (Table Form Header) -->
                    <table class="w-full border-collapse border border-black mb-[8px] text-[11px]">
                        <tbody>
                            <!-- Baris 1: Logo, Perusahaan, Nomor, Tanggal -->
                            <tr>
                                <td rowspan="2" class="w-[15%] border border-black p-2 text-center align-middle bg-white">
                                    <img :src="'/images/kai-logo.png'" alt="KAI" class="max-h-[42px] max-w-[85px] w-auto h-auto mx-auto object-contain" />
                                </td>
                                <td rowspan="2" class="w-[53%] border border-black p-2 text-center align-middle">
                                    <div class="text-[13px] font-bold leading-tight uppercase">PT KERETA API INDONESIA (PERSERO)</div>
                                    <div class="text-[13px] font-bold leading-tight uppercase mt-0.5">SISTEM INFORMASI</div>
                                </td>
                                <td class="w-[10%] border border-black px-2 py-1 text-[11px]">Nomor</td>
                                <td class="w-[22%] border border-black px-2 py-1 text-[11px]">{{ nomorFormulir }}</td>
                            </tr>
                            <tr>
                                <td class="border border-black px-2 py-1 text-[11px]">Tanggal</td>
                                <td class="border border-black px-2 py-1 text-[11px]">12 Oktober 2020</td>
                            </tr>
                            <!-- Baris 2: Badge, Judul, Versi, Halaman -->
                            <tr>
                                <td rowspan="2" class="border border-black p-2 text-center align-middle">
                                    <div class="inline-block border-[2.5px] px-3 py-1 font-bold text-[13px] tracking-wider uppercase" :style="badgeColorStyle">
                                        {{ badgeText }}
                                    </div>
                                </td>
                                <td rowspan="2" class="border border-black p-2 text-center align-middle">
                                    <div class="text-[13.5px] font-bold uppercase tracking-wide">FORMULIR</div>
                                    <div class="text-[13.5px] font-bold uppercase tracking-wide">DAFTAR DOKUMEN</div>
                                </td>
                                <td class="border border-black px-2 py-1 text-[11px]">Versi</td>
                                <td class="border border-black px-2 py-1 text-[11px]">002-2020</td>
                            </tr>
                            <tr>
                                <td class="border border-black px-2 py-1 text-[11px]">Halaman</td>
                                <td class="border border-black px-2 py-1 text-[11px]">1 dari 1</td>
                            </tr>
                        </tbody>
                    </table>

                    <!-- Metadata Box: No Ref, Tanggal, Business Area -->
                    <table class="w-[280px] border-collapse border border-black mb-[10px] text-[10.5px]">
                        <tbody>
                            <tr>
                                <td class="w-[110px] border border-black px-2 py-[3px]">No. Ref</td>
                                <td class="border border-black px-2 py-[3px]">: {{ referenceNumber }}</td>
                            </tr>
                            <tr>
                                <td class="border border-black px-2 py-[3px]">Tanggal</td>
                                <td class="border border-black px-2 py-[3px]">: {{ tanggalCetak }}</td>
                            </tr>
                            <tr>
                                <td class="border border-black px-2 py-[3px]">Business Area</td>
                                <td class="border border-black px-2 py-[3px]">: B060 - Yogyakarta</td>
                            </tr>
                        </tbody>
                    </table>

                    <!-- Tabel Data Dokumen -->
                    <table class="w-full border-collapse border border-black text-[9.5px]">
                        <thead>
                            <tr class="bg-[#E5E5E5] text-center font-bold text-[10px]">
                                <th class="border border-black px-1.5 py-1.5 w-[4%]">No</th>
                                <th class="border border-black px-2 py-1.5 w-[13%]">Nomor Dokumen</th>
                                <th class="border border-black px-2 py-1.5 w-[18%]">Nama Dokumen</th>
                                <th class="border border-black px-1.5 py-1.5 w-[11%]">Kategori Dokumen</th>
                                <th class="border border-black px-1.5 py-1.5 w-[10%]">Jenis Dokumen</th>
                                <th class="border border-black px-1.5 py-1.5 w-[8%]">Klasifikasi</th>
                                <th class="border border-black px-1.5 py-1.5 w-[6%]">Versi</th>
                                <th class="border border-black px-2 py-1.5 w-[10%]">Tanggal Rilis</th>
                                <th class="border border-black px-1.5 py-1.5 w-[8%]">Status</th>
                                <th class="border border-black px-2 py-1.5 w-[12%]">Masa Retensi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(doc, index) in filteredDocuments" :key="doc.id" class="align-middle">
                                <td class="border border-black px-1 py-1 text-center">{{ index + 1 }}</td>
                                <td class="border border-black px-2 py-1">{{ doc.nomor }}</td>
                                <td class="border border-black px-2 py-1">{{ doc.nama }}</td>
                                <td class="border border-black px-1.5 py-1 text-center">{{ doc.kategori }}</td>
                                <td class="border border-black px-1.5 py-1 text-center">{{ doc.jenis }}</td>
                                <td class="border border-black px-1.5 py-1 text-center">{{ doc.klasifikasi }}</td>
                                <td class="border border-black px-1 py-1 text-center">{{ doc.versi }}</td>
                                <td class="border border-black px-2 py-1 text-center">{{ formatDate(doc.tanggal_rilis || doc.tanggal) }}</td>
                                <td class="border border-black px-1.5 py-1 text-center">{{ doc.status }}</td>
                                <td class="border border-black px-2 py-1 text-center">{{ doc.retensi }}</td>
                            </tr>

                            <tr v-if="filteredDocuments.length === 0">
                                <td colspan="10" class="border border-black px-3 py-6 text-center text-[#777]">
                                    Tidak ada dokumen untuk kategori ini
                                </td>
                            </tr>
                        </tbody>
                    </table>

                </div>
            </div>

            <!-- Footer Modal -->
            <div class="flex justify-end border-t border-[#E5E5E5] px-[28px] py-[16px] bg-white">
                <button
                    type="button"
                    @click="exportPdf"
                    class="flex h-[38px] items-center gap-[8px] rounded-[8px] bg-[#FF9A68] px-[18px] text-[13px] font-semibold text-white hover:bg-[#ffa97e] transition shadow"
                >
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none">
                        <path d="M12 4V15" stroke="white" stroke-width="1.8" stroke-linecap="round" />
                        <path d="M8 11L12 15L16 11" stroke="white" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M5 19H19" stroke="white" stroke-width="1.8" stroke-linecap="round" />
                    </svg>
                    Ekspor PDF
                </button>
            </div>

        </div>
    </div>
</template>