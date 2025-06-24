/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./index.html",
    "./src/**/*.{vue,js,ts,jsx,tsx}",
  ],
  // Aktifkan dark mode
  darkMode: 'class', // 'class' untuk manual toggle, 'media' untuk mengikuti sistem
  
  theme: {
    extend: {
      // Kustomisasi warna untuk aplikasi Anda
      colors: {
        primary: {
          50: '#e6f0ff',
          100: '#cce0ff',
          200: '#99c2ff',
          300: '#66a3ff',
          400: '#3385ff',
          500: '#0066ff', // Warna utama 
          600: '#0052cc',
          700: '#003d99',
          800: '#002966',
          900: '#001433',
        },
        secondary: {
          // Warna sekunder jika diperlukan
          500: '#4f46e5',
        },
        // Background dan text colors untuk dark mode
        dark: {
          bg: '#121212',
          card: '#1e1e1e',
          border: '#2d2d2d',
        },
      },
      // Kustomisasi border radius
      borderRadius: {
        'sm': '0.125rem',
        DEFAULT: '0.25rem',
        'md': '0.375rem',
        'lg': '0.5rem',
        'xl': '0.75rem',
        '2xl': '1rem',
        '3xl': '1.5rem',
      },
      // Kustomisasi shadow
      boxShadow: {
        'sm': '0 1px 2px 0 rgba(0, 0, 0, 0.05)',
        DEFAULT: '0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06)',
        'md': '0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06)',
        'lg': '0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05)',
        'xl': '0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04)',
      },
      // Container default center
      container: {
        center: true,
        padding: {
          DEFAULT: '1rem',
          sm: '2rem',
          lg: '4rem',
          xl: '5rem',
        },
      },
      // Transition duration
      transitionDuration: {
        DEFAULT: '300ms',
      }
    },
  },
  plugins: [
    // Form plugins - sangat membantu untuk styling form input
    require('@tailwindcss/forms'),
    // Typography plugin - untuk styling konten yang dirender dari rich text
    require('@tailwindcss/typography'),
    // Aspect ratio - membantu untuk membuat container dengan rasio aspek tertentu
    require('@tailwindcss/aspect-ratio'),
    // Line clamp - untuk membatasi jumlah baris teks
    require('@tailwindcss/line-clamp'),
  ],
}