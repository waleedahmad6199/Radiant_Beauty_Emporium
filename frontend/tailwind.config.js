/** @type {import('tailwindcss').Config} */
module.exports = {
  content: ["../Presentation/HTML/**/*.php", "../Presentation/JS/**/*.js"],
  darkMode: "class",
  theme: {
    extend: {
      colors: {
        background: "#050505",
        foreground: "#FFFFFF",
        surface: "#1A1A1A",
        muted: "#9CA3AF",
        primary: "#DAA520", // Gold
        secondary: "#008080",
        "primary-hover": "#FFD700", // Brighter gold on hover
        border: "#4A4A4A",
        error: "#FF4500",

        // Accent colors (used for gradients or text highlights)
        accent: "#DAA520", // Gold
        "accent-2": "#DAA520", // Same gold color (no gradient)
      },

      borderRadius: {
        sm: "4px",
        DEFAULT: "6px",
        md: "8px",
        lg: "12px",
        xl: "16px",
      },
      boxShadow: {
        "glam-dark": "0 8px 30px rgba(0, 0, 0, 0.7)",
      },

      fontFamily: {
        sans: ["Inter", "sans-serif"],
        serif: ["Playfair Display", "serif"],
      },
    },
  },
  plugins: [require("@tailwindcss/typography")],
};
