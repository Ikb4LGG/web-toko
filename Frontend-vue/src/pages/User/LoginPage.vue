<template>
  <q-page class="bg-grey-2 flex justify-center items-start q-pa-xl" style="min-height: 100vh;">
    <q-card class="login-card no-shadow border-light q-pa-xl">
      <q-card-section class="q-pa-none q-mb-lg text-left">
        <h2 class="text-h5 text-weight-bold text-dark q-my-none">
          Login akun anda
        </h2>
      </q-card-section>

      <q-form @submit.prevent="handleLogin" class="column gap-md">
        <div class="input-group">
          <label class="input-label text-weight-bold">
            Alamat Email (Login ID) <span class="text-red">*</span>
          </label>
          <q-input
            v-model="email"
            placeholder="Alamat Email (Login ID)"
            outlined
            dense
            square
            bg-color="white"
            class="custom-input"
            :error="Boolean(emailError)"
            :error-message="emailError"
          />
        </div>

        <div class="input-group q-mt-sm">
          <label class="input-label text-weight-bold">
            Password <span class="text-red">*</span>
          </label>
          <q-input
            v-model="password"
            :type="isPasswordVisible ? 'text' : 'password'"
            placeholder="Password"
            outlined
            dense
            square
            bg-color="white"
            class="custom-input"
            :error="Boolean(passwordError)"
            :error-message="passwordError"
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

        <div class="row justify-end q-mt-xs">
          <a href="#" class="login-link text-weight-bold">Lupa Password?</a>
        </div>

        <q-btn
          type="submit"
          color="blue-8"
          :label="loading ? 'Sedang masuk...' : 'Login'"
          :loading="loading"
          class="full-width q-py-sm text-weight-bold text-capitalize q-mt-md btn-login"
          unelevated
        />
      </q-form>

      <q-card-section class="text-center q-pa-none q-mt-xl text-body2 text-grey-7">
        Belum memiliki akun?
        <router-link :to="{ name: 'register' }" class="login-link text-weight-bold q-ml-xs">Daftar disini</router-link>
      </q-card-section>
    </q-card>
  </q-page>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useQuasar } from 'quasar'
import axios from 'axios'

const $q = useQuasar()
const router = useRouter()
const API_URL = import.meta.env.VITE_API_BASE_URL || import.meta.env.QCLI_API_BASE_URL || 'http://localhost:8000/api'

if (!API_URL) {
  console.error('VITE_API_BASE_URL is not defined. Please set it in Frontend-vue/.env and restart the dev server.')
}

const email = ref('')
const password = ref('')
const loading = ref(false)
const isPasswordVisible = ref(false)
const emailError = ref('')
const passwordError = ref('')

function resetFormErrors() {
  emailError.value = ''
  passwordError.value = ''
}

async function handleLogin() {
  resetFormErrors()

  emailError.value = email.value ? '' : 'Alamat Email harus diisi'
  passwordError.value = password.value ? '' : 'Password harus diisi'

  if (!API_URL) {
    $q.notify({ type: 'negative', message: 'API URL tidak ditemukan. Periksa file .env frontend.' })
    return
  }

  if (emailError.value || passwordError.value) {
    return
  }

  loading.value = true

  try {
    const response = await axios.post(`${API_URL}/login`, {
      email: email.value,
      password: password.value
    }, {
      timeout: 10000,
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json'
      }
    })

    const userData = response.data.user || response.data.data
    localStorage.setItem('user_data', JSON.stringify(userData))

    $q.notify({ type: 'positive', message: 'Login berhasil! Mengalihkan...' })

    setTimeout(() => {
      if (userData && userData.role === 'admin') {
        router.push({ name: 'adminpage' })
      } else {
        router.push({ name: 'productpage' })
      }
    }, 1000)

  } catch (error) {
    console.error('Login error:', error)

    if (error.code === 'ECONNABORTED' || error.message.includes('Network Error')) {
      $q.notify({ 
        type: 'negative', 
        message: 'Gagal terhubung ke Server. Pastikan Laravel (127.0.0.1:8000) dan MySQL aktif!' 
      })
    } else if (error.response?.status === 404) {
      $q.notify({ type: 'negative', message: error.response.data?.message || 'Data tidak ada' })
    } else if (error.response?.status === 401) {
      $q.notify({ type: 'negative', message: 'Email atau password salah.' })
    } else if (error.response?.data?.message) {
      $q.notify({ type: 'negative', message: error.response.data.message })
    } else {
      $q.notify({ type: 'negative', message: 'Gagal login. Periksa kembali inputan Anda.' })
    }
  } finally {
    loading.value = false
  }
}
</script>

<style scoped>
.login-card {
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

.btn-login {
  border-radius: 4px;
  font-size: 1rem;
}

.gap-md {
  gap: 12px;
}
</style>