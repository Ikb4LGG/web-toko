<template>
  <q-layout view="lHh Lpr lFf">
    <!-- Header aplikasi dengan nama toko dan tombol navigasi -->
    <q-header elevated>
      <q-toolbar>
        <q-toolbar-title> Toko Mitra Sedjati </q-toolbar-title>

        <q-space />
        <q-btn
          stack
          flat
          dense
          icon="house"
          aria-label="Products"
          label="Products"
          to="/productpage"/>

        <template v-if="currentUser">
          <q-menu anchor="bottom right" self="top right" fit cover auto-close>
            <template v-slot:activator="{ props }">
              <q-btn
                stack
                flat
                dense
                icon="account_circle"
                label="User"
                color="amber-8"
                v-bind="props"
              />
            </template>

            <q-list style="min-width: 240px">
              <q-item clickable v-close-popup @click="goToUserPage">
                <q-item-section>
                  <div class="text-subtitle2 text-weight-bold">User Page</div>
                  <div class="text-caption">Lihat informasi akun</div>
                </q-item-section>
              </q-item>

              <q-separator />

              <q-item>
                <q-item-section>
                  <div class="text-subtitle2">Email</div>
                  <div class="text-caption">{{ currentUser.email }}</div>
                </q-item-section>
              </q-item>

              <q-item>
                <q-item-section>
                  <div class="text-subtitle2">Role</div>
                  <div class="text-caption">{{ currentUser.role || 'user' }}</div>
                </q-item-section>
              </q-item>

              <q-separator />

              <q-item clickable v-close-popup @click="handleLogout">
                <q-item-section avatar>
                  <q-icon name="logout" color="negative" />
                </q-item-section>
                <q-item-section class="text-negative text-weight-bold">Logout</q-item-section>
              </q-item>
            </q-list>
          </q-menu>
        </template>

        <q-btn
          v-else
          stack
          flat
          dense
          icon="account_circle"
          aria-label="Login"
          label="Login"
          to="/login"/>

        <!-- Tombol untuk membuka menu samping -->
        <q-btn
          stack
          flat
          dense
          icon="menu"
          aria-label="Menu"
          label="Menu"
          @click="toggleRightDrawer"
        />
      </q-toolbar>
    </q-header>

    <!-- Drawer yang muncul dari sisi kanan ketika tombol menu diklik -->
    <q-drawer v-model="rightDrawerOpen" side="right" bordered overlay>
      <div class="drawer-body">
      <q-list>
        <q-item-label header> Kategori List </q-item-label>

        <!-- Menampilkan daftar tautan utama dari topLinks/rubah ke linklist untuk menjadi biasa-->
        <EssentialLink
          v-for="link in linksList"
          :key="link.label"
          v-bind="link"
        />
      </q-list>
      
      <!-- Tautan khusus di bagian bawah drawer -->
      <!-- <div class="bottom-area" v-if="bottomLink">
        <EssentialLink v-bind="bottomLink" />
      </div> -->
      </div>
    </q-drawer>

    <!-- Tempat untuk menampilkan halaman sesuai rute -->
    <q-page-container>
      <router-view />
    </q-page-container>
  </q-layout>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import EssentialLink from '@/components/EssentialLink.vue'

const router = useRouter()
const currentUser = ref(null)
const rightDrawerOpen = ref(false)

const linksList = [
  {
    label: 'Discord Chat Channel',
    caption: 'chat.quasar.dev',
    icon: 'chat',
    link: 'https://chat.quasar.dev'
  },
  {
    label: 'Twitter',
    caption: 'Komunitas Twitter',
    icon: 'rss_feed',
    link: 'https://twitter.com/'
  },
  {
    label: 'Facebook',
    caption: 'Komunitas Facebook',
    icon: 'public',
    link: 'https://facebook.com/'
  },
  {
    label: 'Bantuan',
    caption: 'Hubungi kami untuk pertanyaan',
    icon: 'help',
    link: 'https://api.whatsapp.com/'
  }
]

function checkLoginStatus() {
  const session = localStorage.getItem('user_data')
  if (session) {
    currentUser.value = JSON.parse(session)
  } else {
    currentUser.value = null
  }
}

function goToUserPage() {
  router.push({ name: 'userpage' })
}

function handleLogout() {
  localStorage.removeItem('user_data')
  currentUser.value = null
  router.push({ name: 'login' })
}

function toggleRightDrawer() {
  rightDrawerOpen.value = !rightDrawerOpen.value
}

onMounted(() => {
  checkLoginStatus()
  router.afterEach(() => {
    checkLoginStatus()
  })
})
</script>

<style scoped>
.drawer-body {
  display: flex;
  flex-direction: column;
  height: 100%;
}

/* .bottom-area {
  margin-top: auto;
} */
</style>