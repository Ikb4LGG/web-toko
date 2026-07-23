<template>
  <q-page class="bg-grey-2 flex justify-center items-start q-pa-xl" style="min-height: 100vh;">
    
    <q-card class="register-card no-shadow q-pa-xl">
      
      <q-card-section class="q-pa-none q-mb-lg text-left">
        <h2 class="text-h5 text-weight-bold text-dark q-my-none">Daftar akun baru</h2>
      </q-card-section>

      <q-form ref="registerForm" @submit.prevent="handleRegister" class="column gap-md">
        
        <div class="input-group">
          <label class="input-label text-weight-bold">
            Nama Lengkap <span class="text-red">*</span>
          </label>
          <q-input 
            v-model="name" 
            :rules="nameRules"
            placeholder="Nama Lengkap" 
            outlined 
            dense 
            square
            bg-color="white"
            class="custom-input"
          />
        </div>

        <div class="input-group q-mt-sm">
          <label class="input-label text-weight-bold">
            Alamat Email (Login ID) <span class="text-red">*</span>
          </label>
          <q-input 
            v-model="email" 
            :rules="emailRules"
            placeholder="Alamat Email (Login ID)" 
            outlined 
            dense 
            square
            bg-color="white"
            class="custom-input"
          />
        </div>

        <div class="input-group q-mt-sm">
          <label class="input-label text-weight-bold">
            Password <span class="text-red">*</span>
          </label>
          <q-input 
            v-model="password" 
            :rules="passwordRules"
            :type="isPasswordVisible ? 'text' : 'password'" 
            placeholder="Password" 
            outlined 
            dense 
            square
            bg-color="white"
            class="custom-input"
          >
            <template v-slot:append>
              <q-icon 
                :name="isPasswordVisible ? 'visibility' : 'visibility_off'" 
                class="cursor-pointer text-grey-5" 
                @click="isPasswordVisible = !isPasswordVisible" 
              />
            </template>
          </q-input>
        </div>

        <div class="input-group q-mt-sm">
          <label class="input-label text-weight-bold">
            Konfirmasi Password <span class="text-red">*</span>
          </label>
          <q-input 
            v-model="confirmPassword" 
            :rules="confirmPasswordRules"
            :type="isConfirmPasswordVisible ? 'text' : 'password'" 
            placeholder="Ulangi Password" 
            outlined 
            dense 
            square
            bg-color="white"
            class="custom-input"
          >
            <template v-slot:append>
              <q-icon 
                :name="isConfirmPasswordVisible ? 'visibility' : 'visibility_off'" 
                class="cursor-pointer text-grey-5" 
                @click="isConfirmPasswordVisible = !isConfirmPasswordVisible" 
              />
            </template>
          </q-input>
        </div>

        <q-btn 
          type="submit" 
          color="blue-8" 
          :label="loading ? 'Memproses...' : 'Daftar'" 
          :loading="loading"
          class="full-width q-py-sm text-weight-bold text-capitalize q-mt-lg btn-register" 
          unelevated 
        />
      </q-form>

      <q-card-section class="text-center q-pa-none q-mt-xl text-body2 text-grey-7">
        Sudah memiliki akun? 
        <router-link :to="{ name: 'login' }" class="login-link text-weight-bold q-ml-xs">Login disini</router-link>
      </q-card-section>

    </q-card>
    
  </q-page>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useQuasar } from 'quasar'
import axios from 'axios'

const router = useRouter()
const $q = useQuasar()

// Form state
const name = ref('')
const email = ref('')
const password = ref('')
const confirmPassword = ref('')
const loading = ref(false)
const registerForm = ref(null)

const isPasswordVisible = ref(false)
const isConfirmPasswordVisible = ref(false)
const API_URL = import.meta.env.VITE_API_BASE_URL || import.meta.env.QCLI_API_BASE_URL || 'http://localhost:8000/api'

const nameRules = [
  value => !!value || 'Nama Lengkap harus diisi'
]
const emailRules = [
  value => !!value || 'Alamat Email harus diisi'
]
const passwordRules = [
  value => !!value || 'Password harus diisi'
]
const confirmPasswordRules = [
  value => !!value || 'Konfirmasi Password harus diisi',
  value => value === password.value || 'Password konfirmasi tidak cocok'
]

if (!API_URL) {
  console.error('VITE_API_BASE_URL is not defined. Please set it in Frontend-vue/.env and restart the dev server.')
}

const handleRegister = async () => {
  if (!API_URL) {
    $q.notify({
      type: 'negative',
      message: 'API URL tidak ditemukan. Periksa file .env frontend.',
      position: 'top'
    })
    return
  }

  if (!registerForm.value.validate()) {
    return
  }

  if (password.value !== confirmPassword.value) {
    $q.notify({
      type: 'negative',
      message: 'Konfirmasi password tidak cocok!',
      position: 'top'
    })
    return
  }

  loading.value = true

  try {
    const response = await axios.post(`${API_URL}/users`, {
      name: name.value,
      email: email.value,
      password: password.value,
      role: 'user'
    })

    $q.notify({
      type: 'positive',
      message: 'Pendaftaran Berhasil! Mengalihkan ke halaman login...',
      position: 'top',
      timeout: 1500
    })

    name.value = ''
    email.value = ''
    password.value = ''
    confirmPassword.value = ''

    setTimeout(() => {
      router.push({ name: 'login' })
    }, 1500)

  } catch (error) {
    console.error('Error Register API:', error)

    if (error.response && error.response.data && error.response.data.errors) {
      const serverErrors = error.response.data.errors
      const firstError = Object.values(serverErrors)[0][0]

      $q.notify({
        type: 'negative',
        message: firstError || 'Gagal mendaftar. Periksa kembali inputan Anda.',
        position: 'top'
      })
    } else if (error.response?.data?.message) {
      $q.notify({
        type: 'negative',
        message: error.response.data.message,
        position: 'top'
      })
    } else {
      $q.notify({
        type: 'negative',
        message: 'Gagal terhubung ke server API Laravel!',
        position: 'top'
      })
    }
  } finally {
    loading.value = false
  }
}
</script>

<style scoped>
.register-card {
  width: 100%;
  max-width: 540px;
  background-color: #ffffff;
  border: 1px solid #6833cc;
  border-radius: 8px;
}

.input-group {
  display: flex;
  flex-direction: column;
  text-align: left;
}

.input-label {
  font-size: 0.9rem;
  color: #333333;
  margin-bottom: 6px;
}

.custom-input :deep(.q-field__control) {
  border-radius: 4px;
}

.login-link {
  color: #0056b3;
  text-decoration: none;
}
.login-link:hover {
  text-decoration: underline;
}

.btn-register {
  border-radius: 4px;
  font-size: 1rem;
}

.gap-md {
  gap: 12px;
}
</style>