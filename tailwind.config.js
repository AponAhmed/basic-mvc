/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './resources/views/**/*.php',   // all PHP templates
        './resources/assets/js/**/*.js' // JS files using Tailwind classes
    ],
    safelist: [
        'text-red-500',
        'text-green-500',
        'text-blue-500',
    ],
    theme: {
        extend: {},
    },
    plugins: [],
};
