module.exports = {
  content: [
    "../avadel/**/*.php",
    "../avadel/assets/js/**/*.js"
  ],
  safelist: [
    { pattern: /bg-(emerald|red|amber|blue|cyan|gray)-(50|100|500|600|700)/ },
    { pattern: /text-(emerald|red|amber|blue|cyan|gray)-(500|600|700)/ },
    { pattern: /border-(emerald|red|amber|blue|cyan|gray)-(300|400)/ },
  ],
  theme: {
    extend: {
      colors: {
        ink: { 900: '#0A1628', 800: '#0F2A52', 700: '#16386B' },
        gold: { 100: '#F5E7C4', 300: '#E4C766', 500: '#C9A227', 700: '#8a6c14' },
        paper: { DEFAULT: '#FAF8F3', dim: '#F1EDE2' },
      },
      fontFamily: {
        display: ['Fraunces', 'Georgia', 'serif'],
        sans: ['Inter', 'system-ui', 'sans-serif'],
        mono: ['IBM Plex Mono', 'monospace'],
      },
    },
  },
  plugins: [],
};
