<template>
  <q-page class="bg-grey-1" style="min-height: 50px;">
    
    <!-- MAIN GRID GLOBAL: Memotong layar dari ujung paling kiri secara vertikal penuh -->
    <div class="row no-wrap items-start full-width">
      
      <!-- 2. KATEGORI PILIHAN (SISI KIRI LUAR - STICKY) -->
      <div v-if="isCategoryOpen" class="sidebar-category bg-white q-pa-md shadow-1">
        <div class="sticky-box">
          <!-- Header Kategori + Tombol Sembunyikan (Ikon <) -->
          <div class="row items-center justify-between border-bottom q-pb-xs q-mb-md text-dark">
            <div class="text-subtitle1 text-weight-bold">Kategori Pilihan</div>
            <q-btn 
              flat 
              dense 
              round
              color="brown-6" 
              icon="keyboard_arrow_left" 
              @click="isCategoryOpen = false" 
            />
          </div>

          <div class="column gap-sm">
            <q-card class="category-card cursor-pointer text-center q-pa-sm" flat bordered>
              <q-icon name="chair" size="md" color="brown-6" />
              <div class="text-body2 text-weight-bold q-mt-xs">Ruang Tamu</div>
            </q-card>
            <q-card class="category-card cursor-pointer text-center q-pa-sm" flat bordered>
              <q-icon name="bed" size="md" color="brown-6" />
              <div class="text-body2 text-weight-bold q-mt-xs">Kamar Tidur</div>
            </q-card>
            <q-card class="category-card cursor-pointer text-center q-pa-sm" flat bordered>
              <q-icon name="table_restaurant" size="md" color="brown-6" />
              <div class="text-body2 text-weight-bold q-mt-xs">Ruang Makan</div>
            </q-card>
          </div>
        </div>
      </div>

      <!-- SISI KANAN: Tempat Konten Utama -->
      <div class="col column">
        <!-- TOMBOL TAMPILKAN KATEGORI (Hanya ikon menu, muncul saat sidebar tertutup) -->
        <div v-if="!isCategoryOpen" class="q-px-lg q-pt-md">
          <q-btn 
            flat 
            dense 
            round
            color="brown-6" 
            icon="menu" 
            label="Kategori"
            @click="isCategoryOpen = true" 
          />
        </div>

        <!-- 1. HERO BANNER ATAU BANNER ATAS -->
        <div class="hero-section text-white relative-position column justify-center items-center text-center q-px-md">
          <div class="hero-overlay"></div>
          <div class="relative-position z-top">
            <h1 class="text-h3 text-weight-bold q-my-none">Minimalist & Comfort</h1>
            <p class="text-subtitle1 q-mt-sm q-mb-lg text-grey-3">
              Temukan koleksi mebel kayu jati terbaik untuk rumah impian Anda.
            </p>
          </div>
        </div>

        <!-- 3. KONTEN UTAMA PRODUK TERPOPULER -->
        <div class="q-pa-lg main-product-area">
          <div class="row justify-between items-center q-mb-md">
            <h3 class="text-h5 text-weight-bold q-my-none">Produk Terpopuler</h3> 
            <q-btn flat color="brown-6" label="Lihat Semua →" @click="goToAllProductPage" />
          </div>

          <div class="row q-col-gutter-lg">
            <!-- Produk 1 -->
            <div class="col-12 col-sm-6 col-md-4 col-lg-3">
              <q-card class="product-card" flat bordered>
                <q-img :src="productImages.background" :ratio="4/3">
                  <q-badge color="red" floating class="q-py-xs q-px-sm">Promo</q-badge>
                </q-img>
                <q-card-section>
                  <div class="text-subtitle1 text-weight-bold text-dark ellipsis">Sofa Kursi Tamu Premium</div>
                  <div class="text-caption text-grey-7">Bahan Kain Linen & Kayu Mahoni</div>
                  <div class="text-subtitle2 text-brown-7 text-weight-bolder q-mt-sm">Rp 4.500.000</div>
                </q-card-section>
                <q-separator />
                <q-card-actions class="row items-center no-wrap q-gutter-x-xs">
                  <q-btn flat round color="grey-6" icon="favorite" />
                  <q-btn color="brown-6" label="Beli" icon="shopping_cart" unelevated size="sm" class="col text-weight-bold" @click="goToPurchasePage" />
                </q-card-actions>
              </q-card>
            </div>

            <!-- Produk 2 -->
            <div class="col-12 col-sm-6 col-md-4 col-lg-3">
              <q-card class="product-card" flat bordered>
                <q-img :src="productImages.kursi" :ratio="4/3" />
                <q-card-section>
                  <div class="text-subtitle1 text-weight-bold text-dark ellipsis">Kursi Makan Minimalis</div>
                  <div class="text-caption text-grey-7">Full Kayu Jati Solid Finis Natural</div>
                  <div class="text-subtitle2 text-brown-7 text-weight-bolder q-mt-sm">Rp 850.000</div>
                </q-card-section>
                <q-separator />
                <q-card-actions class="row items-center no-wrap q-gutter-x-xs">
                  <q-btn flat round color="grey-6" icon="favorite" />
                  <q-btn color="brown-6" label="Beli" icon="shopping_cart" unelevated size="sm" class="col text-weight-bold" @click="goToPurchasePage" />
                </q-card-actions>
              </q-card>
            </div>

            <!-- Produk 3 -->
            <div class="col-12 col-sm-6 col-md-4 col-lg-3">
              <q-card class="product-card" flat bordered>
                <q-img :src="productImages.kasur" :ratio="4/3" />
                <q-card-section>
                  <div class="text-subtitle1 text-weight-bold text-dark ellipsis">Tempat Tidur King Size</div>
                  <div class="text-caption text-grey-7">Kayu Jati dengan Headboard Busa</div>
                  <div class="text-subtitle2 text-brown-7 text-weight-bolder q-mt-sm">Rp 7.200.000</div>
                </q-card-section>
                <q-separator />
                <q-card-actions class="row items-center no-wrap q-gutter-x-xs">
                  <q-btn flat round color="grey-6" icon="favorite" />
                  <q-btn color="brown-6" label="Beli" icon="shopping_cart" unelevated size="sm" class="col text-weight-bold" @click="goToPurchasePage" />
                </q-card-actions>
              </q-card>
            </div>

            <!-- Produk 4 -->
            <div class="col-12 col-sm-6 col-md-4 col-lg-3">
              <q-card class="product-card" flat bordered>
                <q-img :src="productImages.meja" :ratio="4/3" />
                <q-card-section>
                  <div class="text-subtitle1 text-weight-bold text-dark ellipsis">Meja Kerja Kayu Klasik</div>
                  <div class="text-caption text-grey-7">3 Laci Penyimpanan Kunci Otomatis</div>
                  <div class="text-subtitle2 text-brown-7 text-weight-bolder q-mt-sm">Rp 2.100.000</div>
                </q-card-section>
                <q-separator />
                <q-card-actions class="row items-center no-wrap q-gutter-x-xs">
                  <q-btn flat round color="grey-6" icon="favorite" />
                  <q-btn color="brown-6" label="Beli" icon="shopping_cart" unelevated size="sm" class="col text-weight-bold" @click="goToPurchasePage" />
                </q-card-actions>
              </q-card>
            </div>

            <!-- TAMBAHAN PRODUK BARU -->
            <!-- Produk 5 -->
            <div class="col-12 col-sm-6 col-md-4 col-lg-3">
              <q-card class="product-card" flat bordered>
                <q-img :src="productImages.kursi" :ratio="4/3" />
                <q-card-section>
                  <div class="text-subtitle1 text-weight-bold text-dark ellipsis">Kursi Kerja Ergonomis Jati</div>
                  <div class="text-caption text-grey-7">Bantalan Kulit Sintetis Premium</div>
                  <div class="text-subtitle2 text-brown-7 text-weight-bolder q-mt-sm">Rp 1.450.000</div>
                </q-card-section>
                <q-separator />
                <q-card-actions class="row items-center no-wrap q-gutter-x-xs">
                  <q-btn flat round color="grey-6" icon="favorite" />
                  <q-btn color="brown-6" label="Beli" icon="shopping_cart" unelevated size="sm" class="col text-weight-bold" @click="goToPurchasePage" />
                </q-card-actions>
              </q-card>
            </div>

            <!-- Produk 6 -->
            <div class="col-12 col-sm-6 col-md-4 col-lg-3">
              <q-card class="product-card" flat bordered>
                <q-img :src="productImages.kasur" :ratio="4/3">
                  <q-badge color="orange" floating class="q-py-xs q-px-sm">Terlaris</q-badge>
                </q-img>
                <q-card-section>
                  <div class="text-subtitle1 text-weight-bold text-dark ellipsis">Lemari Pakaian 3 Pintu</div>
                  <div class="text-caption text-grey-7">Kayu Jati Asli dengan Cermin Besar</div>
                  <div class="text-subtitle2 text-brown-7 text-weight-bolder q-mt-sm">Rp 5.800.000</div>
                </q-card-section>
                <q-separator />
                <q-card-actions class="row items-center no-wrap q-gutter-x-xs">
                  <q-btn flat round color="grey-6" icon="favorite" />
                  <q-btn color="brown-6" label="Beli" icon="shopping_cart" unelevated size="sm" class="col text-weight-bold" @click="goToPurchasePage" />
                </q-card-actions>
              </q-card>
            </div>

            <!-- Produk 7 -->
            <div class="col-12 col-sm-6 col-md-4 col-lg-3">
              <q-card class="product-card" flat bordered>
                <q-img :src="productImages.meja" :ratio="4/3" />
                <q-card-section>
                  <div class="text-subtitle1 text-weight-bold text-dark ellipsis">Meja TV Minimalis Jati</div>
                  <div class="text-caption text-grey-7">Desain Modern Mid-Century 4 Laci</div>
                  <div class="text-subtitle2 text-brown-7 text-weight-bolder q-mt-sm">Rp 2.400.000</div>
                </q-card-section>
                <q-separator />
                <q-card-actions class="row items-center no-wrap q-gutter-x-xs">
                  <q-btn flat round color="grey-6" icon="favorite" />
                  <q-btn color="brown-6" label="Beli" icon="shopping_cart" unelevated size="sm" class="col text-weight-bold" @click="goToPurchasePage" />
                </q-card-actions>
              </q-card>
            </div>

            <!-- Produk 8 -->
            <div class="col-12 col-sm-6 col-md-4 col-lg-3">
              <q-card class="product-card" flat bordered>
                <q-img :src="productImages.product8" :ratio="4/3" />
                <q-card-section>
                  <div class="text-subtitle1 text-weight-bold text-dark ellipsis">Rak Buku Kayu Estetik</div>
                  <div class="text-caption text-grey-7">5 Susun Rangka Kokoh Anti Jamur</div>
                  <div class="text-subtitle2 text-brown-7 text-weight-bolder q-mt-sm">Rp 1.750.000</div>
                </q-card-section>
                <q-separator />
                <q-card-actions class="row items-center no-wrap q-gutter-x-xs">
                  <q-btn flat round color="grey-6" icon="favorite" />
                  <q-btn color="brown-6" label="Beli" icon="shopping_cart" unelevated size="sm" class="col text-weight-bold" @click="goToPurchasePage" />
                </q-card-actions>
              </q-card>
            </div>

          </div>
        </div>

      </div>

    </div>
  </q-page>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { productImages } from '@/assets/image.js'

