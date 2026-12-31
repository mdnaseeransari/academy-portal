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
            colors: {
                brand: {
                    DEFAULT: '#2c3e80',
                    dark: '#1e2d5e',
                    deep: '#121b3d',
                    soft: '#eef2fb',
                },
                accent: {
                    DEFAULT: '#b45309',
                    hover: '#92400e',
                    warm: '#d97706',
                    light: '#fef3c7',
                },
            },
            fontFamily: {
                sans: ['Plus Jakarta Sans', 'Figtree', ...defaultTheme.fontFamily.sans],
            },
        },
    },

    plugins: [forms],
};
