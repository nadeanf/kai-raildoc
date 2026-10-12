<script setup>
import { ref } from 'vue'
import { router } from '@inertiajs/vue3'

const props = defineProps({
    show: { type: Boolean, default: false },
})

const emit = defineEmits(['close', 'imported'])

const isDragging = ref(false)
const selectedFile = ref(null)
const fileInput = ref(null)

const allowedExtensions = ['xlsx', 'xls', 'csv']

const isValidFile = (file) => {
    if (!file) return false
    const ext = file.name.split('.').pop().toLowerCase()
    return allowedExtensions.includes(ext)
}

const handleFile = (file) => {
    if (!isValidFile(file)) {
        alert('File harus berformat .xlsx, .xls, atau .csv')
        return
    }
    selectedFile.value = file
}

const onDrop = (event) => {
    isDragging.value = false
    const file = event.dataTransfer.files[0]
    if (file) handleFile(file)
}

const onDragOver = () => {
    isDragging.value = true
}

const onDragLeave = () => {
    isDragging.value = false
}

const openBrowse = () => {
    fileInput.value.click()
}

const onFileChange = (event) => {
    const file = event.target.files[0]
    if (file) handleFile(file)
}

const removeFile = () => {
    selectedFile.value = null
    if (fileInput.value) fileInput.value.value = ''
}

const downloadTemplate = () => {
    window.location.href = '/pengaturan-template'
}

const isSubmitting = ref(false)
const errorMessage = ref('')

const submitImport = () => {
    if (!selectedFile.value) {
        errorMessage.value = 'Pilih file terlebih dahulu.'
        return
    }

    errorMessage.value = ''

    const formData = new FormData()
    formData.append('file', selectedFile.value)

    isSubmitting.value = true

    router.post('/pengaturan-import', formData, {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => {
            emit('imported')
            closeModal()
        },
        onError: (errors) => {
            if (Array.isArray(errors.file)) {
                errorMessage.value = errors.file.slice(0, 3).join(' | ')
            } else {
                errorMessage.value = errors.file ?? 'Gagal mengimpor file. Coba lagi.'
            }
        },
        onFinish: () => {
            isSubmitting.value = false
        },
    })
}

const closeModal = () => {
    selectedFile.value = null
    errorMessage.value = ''
    if (fileInput.value) fileInput.value.value = ''
    emit('close')
}
</script>

<template>
    <div
        v-if="show"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 px-[16px]"
    >
        <div class="w-full max-w-[520px] rounded-[14px] bg-white p-[26px]">

            <!-- Header -->
            <div class="flex items-start justify-between">
                <div>
                    <h2 class="text-[18px] font-bold text-[#2B2E36]">Import Data Pengaturan Masa Retensi</h2>
                    <p class="mt-[4px] text-[13px] text-[#7B7F89]">Unggah file excel anda disini untuk melakukan import data.</p>
                </div>

                <button type="button" @click="closeModal" class="text-[#8A8D97] hover:text-[#555]">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
                        <path d="M6 6L18 18M18 6L6 18" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                    </svg>
                </button>
            </div>

            <div class="mt-[18px] border-t border-[#EDEDED]"></div>

            <!-- Download Template -->
            <div class="mt-[18px] flex items-center gap-[12px] flex-wrap">
                <button
                    type="button"
                    @click="downloadTemplate"
                    class="h-[38px] px-[16px] rounded-[8px] bg-[#22C55E] text-white text-[13px] font-semibold flex items-center gap-[7px]"
                >
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none">
                        <path
                            d="M6 3H14L19 8V21H6C4.89543 21 4 20.1046 4 19V5C4 3.89543 4.89543 3 6 3Z"
                            stroke="white"
                            stroke-width="1.7"
                            stroke-linejoin="round"
                        />
                        <path d="M14 3V8H19" stroke="white" stroke-width="1.7" stroke-linejoin="round" />
                    </svg>
                    Download Template
                </button>

                <span class="text-[12px] italic text-[#7B7F89]">
                    *Download template ini untuk import data pengaturan masa retensi.
                </span>
            </div>

            <!-- File Data -->
            <div class="mt-[20px]">
                <p class="text-[13px] font-semibold text-[#2B2E36] mb-[8px]">File Data</p>

                <div
                    @click="openBrowse"
                    @drop.prevent="onDrop"
                    @dragover.prevent="onDragOver"
                    @dragleave.prevent="onDragLeave"
                    :class="[
                        'h-[170px] rounded-[10px] border-2 border-dashed flex items-center justify-center text-center px-[16px] transition-colors cursor-pointer',
                        isDragging ? 'border-[#464995] bg-[#F5F5FA]' : 'border-[#D8D8DE] bg-white'
                    ]"
                >
                    <div v-if="!selectedFile" class="text-[13px] text-[#9A9DA6]">
                        Drag &amp; Drop Files Here ....
                    </div>

                    <div v-else class="flex items-center gap-[10px] text-[13px] text-[#2B2E36]">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
                            <path
                                d="M6 3H14L19 8V21H6C4.89543 21 4 20.1046 4 19V5C4 3.89543 4.89543 3 6 3Z"
                                stroke="#464995"
                                stroke-width="1.7"
                                stroke-linejoin="round"
                            />
                            <path d="M14 3V8H19" stroke="#464995" stroke-width="1.7" stroke-linejoin="round" />
                        </svg>
                        <span class="font-medium">{{ selectedFile.name }}</span>
                        <button type="button" @click.stop="removeFile" class="text-[#EF4444] hover:underline text-[12px]">
                            Hapus
                        </button>
                    </div>
                </div>

                <input
                    ref="fileInput"
                    type="file"
                    accept=".xlsx,.xls,.csv"
                    class="hidden"
                    @change="onFileChange"
                />

                <p v-if="errorMessage" class="mt-[8px] text-[12px] text-[#EF4444]">
                    {{ errorMessage }}
                </p>
            </div>

            <!-- Browse -->
            <button
                type="button"
                @click="openBrowse"
                class="mt-[14px] w-full h-[42px] rounded-[9px] bg-[#464995] text-white text-[13px] font-semibold flex items-center justify-center gap-[8px]"
            >
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none">
                    <path
                        d="M3 7C3 5.89543 3.89543 5 5 5H9L11 7H19C20.1046 7 21 7.89543 21 9V17C21 18.1046 20.1046 19 19 19H5C3.89543 19 3 18.1046 3 17V7Z"
                        stroke="white"
                        stroke-width="1.7"
                        stroke-linejoin="round"
                    />
                </svg>
                Browse ...
            </button>

            <!-- Import -->
            <div class="mt-[16px] flex justify-end">
                <button
                    type="button"
                    @click="submitImport"
                    :disabled="isSubmitting"
                    class="h-[40px] px-[20px] rounded-[9px] bg-[#464995] text-white text-[13px] font-semibold flex items-center gap-[8px] disabled:opacity-60"
                >
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none">
                        <path
                            d="M6 3H14L19 8V21H6C4.89543 21 4 20.1046 4 19V5C4 3.89543 4.89543 3 6 3Z"
                            stroke="white"
                            stroke-width="1.7"
                            stroke-linejoin="round"
                        />
                        <path d="M14 3V8H19" stroke="white" stroke-width="1.7" stroke-linejoin="round" />
                    </svg>
                    {{ isSubmitting ? 'Mengimport...' : 'Import' }}
                </button>
            </div>

        </div>
    </div>
</template>
