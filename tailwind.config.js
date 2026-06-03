/** @type {import('tailwindcss').Config} */
export default {
  content: [
    './resources/**/*.blade.php',
    './resources/**/*.js',
    './resources/**/*.vue',
  ],
  theme: {
    extend: {
      colors: {
        // ── BRAND COLORS ─────────────────────────────────────────────────────
        // Primary: Deep Navy Blue  (matching the "B" letterform in the logo)
        // Secondary: Growth Green  (matching the swoosh / "D" letterform)
        // Fine-tune these hex values to exactly match the logo at any time.
        primary: {
          DEFAULT: '#0D2C6B',  // Deep navy blue – placeholder, adjust to match logo
          50:  '#E8EEFB',
          100: '#C5D3F5',
          200: '#9BB5EE',
          300: '#6A8FE2',
          400: '#4572D8',
          500: '#0D2C6B',
          600: '#0A2358',
          700: '#081A44',
          800: '#051233',
          900: '#030923',
        },
        secondary: {
          DEFAULT: '#1A7C2E',  // Growth green – placeholder, adjust to match logo
          50:  '#E8F7EB',
          100: '#C3E9CC',
          200: '#92D9A7',
          300: '#5EC87F',
          400: '#38B85E',
          500: '#1A7C2E',
          600: '#156626',
          700: '#0F4D1C',
          800: '#093613',
          900: '#041F0B',
        },
      },
      fontFamily: {
        sans: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'],
      },
    },
  },
  plugins: [
    require('@tailwindcss/forms'),
  ],
}
