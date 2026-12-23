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
                // Outline of form fields: 3:1 on white.
                edge: '#8C8499',
                // Errors and destructive buttons. Coral is only for overdue tasks and counts.
                danger: { DEFAULT: '#A63D33', dark: '#8A2F27' },
                // Priority icons only, always next to the word.
                priority: { low: '#12A150', medium: '#EB6E00', high: '#E5262B' },
                // White text needs DEFAULT or darker; "pale" and "soft" are for fills only.
                pine: { pale: '#DCE8E4', soft: '#678B8B', light: '#3F5D5D', DEFAULT: '#3C6261', dark: '#2F4B4B' },
            },
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
        },
    },

    plugins: [forms],
};
