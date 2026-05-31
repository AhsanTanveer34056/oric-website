/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    './**/*.php',
    '!./admin/**',
    '!./vendor/**',
    './assets/js/**/*.js',
  ],

  // Safelist classes that are built dynamically in PHP/JS and can't be statically scanned
  safelist: [
    // Notification toast colours (built via JS object lookup)
    'bg-green-500', 'bg-red-500', 'bg-yellow-500', 'bg-blue-500',
    'text-gray-900',
    // Dynamic event-type colour classes stored in PHP arrays
    'bg-blue-600', 'bg-purple-600', 'bg-indigo-600', 'bg-amber-600',
    'text-blue-600', 'text-purple-600', 'text-indigo-600', 'text-amber-600',
    'bg-blue-700', 'hover:bg-blue-700',
    'bg-purple-700', 'hover:bg-purple-700',
    'bg-indigo-700', 'hover:bg-indigo-700',
    'bg-amber-700', 'hover:bg-amber-700',
  ],

  theme: {
    extend: {
      colors: {
        primary: {
          50:  '#f0fdf4',
          100: '#dcfce7',
          200: '#bbf7d0',
          300: '#86efac',
          400: '#4ade80',
          500: '#22c55e',
          600: '#16a34a',
          700: '#15803d',
          800: '#166534',
          900: '#14532d',
        },
        accent: {
          400: '#facc15',
          500: '#eab308',
          600: '#ca8a04',
        },
      },
      fontFamily: {
        poppins: ['Poppins', 'sans-serif'],
        inter:   ['Inter',   'sans-serif'],
      },
    },
  },

  plugins: [],
};