<script setup>

import AppLayout from '@/Layouts/AppLayout.vue';
import SessionCard from '@/Components/SessionCard.vue';
import ContestCard from '@/Components/ContestCard.vue';
import ResourceCard from '@/Components/ResourceCard.vue';

const sessions = [
    {
        id: 1,
        title: "C++ Utils for Problem Solving",
        imageUrl: "/images/image1.jpg", // Placeholder
        isLive: true,
        speaker: "Soufyan Rachdi",
        time: "20:00",
        date: "10/11/2025",
        location: "Discord",
    },
    {
        id: 2,
        title: "Complexity and search algorithms",
        imageUrl: "/images/image2.jpg", // Placeholder
        isLive: false,
        speaker: "Iyed Hassen",
        time: "14:00",
        date: "15/10/2025",
        location: "The Hive",
    },
    {
        id: 3,
        title: "Two Pointers",
        imageUrl: "/images/image3.jpg", // Placeholder
        isLive: false,
        speaker: "Yahya Drine",
        time: "14:00",
        date: "22/10/2025",
        location: "Amphi 4",
    },
    // Add more sessions as needed
];
const contests = [
    {
        id: 101,
        title: "Codeforces Round #915 (Div. 2)",
        platform: "Codeforces",
        type: "Div. 2",
        startTime: "18:35",
        startDate: "13/01/2026",
        duration: "2 hours",
        isUpcoming: true,
        ratingChange: "Rated for Div. 2 (1400-1599)",
    },
    {
        id: 102,
        title: "AtCoder Beginner Contest 336",
        platform: "AtCoder",
        type: "ABC",
        startTime: "21:00",
        startDate: "20/01/2026",
        duration: "1 hour 40 minutes",
        isUpcoming: true,
        ratingChange: "Rated for all users",
    },
];
const resources = [
    {
        id: 201,
        title: "Competitive Programmer’s Handbook",
        description: "A free, high-quality book that covers all the common algorithms and data structures needed for competitive programming.",
        type: "Book",
        link: "https://cpbook.net/",
    },
    {
        id: 202,
        title: "Binary Search: The Core Concept",
        description: "A short tutorial video explaining the binary search algorithm, its preconditions, and common pitfalls in implementation.",
        type: "Video",
        link: "https://www.youtube.com/watch?v=XYZ", // Placeholder
    },
    {
        id: 203,
        title: "Official C++ STL Documentation",
        description: "Direct link to the C++ Standard Template Library reference for quick lookups during contests or practice.",
        type: "Documentation",
        link: "https://en.cppreference.com/w/cpp/container",
    },
];
</script>


<template>
    <AppLayout title="Test Page">

       <header class="py-24 md:py-36 text-center relative z-10 ">
            <div class="container mx-auto max-w-5xl px-4">

                <h1 class="
                    text-6xl md:text-8xl lg:text-9xl
                    font-junicode font-normal
                    text-dark-blue leading-tight
                    mb-8
                ">
                    Competitive Programming Club ISIMG
                </h1>

                <p class="
                    text-xl md:text-2xl lg:text-3xl
                    font-sans font-normal
                    text-gray-600
                    max-w-3xl mx-auto
                ">
                    where students learn problem solving, practice competitive programming, and prepare together for contests like ICPC.
                </p>


            </div>
        </header>
<section class="py-12 md:py-20 lg:py-24 ">
            <div class="pattern-dots-md py-10 md:py-16 max-w-8xl rounded-2xl
            border border-black">

                <div class="container mx-auto max-w-7xl px-4">

                    <h2 class="text-4xl font-bold text-center text-dark-blue mb-12">
                        Latest Sessions
                    </h2>

                    <div class="
                        grid grid-cols-1 gap-8
                        sm:grid-cols-2
                        lg:grid-cols-3
                    ">

                        <SessionCard
                            v-for="session in sessions"
                            :key="session.id"
                            :session="session"
                        />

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

                    <div class="
                        grid grid-cols-1 gap-8
                        md:grid-cols-2
                        lg:grid-cols-3 /* Use 3 columns for consistency with sessions */
                    ">

                        <ContestCard
                            v-for="contest in contests"
                            :key="contest.id"
                            :contest="contest"
                        />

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

                    <div class="
                        grid grid-cols-1 gap-8
                        md:grid-cols-2
                        lg:grid-cols-3
                    ">

                        <ResourceCard
                            v-for="resource in resources"
                            :key="resource.id"
                            :resource="resource"
                        />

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
