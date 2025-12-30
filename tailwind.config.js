import defaultTheme from 'tailwindcss/defaultTheme';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.vue',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Poppins', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                'fresh-sky': '#00A7E1',  // Bright Blue (Highlights)
                'ink-black': '#00171F',  // Darkest (Backgrounds/Text)
                'deep-space': '#003459', // Dark Blue (Secondary BGs)
                'cerulean': '#007EA7',   // Medium Blue (Buttons/Links)
            },
        },
    },

    plugins: [require('@tailwindcss/forms')],
};