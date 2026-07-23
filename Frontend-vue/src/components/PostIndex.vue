//template untuk menampilkan daftar posts dari API Laravel
<template>
  <div style="padding: 20px;">
    <h2>Daftar Posts (Dari Laravel API)</h2>

    <div v-if="loading">Memuat data...</div>
    <div v-else-if="error" style="color: red;">{{ error }}</div>

    <ul v-else>
      <li v-for="post in posts" :key="post.id" style="margin-bottom: 15px;">
        <h3>{{ post.title }}</h3>
        <p>{{ post.content }}</p>
      </li>
    </ul>
  </div>
</template>


// Script setup untuk Vue 3
<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'

// State untuk menyimpan daftar posts dari API
const posts = ref([])
const loading = ref(true)
const error = ref(null)

// Fungsi untuk mengambil data dari API Laravel
const fetchPosts = async () => {
  try {
    const response = await axios.get(`${import.meta.env.VITE_API_BASE_URL}/posts`) // Pastikan VITE_API_BASE_URL sudah diatur di file .env
    // Sesuaikan properti response dengan struktur JSON dari Laravel kamu
    posts.value = response.data.data 
  } catch (err) {
    console.error('Gagal mengambil data:', err)
    error.value = 'Gagal memuat data dari server.'
  } finally {
    loading.value = false
  }
}

// Jalankan fetchPosts saat komponen selesai dimuat
onMounted(() => {
  fetchPosts()
})
</script>
