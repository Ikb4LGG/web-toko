<template>
  <div style="padding: 20px; max-width: 800px; margin: 0 auto;">
    <h2>Manajemen Users (Laravel API)</h2>

    <!-- Form Tambah User -->
    <div style="background: #f4f4f4; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
      <h3>Tambah User Baru</h3>
      <form @submit.prevent="addUser" style="display: flex; flex-direction: column; gap: 10px;">
        <input v-model="newUser.name" type="text" placeholder="Nama Lengkap" required style="padding: 8px;" />
        <input v-model="newUser.email" type="email" placeholder="Email" required style="padding: 8px;" />
        <input v-model="newUser.password" type="password" placeholder="Password" required style="padding: 8px;" />
        <button type="submit" style="padding: 8px 15px; background: #4CAF50; color: white; border: none; cursor: pointer;">
          Simpan User
        </button>
      </form>
    </div>

    <hr />

    <!-- Tabel Daftar Users -->
    <h3>Daftar User</h3>
    <div v-if="loading">Memuat data...</div>
    <div v-else-if="error" style="color: red;">{{ error }}</div>

    <table v-else border="1" cellpadding="10" cellspacing="0" style="width: 100%; border-collapse: collapse;">
      <thead>
        <tr style="background: #eee;">
          <th>ID</th>
          <th>Nama</th>
          <th>Email</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="user in users" :key="user.id">
          <td>{{ user.id }}</td>
          <td>{{ user.name }}</td>
          <td>{{ user.email }}</td>
          <td>
            <button @click="deleteUser(user.id)" style="background: #f44336; color: white; border: none; padding: 5px 10px; cursor: pointer;">
              Hapus
            </button>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'

// State data
const users = ref([])
const loading = ref(true)
const error = ref(null)

// Form State untuk Tambah User Baru
const newUser = ref({
  name: '',
  email: '',
  password: ''
})

// 1. Fungsi Ambil Data Users (GET)
const fetchUsers = async () => {
  try {
    const response = await axios.get(`${import.meta.env.VITE_API_BASE_URL}/users`)
    users.value = response.data.data
  } catch (err) {
    console.error('Gagal mengambil data users:', err)
    error.value = 'Gagal memuat data user.'
  } finally {
    loading.value = false
  }
}

// 2. Fungsi Tambah User Baru (POST)
const addUser = async () => {
  try {
    const response = await axios.post(`${import.meta.env.VITE_API_BASE_URL}/users`, newUser.value) // menggunakan .env
    // const response = await axios.post(`${process.env.VITE_API_BASE_URL}/users`, newUser.value) //menggunakan quasar.config.js
    
    // Tambahkan user baru ke daftar secara real-time tanpa reload
    users.value.unshift(response.data.data)

    // Reset isi form
    newUser.value = { name: '', email: '', password: '' }
    alert('User berhasil ditambahkan!')
  } catch (err) {
    console.error('Gagal menambah user:', err)
    alert('Gagal menambah user. Pastikan email belum terdaftar.')
  }
}

// 3. Fungsi Hapus User (DELETE)
const deleteUser = async (id) => {
  if (!confirm('Apakah kamu yakin ingin menghapus user ini?')) return

  try {
    await axios.delete(`${import.meta.env.VITE_API_BASE_URL}/users/${id}`)
    // Hapus user dari list di tampilan
    users.value = users.value.filter(user => user.id !== id)
  } catch (err) {
    console.error('Gagal menghapus user:', err)
  }
}

onMounted(() => {
  fetchUsers()
})
</script>