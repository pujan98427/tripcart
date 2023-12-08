/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "resources/**/*.{vue,blade.php,js}",
    'node_modules/preline/dist/*.js',
  ],
  theme: {
    extend: {
      colors: {
        primary: {
          100: '#F3FAFA',
          150: '#E9F5F5',
          200: '#D1ECEC',
          300: '#8ED1D1',
          400: '#1DA4A4',
          500: '#1A9393',
          600: '#147272',
          700: '#0E5252',
          800: '#0B4141',
          900: '#052020',
        },
        base: {
          100: '#93A1B0',
          150: '#F9FAFB',
          200: '#748494',
          250: '#F4F8FB',
          300: '#556575',
          400: '#405261',
          500: '#253642',
          600: '#1D2B36',

        },

        'light-grey': '#F2F4F7',
        'dark': '#D0D5DD',
        'light': '#EAECF0',
        'alert-green': '#12B76A',
        'alert-red': '#D92D20',
        'white': '#ffff',
      },
      fontSize: {
        xs: ['0.75rem', '1.5'],
        sm: ['0.875rem', '1.42'],
        base: ['1rem', '1.75'],
        lg: ['1.125rem', '1.6'],
        xl: ['1.25rem', '1.6'],
        '2xl': ['clamp(1.25rem, calc(1.25rem + ((1vw - 7.68px) * 0.1736)), 1.375rem)', '1.2'],
        '3xl': ['clamp(1.375rem, calc(1.375rem + ((1vw - 7.68px) * 0.1736)), 1.5rem)', '1.2'],
        '4xl': ['clamp(1.5rem, calc(1.57em + ((1vw - 7.68px) * 0.3472)), 1.75rem)', '1.21'],
        '5xl': ['clamp(1.75rem, calc(1.57em + ((1vw - 7.68px) * 0.3472)), 2rem)', '1.21'],
        '40': ['clamp(1.75rem, calc(1.5rem + ((1vw - 0.48rem) * 1.3889)), 2.5rem)', '1.4'],
        '48': ['clamp(2.15rem, calc(1.5rem + ((1vw - 0.48rem) * 1.3889)), 3rem)', '1.4'],
        '60': ['clamp(2.1875rem, calc(2.1875rem + ((1vw - 0.48rem) * 2.1701)), 3.75rem)'],

      },

      fontFamily: {
        body: ['Inter', 'sans-serif'],
      },
      padding: {
        18: '18px',
        25: '25px',
        26: '26px',
        60: 'clamp(40px, calc(2.1875rem + ((1vw - 7.68px) * 1.2277)), 60px)',
        70: 'clamp(48px, calc(2.5rem + ((1vw - 7.68px) * 2.6042)), 70px)',
        95: 'clamp(55px, calc(2.5rem + ((1vw - 7.68px) * 2.6042)), 95px)',
        100: 'clamp(65px, calc(2.5rem + ((1vw - 7.68px) * 2.6042)), 100px)',
        118: 'clamp(60px, calc(2.8125rem + ((1vw - 7.68px) * 8.1473)), 118px)',
        135: 'clamp(40px, calc(3.125rem + ((1vw - 7.68px) * 7.3785)), 135px)',
        207: 'clamp(100px, calc(5rem + ((1vw - 7.68px) * 14.1741)), 207px)'
      },
      maxWidth: {
        540: '540px'
      },
      margin: {
        18: '18px',
        24: '24px',
        26: '26px',
        46: 'clamp(35px, calc(2.1875rem + ((1vw - 7.68px) * 1.2277)), 46px)',
      },
      borderRadius: {
        8: '8px',
        10: '10px',
      },
      boxShadow: {
        1: '0px 1px 2px rgba(16, 24, 40, 0.05)',
        2: '0px 4px 10px rgba(0,0,0,0.1)',
        3: '0px 5px 30px rgba(21, 48, 68, 0.04)',
        4: ' 0px 1px 3px rgba(0, 0, 0, 0.1)',
        5: ' 0px 4px 8px rgba(92, 15, 9, 0.1)',
        6: ' 0px 4px 4px rgba(0, 0, 0, 0.25)',
        7: ' 0px 12px 16px -4px rgba(16, 24, 40, 0.08), 0px 4px 6px -2px rgba(16, 24, 40, 0.03);',
        8: '0px 1px 3px rgba(16, 24, 40, 0.1), 0px 1px 2px rgba(16, 24, 40, 0.06)',
        9: ['0px 0px 10px rgba(0, 0, 0, 0.1)', '0px 60px 50px -30px rgba(0, 0, 0, 0.2)'],
        10: '0px 0px 10px rgba(0, 0, 0, 0.1)',
        11: '0px 2px 8px rgba(0, 0, 0, 0.2)',
        12: '4px 0px 16px 0px rgba(0, 0, 0, 0.08)',


      },
      dropShadow: {
        '1': '0px 0px 10px rgba(0, 0, 0, 0.1)'
      },
      screens: {
        'tablet-md': '992px',
        'tablet-lg': '1200px',
        'laptop-md': '1366px',
      }

    },
  },
  plugins: [
    require('preline/plugin'),
    require('@tailwindcss/line-clamp'),
    require('@mertasan/tailwindcss-variables')
  ],
}