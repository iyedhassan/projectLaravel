<script setup>
import { ref, watch } from 'vue';
import { router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

// 💡 Props Definition
const props = defineProps({
    resources: {
        type: Array,
        required: true,
        default: () => [],
    },
    topics: {
        type: Array,
        default: () => [],
    },
    filters: {
        type: Object,
        default: () => ({ topic: null }),
    }
});

const route = window.route; // Assuming you are using Ziggy
const selectedTopic = ref(props.filters.topic || '');

// 💡 Filtering Logic: Triggers Inertia visit on filter change
watch(selectedTopic, (newTopic) => {
    // If newTopic is empty string, send null for the filter
    const topicParam = newTopic === '' ? null : newTopic;

    router.get(
        route('resources.index'),
        { topic: topicParam },
        { preserveScroll: true, preserveState: true }
    );
});
</script>

<template>
    <AppLayout title="Resources">
        <header class="bg-gray-50 py-12 border-b border-gray-200">
            <div class="container mx-auto max-w-7xl px-4">
                <h1 class="text-4xl font-bold text-dark-blue">
                    Programming Resources
                </h1>
                <p class="mt-2 text-gray-600">
                    Curated links to algorithms, data structures, and language tutorials.
                </p>
            </div>
        </header>

        <div class="container mx-auto max-w-7xl px-4 py-8 md:py-12">

            <div class="mb-8 flex justify-between items-center">
                <h2 class="text-2xl font-semibold text-dark-blue">
                    Resource Library
                </h2>

                <div class="flex items-center space-x-2">
                    <label for="topic-filter" class="text-gray-700 font-medium">Filter by Topic:</label>
                    <select
                        id="topic-filter"
                        v-model="selectedTopic"
                        class="p-2 border border-gray-300 rounded-lg shadow-sm focus:ring-cyan-primary focus:border-cyan-primary"
                    >
                        <option value="">All Topics</option>
                        <option v-for="topic in props.topics" :key="topic" :value="topic">
                            {{ topic }}
                        </option>
                    </select>
                </div>
            </div>

            <div v-if="props.resources.length > 0" class="space-y-6">
                <div
                    v-for="resource in props.resources"
                    :key="resource.id"
                    class="bg-white p-6 rounded-xl shadow-lg border border-gray-200 hover:shadow-xl transition flex justify-between items-start"
                >
                    <div>
                        <h3 class="text-2xl font-bold text-dark-blue">{{ resource.title }}</h3>
                        <p class="text-sm text-cyan-primary mt-1">{{ resource.topic }}</p>
                        <p class="text-gray-600 mt-2">{{ resource.description }}</p>
                    </div>

                    <a :href="resource.link" target="_blank" class="flex items-center space-x-1 text-lg font-semibold text-green-600 hover:text-green-700 transition">
                        <span>Go to Resource</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path d="M11 3a1 1 0 100 2h2.586l-6.293 6.293a1 1 0 101.414 1.414L15 6.414V9a1 1 0 102 0V4a1 1 0 00-1-1h-5z" /><path d="M5 5a2 2 0 00-2 2v8a2 2 0 002 2h8a2 2 0 002-2v-3a1 1 0 10-2 0v3H5V7h3a1 1 0 000-2H5z" /></svg>
                    </a>
                </div>
            </div>

            <div v-else class="text-center py-10 bg-gray-100 rounded-lg">
                <p class="text-xl text-gray-500">No resources found for the selected topic.</p>
            </div>

        </div>
    </AppLayout>
</template>
