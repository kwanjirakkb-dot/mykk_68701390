import { createRouter, createWebHistory } from 'vue-router';
import Login from '../views/login.vue';
import Register from '../views/Register.vue';
import UserLeave from '../views/UserLeave.vue';
import AdminLeave from '../views/AdminLeave.vue';


const routes = [
  { path: '/', component: Login },
  { path: '/register', component: Register },
  { 
    path: '/leave', 
    component: UserLeave,
    beforeEnter: (to, from, next) => {
      const user = JSON.parse(localStorage.getItem('user'));
      if (user && user.role === 'user') next();
      else next('/');
    }
  },
  { 
    path: '/admin', 
    component: AdminLeave,
    beforeEnter: (to, from, next) => {
      const user = JSON.parse(localStorage.getItem('user'));
      if (user && user.role === 'admin') next();
      else next('/');
    }
  }
];

const router = createRouter({
  history: createWebHistory(),
  routes
});

export default router;