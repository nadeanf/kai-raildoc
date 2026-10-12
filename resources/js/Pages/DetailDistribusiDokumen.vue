<script setup>
import { ref, computed, watch, onBeforeUnmount } from 'vue'

const props = defineProps({
    show: { type: Boolean, default: false },
    distribution: { type: Object, default: null },
})

const emit = defineEmits(['close'])

// Mendukung snake_case (file_url) maupun camelCase (fileUrl) dari backend
const fileUrl = computed(() => props.distribution?.file_url ?? props.distribution?.fileUrl ?? null)
const fileName = computed(() => props.distribution?.file_name ?? props.distribution?.fileName ?? null)

// ===== Preview file =====
const showPreview = ref(false)
const previewUrl = ref('')
const previewLoading = ref(false)
const previewError = ref('')

const fileExt = computed(() => {
    const source = fileName.value ?? fileUrl.value ?? ''
    return source.split('?')[0].split('.').pop().toLowerCase()
})

const isImage = computed(() => ['jpg', 'jpeg', 'png'].includes(fileExt.value))
const isPdf = computed(() => fileExt.value === 'pdf')
const canPreview = computed(() => isPdf.value || isImage.value)

const revokePreview = () => {
    if (previewUrl.value) {
        URL.revokeObjectURL(previewUrl.value)
        previewUrl.value = ''
    }
}

// File diambil ulang dengan fetch (tanpa cache), lalu ditampilkan lewat blob.
const loadPreview = async () => {
    revokePreview()
    previewError.value = ''

    if (!fileUrl.value || !canPreview.value) return

    previewLoading.value = true
    try {
        const res = await fetch(fileUrl.value, {
            cache: 'no-store',
            credentials: 'same-origin',
        })
        if (!res.ok) throw new Error(`Server membalas ${res.status} (${res.statusText || 'error'})`)

        let blob = await res.blob()
        if (isPdf.value) blob = new Blob([blob], { type: 'application/pdf' })

        // Modal sudah ditutup selagi file dimuat -> jangan simpan hasilnya
        if (!showPreview.value) return

        previewUrl.value = URL.createObjectURL(blob)
    } catch (e) {
        previewError.value = e?.message || 'File tidak bisa dimuat.'
    } finally {
        previewLoading.value = false
    }
}

const openPreview = () => {
    showPreview.value = true
    loadPreview()
}

const closePreview = () => {
    showPreview.value = false
    previewError.value = ''
    revokePreview()
}

// Tutup preview otomatis kalau modal detail ditutup / data distribusi berganti
watch(() => props.show, (val) => {
    if (!val) closePreview()
})
watch(() => props.distribution, () => {
    closePreview()
})

onBeforeUnmount(revokePreview)

const close = () => {
    closePreview()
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
                <div class="grid border-b border-[#E5E5E5]" style="grid-template-columns: 160px 1fr;">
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
                <div class="grid border-b border-[#E5E5E5]" style="grid-template-columns: 160px 1fr;">
                    <div class="border-r border-[#E5E5E5] px-[16px] py-[7px] text-[13px] font-semibold text-[#1F2130]">Keterangan</div>
                    <div class="px-[16px] py-[7px] text-[13px] text-[#555A63]">{{ distribution.keterangan || '-' }}</div>
                </div>

                <!-- File Dokumen -->
                <div class="grid" style="grid-template-columns: 160px minmax(0, 1fr);">
                    <div class="border-r border-[#E5E5E5] px-[16px] py-[7px] text-[13px] font-semibold text-[#1F2130]">File Dokumen</div>
                    <div class="flex min-w-0 items-center justify-between gap-[12px] px-[16px] py-[7px] text-[13px] text-[#555A63]">
                        <template v-if="fileUrl">
                            <span class="min-w-0 truncate" :title="fileName">{{ fileName || 'File terlampir' }}</span>
                            <button
                                type="button"
                                @click="openPreview"
                                class="h-[28px] shrink-0 rounded-[7px] bg-[#464995] px-[12px] text-[12px] font-semibold text-white transition hover:bg-[#5560ab]"
                            >
                                Lihat Preview
                            </button>
                        </template>
                        <span v-else class="text-[#8A8D95]">Belum ada file</span>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Modal Preview File -->
    <div
        v-if="show && distribution && showPreview && fileUrl"
        class="fixed inset-0 z-[60] flex items-center justify-center bg-black/50 backdrop-blur-sm"
        @click.self="closePreview"
    >
        <div class="flex h-[85vh] w-[820px] max-w-[95vw] flex-col rounded-[14px] bg-white px-[24px] py-[20px] shadow-lg">

            <div class="mb-[12px] flex items-center justify-between gap-[12px]">
                <h3 class="min-w-0 truncate text-[14px] font-bold text-[#1F2130]">
                    {{ fileName || 'Preview File' }}
                </h3>
                <div class="flex shrink-0 items-center gap-[14px]">
                    <button type="button" @click="closePreview" class="text-[#8A8D95] hover:text-[#1F2130]">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
                            <path d="M6 6L18 18M6 18L18 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                        </svg>
                    </button>
                </div>
            </div>

            <div class="min-h-0 flex-1 overflow-hidden rounded-[8px] border border-[#E5E5E5] bg-[#F5F5F5]">
                <!-- Memuat -->
                <div v-if="previewLoading" class="flex h-full w-full items-center justify-center">
                    <p class="text-[13px] text-[#555A63]">Memuat file...</p>
                </div>

                <!-- Gagal memuat -->
                <div
                    v-else-if="previewError"
                    class="flex h-full w-full flex-col items-center justify-center gap-[10px] px-[24px] text-center"
                >
                    <p class="text-[13px] font-semibold text-[#B3413B]">File tidak bisa ditampilkan</p>
                    <p class="text-[12px] text-[#555A63]">{{ previewError }}</p>
                    <button
                        type="button"
                        @click="loadPreview"
                        class="rounded-[7px] bg-[#464995] px-[16px] py-[8px] text-[12px] font-semibold text-white transition hover:bg-[#5560ab]"
                    >
                        Coba lagi
                    </button>
                </div>

                <!-- PDF -->
                <iframe
                    v-else-if="isPdf && previewUrl"
                    :src="previewUrl + '#navpanes=0&view=FitH'"
                    class="h-full w-full"
                    title="Preview PDF"
                ></iframe>

                <!-- Gambar -->
                <div
                    v-else-if="isImage && previewUrl"
                    class="flex h-full w-full items-center justify-center overflow-auto p-[12px]"
                >
                    <img :src="previewUrl" :alt="fileName" class="max-h-full max-w-full object-contain" />
                </div>

                <!-- Format lain (Word/Excel/PowerPoint) tidak bisa dipreview browser -->
                <div
                    v-else-if="!canPreview"
                    class="flex h-full w-full flex-col items-center justify-center gap-[10px] px-[24px] text-center"
                >
                    <p class="text-[13px] text-[#555A63]">
                        Preview belum tersedia untuk file .{{ fileExt }}.
                    </p>
                    <a
                        :href="fileUrl"
                        :download="fileName || ''"
                        class="rounded-[7px] bg-[#464995] px-[16px] py-[8px] text-[12px] font-semibold text-white transition hover:bg-[#5560ab]"
                    >
                        Unduh file
                    </a>
                </div>
            </div>

        </div>
    </div>
</template>