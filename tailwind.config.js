const defaultTheme = require('tailwindcss/defaultTheme')
const colors = require('tailwindcss/colors')

module.exports = {
  mode: 'jit',
  purge: [
    './resources/**/*.blade.php',
    './resources/**/*.js',
    './frontend/**/*.jsx',
    "./node_modules/@themesberg/**/*.js",
    './resources/frontend/**/*.jsx',
  ],
  content: ['./src/**/*.{html,js}'],
  darkMode: false, // or 'media' or 'class'
  theme: {
    fontFamily: {
      'sans': ['"Source Sans 3"', '"Source Sans Pro"', ...defaultTheme.fontFamily.sans],
      'serif': ['"DM Serif Text"', ...defaultTheme.fontFamily.serif]
    },
    extend: {
      colors: {
        gray: colors.neutral,
        primary: {
          DEFAULT: '#0eb1ad',
          'dark': '#218584',
          'darker': '#265B5A',
        },
      },
      inset: {
        '1/6': '16.666667%'
      },
      screens: {
        'print': {'raw': 'print'},
      }
    },
  },
  variants: {
    extend: {
      // borderWidth: ['hover'],
      display: ['group-hover'],
      translate: ['group-hover'],
      scale: ['group-hover'],
      backgroundColor: ['even'],
    },
  },
  plugins: [
    require('@tailwindcss/typography'),
    require('@tailwindcss/forms'),
    require('@tailwindcss/line-clamp'),
    require('@tailwindcss/aspect-ratio'),
  ]
}
