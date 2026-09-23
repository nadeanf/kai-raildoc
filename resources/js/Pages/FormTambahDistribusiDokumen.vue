<script setup>
import { ref, watch } from 'vue'
import { useForm } from '@inertiajs/vue3'

const props = defineProps({
    show: { type: Boolean, default: false },
    distribution: { type: Object, default: null }, // isi kalau mode edit
    //documents: { type: Array, default: () => [] }, // daftar dokumen buat dropdown "Nama Informasi/Dokumen"
})

const emit = defineEmits(['close', 'saved'])

const isEdit = ref(false)

const form = useForm({
    tanggal: '',
    document_id: '',
    jenis_informasi: '',
    nama_informasi_dokumen: '',
    kategori: '',
    pelaksana_distribusi: '',
    pihak_pengguna_penerima: '',
    sarana_media_distribusi: '',
    keterangan: '',
})

const jenisInformasiOptions = ['Hardcopy', 'Softcopy']
const kategoriOptions = ['Umum', 'Terbatas', 'Rahasia']
const saranaOptions = ['Email', 'Kurir', 'Penyerahan Langsung']

const showJenisInformasi = ref(false)
const showKategori = ref(false)
const showSarana = ref(false)

watch(() => props.show, (val) => {
    if (val) {
        if (props.distribution) {
            isEdit.value = true
            form.tanggal = props.distribution.tanggal_raw ?? props.distribution.tanggal
            form.jenis_informasi = props.distribution.jenis_informasi ?? props.distribution.jenis
            form.nama_informasi_dokumen = props.distribution.nama_informasi_dokumen ?? props.distribution.nama_dokumen ?? props.distribution.nama
            form.kategori = props.distribution.kategori ?? ''
            form.pelaksana_distribusi = props.distribution.pelaksana_distribusi ?? props.distribution.pelaksana
            form.pihak_pengguna_penerima = props.distribution.pihak_pengguna_penerima ?? props.distribution.penerima
            form.sarana_media_distribusi = props.distribution.sarana_media_distribusi ?? props.distribution.sarana
            form.keterangan = props.distribution.keterangan
            form.document_id = props.distribution.document_id
        } else {
            isEdit.value = false
            form.reset()
        }
    }
})

const selectJenisInformasi = (value) => {
    form.jenis_informasi = value
    showJenisInformasi.value = false
}

const selectKategori = (value) => {
    form.kategori = value
    showKategori.value = false
}

const selectSarana = (value) => {
    form.sarana_media_distribusi = value
    showSarana.value = false
}

const close = () => {
    form.clearErrors()
    emit('close')
}

