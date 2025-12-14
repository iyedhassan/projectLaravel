<script setup>
// 💡 CRITICAL IMPORTS for Inertia functionality
import { ref, watch } from 'vue';
import { router } from '@inertiajs/vue3';

// Component Imports
import AppLayout from '@/Layouts/AppLayout.vue';
import SessionCard from '@/Components/SessionCard.vue';

// ---------------------------------------------------------------------------------
// 1. DEFINE PROPS: Get data and state from the Laravel Controller
// ---------------------------------------------------------------------------------
const props = defineProps({
    sessions: { // The filtered array of sessions from the database
        type: Array,
        required: true,
        default: () => [],
    },
    filters: { // The current state of search and topic
        type: Object,
        default: () => ({ search: '', topic: 'All' }),
    },
    topicOptions: { // The full list of topics (optional, but good practice)
        type: Array,
        default: () => ['All', 'Algorithms', 'Data Structures', 'Techniques'],
    }
});

// 💡 ZIGGY ROUTE FIX (Essential for using route() function)
const route = window.route;

// ---------------------------------------------------------------------------------
// 2. INITIALIZE STATE: Use props.filters to pre-fill the form inputs
// ---------------------------------------------------------------------------------
// The ref values now start with whatever the server returned (e.g., if user searched 'C++')
const searchTerm = ref(props.filters.search || '');
const selectedTopic = ref(props.filters.topic || 'All');

// --- UI State (kept the same) ---
const isFilterSidebarOpen = ref(false);

// ---------------------------------------------------------------------------------
// 3. INERTIA FILTERING FUNCTION: Triggers a new server request
// ---------------------------------------------------------------------------------
const applyFilters = () => {
    router.get(
        route('sessions.index'), // Send the request back to the SessionsController index method
        {
            // Query parameters sent to Laravel
            search: searchTerm.value,
            topic: selectedTopic.value
        },
        {
            preserveScroll: true, // Maintain scroll position
            preserveState: true,  // Keep the form values in the URL
        }
    );
    isFilterSidebarOpen.value = false; // Close sidebar on mobile after clicking apply
};

// 💡 Watcher: Automatically apply filters when the topic dropdown changes
watch(selectedTopic, () => {
    applyFilters();
});

// Helper for resetting filters
const resetFilters = () => {
    searchTerm.value = '';
    selectedTopic.value = 'All';
    applyFilters();
};

</script>

<template>
    <AppLayout title="All Sessions">

        <header class="bg-gray-50 py-12 border-b border-gray-200">
            <div class="container mx-auto max-w-7xl px-4">
                <h1 class="text-4xl font-bold text-dark-blue">
                    All Sessions & Workshops
                </h1>
                <p class="mt-2 text-gray-600">
                    Browse our full archive of past and upcoming sessions.
                </p>
            </div>
        </header>

        <div class="container mx-auto max-w-7xl px-4 py-8 md:py-12">

            <div class="md:hidden mb-4">
                <button
                    @click="isFilterSidebarOpen = !isFilterSidebarOpen"
                    class="w-full py-2 px-4 bg-cyan-primary text-white rounded-lg flex items-center justify-center space-x-2"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zm0 6a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1v-2zm0 6a1 1 0 011-1h6a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1v-2z" /></svg>
                    <span>{{ isFilterSidebarOpen ? 'Hide Filters' : 'Show Filters' }}</span>
                </button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 lg:grid-cols-5 gap-8">

                <aside
                    class="md:col-span-1 border-r border-gray-200 pr-6"
                    :class="{ 'hidden': !isFilterSidebarOpen, 'block': isFilterSidebarOpen, 'md:block': true }"
                >
                    <div class="sticky top-4">
                        <h3 class="text-xl font-bold text-dark-blue mb-4 border-b pb-2">
                            Filter Options
                        </h3>

                        <div class="mb-6">
                            <label for="search" class="block text-sm font-medium text-gray-700 mb-2">
                                Search by Title or Speaker
                            </label>
                            <input
                                id="search"
                                v-model="searchTerm"
                                type="text"
                                @keyup.enter="applyFilters"
                                placeholder="e.g., C++ or Soufyan"
                                class="w-full p-2 border border-gray-300 rounded-lg shadow-sm focus:ring-cyan-primary focus:border-cyan-primary"
                            />
                        </div>

                        <div class="mb-6">
                            <label for="topic" class="block text-sm font-medium text-gray-700 mb-2">
                                Filter by Topic
                            </label>
                            <select
                                id="topic"
                                v-model="selectedTopic"
                                class="w-full p-2 border border-gray-300 rounded-lg shadow-sm focus:ring-cyan-primary focus:border-cyan-primary"
                            >
                                <option v-for="topic in props.topicOptions" :key="topic" :value="topic">
                                    {{ topic }}
                                </option>
                            </select>
                        </div>

                        <div class="space-y-3">
                            <button
                                @click="applyFilters"
                                class="w-full py-2 px-4 bg-cyan-primary text-white font-semibold rounded-lg hover:bg-cyan-600 transition"
                            >
                                Apply Filters
                            </button>

                            <button
                                @click="resetFilters"
                                class="w-full py-2 px-4 bg-gray-200 text-gray-700 font-semibold rounded-lg hover:bg-gray-300 transition"
                            >
                                Reset
                            </button>
                        </div>
                    </div>
                </aside>

                <main class="md:col-span-3 lg:col-span-4">

                    <div class="pattern-dots-md py-6 md:py-10 rounded-2xl border border-black min-h-screen">

                        <div class="px-4">
                            <h2 v-if="props.sessions.length > 0" class="text-2xl font-semibold text-dark-blue mb-6">
                                Showing {{ props.sessions.length }} Session{{ props.sessions.length !== 1 ? 's' : '' }}
                            </h2>
                            <h2 v-else class="text-2xl font-semibold text-red-500 mb-6 text-center">
                                No sessions found matching your criteria.
                            </h2>

                            <div class="
                                grid grid-cols-1 gap-8
                                sm:grid-cols-2
                                xl:grid-cols-3
                            ">

                                <SessionCard
                                    v-for="session in props.sessions"
                                    :key="session.id"
                                    :session="session"
                                />

                            </div>
                        </div>
                    </div>
                </main>
            </div>
        </div>
    </AppLayout>
</template>

<style scoped >
/* Re-include the dotted background style if it's not global */
.pattern-dots-md {
    background-color: #f7f8fd;
    background-image: radial-gradient(#d1d5db 2px, transparent 2px);
    background-size: 16px 16px;
    background-attachment: scroll;
}
</style>
