

/** @type {import('tailwindcss').Config} */
module.exports = {
  corePlugins: {
    preflight: true,
    container: true,   
  },
  content: [
    "./resources/views/**/*.blade.php",
    "./resources/js/**/*.js",
  ],
  theme: {
    extend: {
      colors: {
        brand: {
          DEFAULT: '#8c4161',
          light: '#b86287',
        },
      },
      boxShadow: {
        'brand-sm': '0 4px 6px -1px rgba(140, 65, 97, 0.2)',
        'brand-md': '0 10px 15px -3px rgba(140, 65, 97, 0.3)',
        'brand-focus': '0 0 0 4px rgba(140, 65, 97, 0.15)',
      },
    },
  },
  plugins: [],
}
