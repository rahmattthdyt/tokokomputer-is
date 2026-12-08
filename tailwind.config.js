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
                sans: ['"Plus Jakarta Sans"', '-apple-system', 'BlinkMacSystemFont', '"SF Pro Text"', '"Segoe UI"', ...defaultTheme.fontFamily.sans],
                display: ['"Plus Jakarta Sans"', '-apple-system', 'BlinkMacSystemFont', '"SF Pro Display"', '"Segoe UI"', ...defaultTheme.fontFamily.sans],
                mono: ['"JetBrains Mono"', ...defaultTheme.fontFamily.mono],
            },
            colors: {
                apple: {
                    canvas: '#FFFFFF',
                    surface: '#F5F5F7',
                    border: '#D2D2D7',
                    hairline: '#E5E5EA',
                    ink: '#1D1D1F',
                    muted: '#515154',
                    subtle: '#6E6E73',
                    primary: '#0066CC',
                    'primary-hover': '#0052A3',
                    accent: '#B45309',
                    'accent-soft': '#FEF3C7',
                    dark: '#111111',
                },
            },
        },
    },

    plugins: [forms],
};
