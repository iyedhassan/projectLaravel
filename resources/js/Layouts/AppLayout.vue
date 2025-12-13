<script setup>
import { Head } from '@inertiajs/vue3';

// Assuming your logo path is stable now
const logoUrl = '/images/logo.png';

defineProps({
    title: String,
});
</script>

<template>
    <Head :title="title" />

    <div class=" bg-light-white relative">
<nav class="sticky top-0 z-30 w-full bg-light-white shadow-md border-b border-gray-100 transition-all  shadow-cyan-primary/30">

            <div class="container mx-auto nav-link px-6 py-2 flex items-center justify-between">

                <a href="/" class="flex items-center space-x-2">
                    <img :src="logoUrl" alt="CPC Logo" class="h-20 w-auto">
                </a>

                <div class="flex space-x-10 text-xl font-bold text-dark-blue">
                    <a href="/courses" class="hover:text-cyan-primary transition duration-200">Sessions</a>
                    <a href="/articles" class="hover:text-cyan-primary transition duration-200">Resources</a>
                    <a href="/competitions" class="hover:text-cyan-primary transition duration-200">Contests</a>
                    <a href="/profile" class="hover:text-cyan-primary transition duration-200">Profile</a>
                </div>
            </div>
        </nav>
        <main class="relative z-0 grid-background">
            <slot />
        </main>

    </div>
</template>

<style scoped>
.nav-link {
    /* Subtle White Text Shadow */
    text-shadow:
        1px 1px 2px rgba(255, 255, 255, 0.4), /* Soft highlight on the bottom right */
        -1px -1px 2px rgba(255, 255, 255, 0.4); /* Soft highlight on the top left */
}


.grid-background {
    /* Set a base background color to ensure the grid is visible */
    background-color: #f7f8fd;

    /* Apply the grid pattern */
    background-image:
        linear-gradient(to right, #80808050 1px, transparent 1px),
        linear-gradient(to bottom, #80808050 1px, transparent 1px);

    /* Set the size of the grid squares */
    background-size: 24px 24px;

    /* Optional: Ensure content (slot) has some padding or margins */
    min-height: calc(100vh - 60px); /* Ensures it fills the screen below the navbar */
}
</style>
