<script setup>
import { ref } from 'vue'
import { useForm, router, usePage } from '@inertiajs/vue3'
import MainLayout from '../Layouts/MainLayout.vue'
import ImportExcelPengaturan from './ImportExcelPengaturan.vue'

const props = defineProps({
    settings: { type: Array, default: () => [] },
    categories: { type: Array, default: () => ['Umum', 'Terbatas', 'Rahasia'] },
})

const page = usePage()

const showModal = ref(false)
const showImportModal = ref(false)
const isEdit = ref(false)
const editingSetting = ref(null)

const openImportModal = () => {
    showImportModal.value = true
}

const closeImportModal = () => {
    showImportModal.value = false
}

const form = useForm({
    kategori: '',
    klasifikasi: '',
    tahun: '',
    keterangan: '',
})

const openTambah = () => {
    isEdit.value = false
    editingSetting.value = null
    form.reset()
    form.kategori = ''
    form.klasifikasi = ''
    form.tahun = ''
    form.keterangan = ''
    form.clearErrors()
    showModal.value = true
}

const openEdit = (setting) => {
    isEdit.value = true
    editingSetting.value = setting
    form.kategori = setting.kategori
    form.klasifikasi = setting.klasifikasi || ''
    form.tahun = setting.tahun
    form.keterangan = setting.keterangan || ''
    form.clearErrors()
    showModal.value = true
}

const closeModal = () => {
    showModal.value = false
}

const submit = () => {
    if (isEdit.value) {
        form.put(`/pengaturan/${editingSetting.value.id}`, {
            preserveScroll: true,
            onSuccess: () => {
                showModal.value = false
            },
        })
    } else {
        form.post('/pengaturan', {
            preserveScroll: true,
            onSuccess: () => {
                showModal.value = false
                form.reset()
            },
        })
    }
}

const destroySetting = (setting) => {
    if (confirm(`Hapus aturan retensi untuk ${setting.kategori} ${setting.klasifikasi ? '(' + setting.klasifikasi + ')' : ''}?`)) {
        router.delete(`/pengaturan/${setting.id}`, {
            preserveScroll: true,
        })
    }
}
</script>

