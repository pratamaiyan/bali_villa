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
        primary: '#1F2937',
        secondary: '#F59E0B',
        accent: '#10B981',
      }
    },
  },
  plugins: [],
}