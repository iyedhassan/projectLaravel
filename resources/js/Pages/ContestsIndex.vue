<script setup>
import { ref, watch } from 'vue';
import { router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

// 💡 Props Definition: Get data and filter state from the Controller
const props = defineProps({
    contests: {
        type: Array,
        required: true,
        default: () => [],
    },
    filters: {
        type: Object,
        default: () => ({ filter: 'upcoming' }),
    },
    filterOptions: {
        type: Array,
        default: () => ['upcoming', 'past'],
    }
});

const route = window.route; // Ziggy route fix
const selectedFilter = ref(props.filters.filter || 'upcoming');

// 💡 Filtering Logic: Triggers Inertia visit on filter change
watch(selectedFilter, (newFilter) => {
    router.get(
        route('contests.index'),
        { filter: newFilter },
        { preserveScroll: true, preserveState: true }
    );
});

// A simple way to format date and time (you might need a library for better formatting)
const formatDateTime = (dateTime) => {
    if (!dateTime) return 'N/A';
    // Format: DD/MM/YYYY at HH:MM
    return new Date(dateTime).toLocaleString('en-US', {
        year: 'numeric',
        month: '2-digit',
        day: '2-digit',
        hour: '2-digit',
        minute: '2-digit',
        hour12: false
    }).replace(',', ' at');
};

// 💡 Helper to format minutes into a readable duration string (e.g., "2 hours 30 minutes")
const formatDuration = (minutes) => {
    if (!minutes || typeof minutes !== 'number') return 'N/A';
    const hours = Math.floor(minutes / 60);
    const remainingMinutes = minutes % 60;

    let parts = [];
    if (hours > 0) {
        parts.push(`${hours} hr${hours > 1 ? 's' : ''}`);
    }
    if (remainingMinutes > 0) {
        parts.push(`${remainingMinutes} min${remainingMinutes > 1 ? 's' : ''}`);
    }
    return parts.length > 0 ? parts.join(' ') : 'N/A';
};
</script>

<template>
    <AppLayout title="Contests">
        <header class="bg-gray-50 py-12 border-b border-gray-200">
            <div class="container mx-auto max-w-7xl px-4">
                <h1 class="text-4xl font-bold text-dark-blue">
                    Upcoming & Past Contests
                </h1>
                <p class="mt-2 text-gray-600">
                    Filter and view competitive programming events.
                </p>
            </div>
        </header>

        <div class="container mx-auto max-w-7xl px-4 py-8 md:py-12">

            <div class="mb-8 flex justify-between items-center">
                <h2 class="text-2xl font-semibold text-dark-blue">
                    Contests List
                </h2>

                <div class="flex items-center space-x-2">
                    <label for="date-filter" class="text-gray-700 font-medium">View:</label>
                    <select
                        id="date-filter"
                        v-model="selectedFilter"
                        class="p-2 border border-gray-300 rounded-lg shadow-sm focus:ring-cyan-primary focus:border-cyan-primary"
                    >
                        <option v-for="option in filterOptions" :key="option" :value="option">
                            {{ option.charAt(0).toUpperCase() + option.slice(1) }}
                        </option>
                    </select>
                </div>
            </div>

            <div v-if="props.contests.length > 0" class="space-y-6">
                <div
                    v-for="contest in props.contests"
                    :key="contest.id"
                    class="bg-white p-6 rounded-xl shadow-lg border border-gray-200 hover:shadow-xl transition"
                >
                    <h3 class="text-2xl font-bold text-dark-blue">{{ contest.title }}</h3>
                    <p class="text-gray-600 mt-1">Platform: <span class="font-semibold">{{ contest.platform }}</span></p>

                    <div class="mt-4 grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">

                        <div class="text-gray-500">
                            Start Time:
                            <span class="font-medium text-gray-800 block">{{ formatDateTime(contest.start_time) }}</span>
                        </div>

                        <div class="text-gray-500">
                            Duration:
                            <span class="font-medium text-gray-800 block">{{ formatDuration(contest.duration_minutes) }}</span>
                        </div>

                        <div class="text-gray-500">
                            Contest Type:
                            <span class="font-medium text-blue-700 block">{{ contest.type }}</span>
                        </div>

                        <div class="text-gray-500">
                            Status:
                            <span class="font-medium text-white px-2 py-0.5 rounded block text-center mt-0.5"
                                :class="contest.is_upcoming ? 'bg-green-500' : 'bg-red-500'">
                                {{ contest.is_upcoming ? 'Upcoming' : 'Past' }}
                            </span>
                        </div>

                        <div class="col-span-2 md:col-span-3 text-gray-500 pt-2">
                            Rating Change:
                            <span class="font-medium text-gray-700 block italic text-sm">{{ contest.rating_change }}</span>
                        </div>

                        <div class="flex justify-end items-end pt-2">
                            <a :href="contest.link" target="_blank" class="text-cyan-primary hover:underline font-semibold flex items-center space-x-1">
                                <span>View Contest</span>
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" /></svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div v-else class="text-center py-10 bg-gray-100 rounded-lg">
                <p class="text-xl text-gray-500">No {{ selectedFilter }} contests found.</p>
            </div>

        </div>
    </AppLayout>
</template>/template>
