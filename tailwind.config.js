module.exports = {
  content: ["./**/*.php", "./**/*.html", "./assets/js/**/*.js"],
  theme: {
    extend: {
      colors: {
        primary: {
          DEFAULT: 'rgb(var(--color-primary-rgb, 35 155 168) / <alpha-value>)',
          light: '#79F5FF',
          dark: 'rgb(var(--color-primary-dark-rgb, 18 161 154) / <alpha-value>)'
        },
        accent: { blue: '#014581', green: '#007A3D', yellow: '#F3CC30' },
        text: { primary: '#071D2C', secondary: '#3A3A3A', dark: 'rgb(var(--color-bg-dark-rgb, 4 20 36) / <alpha-value>)' },
        background: {
          page: 'rgb(var(--color-bg-light-rgb, 244 247 254) / <alpha-value>)',
          section: '#E5F0F6',
          dark: 'rgb(var(--color-bg-dark-rgb, 4 20 36) / <alpha-value>)'
        },
        neutral: { white: '#FFFFFF', dark: 'rgb(var(--color-bg-dark-rgb, 4 20 36) / <alpha-value>)' }
      },
      fontFamily: {
        sans: ['Inter', 'Tajawal', 'Cairo', 'sans-serif'],
        heading: ['Outfit', 'Cairo', 'sans-serif']
      },
      borderRadius: {
        '3xl': '30px',
      }
    }
  },
  plugins: [],
}
