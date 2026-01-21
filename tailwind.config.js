/** @type {import('tailwindcss').Config} */
module.exports = {
    content: [
        './templates/**/*.html.twig',
        './assets/**/*.js',
    ],
    theme: {
        extend: {
            colors: {
                'fretboard': {
                    'wood': '#8B4513',
                    'dark': '#4a2c2a',
                },
            },
        },
    },
    plugins: [],
}
