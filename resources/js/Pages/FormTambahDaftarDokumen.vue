<script setup>
import { ref, watch } from 'vue'
import { useForm } from '@inertiajs/vue3'

const props = defineProps({
    show: { type: Boolean, default: false },
    document: { type: Object, default: null }, // isi kalau mode edit
    retentionDefaults: { type: Object, default: () => ({}) },
    retentionRules: { type: Array, default: () => [] },
})

const emit = defineEmits(['close', 'saved'])

const isEdit = ref(false)

const form = useForm({
    nomor: '',
    nama: '',
    kategori: 'Umum',
    ruang_lingkup: 'Internal',
    jenis: '',
    tanggal_rilis: '',
    klasifikasi: '',
    status: '',
    versi: '',
    masa_retensi: '',
})

const kategoriOptions = ['Umum', 'Terbatas', 'Rahasia']
const jenisOptions = ['Hardcopy', 'Softcopy']
const statusOptions = ['Aktif', 'Tidak Aktif']

const showKategori = ref(false)
const showJenis = ref(false)
const showStatus = ref(false)

const getSuggestedRetentionYears = (kategori, klasifikasi = '') => {
    if (!kategori) return 5
    if (klasifikasi && props.retentionRules && props.retentionRules.length > 0) {
        const found = props.retentionRules.find(r => 
            r.kategori === kategori && 
            r.klasifikasi && 
            r.klasifikasi.toLowerCase() === klasifikasi.trim().toLowerCase()
        )
        if (found) return found.tahun
    }
    if (props.retentionDefaults && props.retentionDefaults[kategori] !== undefined) {
        return props.retentionDefaults[kategori]
    }
    const fallback = { Umum: 5, Terbatas: 3, Rahasia: 10 }
    return fallback[kategori] ?? 5
}

watch(() => props.show, (val) => {
    if (val) {
        if (props.document) {
            isEdit.value = true
            form.nomor = props.document.nomor
            form.nama = props.document.nama
            form.kategori = props.document.kategori || 'Umum'
            form.ruang_lingkup = props.document.ruang_lingkup ?? props.document.lingkup ?? 'Internal'
            form.jenis = props.document.jenis
            form.tanggal_rilis = props.document.tanggal_rilis
            form.klasifikasi = props.document.klasifikasi
            form.status = props.document.status
            form.versi = props.document.versi
            form.masa_retensi = props.document.masa_retensi ?? props.document.retensi ?? `${getSuggestedRetentionYears(form.kategori, form.klasifikasi)} Tahun`
        } else {
            isEdit.value = false
            form.reset()
            form.ruang_lingkup = 'Internal'
            form.kategori = 'Umum'
            form.masa_retensi = `${getSuggestedRetentionYears('Umum')} Tahun`
        }
    }
})

const selectKategori = (value) => {
    form.kategori = value
    showKategori.value = false
    if (!isEdit.value || !form.masa_retensi) {
        form.masa_retensi = `${getSuggestedRetentionYears(value, form.klasifikasi)} Tahun`
    }
}

const selectJenis = (value) => {
    form.jenis = value
    showJenis.value = false
}

const selectStatus = (value) => {
    form.status = value
    showStatus.value = false
}

const close = () => {
    form.clearErrors()
    emit('close')
}

const submit = () => {
    if (form.masa_retensi && !form.masa_retensi.toLowerCase().includes('tahun')) {
        form.masa_retensi = `${form.masa_retensi.trim()} Tahun`
    }

    if (isEdit.value) {
        form.put(`/dokumen/${props.document.id_dokumen ?? props.document.id}`, {
            preserveScroll: true,
            onSuccess: () => emit('saved'),
        })
    } else {
        form.post('/dokumen', {
            preserveScroll: true,
            onSuccess: () => {
                form.reset()
                form.ruang_lingkup = 'Internal'
                emit('saved')
            },
        })
    }
}
</script>

