// tailwind.config.js

/** @type {import('tailwindcss').Config} */
module.exports = {
    // CRITICAL: Ensure this 'content' array includes all your Vue, JS, and Blade files
    content: [
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './resources/**/*.vue', // This is essential for your Vue components!
    ],
    theme: {
        extend: {
            colors: {
                'dark-blue': '#0c0d2e', // For the dark blue
                'light-white': '#f7f8fd', // For the background white
                'cyan-primary': '#19c2ea', // For the cyan accent
            },
            // 2. Add your custom font family
            fontFamily: {
                'sans': ['Bricolage Grotesque', 'sans-serif'],
                'junicode': ['Junicode', 'sans-serif'],
            },
        },
    },
    plugins: [],
}
