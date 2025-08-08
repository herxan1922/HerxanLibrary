<template>
    <div class="min-h-screen bg-gray-100">
        <!-- Navbar -->
        <nav class="bg-white border-b border-gray-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between h-16 items-center">
                <div class="flex items-center space-x-8">
                    <Link href="/" class="text-lg font-bold text-purple-700">
                        HerxanLibrary
                    </Link>
                </div>

                <!-- Menu kanan -->
                <div class="flex items-center space-x-4">
                    <!-- Jika belum login -->
                    <template v-if="!$page.props.auth.user">
                        <Link v-if="$page.props.canLogin" href="/login" class="text-gray-600 hover:text-purple-700">
                            Login
                        </Link>
                        <Link v-if="$page.props.canRegister" href="/register" class="text-gray-600 hover:text-purple-700">
                            Register
                        </Link>
                    </template>

                    <!-- Jika sudah login -->
                    <template v-else>
                        <Link href="/dashboard" class="text-gray-600 hover:text-purple-700">
                            Dashboard
                        </Link>
                        <Link href="/profile" class="text-gray-600 hover:text-purple-700">
                            Profile
                        </Link>
                        <Link as="button" method="post" href="/logout" class="text-red-600 hover:text-red-800">
                            Logout
                        </Link>
                    </template>
                </div>
            </div>
        </nav>

        <!-- Header -->
        <header v-if="$slots.header" class="bg-white shadow">
            <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                <slot name="header" />
            </div>
        </header>

        <!-- Main content -->
        <main>
            <slot />
        </main>
    </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3'
</script>
