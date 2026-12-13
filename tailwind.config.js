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
                primary: {
                    DEFAULT: '#6B4E9B',
                    dark: '#54397F',
                    50: '#F7F3FB',
                    100: '#EDE7F6',
                    200: '#DDD2EC',
                    700: '#54397F',
                    800: '#48336A',
                    900: '#35264F',
                },
                lavender: '#EDE7F6',
                blush: '#FBEFF1',
                mint: '#E3EFEA',
                cream: '#FAF7F2',
                ink: '#1F1B2E',
                muted: '#6B6880',
                border: '#E8E4EF',
                brand: {
                    50: '#F7F3FB',
                    100: '#EDE7F6',
                    500: '#6B4E9B',
                    700: '#54397F',
                    800: '#48336A',
                    900: '#35264F',
                },
                pen: '#FACC15',
                success: '#2E8B6A',
                warning: '#D98E04',
                danger: '#D14343',
            },
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                display: ['Playfair Display', ...defaultTheme.fontFamily.serif],
            },
        },
    },

    plugins: [forms],
};
