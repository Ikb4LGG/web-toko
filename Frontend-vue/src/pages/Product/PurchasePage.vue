<template>
  <q-page class="bg-grey-1 q-pa-md flex justify-center items-start" style="min-height: inherit;">
    <div class="purchase-container full-width row q-col-gutter-lg">
      
      <div class="col-12 col-md-7">
        <q-card class="purchase-card no-shadow q-pa-lg q-mb-md" bordered>
          <div class="text-subtitle1 text-weight-bold text-dark q-mb-md">
            <q-icon name="local_shipping" size="sm" color="brown-6" class="q-mr-xs" />
            Informasi Pengiriman
          </div>
          
          <q-form class="column gap-md">
            <div class="input-group">
              <label class="input-label text-weight-bold">Nama Penerima <span class="text-red">*</span></label>
              <q-input v-model="shipping.name" placeholder="Nama Lengkap" outlined dense square bg-color="white" />
            </div>

            <div class="input-group q-mt-sm">
              <label class="input-label text-weight-bold">Nomor Telepon / WhatsApp <span class="text-red">*</span></label>
              <q-input v-model="shipping.phone" placeholder="Contoh: 08123456789" outlined dense square bg-color="white" />
            </div>

            <div class="input-group q-mt-sm">
              <label class="input-label text-weight-bold">Alamat Lengkap Rumah <span class="text-red">*</span></label>
              <q-input v-model="shipping.address" type="textarea" placeholder="Nama jalan, nomor rumah, RT/RW, Kecamatan" outlined dense square bg-color="white" rows="3" />
            </div>
          </q-form>
        </q-card>

        <q-card class="purchase-card no-shadow q-pa-lg" bordered>
          <div class="text-subtitle1 text-weight-bold text-dark q-mb-md">
            <q-icon name="account_balance_wallet" size="sm" color="brown-6" class="q-mr-xs" />
            Metode Pembayaran
          </div>
          
          <div class="column gap-sm">
            <q-radio v-model="paymentMethod" val="transfer" color="brown-6">
              <div class="row items-center">
                <span class="text-weight-bold">Transfer Bank (Manual)</span>
                <q-badge color="grey-3" text-color="dark" class="q-ml-sm">BCA, Mandiri, BNI</q-badge>
              </div>
            </q-radio>
            
            <q-radio v-model="paymentMethod" val="cod" color="brown-6" class="q-mt-xs">
              <div>
                <span class="text-weight-bold">Bayar di Tempat (COD)</span>
                <div class="text-caption text-grey-7">Bayar tunai saat mebel sampai di rumah Anda.</div>
              </div>
            </q-radio>
          </div>
        </q-card>
      </div>

      <div class="col-12 col-md-5">
        <q-card class="purchase-card no-shadow q-pa-lg sticky-summary" bordered>
          <div class="text-subtitle1 text-weight-bold text-dark q-mb-md">
            Ringkasan Order
          </div>

          <div class="row items-center q-pb-md border-bottom">
            <q-img 
              :src="product.image" 
              class="rounded-borders col-3" 
              :ratio="1" 
              style="max-width: 70px;"
            />
            <div class="col-9 q-pl-md">
              <div class="text-subtitle2 text-weight-bold text-dark ellipsis">{{ product.name }}</div>
              <div class="text-caption text-grey-7">{{ product.desc }}</div>
              <div class="row justify-between items-center q-mt-xs">
                <div class="text-caption text-weight-bold text-grey-8">Qty: 1</div>
                <div class="text-subtitle2 text-brown-7 text-weight-bold">{{ formatPrice(product.price) }}</div>
              </div>
            </div>
          </div>

          <div class="column q-mt-md gap-xs text-body2 text-grey-8">
            <div class="row justify-between">
              <div>Subtotal Produk</div>
              <div>{{ formatPrice(product.price) }}</div>
            </div>
            <div class="row justify-between q-mt-xs">
              <div>Ongkos Kirim (Truk Mebel)</div>
              <div class="text-green text-weight-bold">Gratis Ongkir</div>
            </div>
            
            <q-separator class="q-my-md" />

            <div class="row justify-between items-center text-dark">
              <div class="text-subtitle1 text-weight-bold">Total Pembayaran</div>
              <div class="text-h6 text-weight-bolder text-brown-8">{{ formatPrice(product.price) }}</div>
            </div>
          </div>

          <q-btn 
            @click="processCheckout"
            color="brown-6" 
            label="Konfirmasi & Beli Sekarang" 
            class="full-width q-py-sm text-weight-bold text-capitalize q-mt-xl btn-checkout" 
            unelevated
            icon-right="chevron_right"
          />
        </q-card>
      </div>

    </div>
  </q-page>
</template>

<script setup>
import { ref } from 'vue'
import { useQuasar } from 'quasar'

const $q = useQuasar()

// Data Dummy Produk yang Diklik/Dibeli
const product = ref({
  name: 'Sofa Kursi Tamu Premium',
  desc: 'Bahan Kain Linen & Kayu Mahoni',
  price: 4500000,
  image: 'https://images.unsplash.com/photo-1555041469-a586c61ea9bc?w=500'
})

// State Form Pengiriman
const shipping = ref({
  name: '',
  phone: '',
  address: ''
})

// State Metode Bayar
const paymentMethod = ref('transfer')

// Format mata uang rupiah
function formatPrice(value) {
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    minimumFractionDigits: 0
  }).format(value)
}

// Fungsi ketika menekan tombol beli final
function processCheckout() {
  if (!shipping.value.name || !shipping.value.phone || !shipping.value.address) {
    $q.notify({
      type: 'negative',
      message: 'Silahkan lengkapi semua data pengiriman wajib (*)',
      position: 'top'
    })
    return
  }

  $q.dialog({
    title: 'Pembelian Berhasil!',
    message: `Terima kasih ${shipping.value.name}, pesanan ${product.value.name} sedang kami proses.`,
    ok: { color: 'brown-6' }
  })
}
</script>

<style scoped>
.purchase-container {
  max-width: 1100px;
  width: 100%;
}

.purchase-card {
  background-color: #ffffff;
  border-radius: 8px;
}

/* Form Styling */
.input-group {
  display: flex;
  flex-direction: column;
  text-align: left;
}

.input-label {
  font-size: 0.85rem;
  color: #444444;
  margin-bottom: 4px;
}

.border-bottom {
  border-bottom: 1px solid #e0e0e0;
}

.btn-checkout {
  border-radius: 6px;
  font-size: 1rem;
}

/* Membuat ringkasan order tetap melayang di kanan saat di-scroll pada desktop */
@media (min-width: 1024px) {
  .sticky-summary {
    position: sticky;
    top: 24px;
  }
}

.gap-md {
  gap: 12px;
}
</style>