import './bootstrap';

// import { createApp } from 'vue';
// import App from './App.vue';

// createApp(App).mount('#app');

import { createApp } from 'vue';

// Находим все Vue-компоненты на странице
document.querySelectorAll('[data-vue-component]').forEach(el => {
    const componentName = el.dataset.vueComponent;
    const props = JSON.parse(el.dataset.props || '{}');

    if (componentName === 'Editor') {
        import('../components/Editor.vue').then(({ default: comp }) => {
            createApp(comp, { ...props }).mount(el)
        })
    }
})
