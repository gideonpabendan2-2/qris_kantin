<template>
  <div class="min-h-screen bg-[#0a0e17]">

    <!-- Navbar -->
    <nav class="bg-[#111827] border-b border-[#1f2d42] px-6 py-4 flex items-center gap-4 sticky top-0 z-50">
      <router-link to="/dashboard" class="text-slate-500 hover:text-white transition-colors flex items-center gap-2 text-sm">
        ← Kembali
      </router-link>
      <div class="h-4 w-px bg-[#1f2d42]"></div>
      <span class="text-white font-bold">Pesanan Baru</span>
      <div class="ml-auto text-xs text-slate-600">{{ today }}</div>
    </nav>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-6 sm:py-8">
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- ─── Menu List ─── -->
        <div class="lg:col-span-2">

          <!-- Search + Filter -->
          <div class="mb-5 space-y-3">
            <div class="relative">
              <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-500 text-sm">🔍</span>
              <input
                v-model="searchQuery"
                placeholder="Cari menu..."
                class="w-full bg-[#111827] border border-[#1f2d42] rounded-xl pl-9 pr-4 py-2.5 text-white text-sm placeholder-slate-600 focus:outline-none focus:border-[#00d4a1]/50 transition-all"
              />
            </div>

            <!-- Category tabs -->
            <div class="flex bg-[#111827] rounded-xl p-1 border border-[#1f2d42] gap-1 overflow-x-auto">
              <button
                v-for="tab in ['Semua', 'Makanan', 'Minuman', 'Snack', 'Lainnya']"
                :key="tab"
                @click="activeTab = tab"
                class="px-3 py-1.5 rounded-lg text-xs font-medium transition-all whitespace-nowrap"
                :class="activeTab === tab
                  ? 'bg-[#00d4a1] text-black'
                  : 'text-slate-500 hover:text-white'"
              >
                {{ tab }}
              </button>
            </div>
          </div>

          <!-- Loading -->
          <div v-if="loading" class="flex items-center justify-center py-20">
            <div class="text-center">
              <div class="w-10 h-10 border-2 border-[#00d4a1] border-t-transparent rounded-full animate-spin mx-auto mb-3"></div>
              <p class="text-slate-500 text-sm">Memuat menu...</p>
            </div>
          </div>

          <!-- Empty -->
          <div v-else-if="filteredMenus.length === 0" class="text-center py-20">
            <div class="text-5xl mb-4">🍽️</div>
            <p class="text-white font-semibold">Tidak ada menu ditemukan</p>
            <p class="text-slate-500 text-sm mt-1">Coba kata kunci atau kategori lain</p>
          </div>

          <!-- Menu Grid -->
          <div v-else class="grid grid-cols-2 sm:grid-cols-3 gap-3 sm:gap-4">
            <MenuCard
              v-for="menu in filteredMenus"
              :key="menu.id"
              :menu="menu"
              :qty="getCartQty(menu.id)"
              @add="addToCart"
            />
          </div>
        </div>

        <!-- ─── Order Summary (Sticky) ─── -->
        <div class="lg:col-span-1">
          <OrderSummary
            :cart="cart"
            :total="total"
            :loading="loadingPay"
            @increase="increaseQty"
            @decrease="decreaseQty"
            @pay="processOrder"
            @clear="cart = []"
          />
        </div>

      </div>
    </div>

    <!-- ─── QRIS Modal ─── -->
    <QRISModal
      :show="showModal"
      :snap-token="snapToken"
      :total="total"
      :order-id="currentOrderId"
      @close="showModal = false"
      @success="handlePaymentSuccess"
    />

  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import api from '../api/index'
import MenuCard     from '../components/MenuCard.vue'
import OrderSummary from '../components/OrderSummary.vue'
import QRISModal    from '../components/QRISModal.vue'

const router         = useRouter()
const menus          = ref([])
const cart           = ref([])
const loading        = ref(true)
const loadingPay     = ref(false)
const snapToken      = ref('')
const currentOrderId = ref(null)
const showModal      = ref(false)
const searchQuery    = ref('')
const activeTab      = ref('Semua')

const today = computed(() => new Date().toLocaleDateString('id-ID', {
  weekday: 'short', day: 'numeric', month: 'long'
}))

const total = computed(() => cart.value.reduce((sum, i) => sum + i.subtotal, 0))

const filteredMenus = computed(() => {
  let list = menus.value
  if (activeTab.value !== 'Semua') list = list.filter(m => m.kategori === activeTab.value)
  if (searchQuery.value.trim()) {
    const q = searchQuery.value.toLowerCase()
    list = list.filter(m => m.nama.toLowerCase().includes(q))
  }
  return list
})

// ── Fetch menus ────────────────────────────────────────────────────────────
async function fetchMenus() {
  try {
    const res = await api.get('/menus')
    menus.value = res.data
  } catch (e) {
    console.error('Gagal mengambil menu:', e)
  } finally {
    loading.value = false
  }
}

// ── Cart helpers ────────────────────────────────────────────────────────────
function getCartQty(menuId) {
  return cart.value.find(i => i.menu_id === menuId)?.jumlah || 0
}

function addToCart(menu) {
  const existing = cart.value.find(i => i.menu_id === menu.id)
  if (existing) {
    existing.jumlah++
    existing.subtotal = existing.jumlah * menu.harga
  } else {
    cart.value.push({
      menu_id: menu.id,
      nama:    menu.nama,
      harga:   menu.harga,
      jumlah:  1,
      subtotal: menu.harga,
    })
  }
}

function increaseQty(menuId) {
  const item = cart.value.find(i => i.menu_id === menuId)
  if (item) {
    item.jumlah++
    item.subtotal = item.jumlah * item.harga
  }
}

function decreaseQty(menuId) {
  const idx = cart.value.findIndex(i => i.menu_id === menuId)
  if (idx === -1) return
  if (cart.value[idx].jumlah === 1) {
    cart.value.splice(idx, 1)
  } else {
    cart.value[idx].jumlah--
    cart.value[idx].subtotal = cart.value[idx].jumlah * cart.value[idx].harga
  }
}

// ── Payment flow ────────────────────────────────────────────────────────────
async function processOrder() {
  if (cart.value.length === 0) return
  loadingPay.value = true

  try {
    // 1. Buat order
    const orderRes = await api.post('/orders', {
      items: cart.value.map(i => ({ menu_id: i.menu_id, jumlah: i.jumlah }))
    })
    currentOrderId.value = orderRes.data.id

    // 2. Generate Snap token
    const payRes = await api.post(`/orders/${orderRes.data.id}/pay`)
    snapToken.value = payRes.data.snap_token

    // 3. Buka modal → modal otomatis buka Snap popup
    showModal.value = true

  } catch (e) {
    console.error('Gagal memproses pesanan:', e)
    const msg = e.response?.data?.message || 'Gagal memproses pesanan. Coba lagi.'
    alert('⚠️ ' + msg)
  } finally {
    loadingPay.value = false
  }
}

function handlePaymentSuccess() {
  showModal.value = false
  cart.value = []
  snapToken.value = ''
  currentOrderId.value = null
  router.push('/riwayat')
}

onMounted(fetchMenus)
</script>