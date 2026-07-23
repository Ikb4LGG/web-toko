const routes = [
  {
    path: '/',
    component: () => import('@/layouts/MainLayout.vue'),
    children: [
      // 1. Tampilan Awal: Saat buka '/', otomatis dialihkan (redirect) langsung ke 'productpage'
      { 
        path: '', 
        redirect: { name: 'productpage' } 
      },

      // 2. Halaman Produk (PUBLIK: Anonim & User terdaftar BISA buka)
      { 
        path: 'productpage', 
        name: 'productpage', 
        component: () => import('@/pages/Product/ProductPage.vue') 
      },
      { 
        path: 'AllProduct', 
        name: 'AllProduct', 
        component: () => import('@/pages/Product/AllProductPage.vue') 
      },

      // 3. Auth (PUBLIK)
      { 
        path: 'login', 
        name: 'login', 
        component: () => import('@/pages/User/LoginPage.vue') 
      },
      { 
        path: 'register', 
        name: 'register', 
        component: () => import('@/pages/User/RegisterPage.vue') 
      },

      // 4. Halaman Pembelian / Checkout (WAJIB LOGIN USER)
      { 
        path: 'purchase', 
        name: 'purchase', 
        component: () => import('@/pages/Product/PurchasePage.vue'),
        meta: { requiresAuth: true, role: 'user' }
      },

      // 5. Halaman Khusus Admin (Disesuaikan lokasinya di pages/User/AdminPage.vue)
      { 
        path: 'adminpage', 
        name: 'adminpage', 
        component: () => import('@/pages/User/AdminPage.vue'), // <--- Sudah disesuaikan
        meta: { requiresAuth: true, role: 'admin' }
      },
      {
        path: 'userpage',
        name: 'userpage',
        component: () => import('@/pages/User/UserPage.vue'),
        meta: { requiresAuth: true }
      },

      // Halaman User Management
    ]
  },

  // Route 404 jika URL tidak ditemukan
  {
    path: '/:catchAll(.*)*',
    name: 'not-found',
    component: () => import('@/pages/ErrorNotFound.vue')
  }
]

export default routes