const router = useRouter()

const handleLogout = () => {
  localStorage.removeItem('user_data') // Hapus session
  router.push('/login') // Kembali ke login
}

const isCategoryOpen = ref(true)

function goToPurchasePage() {
  router.push({ name: 'purchase' })
}
function goToAllProductPage() {
  router.push({ name: 'AllProduct' })
}

</script>

<style scoped>
.main-product-area {
  max-width: 100%;
  width: 100%;
}

.hero-section {
  height: 15vh;
  min-height: 300px;
  background-image: url('@/assets/background.jpg');
  background-size: cover;
  background-position: center;
}

.hero-overlay {
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(58, 107, 67, 0.45);
}

.sidebar-category {
  min-height: 100vh; 
  border-right: 1px solid #e74a4a;
  position: sticky;
  top: 0;
}
.sticky-box {
  position: sticky;
  top: 0;
}
.border-bottom {
  border-bottom: 1px solid #eeeeee;
}
.gap-sm {
  gap: 10px;
}

.category-card {
  transition: all 1.5s ease;
}
.category-card:hover {
  transform: translateX(4px);
  border-color: #e63d00;
}

.product-card {
  transition: transform 0.2s ease, box-shadow 0.2s ease;
  border-radius: 8px;
  overflow: hidden;
}
.product-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
}
</style>