<script setup>
import { Link } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    // Data needed for the contest card
    contest: {
        type: Object,
        required: true,
        default: () => ({
            id: 1,
            title: "Codeforces Round #915 (Div. 2)",
            platform: "Codeforces",
            type: "Div. 2",
            startTime: "18:35", // e.g., '18:35'
            startDate: "13/01/2026", // e.g., '13/01/2026'
            duration: "2 hours", // e.g., '2 hours 15 minutes'
            isUpcoming: true, // Should be computed based on date/time in a real app
            ratingChange: "Rated for Div. 2 (1400-1599)", // Specific contest detail
        }),
    },
});

// Helper to conditionally apply a background color based on contest type or platform
const platformBgClass = computed(() => {
    switch (props.contest.platform) {
        case 'Codeforces':
            return 'bg-red-600';
        case 'AtCoder':
            return 'bg-blue-600';
        default:
            return 'bg-gray-600';
    }
});
</script>

<template>
    <div class="
        bg-white rounded-xl shadow-xl overflow-hidden
        transition-all duration-300 hover:shadow-2xl
        relative z-10
        border border-black
    ">

        <div class="relative h-40 overflow-hidden bg-gray-900 flex items-center justify-center">

            <div class="absolute inset-0 opacity-20 bg-center bg-cover"
                 :class="platformBgClass"
                 style="background-image: url('https://via.placeholder.com/300x160/1f2937/ffffff?text=Contest');">
            </div>

            <div class="relative z-10 text-white text-center p-4">
                <p class="text-xs font-semibold uppercase tracking-widest text-red-400">
                    {{ contest.platform }}
                </p>
                <h3 class="text-3xl font-extrabold leading-tight mt-1">
                    {{ contest.type }}
                </h3>
            </div>

            <div class="absolute top-3 right-3 px-3 py-1 text-white text-xs font-bold uppercase rounded-full shadow-md"
                 :class="contest.isUpcoming ? 'bg-green-500' : 'bg-yellow-500'">
                {{ contest.isUpcoming ? 'Upcoming' : 'Running' }}
            </div>
        </div>

        <div class="p-6">
            <h4 class="text-xl font-bold text-dark-blue mb-4 leading-snug">
                {{ contest.title }}
            </h4>

            <div class="space-y-3 text-gray-700 text-base">

                <p class="flex items-center space-x-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-cyan-primary" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd" /></svg>
                    <span>{{ contest.startDate }}</span>
                </p>

                <p class="flex items-center space-x-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-cyan-primary" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l3 3a1 1 0 001.414-1.414L11 9.586V6z" clip-rule="evenodd" /></svg>
                    <span>{{ contest.startTime }} CET</span>
                </p>

                <p class="flex items-center space-x-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-cyan-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    <span>Duration: {{ contest.duration }}</span>
                </p>

                <p class="flex items-start space-x-2 pt-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-cyan-primary flex-shrink-0" viewBox="0 0 20 20" fill="currentColor"><path d="M7 3a1 1 0 000 2h6a1 1 0 100-2H7zM4 6a1 1 0 011-1h10a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1V6zM6 15a1 1 0 000 2h8a1 1 0 100-2H6z" /></svg>
                    <span class="text-sm italic text-gray-500">{{ contest.ratingChange }}</span>
                </p>

            </div>

            <div class="mt-6 flex justify-end">
                <Link
                    href="#"
                    class="
                    border border-black
                        flex items-center space-x-2
                        px-6 py-2
                        bg-cyan-primary text-white
                        text-lg font-semibold rounded-full
                        shadow-md hover:shadow-lg transition duration-200
                    "
                >
                    <span>view contest</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M12.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd" /></svg>
                </Link>
            </div>

        </div>
    </div>
</template>
