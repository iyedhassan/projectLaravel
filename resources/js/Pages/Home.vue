<script setup>
import { Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import SessionCard from '@/Components/SessionCard.vue';
import ContestCard from '@/Components/ContestCard.vue';
import ResourceCard from '@/Components/ResourceCard.vue';
const route = window.route;

// 💡 Define props to receive data from the HomeController
const props = defineProps({
    sessions: {
        type: Array,
        required: true,
    },
    contests: {
        type: Array,
        required: true,
    },
    resources: {
        type: Array,
        required: true,
    }
});
</script>

<template >
    <AppLayout title="Home">
        <header class="py-24 md:py-36 text-center relative z-10 ">
            <div class="container mx-auto max-w-5xl px-4">

                <h1 class="
                    text-6xl md:text-8xl lg:text-9xl
                    font-junicode font-normal
                    text-dark-blue leading-tight mb-8
                ">
                    Competitive Programming Club ISIMG
                </h1>

                <p class="
                    text-xl md:text-2xl lg:text-3xl
                    font-bricolage font-normal
                    text-gray-600 max-w-3xl mx-auto
                ">
                    where students learn problem solving, practice competitive programming, and prepare together for contests like ICPC.
                </p>

                <div class="mt-12">
                    <a href="/start" class="
                        inline-block px-12 py-4
                        bg-cyan-primary text-white
                        text-xl font-bold rounded-full
                        shadow-lg hover:shadow-xl transition duration-300
                    ">
                        Start Your Journey
                    </a>
                </div>
            </div>
        </header>
        <section class="py-12 md:py-20 lg:py-24 ">
            <div class="pattern-dots-md py-10 md:py-16 max-w-8xl rounded-2xl border border-black">
                <div class="container mx-auto max-w-7xl px-4">
                    <h2 class="text-4xl font-bold text-center text-dark-blue mb-12">
                        Latest Sessions
                    </h2>

                    <div v-if="props.sessions.length > 0" class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3">
                        <SessionCard
                            v-for="session in props.sessions"
                            :key="session.id"
                            :session="session"
                        />
                    </div>
                    <div v-else class="text-center text-xl text-gray-500">
                        No sessions scheduled yet.
                    </div>

                    <div class="text-center mt-8">
                        <Link
                            :href="route('sessions.index')"
                            class="
                                inline-flex items-center space-x-2
                                px-8 py-3
                                bg-dark-blue text-white
                                text-xl font-semibold rounded-full
                                shadow-lg hover:bg-cyan-primary transition duration-300
                            "
                        >
                            <span>View All Sessions ({{ props.sessions.length }}+)</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg>
                        </Link>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-12 md:py-20 lg:py-24 ">
            <div class="pattern-dots-md py-10 md:py-16 max-w-8xl rounded-2xl border border-black">
                <div class="container mx-auto max-w-7xl px-4">
                    <h2 class="text-4xl font-bold text-center text-dark-blue mb-12">
                        Upcoming Contests
                    </h2>

                    <div v-if="props.contests.length > 0" class="grid grid-cols-1 gap-8 md:grid-cols-2 lg:grid-cols-3">
                        <ContestCard
                            v-for="contest in props.contests"
                            :key="contest.id"
                            :contest="contest"
                        />
                    </div>
                    <div v-else class="text-center text-xl text-gray-500">
                        No upcoming contests scheduled.
                    </div>

                    <div class="text-center mt-8">
                        <Link
                            :href="route('contests.index')"
                            class="
                                inline-flex items-center space-x-2
                                px-8 py-3
                                bg-dark-blue text-white
                                text-xl font-semibold rounded-full
                                shadow-lg hover:bg-cyan-primary transition duration-300
                            "
                        >
                            <span>View All Contests ({{ props.contests.length }}+)</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg>
                        </Link>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-12 md:py-20 lg:py-24 ">
            <div class="pattern-dots-md py-10 md:py-16 max-w-8xl rounded-2xl border border-black">
                <div class="container mx-auto max-w-7xl px-4">
                    <h2 class="text-4xl font-bold text-center text-dark-blue mb-12">
                        Essential Resources
                    </h2>

                    <div v-if="props.resources.length > 0" class="grid grid-cols-1 gap-8 md:grid-cols-2 lg:grid-cols-3">
                        <ResourceCard
                            v-for="resource in props.resources"
                            :key="resource.id"
                            :resource="resource"
                        />
                    </div>
                    <div v-else class="text-center text-xl text-gray-500">
                        No resources have been added yet.
                    </div>

                    <div class="text-center mt-8">
                        <Link
                            :href="route('resources.index')"
                            class="
                                inline-flex items-center space-x-2
                                px-8 py-3
                                bg-dark-blue text-white
                                text-xl font-semibold rounded-full
                                shadow-lg hover:bg-cyan-primary transition duration-300
                            "
                        >
                            <span>View All Resources ({{ props.resources.length }}+)</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg>
                        </Link>
                    </div>
                </div>
            </div>
        </section>

    </AppLayout>
</template>
<style scoped >
.pattern-dots-md {
    /* Uses a repeating radial gradient to draw circles */
    background-color: #f7f8fd; /* White background */
    background-image: radial-gradient(#d1d5db 2px, transparent 2px); /* Use a shade of gray for dots */
    background-size: 16px 16px; /* Dot spacing: 1rem (16px) */
    background-attachment: scroll; /* Ensures the dots scroll with the content */
}
</style>
