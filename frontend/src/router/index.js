import { createRouter, createWebHistory } from 'vue-router'
import LoginView from '../views/LoginView.vue'
import DashboardView from '../views/DashboardView.vue'
import OrderView from '../views/OrderView.vue'
import SettingsView from '../views/SettingsView.vue'
import LaporanView from '../views/LaporanView.vue'
import RiwayatView from '../views/RiwayatView.vue'

const router = createRouter({
  history: createWebHistory(),
  routes: [
    { path: '/', redirect: '/login' },
    { path: '/login', component: LoginView },
    { path: '/dashboard', component: DashboardView, meta: { auth: true } },
    { path: '/order', component: OrderView, meta: { auth: true } },
    { path: '/settings', component: SettingsView, meta: { auth: true } },
    { path: '/laporan', component: LaporanView, meta: { auth: true } },
    { path: '/riwayat', component: RiwayatView, meta: { auth: true } },
  ]
})

router.beforeEach((to, from, next) => {
  const token = localStorage.getItem('token')
  if (to.meta.auth && !token) next('/login')
  else next()
})

export default router