<template>
  <div class="min-h-screen bg-[#070b12] font-sans">
    <aside class="fixed left-0 top-0 h-full w-64 bg-[#0d1321] border-r border-[#1a2540] flex flex-col z-40">
      <div class="px-6 py-6 border-b border-[#1a2540]">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-[#00d4a1] to-[#0096c7] flex items-center justify-center shadow-lg shadow-[#00d4a1]/20">
            <span class="text-lg">🏪</span>
          </div>
          <div>
            <p class="text-white font-bold text-sm">QRIS Kantin</p>
            <p class="text-[#00d4a1] text-xs">Kasir Panel</p>
          </div>
        </div>
      </div>
      <nav class="flex-1 px-3 py-4 space-y-1">
        <div class="px-3 py-2 mb-2">
          <p class="text-[#3a4a6b] text-[10px] font-bold uppercase tracking-widest">Menu Utama</p>
        </div>
        <router-link to="/dashboard" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-[#64748b] hover:text-white hover:bg-[#1a2540] text-sm font-medium transition-all">
          <span>📊</span> Dashboard
        </router-link>
        <router-link to="/order" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-[#64748b] hover:text-white hover:bg-[#1a2540] text-sm font-medium transition-all">
          <span>🛒</span> Pesanan Baru
        </router-link>
        <router-link to="/riwayat" class="flex items-center gap-3 px-3 py-2.5 rounded-xl bg-gradient-to-r from-[#00d4a1]/10 to-transparent border border-[#00d4a1]/20 text-[#00d4a1] text-sm font-semibold">
          <span>📋</span> Riwayat Transaksi
        </router-link>
        <router-link to="/laporan" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-[#64748b] hover:text-white hover:bg-[#1a2540] text-sm font-medium transition-all">
          <span>📈</span> Laporan
        </router-link>
        <div class="px-3 py-2 mt-4 mb-2">
          <p class="text-[#3a4a6b] text-[10px] font-bold uppercase tracking-widest">Pengaturan</p>
        </div>
        <router-link to="/settings" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-[#64748b] hover:text-white hover:bg-[#1a2540] text-sm font-medium transition-all">
          <span>⚙️</span> Pengaturan
        </router-link>
      </nav>
      <div class="px-4 py-4 border-t border-[#1a2540]">
        <div class="flex items-center gap-3 mb-3">
          <div class="w-8 h-8 rounded-full bg-gradient-to-br from-[#00d4a1] to-[#0096c7] flex items-center justify-center text-xs font-bold text-black">K</div>
          <div class="flex-1 min-w-0">
            <p class="text-white text-xs font-semibold">Kasir 1</p>
            <p class="text-[#3a4a6b] text-xs truncate">kasir@kantin.com</p>
          </div>
        </div>
        <button @click="handleLogout" class="w-full text-xs text-red-400 hover:text-red-300 bg-red-500/10 hover:bg-red-500/15 border border-red-500/10 py-2 rounded-lg transition-all font-medium">
          🚪 Keluar
        </button>
      </div>
    </aside>

    <main class="ml-64 min-h-screen">
      <header class="bg-[#0d1321]/80 backdrop-blur border-b border-[#1a2540] px-8 py-4 flex items-center justify-between sticky top-0 z-30">
        <div>
          <h1 class="text-white font-bold text-lg">Riwayat Transaksi</h1>
          <p class="text-[#3a4a6b] text-xs">Semua riwayat pembayaran QRIS</p>
        </div>
        <div class="flex items-center gap-3">
          <div class="relative">
            <input v-model="search" placeholder="Cari transaksi..." class="bg-[#1a2540] border border-[#1f2d42] rounded-xl pl-9 pr-4 py-2 text-white text-xs placeholder-[#3a4a6b] focus:outline-none focus:border-[#00d4a1]/50 w-48 transition-all" />
            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-[#3a4a6b] text-xs">🔍</span>
          </div>
          <div class="flex bg-[#0d1321] border border-[#1a2540] rounded-xl p-1">
            <button v-for="f in filterOptions" :key="f" @click="filterStatus = f"
              class="px-3 py-1.5 rounded-lg text-xs font-medium transition-all"
              :class="filterStatus === f ? 'bg-[#00d4a1] text-black' : 'text-[#64748b] hover:text-white'">
              {{ f }}
            </button>
          </div>
        </div>
      </header>

      <div class="px-8 py-6">
        <div class="grid grid-cols-3 gap-4 mb-6">
          <div class="bg-[#0d1321] border border-[#1a2540] rounded-2xl p-4 flex items-center gap-4">
            <div class="w-10 h-10 rounded-xl bg-[#00d4a1]/10 flex items-center justify-center text-lg">📋</div>
            <div>
              <p class="text-2xl font-bold text-white">{{ orders.length }}</p>
              <p class="text-[#3a4a6b] text-xs">Total Transaksi</p>
            </div>
          </div>
          <div class="bg-[#0d1321] border border-[#1a2540] rounded-2xl p-4 flex items-center gap-4">
            <div class="w-10 h-10 rounded-xl bg-green-500/10 flex items-center justify-center text-lg">✅</div>
            <div>
              <p class="text-2xl font-bold text-white">{{ lunas }}</p>
              <p class="text-[#3a4a6b] text-xs">Lunas</p>
            </div>
          </div>
          <div class="bg-[#0d1321] border border-[#1a2540] rounded-2xl p-4 flex items-center gap-4">
            <div class="w-10 h-10 rounded-xl bg-amber-500/10 flex items-center justify-center text-lg">⏳</div>
            <div>
              <p class="text-2xl font-bold text-white">{{ pending }}</p>
              <p class="text-[#3a4a6b] text-xs">Pending</p>
            </div>
          </div>
        </div>

        <div class="bg-[#0d1321] border border-[#1a2540] rounded-2xl overflow-hidden">
          <div class="px-6 py-5 border-b border-[#1a2540] flex items-center justify-between">
            <div>
              <h2 class="text-white font-bold">Daftar Transaksi</h2>
              <p class="text-[#3a4a6b] text-xs mt-0.5">{{ filteredOrders.length }} transaksi ditemukan</p>
            </div>
            <button class="bg-[#1a2540] hover:bg-[#1f2d42] border border-[#1f2d42] text-[#00d4a1] text-xs font-semibold px-4 py-2 rounded-xl transition-all">
              📥 Export CSV
            </button>
          </div>

          <div v-if="loading" class="flex items-center justify-center py-20">
            <div class="text-center">
              <div class="w-10 h-10 border-2 border-[#00d4a1] border-t-transparent rounded-full animate-spin mx-auto mb-3"></div>
              <p class="text-[#3a4a6b] text-sm">Memuat transaksi...</p>
            </div>
          </div>

          <div v-else-if="filteredOrders.length === 0" class="text-center py-20">
            <div class="text-5xl mb-4">📭</div>
            <p class="text-white font-semibold">Belum ada transaksi</p>
            <p class="text-[#3a4a6b] text-sm mt-1">Transaksi akan muncul setelah pembayaran berhasil</p>
          </div>

          <div v-else class="overflow-x-auto">
            <table class="w-full">
              <thead>
                <tr class="border-b border-[#1a2540]">
                  <th class="text-left px-6 py-3 text-[#3a4a6b] text-xs font-semibold uppercase tracking-wider">ID</th>
                  <th class="text-left px-6 py-3 text-[#3a4a6b] text-xs font-semibold uppercase tracking-wider">Waktu</th>
                  <th class="text-left px-6 py-3 text-[#3a4a6b] text-xs font-semibold uppercase tracking-wider">Menu</th>
                  <th class="text-left px-6 py-3 text-[#3a4a6b] text-xs font-semibold uppercase tracking-wider">Total</th>
                  <th class="text-left px-6 py-3 text-[#3a4a6b] text-xs font-semibold uppercase tracking-wider">Status</th>
                  <th class="text-left px-6 py-3 text-[#3a4a6b] text-xs font-semibold uppercase tracking-wider">Aksi</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="order in filteredOrders" :key="order.id" class="border-b border-[#1a2540] hover:bg-[#0a0f1a] transition-all">
                  <td class="px-6 py-4">
                    <span class="text-[#00d4a1] text-xs font-mono font-bold">#{{ String(order.id).padStart(4, '0') }}</span>
                  </td>
                  <td class="px-6 py-4 text-white text-xs">{{ formatDate(order.created_at) }}</td>
                  <td class="px-6 py-4">
                    <div class="flex flex-wrap gap-1">
                      <span v-for="item in order.items" :key="item.id" class="text-[10px] bg-[#1a2540] text-[#94a3b8] px-2 py-0.5 rounded-full">
                        {{ item.menu?.nama }} x{{ item.jumlah }}
                      </span>
                    </div>
                  </td>
                  <td class="px-6 py-4 text-[#00d4a1] text-xs font-bold">
                    Rp {{ Number(order.total).toLocaleString('id-ID') }}
                  </td>
                  <td class="px-6 py-4">
                    <span class="text-[10px] font-bold px-2 py-1 rounded-full"
                      :class="{
                        'bg-green-500/10 text-green-400 border border-green-500/20': order.status === 'lunas',
                        'bg-amber-500/10 text-amber-400 border border-amber-500/20': order.status === 'pending',
                        'bg-red-500/10 text-red-400 border border-red-500/20': order.status === 'batal',
                      }">
                      {{ order.status === 'lunas' ? '✅ Lunas' : order.status === 'pending' ? '⏳ Pending' : '❌ Batal' }}
                    </span>
                  </td>
                  <td class="px-6 py-4">
                    <button @click="selectedOrder = order; showDetail = true"
                      class="text-xs text-[#3a4a6b] hover:text-white bg-[#1a2540] hover:bg-[#1f2d42] px-3 py-1.5 rounded-lg transition-all">
                      Detail
                    </button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </main>

    <Transition name="modal">
      <div v-if="showDetail && selectedOrder" class="fixed inset-0 bg-black/70 backdrop-blur-sm flex items-center justify-center z-50 p-4">
        <div class="bg-[#0d1321] border border-[#1a2540] rounded-2xl w-full max-w-md shadow-2xl">
          <div class="px-6 py-5 border-b border-[#1a2540] flex items-center justify-between">
            <div>
              <h3 class="text-white font-bold">Detail Transaksi</h3>
              <p class="text-[#3a4a6b] text-xs mt-0.5">Order #{{ String(selectedOrder.id).padStart(4, '0') }}</p>
            </div>
            <button @click="showDetail = false" class="text-[#3a4a6b] hover:text-white w-8 h-8 rounded-lg hover:bg-[#1a2540] flex items-center justify-center transition-all">✕</button>
          </div>
          <div class="px-6 py-5 space-y-4">
            <div class="flex justify-center">
              <span class="text-sm font-bold px-4 py-2 rounded-full"
                :class="{
                  'bg-green-500/10 text-green-400 border border-green-500/20': selectedOrder.status === 'lunas',
                  'bg-amber-500/10 text-amber-400 border border-amber-500/20': selectedOrder.status === 'pending',
                  'bg-red-500/10 text-red-400 border border-red-500/20': selectedOrder.status === 'batal',
                }">
                {{ selectedOrder.status === 'lunas' ? '✅ Pembayaran Lunas' : selectedOrder.status === 'pending' ? '⏳ Menunggu Pembayaran' : '❌ Dibatalkan' }}
              </span>
            </div>
            <div class="bg-[#070b12] border border-[#1a2540] rounded-xl p-4 space-y-2">
              <div class="flex justify-between text-xs">
                <span class="text-[#3a4a6b]">Waktu</span>
                <span class="text-white">{{ formatDate(selectedOrder.created_at) }}</span>
              </div>
              <div class="flex justify-between text-xs">
                <span class="text-[#3a4a6b]">Metode</span>
                <span class="text-white">QRIS</span>
              </div>
            </div>
            <div>
              <p class="text-[#3a4a6b] text-xs font-semibold uppercase tracking-wider mb-2">Item Pesanan</p>
              <div class="space-y-2">
                <div v-for="item in selectedOrder.items" :key="item.id"
                  class="flex justify-between items-center bg-[#070b12] border border-[#1a2540] rounded-xl px-4 py-3">
                  <div>
                    <p class="text-white text-sm font-medium">{{ item.menu?.nama }}</p>
                    <p class="text-[#3a4a6b] text-xs">{{ item.jumlah }}x @ Rp {{ Number(item.menu?.harga).toLocaleString('id-ID') }}</p>
                  </div>
                  <p class="text-[#00d4a1] text-sm font-bold">Rp {{ Number(item.subtotal).toLocaleString('id-ID') }}</p>
                </div>
              </div>
            </div>
            <div class="border-t border-[#1a2540] pt-4 flex justify-between items-center">
              <span class="text-white font-bold">Total Pembayaran</span>
              <span class="text-[#00d4a1] font-bold text-lg">Rp {{ Number(selectedOrder.total).toLocaleString('id-ID') }}</span>
            </div>
          </div>
          <div class="px-6 py-4 border-t border-[#1a2540]">
            <button @click="showDetail = false" class="w-full bg-gradient-to-r from-[#00d4a1] to-[#0096c7] text-black font-bold py-2.5 rounded-xl text-sm hover:opacity-90 transition-all">
              Tutup
            </button>
          </div>
        </div>
      </div>
    </Transition>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'
import api from '../api/index'

const router        = useRouter()
const auth          = useAuthStore()
const orders        = ref([])
const loading       = ref(true)
const search        = ref('')
const filterStatus  = ref('Semua')
const showDetail    = ref(false)
const selectedOrder = ref(null)
const filterOptions = ['Semua', 'Lunas', 'Pending', 'Batal']

const lunas   = computed(() => orders.value.filter(o => o.status === 'lunas').length)
const pending = computed(() => orders.value.filter(o => o.status === 'pending').length)

const filteredOrders = computed(() => {
  let data = orders.value
  if (filterStatus.value !== 'Semua') {
    data = data.filter(o => o.status === filterStatus.value.toLowerCase())
  }
  if (search.value) {
    data = data.filter(o =>
      String(o.id).includes(search.value) ||
      o.items?.some(i => i.menu?.nama?.toLowerCase().includes(search.value.toLowerCase()))
    )
  }
  return data
})

function formatDate(dateStr) {
  if (!dateStr) return '-'
  return new Date(dateStr).toLocaleString('id-ID', {
    day: '2-digit', month: 'short', year: 'numeric',
    hour: '2-digit', minute: '2-digit'
  })
}

async function fetchOrders() {
  try {
    const res    = await api.get('/orders')
    orders.value = res.data
  } catch (e) {
    console.error(e)
  } finally {
    loading.value = false
  }
}

function handleLogout() {
  auth.logout()
  router.push('/login')
}

onMounted(fetchOrders)
</script>

<style scoped>
.modal-enter-active, .modal-leave-active { transition: all 0.2s ease; }
.modal-enter-from, .modal-leave-to { opacity: 0; transform: scale(0.95); }
</style>