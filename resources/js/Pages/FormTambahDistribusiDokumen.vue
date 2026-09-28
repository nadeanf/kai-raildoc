<script setup>
import { ref, computed, watch } from 'vue'
import { useForm } from '@inertiajs/vue3'

const props = defineProps({
    show: { type: Boolean, default: false },
    distribution: { type: Object, default: null }, // isi kalau mode edit
    documents: { type: Array, default: () => [] }, // daftar dokumen buat pencarian
})

const emit = defineEmits(['close', 'saved'])

const isEdit = ref(false)
const searchNomorOpen = ref(false)
const searchNamaOpen = ref(false)

const form = useForm({
    tanggal: '',
    document_id: '',
    nomor_dokumen: '',
    nama_informasi_dokumen: '',
    kategori: '',
    jenis_informasi: '',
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

const filteredByNomor = computed(() => {
    const q = (form.nomor_dokumen || '').toLowerCase().trim()
    if (!q) return props.documents.slice(0, 8)
    return props.documents.filter(d =>
        (d.nomor && d.nomor.toLowerCase().includes(q)) ||
        (d.nama && d.nama.toLowerCase().includes(q))
    ).slice(0, 8)
})

const filteredByNama = computed(() => {
    const q = (form.nama_informasi_dokumen || '').toLowerCase().trim()
    if (!q) return props.documents.slice(0, 8)
    return props.documents.filter(d =>
        (d.nama && d.nama.toLowerCase().includes(q)) ||
        (d.nomor && d.nomor.toLowerCase().includes(q))
    ).slice(0, 8)
})

const selectDocument = (doc) => {
    form.document_id = doc.id
    form.nomor_dokumen = doc.nomor || ''
    form.nama_informasi_dokumen = doc.nama || ''
    form.kategori = doc.kategori || ''
    searchNomorOpen.value = false
    searchNamaOpen.value = false
}

const onNomorInput = () => {
    searchNomorOpen.value = true
    searchNamaOpen.value = false
    const match = props.documents.find(d =>
        d.nomor && d.nomor.trim().toLowerCase() === form.nomor_dokumen.trim().toLowerCase()
    )
    if (match) {
        form.document_id = match.id
        form.nama_informasi_dokumen = match.nama || ''
        form.kategori = match.kategori || ''
    }
}

const onNamaInput = () => {
    searchNamaOpen.value = true
    searchNomorOpen.value = false
    const match = props.documents.find(d =>
        d.nama && d.nama.trim().toLowerCase() === form.nama_informasi_dokumen.trim().toLowerCase()
    )
    if (match) {
        form.document_id = match.id
        form.nomor_dokumen = match.nomor || ''
        form.kategori = match.kategori || ''
    }
}

const closeDropdowns = () => {
    searchNomorOpen.value = false
    searchNamaOpen.value = false
    showJenisInformasi.value = false
    showKategori.value = false
    showSarana.value = false
}

watch(() => props.show, (val) => {
    if (val) {
        closeDropdowns()
        if (props.distribution && (props.distribution.id || props.distribution.id_distribusi)) {
            isEdit.value = true
            form.tanggal = props.distribution.tanggal_raw ?? props.distribution.tanggal
            form.document_id = props.distribution.document_id
            form.nomor_dokumen = props.distribution.nomor_dokumen ?? props.distribution.nomor ?? ''
            form.nama_informasi_dokumen = props.distribution.nama_informasi_dokumen ?? props.distribution.nama_dokumen ?? props.distribution.nama ?? ''
            form.kategori = props.distribution.kategori ?? ''
            form.jenis_informasi = props.distribution.jenis_informasi ?? props.distribution.jenis ?? ''
            form.pelaksana_distribusi = props.distribution.pelaksana_distribusi ?? props.distribution.pelaksana ?? ''
            form.pihak_pengguna_penerima = props.distribution.pihak_pengguna_penerima ?? props.distribution.penerima ?? ''
            form.sarana_media_distribusi = props.distribution.sarana_media_distribusi ?? props.distribution.sarana ?? ''
            form.keterangan = props.distribution.keterangan ?? ''

            if (form.document_id && (!form.nomor_dokumen || !form.nama_informasi_dokumen)) {
                const match = props.documents.find(d => String(d.id) === String(form.document_id))
                if (match) {
                    if (!form.nomor_dokumen) form.nomor_dokumen = match.nomor
                    if (!form.nama_informasi_dokumen) form.nama_informasi_dokumen = match.nama
                    if (!form.kategori) form.kategori = match.kategori
                }
            }
        } else if (props.distribution) {
            isEdit.value = false
            form.reset()
            form.tanggal = props.distribution.tanggal || new Date().toISOString().split('T')[0]
            form.document_id = props.distribution.document_id || ''
            form.nomor_dokumen = props.distribution.nomor_dokumen ?? props.distribution.nomor ?? ''
            form.nama_informasi_dokumen = props.distribution.nama_informasi_dokumen ?? props.distribution.nama_dokumen ?? props.distribution.nama ?? ''
            form.kategori = props.distribution.kategori ?? ''
            form.jenis_informasi = props.distribution.jenis_informasi ?? props.distribution.jenis ?? ''
            form.pelaksana_distribusi = props.distribution.pelaksana_distribusi ?? props.distribution.pelaksana ?? ''
            form.pihak_pengguna_penerima = props.distribution.pihak_pengguna_penerima ?? props.distribution.penerima ?? ''
            form.sarana_media_distribusi = props.distribution.sarana_media_distribusi ?? props.distribution.sarana ?? ''
            form.keterangan = props.distribution.keterangan ?? ''
        } else {
            isEdit.value = false
            form.reset()
            form.tanggal = new Date().toISOString().split('T')[0]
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
    closeDropdowns()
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
        @click.self="closeDropdowns"
    >
        <div class="w-[480px] max-h-[92vh] overflow-y-auto rounded-[14px] bg-white px-[36px] py-[30px] shadow-lg">

            <div class="mb-[18px] flex items-center justify-between">
                <h2 class="text-[16px] font-bold text-[#1F2130]">
                    {{ isEdit ? 'Edit Distribusi' : 'Tambah Distribusi' }}
                </h2>
                <button
                    type="button"
                    @click="close"
                    class="text-[#8A8D95] hover:text-[#1F2130] transition"
                >
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
                        <path d="M6 6L18 18M6 18L18 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                    </svg>
                </button>
            </div>

            <form @submit.prevent="submit" class="flex flex-col gap-[14px]">

                <!-- Tanggal Distribusi / Jenis Informasi -->
                <div class="grid grid-cols-2 gap-[14px]">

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

                <!-- Nomor Dokumen (Searchable) -->
                <div>
                    <div class="flex items-center justify-between">
                        <label class="text-[12px] font-semibold text-[#1F2130]">Nomor Dokumen</label>
                        <span class="text-[11px] text-[#8A8D95]">Pilih/isi otomatis</span>
                    </div>
                    <div class="relative mt-[6px]">
                        <div class="relative flex items-center">
                            <input
                                v-model="form.nomor_dokumen"
                                type="text"
                                placeholder="Cari atau masukkan nomor dokumen..."
                                @input="onNomorInput"
                                @focus="searchNomorOpen = true; searchNamaOpen = false"
                                class="h-[38px] w-full rounded-[7px] border border-[#DCDCDC] bg-[#F5F5F5] pl-[12px] pr-[36px] text-[12px] outline-none focus:border-[#464995]"
                            />
                            <button
                                type="button"
                                @click="searchNomorOpen = !searchNomorOpen"
                                class="absolute right-[10px] text-[#777] hover:text-[#464995] transition"
                                title="Cari Dokumen"
                            >
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                                    <circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="1.8" />
                                    <path d="M20 20L16 16" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                                </svg>
                            </button>
                        </div>

                        <!-- Dropdown hasil pencarian nomor -->
                        <div
                            v-if="searchNomorOpen && filteredByNomor.length > 0"
                            class="absolute top-[42px] left-0 z-30 max-h-[190px] w-full overflow-y-auto rounded-[7px] border border-[#DCDCDC] bg-white shadow-lg"
                        >
                            <div
                                v-for="doc in filteredByNomor"
                                :key="doc.id"
                                @mousedown.prevent="selectDocument(doc)"
                                class="cursor-pointer border-b border-[#F0F0F0] px-[12px] py-[8px] hover:bg-[#F5F5FA] last:border-b-0 transition"
                            >
                                <div class="flex items-center justify-between">
                                    <span class="text-[12px] font-semibold text-[#1F2130]">{{ doc.nomor }}</span>
                                    <span class="text-[10px] rounded px-[6px] py-[1px] bg-[#EEF0FA] text-[#464995] font-medium">{{ doc.kategori }}</span>
                                </div>
                                <p class="text-[11px] text-[#666] truncate mt-[2px]">{{ doc.nama }}</p>
                            </div>
                        </div>
                    </div>
                    <p v-if="form.errors.nomor_dokumen" class="mt-[4px] text-[10px] text-red-500">{{ form.errors.nomor_dokumen }}</p>
                </div>

                <!-- Nama Informasi / Dokumen (Searchable) -->
                <div>
                    <label class="text-[12px] font-semibold text-[#1F2130]">Nama Informasi / Dokumen</label>
                    <div class="relative mt-[6px]">
                        <div class="relative flex items-center">
                            <input
                                v-model="form.nama_informasi_dokumen"
                                type="text"
                                placeholder="Cari atau masukkan nama dokumen..."
                                @input="onNamaInput"
                                @focus="searchNamaOpen = true; searchNomorOpen = false"
                                class="h-[38px] w-full rounded-[7px] border border-[#DCDCDC] bg-[#F5F5F5] pl-[12px] pr-[36px] text-[12px] outline-none focus:border-[#464995]"
                            />
                            <button
                                type="button"
                                @click="searchNamaOpen = !searchNamaOpen"
                                class="absolute right-[10px] text-[#777] hover:text-[#464995] transition"
                                title="Cari Dokumen"
                            >
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                                    <circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="1.8" />
                                    <path d="M20 20L16 16" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                                </svg>
                            </button>
                        </div>

                        <!-- Dropdown hasil pencarian nama -->
                        <div
                            v-if="searchNamaOpen && filteredByNama.length > 0"
                            class="absolute top-[42px] left-0 z-30 max-h-[190px] w-full overflow-y-auto rounded-[7px] border border-[#DCDCDC] bg-white shadow-lg"
                        >
                            <div
                                v-for="doc in filteredByNama"
                                :key="doc.id"
                                @mousedown.prevent="selectDocument(doc)"
                                class="cursor-pointer border-b border-[#F0F0F0] px-[12px] py-[8px] hover:bg-[#F5F5FA] last:border-b-0 transition"
                            >
                                <div class="flex items-center justify-between">
                                    <span class="text-[12px] font-semibold text-[#1F2130] truncate pr-2">{{ doc.nama }}</span>
                                    <span class="text-[10px] rounded px-[6px] py-[1px] bg-[#EEF0FA] text-[#464995] font-medium shrink-0">{{ doc.kategori }}</span>
                                </div>
                                <p class="text-[11px] text-[#666] truncate mt-[2px]">{{ doc.nomor }}</p>
                            </div>
                        </div>
                    </div>
                    <p v-if="form.errors.nama_informasi_dokumen" class="mt-[4px] text-[10px] text-red-500">
                        {{ form.errors.nama_informasi_dokumen }}
                    </p>
                    <p v-if="form.errors.document_id" class="mt-[4px] text-[10px] text-red-500">
                        {{ form.errors.document_id }}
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
                        placeholder="Nama pelaksana distribusi"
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
                        placeholder="Nama pihak penerima dokumen"
                        class="mt-[6px] h-[38px] w-full rounded-[7px] border border-[#DCDCDC] bg-[#F5F5F5] px-[12px] text-[12px] outline-none focus:border-[#464995]"
                    />
                    <p v-if="form.errors.pihak_pengguna_penerima" class="mt-[4px] text-[10px] text-red-500">{{ form.errors.pihak_pengguna_penerima }}</p>
                </div>

                <!-- Sarana/Media Distribusi / Keterangan -->
                <div class="grid grid-cols-2 gap-[14px]">

                    <div>
                        <label class="text-[12px] font-semibold text-[#1F2130]">Sarana / Media</label>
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
                            placeholder="Catatan tambahan"
                            class="mt-[6px] h-[38px] w-full rounded-[7px] border border-[#DCDCDC] bg-[#F5F5F5] px-[12px] text-[12px] outline-none focus:border-[#464995]"
                        />
                    </div>

                </div>

                <!-- Action buttons -->
                <div class="mt-[10px] flex justify-end gap-[10px]">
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