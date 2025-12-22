<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    // Data needed for the card
    session: {
        type: Object,
        required: true,
        default: () => ({
            id: 1,
            title: "C++ Utils for Problem Solving",
            imageUrl: "/images/session-placeholder.jpg", // Placeholder or dynamic image path
            isLive: true,
            speaker: "Soufyan Rachdi",
            time_scheduled: "20:00",
            date_scheduled: "10/11/2025",
            location: "Discord", // The new location field
        }),
    },
});
</script>

<template>
    <div class="
        bg-white rounded-xl shadow-xl overflow-hidden
        transition-all duration-300 p-2 hover:shadow-2xl
        relative z-10 /* Lift the card slightly above the grid */
        border border-black
    ">

        <div class="relative h-60 border rounded-md border-black overflow-hidden">
            <img
                :src="session.image_url"
                :alt="session.title"
                class="absolute inset-0 w-full h-full object-cover"
            />





        </div>

        <div class="p-6">
            <h4 class="text-2xl font-bold text-dark-blue mb-4">
                {{ session.title }}
            </h4>

            <div class="space-y-2 text-gray-700">
                <p class="flex items-center space-x-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-cyan-primary" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" /></svg>
                    <span>{{ session.speaker }}</span>
                </p>

                <p class="flex items-center space-x-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-cyan-primary" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l3 3a1 1 0 001.414-1.414L11 9.586V6z" clip-rule="evenodd" /></svg>
                    <span>{{ session.time_scheduled }}</span>
                </p>

                <p class="flex items-center space-x-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-cyan-primary" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd" /></svg>
                    <span>{{ session.date_scheduled }}</span>
                </p>

                <p class="flex items-center space-x-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-cyan-primary" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd" /></svg>
                    <span>{{ session.location }}</span>
                </p>
            </div>

            <div class="mt-6 flex justify-end">
                <Link
                    href="#"
                    class="
                        flex items-center space-x-2
                        px-6 py-2
                        bg-cyan-primary text-light-white
                        text-lg font-semibold rounded-full
                        shadow-md hover:shadow-lg transition duration-200
                        border border-black
                    "
>
                    <span>see more</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M12.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd" /></svg>
                  </Link>
            </div>

        </div>

    </div>
</template>
