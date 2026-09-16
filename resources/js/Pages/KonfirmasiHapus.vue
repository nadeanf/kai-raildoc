<script setup>
defineProps({
    show: { type: Boolean, default: false },
    title: { type: String, default: 'Konfirmasi Hapus' },
    message: { type: String, default: 'Yakin mau hapus arsip ini?' },
})

const emit = defineEmits(['cancel', 'confirm'])
</script>

<template>
    <div
        v-if="show"
        class="fixed inset-0 z-[60] flex items-center justify-center bg-black/30 backdrop-blur-sm"
    >
        <div class="w-[360px] rounded-[14px] bg-white px-[32px] py-[28px] shadow-lg">

            <h2 class="text-[16px] font-bold text-[#1F2130]">
                {{ title }}
            </h2>

            <p class="mt-[10px] text-[13px] text-[#555A63]">
                {{ message }}
            </p>

            <div class="mt-[24px] flex justify-end gap-[10px]">
                <button
                    type="button"
                    @click="emit('cancel')"
                    class="h-[36px] w-[80px] rounded-[7px] bg-[#E4E4E7] text-[12px] font-semibold text-[#3F3F46] hover:bg-[#d8d8dc] transition"
                >
                    Batal
                </button>
                <button
                    type="button"
                    @click="emit('confirm')"
                    class="h-[36px] w-[80px] rounded-[7px] bg-[#EF4444] text-[12px] font-semibold text-white hover:bg-[#dc3737] transition"
                >
                    Hapus
                </button>
            </div>

        </div>
    </div>
</template>