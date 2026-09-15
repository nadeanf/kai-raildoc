<template>
    <header class="h-[82px] w-full rounded-b-[32px] bg-[#A5A6C9] px-[49px] flex items-center justify-between">
        <!-- Logo + Identitas -->
        <div class="flex items-center gap-[30px]">
            <img
                :src="'/images/kai-logo.png'"
                alt="Logo KAI"
                class="w-[74px] h-auto object-contain"
            />

            <div class="flex flex-col">
                <h1 class="text-[15px] font-bold leading-[20px] text-[#30336F]">
                    PT. Kereta Api Indonesia
                </h1>

                <p class="text-[13px] font-normal leading-[20px] text-[#30336F]">
                    Sistem Manajemen Dokumen
                </p>
            </div>
        </div>

        <!-- Avatar -->
                <div
            class="w-[38px] h-[38px] rounded-full bg-[#D9D9E8] flex items-center justify-center text-[11px] font-bold text-[#464995]"
        >
            AD
        </div>
    </header>
</template>