<template>
    <div
        v-if="show"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/30 backdrop-blur-sm"
    >
        <div class="w-[440px] rounded-[14px] bg-white px-[36px] py-[32px] shadow-lg">

            <h2 class="mb-[20px] text-[16px] font-bold text-[#1F2130]">
                {{ isEdit ? 'Edit Dokumen' : 'Tambah Dokumen' }}
            </h2>

            <form @submit.prevent="submit" class="flex flex-col gap-[16px]">

                <!-- Nomor -->
                <div>
                    <label class="text-[12px] font-semibold text-[#1F2130]">Nomor</label>
                    <input
                        v-model="form.nomor"
                        type="text"
                        class="mt-[6px] h-[38px] w-full rounded-[7px] border border-[#DCDCDC] bg-[#F5F5F5] px-[12px] text-[12px] outline-none focus:border-[#464995]"
                    />
                    <p v-if="form.errors.nomor" class="mt-[4px] text-[10px] text-red-500">{{ form.errors.nomor }}</p>
                </div>

                <!-- Nama -->
                <div>
                    <label class="text-[12px] font-semibold text-[#1F2130]">Nama</label>
                    <input
                        v-model="form.nama"
                        type="text"
                        class="mt-[6px] h-[38px] w-full rounded-[7px] border border-[#DCDCDC] bg-[#F5F5F5] px-[12px] text-[12px] outline-none focus:border-[#464995]"
                    />
                    <p v-if="form.errors.nama" class="mt-[4px] text-[10px] text-red-500">{{ form.errors.nama }}</p>
                </div>

                <!-- Kategori / Ruang Lingkup -->
                <div class="grid grid-cols-2 gap-[16px]">

                    <div>
                        <label class="text-[12px] font-semibold text-[#1F2130]">Kategori</label>
                        <div class="relative mt-[6px]">
                            <button
                                type="button"
                                @click="showKategori = !showKategori"
                                class="flex h-[38px] w-full items-center justify-between rounded-[7px] border border-[#DCDCDC] bg-[#F5F5F5] px-[12px] text-[12px] text-[#555A63]"
                            >
                                <span>{{ form.kategori || 'Pilih kategori' }}</span>
                                <svg width="10" height="6" viewBox="0 0 8 5" fill="none">
                                    <path d="M1 1L4 4L7 1" stroke="#777" stroke-width="1" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </button>
                            <div
                                v-if="showKategori"
                                class="absolute top-[42px] left-0 z-20 w-full rounded-[7px] border border-[#DCDCDC] bg-white shadow-sm"
                            >
                                <button
                                    v-for="option in kategoriOptions"
                                    :key="option"
                                    type="button"
                                    @click="selectKategori(option)"
                                    class="block w-full px-[12px] py-[8px] text-left text-[12px] hover:bg-[#F5F5FA]"
                                >
                                    {{ option }}
                                </button>
                            </div>
                        </div>
                        <p v-if="form.errors.kategori" class="mt-[4px] text-[10px] text-red-500">{{ form.errors.kategori }}</p>
                    </div>

                    <div>
                        <label class="text-[12px] font-semibold text-[#1F2130]">Ruang Lingkup</label>
                        <div class="mt-[12px] flex items-center gap-[20px]">
                            <label class="flex items-center gap-[6px] text-[12px] text-[#555A63]">
                                <input type="radio" value="Internal" v-model="form.ruang_lingkup" />
                                Internal
                            </label>
                            <label class="flex items-center gap-[6px] text-[12px] text-[#555A63]">
                                <input type="radio" value="Eksternal" v-model="form.ruang_lingkup" />
                                Eksternal
                            </label>
                        </div>
                    </div>

                </div>

                <!-- Jenis / Tanggal Rilis -->
                <div class="grid grid-cols-2 gap-[16px]">

                    <div>
                        <label class="text-[12px] font-semibold text-[#1F2130]">Jenis</label>
                        <div class="relative mt-[6px]">
                            <button
                                type="button"
                                @click="showJenis = !showJenis"
                                class="flex h-[38px] w-full items-center justify-between rounded-[7px] border border-[#DCDCDC] bg-[#F5F5F5] px-[12px] text-[12px] text-[#555A63]"
                            >
                                <span>{{ form.jenis || 'Pilih jenis' }}</span>
                                <svg width="10" height="6" viewBox="0 0 8 5" fill="none">
                                    <path d="M1 1L4 4L7 1" stroke="#777" stroke-width="1" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </button>
                            <div
                                v-if="showJenis"
                                class="absolute top-[42px] left-0 z-20 w-full rounded-[7px] border border-[#DCDCDC] bg-white shadow-sm"
                            >
                                <button
                                    v-for="option in jenisOptions"
                                    :key="option"
                                    type="button"
                                    @click="selectJenis(option)"
                                    class="block w-full px-[12px] py-[8px] text-left text-[12px] hover:bg-[#F5F5FA]"
                                >
                                    {{ option }}
                                </button>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="text-[12px] font-semibold text-[#1F2130]">Tanggal Rilis</label>
                        <input
                            v-model="form.tanggal_rilis"
                            type="date"
                            class="mt-[6px] h-[38px] w-full rounded-[7px] border border-[#DCDCDC] bg-[#F5F5F5] px-[12px] text-[12px] outline-none focus:border-[#464995]"
                        />
                    </div>

                </div>

                <!-- Klasifikasi / Status -->
                <div class="grid grid-cols-2 gap-[16px]">

                    <div>
                        <label class="text-[12px] font-semibold text-[#1F2130]">Klasifikasi</label>
                        <input
                            v-model="form.klasifikasi"
                            type="text"
                            class="mt-[6px] h-[38px] w-full rounded-[7px] border border-[#DCDCDC] bg-[#F5F5F5] px-[12px] text-[12px] outline-none focus:border-[#464995]"
                        />
                    </div>

                    <div>
                        <label class="text-[12px] font-semibold text-[#1F2130]">Status</label>
                        <div class="relative mt-[6px]">
                            <button
                                type="button"
                                @click="showStatus = !showStatus"
                                class="flex h-[38px] w-full items-center justify-between rounded-[7px] border border-[#DCDCDC] bg-[#F5F5F5] px-[12px] text-[12px] text-[#555A63]"
                            >
                                <span>{{ form.status || 'Pilih status' }}</span>
                                <svg width="10" height="6" viewBox="0 0 8 5" fill="none">
                                    <path d="M1 1L4 4L7 1" stroke="#777" stroke-width="1" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </button>
                            <div
                                v-if="showStatus"
                                class="absolute top-[42px] left-0 z-20 w-full rounded-[7px] border border-[#DCDCDC] bg-white shadow-sm"
                            >
                                <button
                                    v-for="option in statusOptions"
                                    :key="option"
                                    type="button"
                                    @click="selectStatus(option)"
                                    class="block w-full px-[12px] py-[8px] text-left text-[12px] hover:bg-[#F5F5FA]"
                                >
                                    {{ option }}
                                </button>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Versi / Masa Retensi -->
                <div class="grid grid-cols-2 gap-[16px]">

                    <div>
                        <label class="text-[12px] font-semibold text-[#1F2130]">Versi</label>
                        <input
                            v-model="form.versi"
                            type="text"
                            class="mt-[6px] h-[38px] w-full rounded-[7px] border border-[#DCDCDC] bg-[#F5F5F5] px-[12px] text-[12px] outline-none focus:border-[#464995]"
                        />
                    </div>

                    <div>
                        <label class="text-[12px] font-semibold text-[#1F2130]">Masa Retensi (Tahun)</label>
                        <input
                            v-model="form.masa_retensi"
                            type="text"
                            placeholder="cth. 5 Tahun"
                            class="mt-[6px] h-[38px] w-full rounded-[7px] border border-[#DCDCDC] bg-[#F5F5F5] px-[12px] text-[12px] outline-none focus:border-[#464995]"
                        />
                        <p v-if="form.errors.masa_retensi" class="mt-[4px] text-[10px] text-red-500">{{ form.errors.masa_retensi }}</p>
                    </div>

                </div>

                <!-- Action buttons -->
                <div class="mt-[8px] flex justify-end gap-[10px]">
                    <button
                        type="button"
                        @click="close"
                        class="h-[36px] w-[90px] rounded-[7px] bg-[#B3413B] text-[12px] font-semibold text-white hover:bg-[#c04d47] transition"
                    >
                        Batal
                    </button>
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="h-[36px] w-[90px] rounded-[7px] bg-[#464995] text-[12px] font-semibold text-white hover:bg-[#5560ab] transition disabled:opacity-60"
                    >
                        Simpan
                    </button>
                </div>

            </form>
        </div>
    </div>
</template>