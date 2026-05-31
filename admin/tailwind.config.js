/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './resources/**/*.blade.php',
        './resources/**/*.js',
    ],
    safelist: [
        // Dynamic color classes used in dashboard stat cards
        { pattern: /^bg-(blue|green|purple|amber|yellow|pink|indigo|red)-100$/ },
        { pattern: /^text-(blue|green|purple|amber|yellow|pink|indigo|red)-700$/ },
    ],
    theme: {
        extend: {},
    },
    plugins: [
        require('@tailwindcss/forms'),
    ],
};