const submit = () => {
    if (isEdit.value) {
        form.put(`/distribusi/${props.distribution.id_distribusi ?? props.distribution.id}`, {
            preserveScroll: true,
            onSuccess: () => emit('saved'),
        })
    } else {
        form.post('/distribusi', {
            preserveScroll: true,
            onSuccess: () => {
                form.reset()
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
        <div class="w-[460px] rounded-[14px] bg-white px-[36px] py-[32px] shadow-lg">

            <h2 class="mb-[20px] text-[16px] font-bold text-[#1F2130]">
                {{ isEdit ? 'Edit Distribusi' : 'Tambah Distribusi' }}
            </h2>

            <form @submit.prevent="submit" class="flex flex-col gap-[16px]">

                <!-- Tanggal Distribusi / Jenis Informasi -->
                <div class="grid grid-cols-2 gap-[16px]">

                    <div>
                        <label class="text-[12px] font-semibold text-[#1F2130]">Tanggal Distribusi</label>
                        <input
                            v-model="form.tanggal"
                            type="date"
                            class="mt-[6px] h-[38px] w-full rounded-[7px] border border-[#DCDCDC] bg-[#F5F5F5] px-[12px] text-[12px] outline-none focus:border-[#464995]"
                        />
                        <p v-if="form.errors.tanggal" class="mt-[4px] text-[10px] text-red-500">{{ form.errors.tanggal }}</p>
                    </div>

                    <div>
                        <label class="text-[12px] font-semibold text-[#1F2130]">Jenis Informasi</label>
                        <div class="relative mt-[6px]">
                            <button
                                type="button"
                                @click="showJenisInformasi = !showJenisInformasi"
                                class="flex h-[38px] w-full items-center justify-between rounded-[7px] border border-[#DCDCDC] bg-[#F5F5F5] px-[12px] text-[12px] text-[#555A63]"
                            >
                                <span>{{ form.jenis_informasi || 'Pilih jenis' }}</span>
                                <svg width="10" height="6" viewBox="0 0 8 5" fill="none">
                                    <path d="M1 1L4 4L7 1" stroke="#777" stroke-width="1" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </button>
                            <div
                                v-if="showJenisInformasi"
                                class="absolute top-[42px] left-0 z-20 w-full rounded-[7px] border border-[#DCDCDC] bg-white shadow-sm"
                            >
                                <button
                                    v-for="option in jenisInformasiOptions"
                                    :key="option"
                                    type="button"
                                    @click="selectJenisInformasi(option)"
                                    class="block w-full px-[12px] py-[8px] text-left text-[12px] hover:bg-[#F5F5FA]"
                                >
                                    {{ option }}
                                </button>
                            </div>
                        </div>
                        <p v-if="form.errors.jenis_informasi" class="mt-[4px] text-[10px] text-red-500">{{ form.errors.jenis_informasi }}</p>
                    </div>

                </div>

                <!-- Nama Informasi / Dokumen -->
                <div>
                    <label class="text-[12px] font-semibold text-[#1F2130]">Nama Informasi / Dokumen</label>
                    <input
                        v-model="form.nama_informasi_dokumen"
                        type="text"
                        class="mt-[6px] h-[38px] w-full rounded-[7px] border border-[#DCDCDC] bg-[#F5F5F5] px-[12px] text-[12px] outline-none focus:border-[#464995]"
                    />
                    <p v-if="form.errors.nama_informasi_dokumen" class="mt-[4px] text-[10px] text-red-500">
                        {{ form.errors.nama_informasi_dokumen }}
                    </p>
                </div>

                <!-- Kategori -->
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

                <!-- Pelaksana Distribusi -->
                <div>
                    <label class="text-[12px] font-semibold text-[#1F2130]">Pelaksana Distribusi</label>
                    <input
                        v-model="form.pelaksana_distribusi"
                        type="text"
                        class="mt-[6px] h-[38px] w-full rounded-[7px] border border-[#DCDCDC] bg-[#F5F5F5] px-[12px] text-[12px] outline-none focus:border-[#464995]"
                    />
                    <p v-if="form.errors.pelaksana_distribusi" class="mt-[4px] text-[10px] text-red-500">{{ form.errors.pelaksana_distribusi }}</p>
                </div>

                <!-- Pihak Pengguna / Penerima -->
                <div>
                    <label class="text-[12px] font-semibold text-[#1F2130]">Pihak Pengguna / Penerima</label>
                    <input
                        v-model="form.pihak_pengguna_penerima"
                        type="text"
                        class="mt-[6px] h-[38px] w-full rounded-[7px] border border-[#DCDCDC] bg-[#F5F5F5] px-[12px] text-[12px] outline-none focus:border-[#464995]"
                    />
                    <p v-if="form.errors.pihak_pengguna_penerima" class="mt-[4px] text-[10px] text-red-500">{{ form.errors.pihak_pengguna_penerima }}</p>
                </div>

                <!-- Sarana/Media Distribusi / Keterangan -->
                <div class="grid grid-cols-2 gap-[16px]">

                    <div>
                        <label class="text-[12px] font-semibold text-[#1F2130]">Sarana / Media Distribusi</label>
                        <div class="relative mt-[6px]">
                            <button
                                type="button"
                                @click="showSarana = !showSarana"
                                class="flex h-[38px] w-full items-center justify-between rounded-[7px] border border-[#DCDCDC] bg-[#F5F5F5] px-[12px] text-[12px] text-[#555A63]"
                            >
                                <span>{{ form.sarana_media_distribusi || 'Pilih sarana' }}</span>
                                <svg width="10" height="6" viewBox="0 0 8 5" fill="none">
                                    <path d="M1 1L4 4L7 1" stroke="#777" stroke-width="1" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </button>
                            <div
                                v-if="showSarana"
                                class="absolute top-[42px] left-0 z-20 w-full rounded-[7px] border border-[#DCDCDC] bg-white shadow-sm"
                            >
                                <button
                                    v-for="option in saranaOptions"
                                    :key="option"
                                    type="button"
                                    @click="selectSarana(option)"
                                    class="block w-full px-[12px] py-[8px] text-left text-[12px] hover:bg-[#F5F5FA]"
                                >
                                    {{ option }}
                                </button>
                            </div>
                        </div>
                        <p v-if="form.errors.sarana_media_distribusi" class="mt-[4px] text-[10px] text-red-500">{{ form.errors.sarana_media_distribusi }}</p>
                    </div>

                    <div>
                        <label class="text-[12px] font-semibold text-[#1F2130]">Keterangan</label>
                        <input
                            v-model="form.keterangan"
                            type="text"
                            class="mt-[6px] h-[38px] w-full rounded-[7px] border border-[#DCDCDC] bg-[#F5F5F5] px-[12px] text-[12px] outline-none focus:border-[#464995]"
                        />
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