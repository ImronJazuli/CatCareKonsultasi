import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.{js,jsx,ts,tsx}',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                serif: ['Instrument Serif', ...defaultTheme.fontFamily.serif],
            },
            colors: {
                catcare: {
                    bg: '#f5f5ff',
                    ink: '#2a2a4a',
                    muted: '#6c6c8a',
                    primary: '#6e56cf',
                    secondary: '#e4dfff',
                    accent: '#d8e6ff',
                    border: '#e0e0f0',
                    danger: '#ff5470',
                    warning: '#f59e0b',
                    success: '#16a34a',
                },
            },
        },
    },

    plugins: [forms],
};