<template>
    <MainLayout>
        <!-- Header Banner -->
        <section class="rounded-[14px] bg-[#464995] px-[30px] py-[24px] text-white shadow-sm">
            <div class="flex items-center justify-between flex-wrap gap-4">
                <div>
                    <h1 class="text-[24px] font-bold leading-[30px]">Pengaturan Masa Retensi Dokumen</h1>
                    <p class="mt-[6px] text-[13px] text-[#EDEDFF] max-w-[680px]">
                        Atur durasi masa retensi (dalam satuan <strong>Tahun</strong>) berdasarkan Kategori dan Klasifikasi Dokumen. 
                        Nilai retensi ini otomatis terisi saat menambah dokumen baru sesuai kategorinya.
                    </p>
                </div>
                <div class="flex items-center gap-[10px] flex-wrap">
                    <button
                        type="button"
                        @click="openImportModal"
                        class="h-[42px] px-[18px] rounded-[9px] bg-[#22C55E] hover:bg-[#1fb355] text-white text-[13px] font-semibold flex items-center justify-center gap-[7px] transition shadow"
                    >
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none">
                            <path
                                d="M6 3H14L19 8V21H6C4.89543 21 4 20.1046 4 19V5C4 3.89543 4.89543 3 6 3Z"
                                stroke="white"
                                stroke-width="1.7"
                                stroke-linejoin="round"
                            />
                            <path d="M14 3V8H19" stroke="white" stroke-width="1.7" stroke-linejoin="round" />
                            <path
                                d="M9 14L11 16L15 12"
                                stroke="white"
                                stroke-width="1.7"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            />
                        </svg>
                        Import Excel
                    </button>
                    <button
                        type="button"
                        @click="openTambah"
                        class="h-[42px] px-[20px] rounded-[9px] bg-[#FF9A68] hover:bg-[#ffa97e] text-white text-[13px] font-bold flex items-center gap-[8px] transition shadow"
                    >
                        <span class="text-[18px] font-normal leading-none">+</span>
                        Tambah Aturan Retensi
                    </button>
                </div>
            </div>
        </section>

        <!-- Flash Message -->
        <div
            v-if="page.props.flash?.success"
            class="mt-[16px] rounded-[10px] bg-green-50 border border-green-200 px-[16px] py-[12px] text-[13px] font-medium text-green-700 flex items-center justify-between"
        >
            <span>{{ page.props.flash.success }}</span>
        </div>

        <!-- Error Message -->
        <div
            v-if="page.props.errors?.file || page.props.errors?.error"
            class="mt-[16px] rounded-[10px] bg-red-50 border border-red-200 px-[16px] py-[12px] text-[13px] font-medium text-red-700 flex items-center justify-between"
        >
            <span>{{ Array.isArray(page.props.errors?.file) ? page.props.errors.file.join(' | ') : (page.props.errors?.file || page.props.errors?.error) }}</span>
        </div>

        <!-- Tabel Pengaturan -->
        <section class="mt-[18px] rounded-[14px] border border-[#DEDEDE] bg-white overflow-hidden shadow-sm">
            <div class="px-[24px] py-[18px] border-b border-[#E5E5E5] flex items-center justify-between">
                <div>
                    <h2 class="text-[15px] font-bold text-[#1F2130]">Daftar Aturan Masa Retensi</h2>
                    <p class="text-[12px] text-[#787B86]">Masa retensi dihitung per tahun sejak tanggal rilis dokumen</p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full border-collapse">
                    <thead>
                        <tr class="bg-[#F8F9FC] h-[46px] border-b border-[#E5E5E5]">
                            <th class="w-[60px] text-center text-[12px] font-semibold text-[#4F525A]">No</th>
                            <th class="w-[160px] text-left px-[16px] text-[12px] font-semibold text-[#4F525A]">Kategori Dokumen</th>
                            <th class="w-[180px] text-left px-[16px] text-[12px] font-semibold text-[#4F525A]">Klasifikasi Khusus</th>
                            <th class="w-[160px] text-center px-[16px] text-[12px] font-semibold text-[#4F525A]">Masa Retensi</th>
                            <th class="text-left px-[16px] text-[12px] font-semibold text-[#4F525A]">Keterangan</th>
                            <th class="w-[120px] text-center px-[16px] text-[12px] font-semibold text-[#4F525A]">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr
                            v-for="(item, index) in settings"
                            :key="item.id"
                            class="h-[52px] border-b border-[#EFEFEF] hover:bg-[#FAFAFD] transition"
                        >
                            <td class="text-center text-[13px] text-[#555]">{{ index + 1 }}</td>
                            <td class="px-[16px] text-[13px] font-semibold text-[#1F2130]">
                                <span
                                    :class="[
                                        'inline-block px-[10px] py-[3px] rounded-full text-[11px] font-bold',
                                        item.kategori === 'Umum' ? 'bg-[#EBF3FF] text-[#2B6CB0]' : '',
                                        item.kategori === 'Terbatas' ? 'bg-[#FFF8E6] text-[#B7791F]' : '',
                                        item.kategori === 'Rahasia' ? 'bg-[#FEECEC] text-[#C53030]' : '',
                                    ]"
                                >
                                    {{ item.kategori }}
                                </span>
                            </td>
                            <td class="px-[16px] text-[13px] text-[#4F525A]">
                                <span v-if="item.klasifikasi" class="font-medium text-[#222]">{{ item.klasifikasi }}</span>
                                <span v-else class="text-[#A0A4AB] italic">Semua Klasifikasi (Default)</span>
                            </td>
                            <td class="px-[16px] text-center text-[13px] font-bold text-[#464995]">
                                <span class="px-[12px] py-[4px] rounded-[6px] bg-[#ECEEFA]">
                                    {{ item.tahun }} Tahun
                                </span>
                            </td>
                            <td class="px-[16px] text-[12px] text-[#666]">
                                {{ item.keterangan || '-' }}
                            </td>
                            <td class="px-[16px] text-center">
                                <div class="flex items-center justify-center gap-[10px]">
                                    <!-- Edit -->
                                    <button
                                        type="button"
                                        title="Edit Retensi"
                                        @click="openEdit(item)"
                                        class="w-[30px] h-[30px] rounded-[7px] bg-[#FFF8E6] flex items-center justify-center text-[#B7791F] hover:bg-[#ffeec2] transition"
                                    >
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none">
                                            <path d="M4 20H8L19 9L15 5L4 16V20Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                                            <path d="M13.5 6.5L17.5 10.5" stroke="currentColor" stroke-width="1.8"/>
                                        </svg>
                                    </button>

                                    <!-- Hapus (khusus aturan klasifikasi) -->
                                    <!-- Hapus -->
<button
    type="button"
    title="Hapus"
    @click="destroySetting(item)"
    class="w-[30px] h-[30px] rounded-[7px] bg-[#FEECEC] flex items-center justify-center text-[#C53030] hover:bg-[#fed7d7] transition"
