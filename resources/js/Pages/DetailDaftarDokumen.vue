<script setup>
defineProps({
    show: { type: Boolean, default: false },
    document: { type: Object, default: null },
})

const emit = defineEmits(['close'])

const close = () => {
    emit('close')
}
</script>

<template>
    <div
        v-if="show && document"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/30 backdrop-blur-sm"
    >
        <div class="w-[600px] rounded-[14px] bg-white px-[36px] py-[32px] shadow-lg">

            <div class="flex items-center justify-between">
                <h2 class="text-[16px] font-bold text-[#1F2130]">Detail Daftar Dokumen</h2>
                <button type="button" @click="close" class="text-[#8A8D95] hover:text-[#1F2130]">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
                        <path d="M6 6L18 18M6 18L18 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                    </svg>
                </button>
            </div>

            <div class="mt-[16px] overflow-hidden rounded-[8px] border border-[#E5E5E5]">
                <div class="grid border-b border-[#E5E5E5] last:border-b-0" style="grid-template-columns: 160px 1fr;">
                    <div class="border-r border-[#E5E5E5] px-[16px] py-[7px] text-[13px] font-semibold text-[#1F2130]">Nomor Dokumen</div>
                    <div class="px-[16px] py-[7px] text-[13px] text-[#555A63]">{{ document.nomor }}</div>
                </div>
                <div class="grid border-b border-[#E5E5E5]" style="grid-template-columns: 160px 1fr;">
                    <div class="border-r border-[#E5E5E5] px-[16px] py-[7px] text-[13px] font-semibold text-[#1F2130]">Nama Dokumen</div>
                    <div class="px-[16px] py-[7px] text-[13px] text-[#555A63]">{{ document.nama }}</div>
                </div>
                <div class="grid border-b border-[#E5E5E5]" style="grid-template-columns: 160px 1fr;">
                    <div class="border-r border-[#E5E5E5] px-[16px] py-[7px] text-[13px] font-semibold text-[#1F2130]">Kategori Dokumen</div>
                    <div class="px-[16px] py-[7px] text-[13px] text-[#555A63]">{{ document.kategori }}</div>
                </div>
                <div class="grid border-b border-[#E5E5E5]" style="grid-template-columns: 160px 1fr;">
                    <div class="border-r border-[#E5E5E5] px-[16px] py-[7px] text-[13px] font-semibold text-[#1F2130]">Ruang Lingkup</div>
                    <div class="px-[16px] py-[7px] text-[13px] text-[#555A63]">{{ document.lingkup }}</div>
                </div>
                <div class="grid border-b border-[#E5E5E5]" style="grid-template-columns: 160px 1fr;">
                    <div class="border-r border-[#E5E5E5] px-[16px] py-[7px] text-[13px] font-semibold text-[#1F2130]">Jenis Dokumen</div>
                    <div class="px-[16px] py-[7px] text-[13px] text-[#555A63]">{{ document.jenis }}</div>
                </div>
                <div class="grid border-b border-[#E5E5E5]" style="grid-template-columns: 160px 1fr;">
                    <div class="border-r border-[#E5E5E5] px-[16px] py-[7px] text-[13px] font-semibold text-[#1F2130]">Klasifikasi</div>
                    <div class="px-[16px] py-[7px] text-[13px] text-[#555A63]">{{ document.klasifikasi }}</div>
                </div>
                <div class="grid border-b border-[#E5E5E5]" style="grid-template-columns: 160px 1fr;">
                    <div class="border-r border-[#E5E5E5] px-[16px] py-[7px] text-[13px] font-semibold text-[#1F2130]">Versi</div>
                    <div class="px-[16px] py-[7px] text-[13px] text-[#555A63]">{{ document.versi }}</div>
                </div>
                <div class="grid border-b border-[#E5E5E5]" style="grid-template-columns: 160px 1fr;">
                    <div class="border-r border-[#E5E5E5] px-[16px] py-[7px] text-[13px] font-semibold text-[#1F2130]">Tanggal Rilis</div>
                    <div class="px-[16px] py-[7px] text-[13px] text-[#555A63]">{{ document.tanggal }}</div>
                </div>
                <div class="grid border-b border-[#E5E5E5]" style="grid-template-columns: 160px 1fr;">
                    <div class="border-r border-[#E5E5E5] px-[16px] py-[7px] text-[13px] font-semibold text-[#1F2130]">Status</div>
                    <div class="px-[16px] py-[7px] text-[13px] text-[#555A63]">{{ document.status }}</div>
                </div>
                <div class="grid" style="grid-template-columns: 160px 1fr;">
                    <div class="border-r border-[#E5E5E5] px-[16px] py-[7px] text-[13px] font-semibold text-[#1F2130]">Masa Retensi</div>
                    <div class="px-[16px] py-[7px] text-[13px] text-[#555A63]">{{ document.retensi }}</div>
                </div>
            </div>

        </div>
    </div>
</template>