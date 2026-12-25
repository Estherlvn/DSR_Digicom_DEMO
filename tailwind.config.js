import preset from './vendor/filament/support/tailwind.config.preset'

/** @type {import('tailwindcss').Config} */
export default {
  presets: [preset],

  content: [
    './resources/**/*.blade.php',
    './resources/**/*.js',
    './resources/**/*.vue',
    './app/Filament/**/*.php',
    './resources/views/filament/**/*.blade.php',
    './vendor/filament/**/*.blade.php',
  ],

  theme: {
    extend: {
      colors: {
        softBlue: '#F7FAFF',
      },
      backgroundImage: {
        'gradient-custom': 'linear-gradient(150deg, hsla(223, 100%, 95%, 1) 0%, hsla(225, 100%, 98%, 1) 32%, hsla(0, 0%, 96%, 1) 72%, hsla(0, 20%, 93%, 1) 100%)',
      },
    },
  },

  plugins: [],
};
