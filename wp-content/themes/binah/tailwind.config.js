module.exports = {
  content: [
    './theme/**/*.php',
    './theme/**/*.js',
    './theme/**/*.css',
  ],
  theme: {
    extend: {
      colors: {
        // Paleta Cósmica Binah - cores corretas do temp-design-repo
        'cosmic-deep': '#0F0F1C',
        'cosmic-violet': '#1A1A2E',
        'cosmic-ethereal': '#A7F0BA',
        'cosmic-light': '#9CBBFF',
        'cosmic-radiant': '#EAD3FF',
        'cosmic-solar': '#FFE87A'
      },
      fontFamily: {
        'fraunces': ['Fraunces', 'serif'],
        'inter': ['Inter', 'sans-serif'],
        'space': ['Space Grotesk', 'sans-serif'],
      },
      keyframes: {
        'glow-pulse': {
          '0%, 100%': {
            boxShadow: '0 0 20px rgba(167, 240, 186, 0.3)'
          },
          '50%': {
            boxShadow: '0 0 40px rgba(167, 240, 186, 0.6)'
          }
        },
        'float': {
          '0%, 100%': {
            transform: 'translateY(0px)'
          },
          '50%': {
            transform: 'translateY(-10px)'
          }
        },
        'fade-in-up': {
          '0%': {
            opacity: '0',
            transform: 'translateY(30px)'
          },
          '100%': {
            opacity: '1',
            transform: 'translateY(0)'
          }
        }
      },
      animation: {
        'glow-pulse': 'glow-pulse 3s ease-in-out infinite',
        'float': 'float 6s ease-in-out infinite',
        'fade-in-up': 'fade-in-up 0.8s ease-out forwards'
      }
    },
  },
  plugins: [],
}; 