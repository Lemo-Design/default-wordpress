/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "wp-content/themes/starter-theme/**/*.php",
    "wp-content/themes/starter-theme/**/*.js",
    "wp-content/themes/starter-theme/**/*.html",
    "wp-content/themes/starter-theme/**/*.css",
    "wp-content/themes/starter-theme/**/*.ts",
    "wp-content/themes/starter-theme/**/*.vue",
    "wp-content/themes/starter-theme/**/*.jsx",
    "wp-content/themes/starter-theme/**/*.tsx"
  ],
  theme: {
    extend: {
      // Custom colors (these extend the default Tailwind colors)
      colors: {
        primary: {
          50: '#eff6ff',
          100: '#dbeafe',
          200: '#bfdbfe',
          300: '#93c5fd',
          400: '#60a5fa',
          500: '#3b82f6',
          600: '#2563eb',
          700: '#1d4ed8',
          800: '#1e40af',
          900: '#1e3a8a',
        },
        secondary: {
          50: '#f8fafc',
          100: '#f1f5f9',
          200: '#e2e8f0',
          300: '#cbd5e1',
          400: '#94a3b8',
          500: '#64748b',
          600: '#475569',
          700: '#334155',
          800: '#1e293b',
          900: '#0f172a',
        }
      },
      // Custom fonts
      fontFamily: {
        sans: ['Inter', 'system-ui', 'sans-serif'],
        serif: ['Georgia', 'serif'],
        mono: ['JetBrains Mono', 'monospace'],
      },
      // Custom spacing
      spacing: {
        '18': '4.5rem',
        '88': '22rem',
        '128': '32rem',
      },
      // Custom animations
      animation: {
        'fade-in': 'fadeIn 0.5s ease-in-out',
        'slide-up': 'slideUp 0.3s ease-out',
        'bounce-slow': 'bounce 2s infinite',
      },
      // Custom keyframes
      keyframes: {
        fadeIn: {
          '0%': { opacity: '0' },
          '100%': { opacity: '1' },
        },
        slideUp: {
          '0%': { transform: 'translateY(10px)', opacity: '0' },
          '100%': { transform: 'translateY(0)', opacity: '1' },
        }
      },
      // Custom container
      container: {
        center: true,
        padding: {
          DEFAULT: '1rem',
          sm: '2rem',
          lg: '4rem',
          xl: '5rem',
          '2xl': '6rem',
        },
      },
      // Custom typography
      typography: {
        DEFAULT: {
          css: {
            maxWidth: 'none',
            color: '#374151',
            a: {
              color: '#3b82f6',
              '&:hover': {
                color: '#2563eb',
              },
            },
          },
        },
      },
    },
  },
  plugins: [
    // Add typography plugin if needed
    // require('@tailwindcss/typography'),
  ],
  // No safelist - all classes are detected dynamically from content
  // Enable JIT mode for faster builds
  mode: 'jit',
  
  // Improve arbitrary value detection
  future: {
    hoverOnlyWhenSupported: true,
  },
  
  // Ensure all variants are generated
  variants: {
    extend: {},
  },
}
