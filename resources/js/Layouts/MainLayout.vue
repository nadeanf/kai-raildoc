<script setup>
import Header from '../Components/Header.vue'
import Sidebar from '../Components/Sidebar.vue'
</script>

<template>
    <div class="min-h-screen bg-white">
        <Header />

        <div class="flex gap-[16px] px-[35px] pt-[31px]">
            <Sidebar />

            <main class="flex-1 min-w-0">
                <slot />
            </main>
        </div>
    </div>
</template>