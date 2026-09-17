<script setup>
defineProps({
    show: { type: Boolean, default: false },
    distribution: { type: Object, default: null },
})

const emit = defineEmits(['close'])

const close = () => {
    emit('close')
}
</script>

<template>
    <div
        v-if="show && distribution"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/30 backdrop-blur-sm"
    >
        <div class="w-[600px] rounded-[14px] bg-white px-[36px] py-[32px] shadow-lg">

            <div class="flex items-center justify-between">
                <h2 class="text-[16px] font-bold text-[#1F2130]">Detail Distribusi Dokumen</h2>
                <button type="button" @click="close" class="text-[#8A8D95] hover:text-[#1F2130]">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
                        <path d="M6 6L18 18M6 18L18 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                    </svg>
                </button>
            </div>

            <div class="mt-[16px] overflow-hidden rounded-[8px] border border-[#E5E5E5]">
                <div class="grid border-b border-[#E5E5E5] last:border-b-0" style="grid-template-columns: 160px 1fr;">
                    <div class="border-r border-[#E5E5E5] px-[16px] py-[7px] text-[13px] font-semibold text-[#1F2130]">Tanggal Distribusi</div>
                    <div class="px-[16px] py-[7px] text-[13px] text-[#555A63]">{{ distribution.tanggal }}</div>
                </div>
                <div class="grid border-b border-[#E5E5E5]" style="grid-template-columns: 160px 1fr;">
                    <div class="border-r border-[#E5E5E5] px-[16px] py-[7px] text-[13px] font-semibold text-[#1F2130]">Nama Dokumen</div>
                    <div class="px-[16px] py-[7px] text-[13px] text-[#555A63]">{{ distribution.nama }}</div>
                </div>
                <div class="grid border-b border-[#E5E5E5]" style="grid-template-columns: 160px 1fr;">
                    <div class="border-r border-[#E5E5E5] px-[16px] py-[7px] text-[13px] font-semibold text-[#1F2130]">Jenis Distribusi</div>
                    <div class="px-[16px] py-[7px] text-[13px] text-[#555A63]">{{ distribution.jenis }}</div>
                </div>
                <div class="grid border-b border-[#E5E5E5]" style="grid-template-columns: 160px 1fr;">
                    <div class="border-r border-[#E5E5E5] px-[16px] py-[7px] text-[13px] font-semibold text-[#1F2130]">Pelaksana</div>
                    <div class="px-[16px] py-[7px] text-[13px] text-[#555A63]">{{ distribution.pelaksana }}</div>
                </div>
                <div class="grid border-b border-[#E5E5E5]" style="grid-template-columns: 160px 1fr;">
                    <div class="border-r border-[#E5E5E5] px-[16px] py-[7px] text-[13px] font-semibold text-[#1F2130]">Pihak Penerima</div>
                    <div class="px-[16px] py-[7px] text-[13px] text-[#555A63]">{{ distribution.penerima }}</div>
                </div>
                <div class="grid border-b border-[#E5E5E5]" style="grid-template-columns: 160px 1fr;">
                    <div class="border-r border-[#E5E5E5] px-[16px] py-[7px] text-[13px] font-semibold text-[#1F2130]">Sarana Distribusi</div>
                    <div class="px-[16px] py-[7px] text-[13px] text-[#555A63]">{{ distribution.sarana }}</div>
                </div>
                <div class="grid" style="grid-template-columns: 160px 1fr;">
                    <div class="border-r border-[#E5E5E5] px-[16px] py-[7px] text-[13px] font-semibold text-[#1F2130]">Keterangan</div>
                    <div class="px-[16px] py-[7px] text-[13px] text-[#555A63]">{{ distribution.keterangan || '-' }}</div>
                </div>
            </div>

        </div>
    </div>
</template>