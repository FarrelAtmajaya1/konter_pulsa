import defaultTheme from "tailwindcss/defaultTheme";
import forms from "@tailwindcss/forms";

export default {
    content: [
        "./vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php",
        "./storage/framework/views/*.php",
        "./resources/views/**/*.blade.php",
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ["Figtree", ...defaultTheme.fontFamily.sans],
            },
            colors: {
                konter: {
                    primary: "#1B4D8F",
                    primaryHover: "#0A1730",
                    accent: "#22D3EE",
                    accentHover: "#06B6D4",
                    bg: "#F8FAFC",
                    surface: "#FFFFFF",
                    border: "#E2E8F0",
                    text: "#0F172A",
                    muted: "#64748B",
                    success: "#10B981",
                    warning: "#F59E0B",
                    danger: "#EF4444",
                },
            },
        },
    },
    plugins: [forms],
};
