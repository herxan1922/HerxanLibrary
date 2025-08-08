<template>
    <MainLayout>
        <template #header>
            Dashboard
        </template>

        <div class="p-6">
            <p class="text-lg">Halo, {{ $page.props.auth.user.name }}!</p>
            <p class="mt-2">Selamat datang kembali di HerxanLibrary.</p>
        </div>
    </MainLayout>
</template>

<script setup>
import MainLayout from '@/Layouts/MainLayout.vue'
</script>
