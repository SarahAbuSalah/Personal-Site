// import defaultTheme from 'tailwindcss/defaultTheme';
// import forms from '@tailwindcss/forms';

// /** @type {import('tailwindcss').Config} */
// export default {
//     darkMode: 'class',

//     // منع تعارض Tailwind مع Bootstrap
//     corePlugins: {
//         preflight: false,
//     },

//     content: [
//         './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
//         './storage/framework/views/*.php',
//         './resources/views/**/*.blade.php',
//         './resources/js/**/*.js',
//     ],

//     theme: {
//         extend: {
//             fontFamily: {
//                 sans: ['Figtree', ...defaultTheme.fontFamily.sans],
//             },
//             colors: {
//                 brand: {
//                     DEFAULT: '#8c4161',
//                     light: '#b86287',
//                 },
//             },
//             boxShadow: {
//                 'brand-sm': '0 4px 6px -1px rgba(140, 65, 97, 0.2)',
//                 'brand-md': '0 10px 15px -3px rgba(140, 65, 97, 0.3)',
//                 'brand-focus': '0 0 0 4px rgba(140, 65, 97, 0.15)',
//             },
//         },
//     },

//     plugins: [forms],
// };


/** @type {import('tailwindcss').Config} */
module.exports = {
  corePlugins: {
    preflight: true,   // ← رجّعه true (أو احذف السطر كامل، true هو الافتراضي)
    container: true,   // ← ما عاد فيه داعي يكون false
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
