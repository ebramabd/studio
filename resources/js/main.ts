import { createApp, h } from "vue";
import { createInertiaApp } from "@inertiajs/vue3";
import { createPinia } from "pinia";
import { resolvePageComponent } from "laravel-vite-plugin/inertia-helpers";
import ElementPlus from "element-plus";
import i18n from "@/core/plugins/i18n";
import { Tooltip } from "bootstrap";
import "@/core/plugins/prismjs";

import { initApexCharts } from "@/core/plugins/apexcharts";
import { initInlineSvg } from "@/core/plugins/inline-svg";
import { initVeeValidate } from "@/core/plugins/vee-validate";
import { initKtIcon } from "@/core/plugins/keenthemes";
import { route } from "ziggy-js"; // import Ziggy

const pinia = createPinia();

createInertiaApp({
    resolve: (name) =>
        resolvePageComponent(
            `./pages/${name}.vue`,
            import.meta.glob("./pages/**/*.vue")
        ),

    setup({ el, App, props, plugin }) {
        const app = createApp({
            render: () => h(App, props),
        });
        app.use(plugin); // Inertia
        app.use(pinia); // Pinia
        app.use(i18n); // i18n
        app.use(ElementPlus); // UI
        app.directive("tooltip", {
            mounted(el) {
                new Tooltip(el);
            },
        });

        // Init core plugins
        initApexCharts(app);
        initInlineSvg(app);
        initVeeValidate(app);
        initKtIcon(app);

        // 🔥 Global property
        app.config.globalProperties.$route = (
            name: string,
            params?: any,
            absolute?: boolean
        ) => {
            return route(name, params, absolute);
        };

        app.mount(el);
    },
});
