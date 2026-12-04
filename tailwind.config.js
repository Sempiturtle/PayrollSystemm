import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',

    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            colors: {
                // AISAT College brand blue anchored to indigo scale;
                // slate, emerald, rose, and amber keep Tailwind's semantic defaults.
                indigo: {
                    50: '#f4f6fc',
                    100: '#e6ebf8',
                    200: '#cdd7f0',
                    300: '#a3b6e4',
                    400: '#6e8ad4',
                    500: '#465cbd',
                    600: '#1f2ba5',
                    700: '#171e87',
                    800: '#151b6d',
                    900: '#141958',
                    950: '#0c0e36',
                },
            },
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
            },
            boxShadow: {
                'soft': '0 1px 2px 0 rgb(15 23 42 / 0.04)',
                'card': '0 1px 3px 0 rgb(15 23 42 / 0.05), 0 1px 2px -1px rgb(15 23 42 / 0.04)',
                'card-hover': '0 4px 12px -2px rgb(15 23 42 / 0.07), 0 2px 4px -2px rgb(15 23 42 / 0.04)',
                'elevated': '0 10px 25px -5px rgb(15 23 42 / 0.08), 0 4px 10px -4px rgb(15 23 42 / 0.04)',
            },
        },
    },

    plugins: [forms],
};
