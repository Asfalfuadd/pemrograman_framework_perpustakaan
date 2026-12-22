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
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                primary: '#78716C',
                'on-primary': '#FFFFFF',
                secondary: '#92400E',
                'on-secondary': '#FFFFFF',
                accent: '#D97706',
                'on-accent': '#000000',
                surface: '#FFFBEB',
                'on-surface': '#0F172A',
            },
        },
    },

    plugins: [forms],
};
