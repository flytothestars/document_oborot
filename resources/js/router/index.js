import { createRouter, createWebHistory } from 'vue-router';
import Editor from '../Components/Editor.vue';

const routes = [
    { path: '/', component: Editor }
];

const router = createRouter({
    history: createWebHistory(),
    routes,
});

export default router;
