import { createRouter, createWebHistory } from 'vue-router';
import Login from '../views/login.vue';
import Home from '../views/Home.vue';
import profile from '../views/profile.vue' ;

const routes = [
  { path: '/', component: Login },
  { path: '/home', component: Home },
  {
  path: '/register',
  name: 'Register',
  component: () => import('../views/register.vue')
}, {
    path: '/profile',
    name: 'Profile',
    component: profile,
  },
];


const router = createRouter({
  history: createWebHistory(),
  routes,
});

export default router;

