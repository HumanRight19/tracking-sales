import defaultTheme from "tailwindcss/defaultTheme";
import forms from "@tailwindcss/forms";
import typography from "@tailwindcss/typography";

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: "class",

    content: [
        "./vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php",
        "./vendor/laravel/jetstream/**/*.blade.php",
        "./resources/**/*.js",
        "./storage/framework/views/*.php",
        "./resources/views/**/*.blade.php",
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ["Inter", ...defaultTheme.fontFamily.sans],
            },

            colors: {
                primary: "#2563eb",
                success: "#10b981",
                warning: "#f59e0b",
                danger: "#ef4444",
                dark: "#0f172a",
            },

            boxShadow: {
                soft: "0 10px 30px rgba(15, 23, 42, 0.08)",
                neumorph:
                    "8px 8px 20px rgba(15,23,42,0.08), -8px -8px 20px rgba(255,255,255,0.8)",
                neumorphDark:
                    "8px 8px 20px rgba(0,0,0,0.35), -4px -4px 12px rgba(255,255,255,0.02)",
            },

            borderRadius: {
                card: "24px",
            },
        },
    },

    plugins: [forms, typography],
};