>
    <svg width="15" height="15" viewBox="0 0 24 24" fill="none">
        <path d="M5 7H19M9 7V5H15V7M7 7L8 20H16L17 7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
</button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Modal Tambah / Edit -->
        <div
            v-if="showModal"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm"
        >
            <div class="w-[460px] rounded-[14px] bg-white p-[30px] shadow-xl">
                <h3 class="text-[17px] font-bold text-[#1F2130] mb-[18px]">
                    {{ isEdit ? 'Edit Aturan Masa Retensi' : 'Tambah Aturan Retensi Baru' }}
                </h3>

                <form @submit.prevent="submit" class="flex flex-col gap-[16px]">
                    <!-- Kategori -->
                    <div>
                        <label class="text-[12px] font-semibold text-[#1F2130]">Kategori Dokumen</label>
                        <select
                            v-model="form.kategori"
                            class="mt-[6px] h-[40px] w-full rounded-[8px] border border-[#DCDCDC] bg-[#F8F9FA] px-[12px] text-[13px] outline-none focus:border-[#464995]"
                        >
                            <option value="" disabled>-- Pilih Kategori Dokumen --</option>
                            <option v-for="cat in categories" :key="cat" :value="cat">{{ cat }}</option>
                        </select>
                        <p v-if="form.errors.kategori" class="mt-[4px] text-[11px] text-red-500">{{ form.errors.kategori }}</p>
                    </div>

                    <!-- Klasifikasi Khusus -->
                    <div>
                        <label class="text-[12px] font-semibold text-[#1F2130]">
                            Klasifikasi <span class="text-[#888] font-normal">(Kosongkan jika berlaku untuk semua klasifikasi)</span>
                        </label>
                        <input
                            v-model="form.klasifikasi"
                            type="text"
                            placeholder="cth. Peraturan Direksi, Surat Edaran"
                            class="mt-[6px] h-[40px] w-full rounded-[8px] border border-[#DCDCDC] bg-[#F8F9FA] px-[12px] text-[13px] outline-none focus:border-[#464995]"
                        />
                        <p v-if="form.errors.klasifikasi" class="mt-[4px] text-[11px] text-red-500">{{ form.errors.klasifikasi }}</p>
                    </div>

                    <!-- Masa Retensi (Tahun) -->
                    <div>
                        <label class="text-[12px] font-semibold text-[#1F2130]">
                            Masa Retensi (Tahun)
                        </label>
                        <div class="mt-[6px] flex items-center rounded-[8px] border border-[#DCDCDC] bg-[#F8F9FA] px-[12px] focus-within:border-[#464995]">
                            <input
                                v-model.number="form.tahun"
                                type="number"
                                min="1"
                                max="100"
                                placeholder="cth. 5"
                                required
                                class="h-[40px] w-full bg-transparent text-[13px] font-bold text-[#1F2130] outline-none"
                            />
                            <span class="text-[13px] font-bold text-[#464995] shrink-0">Tahun</span>
                        </div>
                        <p class="mt-[4px] text-[11px] text-[#777]">Masa retensi menggunakan satuan <strong>Tahun</strong></p>
                        <p v-if="form.errors.tahun" class="mt-[4px] text-[11px] text-red-500">{{ form.errors.tahun }}</p>
                    </div>

                    <!-- Keterangan -->
                    <div>
                        <label class="text-[12px] font-semibold text-[#1F2130]">Keterangan (Opsional)</label>
                        <input
                            v-model="form.keterangan"
                            type="text"
                            placeholder="cth. Berdasarkan Pedoman Kearsipan KAI"
                            class="mt-[6px] h-[40px] w-full rounded-[8px] border border-[#DCDCDC] bg-[#F8F9FA] px-[12px] text-[13px] outline-none focus:border-[#464995]"
                        />
                    </div>

                    <!-- Action Buttons -->
                    <div class="mt-[10px] flex justify-end gap-[10px]">
                        <button
                            type="button"
                            @click="closeModal"
                            class="h-[38px] px-[18px] rounded-[8px] bg-[#EAEAEA] text-[12px] font-semibold text-[#555] hover:bg-[#dedede] transition"
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="h-[38px] px-[22px] rounded-[8px] bg-[#464995] text-[12px] font-semibold text-white hover:bg-[#5560ab] transition disabled:opacity-60"
                        >
                            Simpan Pengaturan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Modal Import Excel -->
        <ImportExcelPengaturan
            :show="showImportModal"
            @close="closeImportModal"
            @imported="closeImportModal"
        />
    </MainLayout>
</template>
