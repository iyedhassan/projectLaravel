<script setup>
import { Link } from '@inertiajs/vue3';
import { computed } from 'vue';

// Define the structure for any resource item
const props = defineProps({
    resource: {
        type: Object,
        required: true,
        default: () => ({
            id: 1,
            title: "Understanding Time Complexity (O(N) vs O(N^2))",
            description: "A comprehensive article explaining how to analyze the efficiency of your algorithms using Big O notation.",
            type: "article", // article, video, tool, documentation, book, etc.
            link: "#", // The external or internal URL
        }),
    },
});

// Helper to determine the visual style based on the resource type
const typeStyles = computed(() => {
    switch (props.resource.topic.toLowerCase()) {
        case 'article':
        case 'documentation':
            return {
                icon: '<svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>',
                color: 'text-blue-600 bg-blue-100',
            };
        case 'video':
            return {
                icon: '<svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" /></svg>',
                color: 'text-red-600 bg-red-100',
            };
        case 'tool':
        case 'external link':
            return {
                icon: '<svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" /></svg>',
                color: 'text-green-600 bg-green-100',
            };
        default:
            return {
                icon: '<svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 0v10c0 2.21-3.582 4-8 4s-8-1.79-8-4" /></svg>',
                color: 'text-gray-600 bg-gray-100',
            };
    }
});
</script>

<template>
    <div class="
        bg-white rounded-xl shadow-lg overflow-hidden
        transition-all duration-300 hover:shadow-xl
        relative z-10
        border border-black flex flex-col justify-between
    ">

        <div class="p-6 flex-grow">
            <div class="flex items-center space-x-3 mb-4">
                <div class="p-2 rounded-full border border-black" :class="typeStyles.color" v-html="typeStyles.icon">
                    </div>
                <span class="text-xs border border-black font-semibold uppercase tracking-wider rounded-full px-3 py-1"
                      :class="typeStyles.color">
                    {{ resource.topic }}
                </span>
            </div>

            <h4 class="text-xl font-bold text-gray-900 mb-3 leading-snug">
                {{ resource.title }}
            </h4>

            <p class="text-gray-600 text-base line-clamp-3">
                {{ resource.description }}
            </p>
        </div>

        <div class="p-6 pt-0 flex justify-end">
            <Link
                :href="resource.link"
                target="_blank"
                class="
                    flex items-center space-x-2
                    px-6 py-2
                    bg-cyan-primary text-white
                    text-lg font-semibold rounded-full
                    shadow-md hover:shadow-lg transition duration-200
                border border-black
                "
            >
                <span>Access Resource</span>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M12.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd" /></svg>
            </Link>
        </div>

    </div>
</template>
