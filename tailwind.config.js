import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import typography from '@tailwindcss/typography';

// The teal (brand) and emerald (accent) classes used throughout the views
// read CSS variables, so the colours can be changed per deployment via
// BRAND_COLOR / BRAND_ACCENT_COLOR without rebuilding (see docs/BRANDING.md).
const shades = [50, 100, 200, 300, 400, 500, 600, 700, 800, 900, 950];
const fromVariables = (prefix) =>
    Object.fromEntries(shades.map((shade) => [shade, `rgb(var(--${prefix}-${shade}) / <alpha-value>)`]));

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
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                teal: fromVariables('brand'),
                emerald: fromVariables('accent'),
            },
        },
    },

    plugins: [forms, typography],
};
