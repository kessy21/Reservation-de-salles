/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
    ],
    theme: {
        extend: {
            colors: {
                marine: {
                    DEFAULT: '#0F1B3C',
                    light: '#1A2A52',
                },
                gold: {
                    DEFAULT: '#E8A93B',
                    light: '#F0C46A',
                },
            },
        },
    },
    plugins: [],
}