<template>
  <q-page class="bg-grey-1" style="min-height: 50px;">
    
    <div class="row no-wrap items-start full-width">
      
      <div v-if="isCategoryOpen" class="sidebar-category bg-white q-pa-md shadow-1">
        <div class="sticky-box">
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

      <div class="col column">
        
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

        <div class="q-pa-lg main-product-area">
          <div class="row justify-between items-center q-mb-md">
            <h3 class="text-h5 text-weight-bold q-my-none text-dark">Semua Koleksi Mebel</h3>
          </div>

          <div class="row q-col-gutter-lg">
            <div 
              v-for="(product, index) in products" 
              :key="index" 
              class="col-12 col-sm-6 col-md-4 col-lg-3 card-grid-item"
              :class="{ 'z-active': product.expanded }"
            >
              <q-card class="product-card" flat bordered>
                
                <div class="cursor-pointer" @click="product.expanded = !product.expanded">
                  <q-img :src="product.image" :ratio="4/3">
                    <q-badge v-if="product.promo" color="red" floating class="q-py-xs q-px-sm">
                      {{ product.promo }}
                    </q-badge>
                  </q-img>
                  
                  <q-card-section>
                    <div class="row items-center justify-between no-wrap">
                      <div class="text-subtitle1 text-weight-bold text-dark ellipsis">{{ product.name }}</div>
                      <q-icon :name="product.expanded ? 'expand_less' : 'expand_more'" color="grey-6" size="sm" />
                    </div>
                    <div class="text-caption text-grey-7">{{ product.shortDesc }}</div>
                    <div class="text-subtitle2 text-brown-7 text-weight-bolder q-mt-sm">{{ product.price }}</div>
                  </q-card-section>
                </div>

                <q-slide-transition>
                  <div v-show="product.expanded">
                    <q-separator />
                    <q-card-section class="bg-grey-2 text-caption text-grey-9 q-py-sm">
                      <div class="text-weight-bold q-mb-xs">Deskripsi Lengkap:</div>
                      {{ product.longDesc }}
                    </q-card-section>
                  </div>
                </q-slide-transition>

                <q-separator />
                <q-card-actions class="row items-center no-wrap q-gutter-x-xs bg-white">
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
const isCategoryOpen = ref(true)

const products = ref([
  {
    name: 'Sofa Kursi Tamu Premium',
    shortDesc: 'Bahan Kain Linen & Kayu Mahoni',
    longDesc: 'Dimensi 180cm x 80cm. Busa super soft anti kempes, rangka kayu mahoni oven bebas rayap, garansi busa 2 tahun.',
    price: 'Rp 4.500.000',
    image: productImages.background,
    promo: 'Promo',
    expanded: false
  },
  {
    name: 'Kursi Makan Minimalis',
    shortDesc: 'Full Kayu Jati Solid Finis Natural',
    longDesc: 'Dibuat langsung oleh pengrajin Jepara. Konstruksi pasak kokoh, finishing melamine clear matt (tahan goresen air panas).',
    price: 'Rp 850.000',
    image: productImages.kursi,
    promo: null,
    expanded: false
  },
  {
    name: 'Tempat Tidur King Size',
    shortDesc: 'Kayu Jati dengan Headboard Busa',
    longDesc: 'Ukuran 180x200cm (No.1). Sandaran dilapisi busa kain bludru kagawa, include kolong tempat tidur ekstra kokoh.',
    price: 'Rp 7.200.000',
    image: productImages.kasur,
    promo: null,
    expanded: false
  },
  {
    name: 'Meja Kerja Kayu Klasik',
    shortDesc: '3 Laci Penyimpanan Kunci Otomatis',
    longDesc: 'Lebar 120cm, kayu jati tua. Dilengkapi sistem central lock untuk 3 laci kanan, top table halus cocok untuk laptop/PC.',
    price: 'Rp 2.100.000',
    image: productImages.meja,
    promo: null,
    expanded: false
  },
  {
    name: 'Kursi Kerja Ergonomis Jati',
    shortDesc: 'Bantalan Kulit Sintetis Premium',
    longDesc: 'Kursi putar hidrolik dengan dudukan kayu jati dibalut oscar kulit. Bisa tilt/ayun santai, roda nilon anti bising.',
    price: 'Rp 1.450.000',
    image: productImages.kursi,
    promo: null,
    expanded: false
  },
  {
    name: 'Lemari Pakaian 3 Pintu',
    shortDesc: 'Kayu Jati Asli dengan Cermin Besar',
    longDesc: 'Ukuran 160cm x 210cm. Gantungan baju full chrome, rak penyimpanan baju lipat sangat luas, pintu geser modern.',
    price: 'Rp 5.800.000',
    image: productImages.background,
    promo: 'Terlaris',
    expanded: false
  },
  {
    name: 'Meja TV Minimalis Jati',
    shortDesc: 'Desain Modern Mid-Century 4 Laci',
    longDesc: 'Panjang 150cm, muat TV hingga 65 inch. Lubang manajemen kabel di belakang, kaki retro jengki kuat menahan beban berat.',
    price: 'Rp 2.400.000',
    image: productImages.meja,
    promo: null,
    expanded: false
  },
  {
    name: 'Rak Buku Kayu Estetik',
    shortDesc: '5 Susun Rangka Kokoh Anti Jamur',
    longDesc: 'Model tangga bersusun terbuka (open shelf). Bahan full kayu jati muda pilihan, coating anti rayap dan jamur lembab.',
    price: 'Rp 1.750.000',
    image: productImages.product8,
    promo: null,
    expanded: false
  }
])

function goToPurchasePage() {
  router.push({ name: 'purchase' })
}
</script>

<style scoped>
.main-product-area {
  max-width: 100%;
  width: 100%;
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
  transition: all 0.2s ease;
}
.category-card:hover {
  transform: translateX(4px);
  border-color: #8d6e63;
}

/* =======================================================
   CSS STRATEGI OVERLAY TEMBUS (UNTUK FITUR EXTEND DOWN)
======================================================= */
.card-grid-item {
  position: relative;
  /* PERUBAHAN UTAMA: Dinaikkan menjadi 440px agar menu beli di bawah selalu muat & terlihat sempurna */
  height: 440px; 
  margin-bottom: 40px;
  transition: z-index 0.2s step-start;
}

.z-active {
  z-index: 99;
}

.product-card {
  position: absolute;
  top: 12px;
  left: 12px;
  right: 12px;
  background-color: #ffffff;
  border-radius: 8px;
  overflow: hidden;
  box-shadow: 0 1px 3px rgba(0,0,0,0.05);
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.product-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
}
</style>