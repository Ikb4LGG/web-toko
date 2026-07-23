import { defineRouter } from '#q-app'
import {
  createMemoryHistory,
  createRouter,
  createWebHashHistory,
  createWebHistory
} from 'vue-router'

import routes from './routes.js'

/*
 * If not building with SSR mode, you can
 * directly export the Router instantiation;
 *
 * The function below can be async too; either use
 * async/await or return a Promise which resolves
 * with the Router instance.
 */

export default defineRouter((/* { store, ssrContext } */) => {
  const createHistory = import.meta.env.QUASAR_SERVER
    ? createMemoryHistory
    : import.meta.env.QUASAR_VUE_ROUTER_MODE === 'history'
      ? createWebHistory
      : createWebHashHistory

  const Router = createRouter({
    scrollBehavior: () => ({ left: 0, top: 0 }),
    routes,

    // Leave this as is and make changes in quasar.conf.js instead!
    // quasar.conf.js -> build -> vueRouterMode
    // quasar.conf.js -> build -> publicPath
    history: createHistory(import.meta.env.QUASAR_VUE_ROUTER_BASE)
  })

  // =========================================================
  // --- NAVIGATION GUARD (Proteksi & Redirect Role User) ---
  // =========================================================
  Router.beforeEach((to, from, next) => {
    // 1. Ambil data session user dari localStorage
    const userData = localStorage.getItem('user_data')
    const user = userData ? JSON.parse(userData) : null

    // 2. Cek apakah route yang dituju membutuhkan autentikasi (meta: { requiresAuth: true })
    if (to.matched.some(record => record.meta.requiresAuth)) {
      
      // Jika user belum login, paksa ke halaman login
      if (!user) {
        return next({ name: 'login' })
      }

      // 3. Pengecekan Hak Akses (Role)
      // Jika route butuh role tertentu (misal: 'admin' atau 'user')
      if (to.meta.role && user.role !== to.meta.role) {
        alert('Akses Ditolak! Anda tidak memiliki hak akses ke halaman ini.')
        
        // Kembalikan user ke halaman utama sesuai role-nya
        if (user.role === 'admin') {
          return next({ name: 'adminpage' })
        } else {
          return next({ name: 'productpage' })
        }
      }
    }

    // 4. Jika user sudah login tapi malah membuka halaman Login, alihkan langsung
    if (to.name === 'login' && user) {
      if (user.role === 'admin') {
        return next({ name: 'adminpage' })
      } else {
        return next({ name: 'productpage' })
      }
    }

    // Lanjutkan navigasi normal jika lolos pengecekan
    next()
  })

  return Router
})