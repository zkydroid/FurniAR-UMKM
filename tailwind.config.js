/** @type {import('tailwindcss').Config} */
export default {
  content: [
    './resources/**/*.blade.php',
    './resources/**/*.js',
  ],
  theme: {
    extend: {
      colors: {
        cream: '#FAF6F0',
        sand: '#F1E9DF',
        walnut: {
          50: '#F7F2ED',
          100: '#EFE6DC',
          200: '#DECDBB',
          300: '#C3A78F',
          400: '#A48368',
          500: '#8A6A54',
          600: '#6F5340',
          700: '#573E2F',
          800: '#3E2C22',
          900: '#2B1D16',
          950: '#1C130E',
        },
        clay: {
          50: '#FBF3EE',
          100: '#F5E3D7',
          200: '#EAC3AA',
          300: '#DD9C76',
          400: '#CF7749',
          500: '#C05B2E',
          600: '#A84A24',
          700: '#8A3B1E',
          800: '#6E301E',
          900: '#57281A',
        },
      },
      fontFamily: {
        display: ['Fraunces', 'Georgia', 'serif'],
        sans: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'],
      },
      boxShadow: {
        soft: '0 12px 40px -16px rgba(43, 29, 22, 0.22)',
        lift: '0 24px 50px -20px rgba(43, 29, 22, 0.35)',
        card: '0 2px 10px rgba(43, 29, 22, 0.06), 0 12px 32px -16px rgba(43, 29, 22, 0.16)',
      },
    },
  },
  plugins: [],
}
