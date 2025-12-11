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
                'primary-blue': '#0A66FF',
                'dark-blue': '#0F1E3A',
                'secondary-red': '#D62828',
                'soft-grey': '#F5F5F7',
                'light-grey': '#D9D9D9',
                'white': '#FFFFFF',
                'dark-text': '#1A1A1A',
                'medium-text': '#555555',
                'accent-green': '#2ECC71',
                'accent-orange': '#FF6B35',
            },
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
            },
            fontSize: {
                'title': ['1.875rem', { // 30px
                    lineHeight: '2.25rem',
                    fontWeight: '700',
                }],
                'section-header': ['1.375rem', { // 22px
                    lineHeight: '1.75rem',
                    fontWeight: '600',
                }],
                'body': ['1rem', { // 16px
                    lineHeight: '1.5rem',
                    fontWeight: '400',
                }],
                'button-text': ['1.125rem', { // 18px
                    lineHeight: '1.75rem',
                    fontWeight: '700',
                    letterSpacing: '0.05em',
                }],
            }
        },
    },

    plugins: [forms],
};
