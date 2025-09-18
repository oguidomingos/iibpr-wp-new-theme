/** @type {import('tailwindcss').Config} */
module.exports = {
  darkMode: ["class"],
  content: [
    "./**/*.php",
    "./src/**/*.{js,jsx,ts,tsx}",
  ],
  theme: {
    container: {
      center: true,
      padding: {
        DEFAULT: '16px',
        md: '24px',
      },
      screens: {
        '2xl': '1200px'
      }
    },
    extend: {
      fontFamily: {
        'heading': ['Cinzel', 'serif'],
        'subheading': ['Playfair Display', 'serif'],
        'body': ['Lato', 'sans-serif'],
        'cta': ['Lato', 'sans-serif'],
        'quote': ['Georgia', 'serif'],
      },
      colors: {
        'gold-primary': '#B8860B',
        'navy-secondary': '#0D1B2A',
        'neutral-light': '#F2F1ED',
        'neutral-pure': '#FFFFFF',
        'gold-accent': '#FFD700',
      },
      backgroundImage: {
        'hero-overlay': 'linear-gradient(135deg, rgba(184,134,11,0.7), rgba(13,27,42,0.7))',
      },
      borderRadius: {
        'DEFAULT': '6px',
      },
      boxShadow: {
        'subtle': '0 0 15px rgba(0,0,0,0.07)',
      },
      // Adicionar keyframes e animations se necessário para AOS ou outros efeitos
      // Por enquanto, manter apenas o essencial para as cores e fontes
    }
  },
  plugins: [
    require("tailwindcss-animate"),
    // Remover utilities customizadas que não são mais necessárias ou redefinir conforme o novo plano
  ],
};