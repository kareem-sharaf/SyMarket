import defaultTheme from 'tailwindcss/defaultTheme';
import colors from 'tailwindcss/colors';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './resources/**/*.vue',
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                primary: {
                    50: '#e6f2ff',
                    100: '#cce6ff',
                    200: '#99ceff',
                    300: '#66b5ff',
                    400: '#339dff',
                    500: '#0b83f0',
                    600: '#0069c7',
                    700: '#00539b',
                    800: '#003c70',
                    900: '#002545',
                    950: '#00152b',
                },
                success: {
                    50: '#e8fff6',
                    100: '#c6ffe6',
                    200: '#8fffd0',
                    300: '#4ef2b0',
                    400: '#17d08f',
                    500: '#00b777',
                    600: '#009461',
                    700: '#00724a',
                    800: '#004e34',
                    900: '#002a1d',
                },
                neutral: {
                    50: '#f8fafc',
                    100: '#f1f5f9',
                    200: '#e2e8f0',
                    300: '#cbd5f5',
                    400: '#94a3b8',
                    500: '#64748b',
                    600: '#475569',
                    700: '#334155',
                    800: '#1e293b',
                    900: '#0f172a',
                    950: '#020617',
                },
                accent: colors.emerald,
                warning: colors.amber,
                danger: colors.rose,
            },
            boxShadow: {
                'soft': '0 10px 30px rgba(15, 23, 42, 0.06)',
                'soft-dark': '0 10px 30px rgba(2, 6, 23, 0.45)',
            },
            transitionProperty: {
                width: 'width',
            },
        },
    },
    plugins: [
        require('@tailwindcss/forms'),
    ],
};

