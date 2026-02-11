import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/**/*.js', // Garde ça pour ton JS du panier
        './resources/**/*.vue', // Si jamais tu utilises du Vue plus tard
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            // Tu peux ajouter tes couleurs personnalisées ici si besoin
            colors: {
                teal: {
                    500: '#14b8a6',
                    600: '#0d9488',
                }
            }
        },
    },

    plugins: [forms],
};
