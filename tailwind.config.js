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
                sans: ['Tajawal', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                brand: {
                    50: '#eef3fb',
                    100: '#d8e4f6',
                    200: '#b6cbed',
                    300: '#88a8de',
                    400: '#5a82cd',
                    500: '#3b66bd',
                    600: '#2c50a0',
                    700: '#264283',
                    800: '#22386b',
                    900: '#1f3059',
                },
            },
        },
    },

    plugins: [forms],
};
