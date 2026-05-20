import { defineConfig } from "vite";
import laravel from "laravel-vite-plugin";

export default defineConfig({
    plugins: [
        laravel({
            input: [
                "resources/css/app.css",
                "resources/css/guest.css",
                "resources/js/guest.js",
                "resources/js/admin.js",
            ],
            refresh: true,
        }),
    ],
});
