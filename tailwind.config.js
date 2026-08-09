import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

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
            colors: {
                brand: {
                    DEFAULT: '#7B2CBF',
                    50: '#F9F0FF',
                    100: '#F3E8FF',
                    200: '#E9D5FF',
                    300: '#D8B4FE',
                    400: '#C084FC',
                    500: '#A855F7',
                    600: '#9333EA',
                    700: '#7B2CBF',
                    800: '#6B21A8',
                    900: '#581C87',
                },
                accent: {
                    DEFAULT: '#EC4899',
                    light: '#A855F7',
                },
                flame: {
                    DEFAULT: '#FF6B35',
                    50: '#FFF7ED',
                    100: '#FFEDD5',
                    500: '#FF8C5A',
                    600: '#FF6B35',
                },
                navy: {
                    DEFAULT: '#1E3A8A',
                    50: '#EEF2FF',
                    100: '#E0E7FF',
                    700: '#1E3A8A',
                },
                emerald: {
                    500: '#10B981',
                    600: '#059669',
                    700: '#047857',
                },
                cream: '#FEF9F3',
                lavender: '#F3E5F5',
            },
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                display: ['"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
            },
            letterSpacing: {
                eyebrow: '0.2em',
            },
            boxShadow: {
                soft: '0 1px 2px 0 rgb(15 23 42 / 0.05)',
                card: '0 2px 8px rgb(0 0 0 / 0.08)',
                lift: '0 12px 24px -8px rgb(15 23 42 / 0.18)',
                'pink-glow': '0 4px 15px rgba(236, 72, 153, 0.3)',
                'green-glow': '0 8px 20px rgba(16, 185, 129, 0.35)',
                'orange-glow': '0 4px 15px rgba(255, 107, 53, 0.3)',
                'purple-glow': '0 4px 15px rgba(168, 85, 247, 0.4)',
            },
            keyframes: {
                'fade-up': {
                    '0%': { opacity: '0', transform: 'translateY(16px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
                'fade-in': {
                    '0%': { opacity: '0' },
                    '100%': { opacity: '1' },
                },
                'bounce-down': {
                    '0%, 100%': { transform: 'translateY(0)' },
                    '50%': { transform: 'translateY(6px)' },
                },
            },
            animation: {
                'fade-up': 'fade-up 0.6s ease-out both',
                'fade-in': 'fade-in 0.8s ease-out both',
                'bounce-down': 'bounce-down 1.6s ease-in-out infinite',
            },
        },
    },

    plugins: [forms],
};
