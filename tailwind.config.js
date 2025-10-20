// tailwind.config.js

/** @type {import('tailwindcss').Config} */
export default {
  content: [
    // Gunakan path ini untuk tes. Ini akan memindai semua file blade di dalam folder views.
    './resources/views/**/*.blade.php',
    './resources/js/**/*.js',
  ],
  theme: {
    extend: {},
  },
  plugins: [],
}