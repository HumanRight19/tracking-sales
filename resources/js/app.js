import "./bootstrap";
import Alpine from "alpinejs";

window.Alpine = Alpine;

Alpine.start();

import "./supervisor-rkh-calendar";

window.layoutState = function () {
    return {
        darkMode: localStorage.getItem("darkMode") === "true",

        init() {
            this.applyTheme();
        },

        toggleDarkMode() {
            this.darkMode = !this.darkMode;

            localStorage.setItem("darkMode", this.darkMode);

            this.applyTheme();
        },

        applyTheme() {
            if (this.darkMode) {
                document.documentElement.classList.add("dark");
            } else {
                document.documentElement.classList.remove("dark");
            }
        },
    };
};
