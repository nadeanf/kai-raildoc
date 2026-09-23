<script setup>
import { ref, computed } from 'vue'

const props = defineProps({
    show: { type: Boolean, default: false },
    distributions: { type: Array, default: () => [] },
})

const emit = defineEmits(['close'])

const kategoriOptions = ['Umum', 'Terbatas', 'Rahasia', 'Semua']
const selectedKategori = ref('Umum')

const filteredDistributions = computed(() => {
    if (selectedKategori.value === 'Semua') return props.distributions
    return props.distributions.filter(item => item.kategori === selectedKategori.value)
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
    window.location.href = `/distribusi-export?${params.toString()}`
}
</script>

<template>
    <div
        v-if="show"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/30 backdrop-blur-sm"
    >
        <div class="flex max-h-[85vh] w-[920px] flex-col rounded-[14px] bg-white shadow-lg">

            <!-- Header -->
            <div class="flex items-center justify-between border-b border-[#E5E5E5] px-[28px] py-[18px]">
                <div>
                    <h2 class="text-[16px] font-bold text-[#1F2130]">Pratinjau Eksport Distribusi Dokumen</h2>
                    <p class="mt-[2px] text-[12px] text-[#8A8D95]">Filter kategori lalu pilih format untuk mengunduh</p>
                </div>
                <button type="button" @click="close" class="text-[#8A8D95] hover:text-[#1F2130]">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
                        <path d="M6 6L18 18M6 18L18 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                    </svg>
                </button>
            </div>

            <!-- Filter kategori -->
            <div class="flex items-center gap-[10px] px-[28px] py-[16px]">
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

            <!-- Preview tabel -->
            <div class="flex-1 overflow-auto border-t border-[#E5E5E5] bg-[#FAFAFA] px-[28px] py-[18px]">
                <table class="w-full min-w-[820px] border-collapse text-[12px]">
                    <thead>
                        <tr class="bg-white">
                            <th class="border border-[#E0E0E0] px-[8px] py-[8px] font-semibold text-[#4F525A]">No</th>
                            <th class="border border-[#E0E0E0] px-[8px] py-[8px] font-semibold text-[#4F525A]">Tanggal</th>
                            <th class="border border-[#E0E0E0] px-[8px] py-[8px] font-semibold text-[#4F525A]">Nama Dokumen</th>
                            <th class="border border-[#E0E0E0] px-[8px] py-[8px] font-semibold text-[#4F525A]">Kategori</th>
                            <th class="border border-[#E0E0E0] px-[8px] py-[8px] font-semibold text-[#4F525A]">Jenis</th>
                            <th class="border border-[#E0E0E0] px-[8px] py-[8px] font-semibold text-[#4F525A]">Pelaksana</th>
                            <th class="border border-[#E0E0E0] px-[8px] py-[8px] font-semibold text-[#4F525A]">Penerima</th>
                            <th class="border border-[#E0E0E0] px-[8px] py-[8px] font-semibold text-[#4F525A]">Sarana</th>
                            <th class="border border-[#E0E0E0] px-[8px] py-[8px] font-semibold text-[#4F525A]">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white">
                        <tr v-for="(item, index) in filteredDistributions" :key="item.id">
                            <td class="border border-[#E0E0E0] px-[8px] py-[6px] text-center">{{ index + 1 }}</td>
                            <td class="border border-[#E0E0E0] px-[8px] py-[6px] text-center">{{ item.tanggal }}</td>
                            <td class="border border-[#E0E0E0] px-[8px] py-[6px]">{{ item.nama }}</td>
                            <td class="border border-[#E0E0E0] px-[8px] py-[6px]">{{ item.kategori }}</td>
                            <td class="border border-[#E0E0E0] px-[8px] py-[6px]">{{ item.jenis }}</td>
                            <td class="border border-[#E0E0E0] px-[8px] py-[6px]">{{ item.pelaksana }}</td>
                            <td class="border border-[#E0E0E0] px-[8px] py-[6px]">{{ item.penerima }}</td>
                            <td class="border border-[#E0E0E0] px-[8px] py-[6px]">{{ item.sarana }}</td>
                            <td class="border border-[#E0E0E0] px-[8px] py-[6px]">{{ item.keterangan }}</td>
                        </tr>

                        <tr v-if="filteredDistributions.length === 0">
                            <td colspan="9" class="border border-[#E0E0E0] px-[8px] py-[24px] text-center text-[#999]">
                                Tidak ada distribusi untuk kategori ini
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Footer -->
            <div class="flex justify-end border-t border-[#E5E5E5] px-[28px] py-[16px]">
                <button
                    type="button"
                    @click="exportPdf"
                    class="flex h-[38px] items-center gap-[8px] rounded-[8px] bg-[#FF9A68] px-[18px] text-[13px] font-semibold text-white hover:bg-[#ffa97e] transition"
                >
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none">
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