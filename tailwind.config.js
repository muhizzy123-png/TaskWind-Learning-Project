import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            // "Kincir pagi" palette, taken from the windmill photo.
            colors: {
                ink: '#2E2636',
                muted: '#5F5668',
                line: '#DDE1EA',
                cloud: '#EEF3F6',
                mist: { DEFAULT: '#C3D2E5', light: '#DDE3EF', dark: '#A9BDD3' },
                lavender: '#96A3C3',
                plum: '#7D6F86',
                coral: '#F3A195',
                // White text needs DEFAULT or darker; "soft" is for fills only.
                pine: { soft: '#678B8B', light: '#3F5D5D', DEFAULT: '#3C6261', dark: '#2F4B4B' },
            },
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
        },
    },

    plugins: [forms],
};
