<template>
  <q-page class="bg-grey-2 q-pa-md">
    <div class="row justify-center">
      <div class="col-12 col-md-8">
        <q-card flat bordered class="q-pa-lg">
          <q-card-section>
            <div class="text-h6 text-weight-bold">Profil Pengguna</div>
            <div class="text-body2 text-grey-7 q-mt-sm">Informasi akun Anda dan aksi logout.</div>
          </q-card-section>

          <q-separator />

          <q-card-section class="q-pa-none q-mt-lg">
            <q-expansion-item icon="person_outline" label="Informasi Akun" expand-separator>
              <div class="q-mb-md">
                <div class="text-subtitle2 text-weight-bold">Nama</div>
                <div class="text-body1">{{ user?.name || 'Tidak tersedia' }}</div>
              </div>
              <div class="q-mb-md">
                <div class="text-subtitle2 text-weight-bold">Email</div>
                <div class="text-body1">{{ user?.email || 'Tidak tersedia' }}</div>
              </div>
              <div class="q-mb-md">
                <div class="text-subtitle2 text-weight-bold">Role</div>
                <div class="text-body1">{{ user?.role || 'user' }}</div>
              </div>
            </q-expansion-item>

            <q-expansion-item icon="info" label="Statistik Ringkas" expand-separator>
              <div class="q-mb-md">
                <div class="text-subtitle2 text-weight-bold">Login dari</div>
                <div class="text-body1">{{ user?.name ? 'Sistem Lokal' : 'Tidak diketahui' }}</div>
              </div>
              <div class="q-mb-md">
                <div class="text-subtitle2 text-weight-bold">Status</div>
                <div class="text-body1">{{ user ? 'Terverifikasi' : 'Belum login' }}</div>
              </div>
            </q-expansion-item>
          </q-card-section>

          <q-card-actions align="right" class="q-pt-lg">
            <q-btn color="negative" label="Logout" icon="logout" unelevated @click="logout" />
          </q-card-actions>
        </q-card>
      </div>
    </div>
  </q-page>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'

const router = useRouter()
const user = ref(null)

function loadUser() {
  const stored = localStorage.getItem('user_data')
  if (stored) {
    user.value = JSON.parse(stored)
  }
}

function logout() {
  localStorage.removeItem('user_data')
  router.push({ name: 'login' })
}

onMounted(loadUser)
</script>

<style scoped>
.q-page {
  min-height: calc(100vh - 56px);
}
</style>
