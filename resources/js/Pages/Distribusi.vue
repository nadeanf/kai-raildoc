<script setup>
import { ref } from 'vue'
import MainLayout from '../Layouts/MainLayout.vue'

const showLingkup = ref(false)
const showSarana = ref(false)

const selectedLingkup = ref('Semua')
const selectedSarana = ref('Sarana')

const distributions = ref([])

const lingkupOptions = ['Hardcopy', 'Softcopy']
const saranaOptions = ['Email', 'Kurir', 'Penyerahan Langsung']

const selectLingkup = (value) => {
    selectedLingkup.value = value
    showLingkup.value = false
}

const selectSarana = (value) => {
    selectedSarana.value = value
    showSarana.value = false
}
</script>

<template>
    <MainLayout>

        <!-- ================= STATISTIK ================= -->
        <section class="grid grid-cols-4 gap-[16px]">

            <!-- Total Distribusi -->
            <div
                class="h-[91px] rounded-[11px] border border-[#DEDEDE] bg-white flex items-center px-[26px]"
            >
                <div
                    class="w-[37px] h-[37px] rounded-[8px] bg-[#DCE2F4] flex items-center justify-center shrink-0"
                >
                    <svg
                        width="21"
                        height="21"
                        viewBox="0 0 24 24"
                        fill="none"
                    >
                        <path
                            d="M4 7L12 3L20 7V17L12 21L4 17V7Z"
                            stroke="#464995"
                            stroke-width="1.7"
                            stroke-linejoin="round"
                        />
                        <path
                            d="M4 7L12 11L20 7"
                            stroke="#464995"
                            stroke-width="1.7"
                            stroke-linejoin="round"
                        />
                        <path
                            d="M12 11V21"
                            stroke="#464995"
                            stroke-width="1.7"
                        />
                    </svg>
                </div>

                <div class="ml-[16px]">
                    <p class="text-[16px] font-bold leading-[20px] text-[#464995]">
                        XX
                    </p>

                    <p class="text-[12px] leading-[18px] text-[#4F525A]">
                        Total Distribusi
                    </p>
                </div>
            </div>


            <!-- Via Email -->
            <div
                class="h-[91px] rounded-[11px] border border-[#DEDEDE] bg-white flex items-center px-[26px]"
            >
                <div
                    class="w-[37px] h-[37px] rounded-[8px] bg-[#DCE2F4] flex items-center justify-center shrink-0"
                >
                    <svg
                        width="20"
                        height="20"
                        viewBox="0 0 24 24"
                        fill="none"
                    >
                        <rect
                            x="3"
                            y="5"
                            width="18"
                            height="14"
                            rx="2"
                            stroke="#464995"
                            stroke-width="1.7"
                        />
                        <path
                            d="M4 7L12 13L20 7"
                            stroke="#464995"
                            stroke-width="1.7"
                            stroke-linejoin="round"
                        />
                    </svg>
                </div>

                <div class="ml-[16px]">
                    <p class="text-[16px] font-bold leading-[20px] text-[#464995]">
                        XX
                    </p>

                    <p class="text-[12px] leading-[18px] text-[#4F525A]">
                        Via Email
                    </p>
                </div>
            </div>


            <!-- Via Kurir -->
            <div
                class="h-[91px] rounded-[11px] border border-[#DEDEDE] bg-white flex items-center px-[26px]"
            >
                <div
                    class="w-[37px] h-[37px] rounded-[8px] bg-[#DCE2F4] flex items-center justify-center shrink-0"
                >
                    <svg
                        width="21"
                        height="21"
                        viewBox="0 0 24 24"
                        fill="none"
                    >
                        <path
                            d="M3 7H15V17H3V7Z"
                            stroke="#464995"
                            stroke-width="1.7"
                            stroke-linejoin="round"
                        />
                        <path
                            d="M15 10H18L21 13V17H15V10Z"
                            stroke="#464995"
                            stroke-width="1.7"
                            stroke-linejoin="round"
                        />
                        <circle
                            cx="7"
                            cy="18"
                            r="2"
                            stroke="#464995"
                            stroke-width="1.7"
                        />
                        <circle
                            cx="17"
                            cy="18"
                            r="2"
                            stroke="#464995"
                            stroke-width="1.7"
                        />
                    </svg>
                </div>

                <div class="ml-[16px]">
                    <p class="text-[16px] font-bold leading-[20px] text-[#464995]">
                        XX
                    </p>

                    <p class="text-[12px] leading-[18px] text-[#4F525A]">
                        Via Kurir
                    </p>
                </div>
            </div>


            <!-- Via Penyerahan Langsung -->
            <div
                class="h-[91px] rounded-[11px] border border-[#DEDEDE] bg-white flex items-center px-[26px]"
            >
                <div
                    class="w-[37px] h-[37px] rounded-[8px] bg-[#DCE2F4] flex items-center justify-center shrink-0"
                >
                    <svg
                        width="21"
                        height="21"
                        viewBox="0 0 24 24"
                        fill="none"
                    >
                        <path
                            d="M5 8L12 4L19 8V18L12 21L5 18V8Z"
                            stroke="#464995"
                            stroke-width="1.7"
                            stroke-linejoin="round"
                        />
                        <path
                            d="M5 8L12 12L19 8"
                            stroke="#464995"
                            stroke-width="1.7"
                            stroke-linejoin="round"
                        />
                        <path
                            d="M12 12V21"
                            stroke="#464995"
                            stroke-width="1.7"
                        />
                    </svg>
                </div>

                <div class="ml-[16px]">
                    <p class="text-[16px] font-bold leading-[20px] text-[#464995]">
                        XX
                    </p>

                    <p class="text-[12px] leading-[18px] text-[#4F525A]">
                        Via Penyerahan<br>
                        Langsung
                    </p>
                </div>
            </div>

        </section>


        <!-- ================= TABEL DISTRIBUSI ================= -->
        <section
            class="mt-[14px] rounded-[12px] border border-[#DEDEDE] bg-white overflow-visible"
        >

            <!-- Toolbar -->
            <div
                class="h-[51px] px-[13px] flex items-center justify-between"
            >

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


                    <!-- Hardcopy / Softcopy -->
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


                    <!-- Sarana -->
                    <div class="relative">
                        <button
                            type="button"
                            @click="showSarana = !showSarana"
                            class="h-[22px] min-w-[63px] px-[9px] rounded-[7px] border border-[#DCDCDC] bg-[#F8F8F8] text-[9px] text-[#555A63] flex items-center justify-between gap-[4px]"
                        >
                            <span>
                                {{ selectedSarana }}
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
                            v-if="showSarana"
                            class="absolute top-[25px] left-0 z-20 w-[120px] rounded-[5px] border border-[#DCDCDC] bg-white shadow-sm overflow-hidden"
                        >
                            <button
                                v-for="option in saranaOptions"
                                :key="option"
                                type="button"
                                @click="selectSarana(option)"
                                class="w-full h-[25px] px-[8px] text-left text-[8px] text-[#555A63] hover:bg-[#F5F5FA]"
                            >
                                {{ option }}
                            </button>
                        </div>
                    </div>


                    <!-- Saran -->
                    <button
                        type="button"
                        class="h-[22px] px-[11px] rounded-[7px] border border-[#DCDCDC] bg-[#F8F8F8] text-[9px] text-[#555A63] flex items-center gap-[5px]"
                    >
                        Sarana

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

                </div>

            </div>


            <!-- ================= TABLE ================= -->
            <div class="px-[5px] pb-[15px] overflow-x-auto">

                <table class="min-w-[1000px] w-full border-collapse table-fixed">

                    <thead>
                        <tr class="h-[45px]">

                            <th
                                class="w-[29px] border border-[#E0E0E0] text-[9px] font-normal text-[#4F525A]"
                            >
                                No.
                            </th>

                            <th
                                class="w-[78px] border border-[#E0E0E0] text-[9px] font-normal text-[#4F525A] px-[5px]"
                            >
                                Tanggal<br>Distribusi
                            </th>

                            <th
                                class="w-[91px] border border-[#E0E0E0] text-[9px] font-normal text-[#4F525A] px-[5px]"
                            >
                                Nama<br>Dokumen
                            </th>

                            <th
                                class="w-[80px] border border-[#E0E0E0] text-[9px] font-normal text-[#4F525A] px-[5px]"
                            >
                                Jenis<br>Distribusi
                            </th>

                            <th
                                class="w-[76px] border border-[#E0E0E0] text-[9px] font-normal text-[#4F525A] px-[5px]"
                            >
                                Pelaksana
                            </th>

                            <th
                                class="w-[76px] border border-[#E0E0E0] text-[9px] font-normal text-[#4F525A] px-[5px]"
                            >
                                Pihak<br>Penerima
                            </th>

                            <th
                                class="w-[91px] border border-[#E0E0E0] text-[9px] font-normal text-[#4F525A] px-[5px]"
                            >
                                Sarana<br>Distribusi
                            </th>

                            <th
                                class="w-[106px] border border-[#E0E0E0] text-[9px] font-normal text-[#4F525A] px-[5px]"
                            >
                                Keterangan
                            </th>

                            <th
                                class="w-[76px] border border-[#E0E0E0] text-[9px] font-normal text-[#4F525A]"
                            >
                                Aksi
                            </th>

                        </tr>
                    </thead>


                    <tbody>

                        <!-- Data -->
                        <tr
                            v-for="(distribution, index) in distributions"
                            :key="distribution.id"
                            class="h-[40px]"
                        >
                            <td
                                class="border border-[#E0E0E0] text-center text-[9px]"
                            >
                                {{ index + 1 }}
                            </td>

                            <td
                                class="border border-[#E0E0E0] text-[9px] px-[5px]"
                            >
                                {{ distribution.tanggal }}
                            </td>

                            <td
                                class="border border-[#E0E0E0] text-[9px] px-[5px]"
                            >
                                {{ distribution.nama }}
                            </td>

                            <td
                                class="border border-[#E0E0E0] text-[9px] px-[5px]"
                            >
                                {{ distribution.jenis }}
                            </td>

                            <td
                                class="border border-[#E0E0E0] text-[9px] px-[5px]"
                            >
                                {{ distribution.pelaksana }}
                            </td>

                            <td
                                class="border border-[#E0E0E0] text-[9px] px-[5px]"
                            >
                                {{ distribution.penerima }}
                            </td>

                            <td
                                class="border border-[#E0E0E0] text-[9px] px-[5px]"
                            >
                                {{ distribution.sarana }}
                            </td>

                            <td
                                class="border border-[#E0E0E0] text-[9px] px-[5px]"
                            >
                                {{ distribution.keterangan }}
                            </td>

                            <td
                                class="border border-[#E0E0E0] text-center"
                            >
                                <div class="flex items-center justify-center gap-[9px]">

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

                                </div>
                            </td>
                        </tr>


                        <!-- Empty State -->
                        <tr v-if="distributions.length === 0">
                            <td
                                colspan="9"
                                class="h-[250px] border border-[#E0E0E0]"
                            >
                            </td>
                        </tr>

                    </tbody>

                </table>

            </div>

        </section>

    </MainLayout>
</template>