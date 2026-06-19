import '../css/app.css'

import { createInertiaApp } from '@inertiajs/vue3'
import { createApp, h } from 'vue'

const pages = import.meta.glob('./pages/**/*.vue', { eager: true })

createInertiaApp({
    resolve: (name) => {
        const component = pages[`./pages/${name}.vue`] as any

        if (!component) {
            throw new Error(`Página não encontrada: ${name}`)
        }

        return component.default
    },

    setup({ el, App, props, plugin }) {
        createApp({ render: () => h(App, props) })
            .use(plugin)
            .mount(el)
    },
})
