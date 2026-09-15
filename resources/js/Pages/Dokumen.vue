<script setup>
import { ref } from 'vue'
import MainLayout from '../Layouts/MainLayout.vue'

const showLingkup = ref(false)
const showKategori = ref(false)

const selectedLingkup = ref('Semua')
const selectedKategori = ref('Kategori')

const documents = ref([])

const lingkupOptions = ['Internal', 'Eksternal']
const kategoriOptions = ['Umum', 'Terbatas', 'Rahasia']

const selectLingkup = (value) => {
    selectedLingkup.value = value
    showLingkup.value = false
}

const selectKategori = (value) => {
    selectedKategori.value = value
    showKategori.value = false
}
</script>

<template>
    <MainLayout>

        <!-- Statistik Dokumen -->
        <section class="grid grid-cols-3 gap-[25px]">

            <!-- Total Dokumen -->
            <div
                class="h-[80px] rounded-[12px] border border-[#DEDEDE] bg-white flex items-center px-[27px]"
            >
                <div
                    class="w-[38px] h-[38px] rounded-[8px] bg-[#DCE2F4] flex items-center justify-center shrink-0"
                >
                    <svg
                        width="21"
                        height="22"
                        viewBox="0 0 24 24"
                        fill="none"
                        xmlns="http://www.w3.org/2000/svg"
                    >
                        <path
                            d="M6 3H14L19 8V21H6C4.89543 21 4 20.1046 4 19V5C4 3.89543 4.89543 3 6 3Z"
                            stroke="#464995"
                            stroke-width="1.7"
                            stroke-linejoin="round"
                        />
                        <path
                            d="M14 3V8H19"
                            stroke="#464995"
                            stroke-width="1.7"
                            stroke-linejoin="round"
                        />
                    </svg>
                </div>

                <div class="ml-[18px]">
                    <p class="text-[16px] font-bold leading-[20px] text-[#464995]">
                        XX
                    </p>

                    <p class="text-[12px] leading-[18px] text-[#4F525A]">
                        Total Dokumen
                    </p>
                </div>
            </div>

            <!-- Dokumen Internal -->
            <div
                class="h-[80px] rounded-[12px] border border-[#DEDEDE] bg-white flex items-center px-[27px]"
            >
                <div
                    class="w-[38px] h-[38px] rounded-[8px] bg-[#DCE2F4] flex items-center justify-center shrink-0"
                >
                    <svg
                        width="21"
                        height="22"
                        viewBox="0 0 24 24"
                        fill="none"
                        xmlns="http://www.w3.org/2000/svg"
                    >
                        <rect
                            x="4"
                            y="3"
                            width="16"
                            height="18"
                            rx="2"
                            stroke="#464995"
                            stroke-width="1.7"
                        />
                        <path
                            d="M8 8H16M8 12H16M8 16H13"
                            stroke="#464995"
                            stroke-width="1.7"
                            stroke-linecap="round"
                        />
                    </svg>
                </div>

                <div class="ml-[18px]">
                    <p class="text-[16px] font-bold leading-[20px] text-[#464995]">
                        XX
                    </p>

                    <p class="text-[12px] leading-[18px] text-[#4F525A]">
                        Dokumen Internal
                    </p>
                </div>
            </div>

            <!-- Dokumen Eksternal -->
            <div
                class="h-[80px] rounded-[12px] border border-[#DEDEDE] bg-white flex items-center px-[27px]"
            >
                <div
                    class="w-[38px] h-[38px] rounded-[8px] bg-[#DCE2F4] flex items-center justify-center shrink-0"
                >
                    <svg
                        width="21"
                        height="21"
                        viewBox="0 0 24 24"
                        fill="none"
                        xmlns="http://www.w3.org/2000/svg"
                    >
                        <circle
                            cx="12"
                            cy="12"
                            r="9"
                            stroke="#464995"
                            stroke-width="1.7"
                        />
                        <path
                            d="M3 12H21"
                            stroke="#464995"
                            stroke-width="1.7"
                        />
                        <path
                            d="M12 3C14.2 5.4 15.3 8.4 15.3 12C15.3 15.6 14.2 18.6 12 21C9.8 18.6 8.7 15.6 8.7 12C8.7 8.4 9.8 5.4 12 3Z"
                            stroke="#464995"
                            stroke-width="1.7"
                        />
                    </svg>
                </div>

                <div class="ml-[18px]">
                    <p class="text-[16px] font-bold leading-[20px] text-[#464995]">
                        XX
                    </p>

                    <p class="text-[12px] leading-[18px] text-[#4F525A]">
                        Dokumen Eksternal
                    </p>
                </div>
            </div>

        </section>


        <!-- Tabel Dokumen -->
        <section
            class="mt-[14px] rounded-[12px] border border-[#DEDEDE] bg-white overflow-visible"
        >

            <!-- Toolbar -->
            <div class="h-[51px] px-[13px] flex items-center justify-between">

                <!-- Filter kiri -->
                <div class="flex items-center gap-[6px]">

                    <!-- Search -->
                    <div
                        class="w-[163px] h-[22px] rounded-[7px] border border-[#DCDCDC] bg-[#F8F8F8] flex items-center px-[10px]"
                    >
                        <svg
                            width="13"
                            height="13"
                            viewBox="0 0 24 24"
                            fill="none"
                            xmlns="http://www.w3.org/2000/svg"
                        >
                            <circle
                                cx="11"
                                cy="11"
                                r="7"
                                stroke="#B9BDC7"
                                stroke-width="1.7"
                            />
                            <path
                                d="M16 16L21 21"
                                stroke="#B9BDC7"
                                stroke-width="1.7"
                                stroke-linecap="round"
                            />
                        </svg>

                        <input
                            type="text"
                            placeholder="Cari dokumen..."
                            class="ml-[7px] w-full bg-transparent outline-none border-none text-[9px] text-[#555] placeholder-[#B9BDC7]"
                        />
                    </div>


                    <!-- Semua -->
                    <button
                        type="button"
                        class="h-[22px] px-[14px] rounded-[7px] bg-[#464995] text-white text-[9px] font-semibold"
                    >
                        Semua
                    </button>


                    <!-- Lingkup -->
                    <div class="relative">
                        <button
                            type="button"
                            @click="showLingkup = !showLingkup"
                            class="h-[22px] min-w-[63px] px-[9px] rounded-[7px] border border-[#DCDCDC] bg-[#F8F8F8] text-[9px] text-[#555A63] flex items-center justify-between gap-[4px]"
                        >
                            <span>
                                {{ selectedLingkup }}
                            </span>

                            <svg
                                width="8"
                                height="5"
                                viewBox="0 0 8 5"
                                fill="none"
                            >
                                <path
                                    d="M1 1L4 4L7 1"
                                    stroke="#777777"
                                    stroke-width="1"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                />
                            </svg>
                        </button>

                        <div
                            v-if="showLingkup"
                            class="absolute top-[25px] left-0 z-20 w-[63px] rounded-[5px] border border-[#DCDCDC] bg-white shadow-sm overflow-hidden"
                        >
                            <button
                                v-for="option in lingkupOptions"
                                :key="option"
                                type="button"
                                @click="selectLingkup(option)"
                                class="w-full h-[22px] px-[8px] text-left text-[8px] text-[#555A63] hover:bg-[#F5F5FA]"
                            >
                                {{ option }}
                            </button>
                        </div>
                    </div>


                    <!-- Kategori -->
                    <div class="relative">
                        <button
                            type="button"
                            @click="showKategori = !showKategori"
                            class="h-[22px] min-w-[66px] px-[9px] rounded-[7px] border border-[#DCDCDC] bg-[#F8F8F8] text-[9px] text-[#555A63] flex items-center justify-between gap-[4px]"
                        >
                            <span>
                                {{ selectedKategori }}
                            </span>

                            <svg
                                width="8"
                                height="5"
                                viewBox="0 0 8 5"
                                fill="none"
                            >
                                <path
                                    d="M1 1L4 4L7 1"
                                    stroke="#777777"
                                    stroke-width="1"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                />
                            </svg>
                        </button>

                        <div
                            v-if="showKategori"
                            class="absolute top-[25px] left-0 z-20 w-[66px] rounded-[5px] border border-[#DCDCDC] bg-white shadow-sm overflow-hidden"
                        >
                            <button
                                v-for="option in kategoriOptions"
                                :key="option"
                                type="button"
                                @click="selectKategori(option)"
                                class="w-full h-[22px] px-[8px] text-left text-[8px] text-[#555A63] hover:bg-[#F5F5FA]"
                            >
                                {{ option }}
                            </button>
                        </div>
                    </div>

                </div>


                <!-- Tombol kanan -->
                <div class="flex items-center gap-[7px]">

                    <!-- Tambah -->
                    <button
                        type="button"
                        class="h-[22px] w-[86px] rounded-[7px] bg-[#8094D2] text-white text-[9px] font-semibold flex items-center justify-center gap-[6px]"
                    >
                        <span class="text-[14px] font-normal leading-none">
                            +
                        </span>

                        Tambah
                    </button>


                    <!-- Ekspor PDF -->
                    <button
                        type="button"
                        class="h-[22px] w-[84px] rounded-[7px] bg-[#FF9A68] text-white text-[9px] font-semibold flex items-center justify-center gap-[5px]"
                    >
                        <svg
                            width="10"
                            height="10"
                            viewBox="0 0 24 24"
                            fill="none"
                        >
                            <path
                                d="M12 4V15"
                                stroke="white"
                                stroke-width="1.8"
                                stroke-linecap="round"
                            />
                            <path
                                d="M8 11L12 15L16 11"
                                stroke="white"
                                stroke-width="1.8"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            />
                            <path
                                d="M5 19H19"
                                stroke="white"
                                stroke-width="1.8"
                                stroke-linecap="round"
                            />
                        </svg>

                        Ekspor PDF
                    </button>


                    <!-- Pulihkan -->
                    <button
                        type="button"
                        class="h-[22px] w-[84px] rounded-[7px] bg-[#5FD16B] text-white text-[9px] font-semibold flex items-center justify-center gap-[5px]"
                    >
                        <svg
                            width="10"
                            height="10"
                            viewBox="0 0 24 24"
                            fill="none"
                        >
                            <path
                                d="M20 11A8 8 0 1 0 18 16"
                                stroke="white"
                                stroke-width="1.8"
                                stroke-linecap="round"
                            />
                            <path
                                d="M20 5V11H14"
                                stroke="white"
                                stroke-width="1.8"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            />
                        </svg>

                        Pulihkan
                    </button>

                </div>

            </div>


            <!-- Table -->
            <div class="px-[5px] pb-[15px] overflow-x-auto">

                <table class="min-w-[1000px] w-full border-collapse table-fixed">
                    <thead>
                        <tr class="h-[45px]">

                            <th class="w-[28px] border border-[#E0E0E0] text-[9px] font-normal text-[#4F525A]">
                                No.
                            </th>

                            <th class="w-[72px] border border-[#E0E0E0] text-[9px] font-normal text-[#4F525A] px-[5px]">
                                Nomor<br>Dokumen
                            </th>

                            <th class="w-[78px] border border-[#E0E0E0] text-[9px] font-normal text-[#4F525A] px-[5px]">
                                Nama<br>Dokumen
                            </th>

                            <th class="w-[77px] border border-[#E0E0E0] text-[9px] font-normal text-[#4F525A] px-[5px]">
                                Kategori<br>Dokumen
                            </th>

                            <th class="w-[75px] border border-[#E0E0E0] text-[9px] font-normal text-[#4F525A] px-[5px]">
                                Lingkup
                            </th>

                            <th class="w-[80px] border border-[#E0E0E0] text-[9px] font-normal text-[#4F525A] px-[5px]">
                                Klasifikasi<br>Akses
                            </th>

                            <th class="w-[52px] border border-[#E0E0E0] text-[9px] font-normal text-[#4F525A]">
                                Versi
                            </th>

                            <th class="w-[66px] border border-[#E0E0E0] text-[9px] font-normal text-[#4F525A] px-[5px]">
                                Tanggal<br>Rilis
                            </th>

                            <th class="w-[57px] border border-[#E0E0E0] text-[9px] font-normal text-[#4F525A]">
                                Status
                            </th>

                            <th class="w-[65px] border border-[#E0E0E0] text-[9px] font-normal text-[#4F525A] px-[5px]">
                                Masa<br>Retensi
                            </th>

                            <th class="w-[73px] border border-[#E0E0E0] text-[9px] font-normal text-[#4F525A]">
                                Aksi
                            </th>

                        </tr>
                    </thead>

                    <tbody>
                        <tr
                            v-for="(document, index) in documents"
                            :key="document.id"
                            class="h-[40px]"
                        >
                            <td class="border border-[#E0E0E0] text-center text-[9px]">
                                {{ index + 1 }}
                            </td>

                            <td class="border border-[#E0E0E0] text-[9px] px-[5px]">
                                {{ document.nomor }}
                            </td>

                            <td class="border border-[#E0E0E0] text-[9px] px-[5px]">
                                {{ document.nama }}
                            </td>

                            <td class="border border-[#E0E0E0] text-[9px] px-[5px]">
                                {{ document.kategori }}
                            </td>

                            <td class="border border-[#E0E0E0] text-[9px] px-[5px]">
                                {{ document.lingkup }}
                            </td>

                            <td class="border border-[#E0E0E0] text-[9px] px-[5px]">
                                {{ document.klasifikasi }}
                            </td>

                            <td class="border border-[#E0E0E0] text-center text-[9px]">
                                {{ document.versi }}
                            </td>

                            <td class="border border-[#E0E0E0] text-center text-[9px]">
                                {{ document.tanggal }}
                            </td>

                            <td class="border border-[#E0E0E0] text-center text-[9px]">
                                {{ document.status }}
                            </td>

                            <td class="border border-[#E0E0E0] text-center text-[9px]">
                                {{ document.retensi }}
                            </td>

                            <td class="border border-[#E0E0E0] text-center text-[9px]">
                                <div class="flex items-center justify-center gap-[8px]">
                                    <!-- Lihat -->
                                    <button
                                        type="button"
                                        title="Lihat"
                                    >
                                        <svg
                                            width="11"
                                            height="11"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                        >
                                            <path
                                                d="M2.5 12C4.5 8.5 7.8 6.5 12 6.5C16.2 6.5 19.5 8.5 21.5 12C19.5 15.5 16.2 17.5 12 17.5C7.8 17.5 4.5 15.5 2.5 12Z"
                                                stroke="#3D78E8"
                                                stroke-width="1.8"
                                            />
                                            <circle
                                                cx="12"
                                                cy="12"
                                                r="2.5"
                                                stroke="#3D78E8"
                                                stroke-width="1.8"
                                            />
                                        </svg>
                                    </button>

                                    <!-- Edit -->
                                    <button
                                        type="button"
                                        title="Edit"
                                    >
                                        <svg
                                            width="11"
                                            height="11"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                        >
                                            <path
                                                d="M4 20H8L19 9L15 5L4 16V20Z"
                                                stroke="#F0B900"
                                                stroke-width="1.7"
                                                stroke-linejoin="round"
                                            />
                                            <path
                                                d="M13.5 6.5L17.5 10.5"
                                                stroke="#F0B900"
                                                stroke-width="1.7"
                                            />
                                        </svg>
                                    </button>

                                    <!-- Hapus -->
                                    <button
                                        type="button"
                                        title="Hapus"
                                    >
                                        <svg
                                            width="11"
                                            height="11"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                        >
                                            <path
                                                d="M5 7H19"
                                                stroke="#EF4444"
                                                stroke-width="1.7"
                                                stroke-linecap="round"
                                            />
                                            <path
                                                d="M9 7V5H15V7"
                                                stroke="#EF4444"
                                                stroke-width="1.7"
                                                stroke-linecap="round"
                                            />
                                            <path
                                                d="M7 7L8 20H16L17 7"
                                                stroke="#EF4444"
                                                stroke-width="1.7"
                                                stroke-linejoin="round"
                                            />
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <!-- Empty State -->
                        <tr v-if="documents.length === 0">
                            <td
                                colspan="11"
                                class="h-[248px] border border-[#E0E0E0]"
                            >
                            </td>
                        </tr>
                    </tbody>

                </table>

            </div>

        </section>

    </MainLayout>
</template>