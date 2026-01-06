/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {
      colors: {
        glow: {
          50: "#eef6ff",
          100: "#d9ecff",
          200: "#b8dbff",
          300: "#86c1ff",
          400: "#4e9bff",
          500: "#2f7bff",   // biru utama
          600: "#1f5fe6",
          700: "#1b4db8",
          800: "#193f93",
          900: "#173579",
        }
      },
      boxShadow: {
        glass: "0 12px 30px rgba(2, 6, 23, 0.08)",
      },
      backdropBlur: {
        glass: "16px",
      },
    },
  },
  plugins: [],
}
