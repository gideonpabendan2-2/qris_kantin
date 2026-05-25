<template>
  <div class="min-h-screen bg-[#070b12] font-sans">

    <!-- ── MOBILE OVERLAY ── -->
    <div v-if="sidebarOpen" @click="sidebarOpen = false"
      class="fixed inset-0 bg-black/60 backdrop-blur-sm z-30 lg:hidden"></div>

    <!-- ── SIDEBAR ── -->
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
      class="fixed left-0 top-0 h-full w-64 bg-[#0d1321] border-r border-[#1a2540] flex flex-col z-40 transition-transform duration-300 lg:translate-x-0">
      <!-- Logo -->
      <div class="px-6 py-6 border-b border-[#1a2540]">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-[#00d4a1] to-[#0096c7] flex items-center justify-center shadow-lg shadow-[#00d4a1]/20 shrink-0">
            <span class="text-lg">🏪</span>
          </div>
          <div>
            <p class="text-white font-bold text-sm">QRIS Kantin</p>
            <p class="text-[#00d4a1] text-xs">Kasir Panel</p>
          </div>
        </div>
      </div>

      <!-- Nav -->
      <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
        <div class="px-3 py-2 mb-2">
          <p class="text-[#3a4a6b] text-[10px] font-bold uppercase tracking-widest">Menu Utama</p>
        </div>
        <a @click="sidebarOpen=false" class="flex items-center gap-3 px-3 py-2.5 rounded-xl bg-gradient-to-r from-[#00d4a1]/10 to-transparent border border-[#00d4a1]/20 text-[#00d4a1] text-sm font-semibold cursor-pointer">
          <span>📊</span> Dashboard
        </a>
        <router-link to="/order" @click="sidebarOpen=false" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-[#64748b] hover:text-white hover:bg-[#1a2540] text-sm font-medium transition-all cursor-pointer">
          <span>🛒</span> Pesanan Baru
        </router-link>
        <router-link to="/riwayat" @click="sidebarOpen=false" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-[#64748b] hover:text-white hover:bg-[#1a2540] text-sm font-medium transition-all">
          <span>📋</span> Riwayat Transaksi
        </router-link>
        <router-link to="/laporan" @click="sidebarOpen=false" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-[#64748b] hover:text-white hover:bg-[#1a2540] text-sm font-medium transition-all">
          <span>📈</span> Laporan
        </router-link>

        <div class="px-3 py-2 mt-4 mb-2">
          <p class="text-[#3a4a6b] text-[10px] font-bold uppercase tracking-widest">Pengaturan</p>
        </div>
        <router-link to="/settings" @click="sidebarOpen=false" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-[#64748b] hover:text-white hover:bg-[#1a2540] text-sm font-medium transition-all">
          <span>⚙️</span> Pengaturan
        </router-link>
      </nav>

      <!-- User -->
      <div class="px-4 py-4 border-t border-[#1a2540]">
        <div class="flex items-center gap-3 mb-3">
          <div class="w-8 h-8 rounded-full bg-gradient-to-br from-[#00d4a1] to-[#0096c7] flex items-center justify-center text-xs font-bold text-black shrink-0">K</div>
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

    <!-- ── MAIN CONTENT ── -->
    <main class="lg:ml-64 min-h-screen">

      <!-- Topbar -->
      <header class="bg-[#0d1321]/80 backdrop-blur border-b border-[#1a2540] px-4 sm:px-8 py-4 flex items-center justify-between sticky top-0 z-30">
        <!-- Hamburger (mobile) -->
        <div class="flex items-center gap-3">
          <button @click="sidebarOpen = !sidebarOpen"
            class="lg:hidden w-9 h-9 rounded-xl bg-[#1a2540] flex items-center justify-center text-white hover:bg-[#1f2d42] transition-all">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
          </button>
          <div>
            <h1 class="text-white font-bold text-base sm:text-lg">Dashboard Kasir</h1>
            <p class="text-[#3a4a6b] text-xs hidden sm:block">{{ today }}</p>
          </div>
        </div>
        <div class="flex items-center gap-2 sm:gap-3">
          <div class="relative hidden sm:block">
            <input v-model="searchQuery" placeholder="Cari menu..." class="bg-[#1a2540] border border-[#1f2d42] rounded-xl pl-9 pr-4 py-2 text-white text-xs placeholder-[#3a4a6b] focus:outline-none focus:border-[#00d4a1]/50 w-40 sm:w-48 transition-all" />
            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-[#3a4a6b] text-xs">🔍</span>
          </div>
          <router-link to="/order" class="bg-gradient-to-r from-[#00d4a1] to-[#0096c7] text-black text-xs font-bold px-3 sm:px-4 py-2 rounded-xl hover:opacity-90 transition-all shadow-lg shadow-[#00d4a1]/20 flex items-center gap-1 sm:gap-2 whitespace-nowrap">
            <span>+</span> <span class="hidden sm:inline">Pesanan Baru</span><span class="sm:hidden">Pesan</span>
          </router-link>
        </div>
      </header>

      <div class="px-4 sm:px-6 lg:px-8 py-4 sm:py-6">

        <!-- Mobile search -->
        <div class="relative sm:hidden mb-4">
          <input v-model="searchQuery" placeholder="Cari menu..." class="w-full bg-[#1a2540] border border-[#1f2d42] rounded-xl pl-9 pr-4 py-2.5 text-white text-sm placeholder-[#3a4a6b] focus:outline-none focus:border-[#00d4a1]/50 transition-all" />
          <span class="absolute left-3 top-1/2 -translate-y-1/2 text-[#3a4a6b]">🔍</span>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 mb-6 sm:mb-8">
          <div v-for="(stat, i) in stats" :key="i" class="bg-[#0d1321] border border-[#1a2540] rounded-2xl p-4 sm:p-5 hover:border-[#1f2d42] transition-all">
            <div class="flex items-start justify-between mb-3 sm:mb-4">
              <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl flex items-center justify-center text-base sm:text-lg" :class="stat.bg">{{ stat.icon }}</div>
              <span class="text-[10px] font-semibold px-2 py-1 rounded-full" :class="stat.badge">{{ stat.change }}</span>
            </div>
            <p class="text-xl sm:text-2xl font-bold text-white">{{ stat.value }}</p>
            <p class="text-[#3a4a6b] text-xs mt-1">{{ stat.label }}</p>
          </div>
        </div>

        <!-- Menu Section -->
        <div class="bg-[#0d1321] border border-[#1a2540] rounded-2xl overflow-hidden">

          <!-- Header -->
          <div class="px-4 sm:px-6 py-4 sm:py-5 border-b border-[#1a2540]">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
              <div>
                <h2 class="text-white font-bold text-base">Daftar Menu</h2>
                <p class="text-[#3a4a6b] text-xs mt-0.5">{{ menus.length }} menu aktif</p>
              </div>
              <div class="flex flex-wrap items-center gap-2 sm:gap-3">
                <!-- Filter tabs -->
                <div class="flex bg-[#070b12] rounded-xl p-1 border border-[#1a2540] overflow-x-auto">
                  <button v-for="tab in ['Semua','Makanan','Minuman','Snack']" :key="tab"
                    @click="activeTab = tab"
                    class="px-2.5 sm:px-3 py-1.5 rounded-lg text-xs font-medium transition-all whitespace-nowrap"
                    :class="activeTab === tab ? 'bg-[#00d4a1] text-black' : 'text-[#3a4a6b] hover:text-white'">
                    {{ tab }}
                  </button>
                </div>
                <button @click="showAddMenu = true" class="bg-[#00d4a1]/10 hover:bg-[#00d4a1]/20 border border-[#00d4a1]/20 text-[#00d4a1] text-xs font-bold px-3 sm:px-4 py-2 rounded-xl transition-all flex items-center gap-2 whitespace-nowrap">
                  <span>+</span> Tambah Menu
                </button>
              </div>
            </div>
          </div>

          <!-- Loading -->
          <div v-if="loading" class="flex items-center justify-center py-20">
            <div class="text-center">
              <div class="w-10 h-10 border-2 border-[#00d4a1] border-t-transparent rounded-full animate-spin mx-auto mb-3"></div>
              <p class="text-[#3a4a6b] text-sm">Memuat menu...</p>
            </div>
          </div>

          <!-- Empty -->
          <div v-else-if="filteredMenus.length === 0" class="text-center py-20">
            <div class="text-5xl mb-4">🍽️</div>
            <p class="text-white font-semibold">Belum ada menu</p>
            <p class="text-[#3a4a6b] text-sm mt-1">Tambahkan menu pertamamu sekarang</p>
            <button @click="showAddMenu = true" class="mt-4 bg-[#00d4a1]/10 border border-[#00d4a1]/20 text-[#00d4a1] text-sm px-5 py-2 rounded-xl hover:bg-[#00d4a1]/20 transition-all">
              + Tambah Menu
            </button>
          </div>

          <!-- Menu Grid -->
          <div v-else class="p-4 sm:p-6 grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-4">
            <div v-for="menu in filteredMenus" :key="menu.id"
              class="bg-[#070b12] border border-[#1a2540] rounded-2xl overflow-hidden hover:border-[#00d4a1]/30 hover:shadow-lg hover:shadow-[#00d4a1]/5 transition-all group cursor-pointer">

              <!-- Food Image -->
              <div class="relative h-32 sm:h-40 overflow-hidden" :class="!menu.foto ? categoryGradient(menu.kategori) : 'bg-[#0d1321]'">
                <!-- Real photo -->
                <img v-if="menu.foto"
                  :src="getImageUrl(menu.foto)"
                  :alt="menu.nama"
                  class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" />

                <!-- Placeholder with nice food emoji + category color -->
                <div v-else class="w-full h-full flex flex-col items-center justify-center gap-1 relative">
                  <!-- Decorative circles -->
                  <div class="absolute top-2 right-2 w-10 h-10 rounded-full opacity-10" :class="categoryAccentBg(menu.kategori)"></div>
                  <div class="absolute bottom-2 left-2 w-6 h-6 rounded-full opacity-10" :class="categoryAccentBg(menu.kategori)"></div>
                  <span class="text-4xl sm:text-5xl drop-shadow-lg">{{ categoryEmoji(menu.kategori) }}</span>
                  <span class="text-[10px] font-medium opacity-60 mt-1" :class="categoryTextColor(menu.kategori)">{{ menu.kategori || 'Menu' }}</span>
                </div>

                <!-- Upload hint on hover (no foto) -->
                <div v-if="!menu.foto"
                  class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-all flex items-center justify-center">
                  <p class="text-white text-xs font-medium">📷 Tambah Foto</p>
                </div>

                <!-- Status badge -->
                <div class="absolute top-2 right-2">
                  <span class="text-[10px] font-bold px-2 py-1 rounded-full backdrop-blur-sm"
                    :class="menu.tersedia ? 'bg-green-500/20 text-green-400 border border-green-500/30' : 'bg-red-500/20 text-red-400 border border-red-500/30'">
                    {{ menu.tersedia ? '● Tersedia' : '● Habis' }}
                  </span>
                </div>

                <!-- Overlay actions -->
                <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition-all flex items-end justify-center pb-3 gap-2">
                  <button @click.stop="deleteMenu(menu.id)" class="bg-red-500/20 border border-red-500/30 text-red-400 text-xs px-3 py-1.5 rounded-lg hover:bg-red-500/30 transition-all">🗑️ Hapus</button>
                </div>
              </div>

              <!-- Info -->
              <div class="p-3 sm:p-4">
                <div class="flex items-start justify-between gap-2">
                  <div class="flex-1 min-w-0">
                    <h3 class="text-white font-semibold text-xs sm:text-sm truncate">{{ menu.nama }}</h3>
                    <span class="text-[10px] px-2 py-0.5 rounded-full mt-1 inline-block font-medium"
                      :class="categoryBadge(menu.kategori)">
                      {{ menu.kategori || 'Umum' }}
                    </span>
                  </div>
                </div>
                <p class="text-[#00d4a1] font-bold text-xs sm:text-sm mt-2">Rp {{ Number(menu.harga).toLocaleString('id-ID') }}</p>
              </div>
            </div>
          </div>
        </div>

      </div>
    </main>

    <!-- ── MODAL TAMBAH MENU ── -->
    <Transition name="modal">
      <div v-if="showAddMenu" class="fixed inset-0 bg-black/70 backdrop-blur-sm flex items-end sm:items-center justify-center z-50 p-0 sm:p-4">
        <div class="bg-[#0d1321] border border-[#1a2540] rounded-t-3xl sm:rounded-2xl w-full sm:max-w-md shadow-2xl max-h-[90vh] overflow-y-auto">

          <!-- Modal Header -->
          <div class="px-6 py-5 border-b border-[#1a2540] flex items-center justify-between sticky top-0 bg-[#0d1321] z-10">
            <div>
              <h3 class="text-white font-bold">Tambah Menu Baru</h3>
              <p class="text-[#3a4a6b] text-xs mt-0.5">Isi detail menu dengan lengkap</p>
            </div>
            <button @click="showAddMenu = false" class="text-[#3a4a6b] hover:text-white w-8 h-8 rounded-lg hover:bg-[#1a2540] flex items-center justify-center transition-all">✕</button>
          </div>

          <!-- Modal Body -->
          <div class="px-6 py-5 space-y-4">

            <!-- Upload Foto -->
            <div>
              <label class="text-[#3a4a6b] text-xs font-semibold uppercase tracking-wider mb-2 block">Foto Makanan</label>
              <div @click="$refs.fileInput.click()" @dragover.prevent @drop.prevent="handleDrop"
                class="border-2 border-dashed border-[#1a2540] hover:border-[#00d4a1]/40 rounded-xl p-4 text-center cursor-pointer transition-all group">
                <div v-if="previewUrl" class="relative">
                  <img :src="previewUrl" class="w-full h-36 object-cover rounded-lg" />
                  <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 rounded-lg flex items-center justify-center transition-all">
                    <p class="text-white text-xs font-medium">📷 Ganti foto</p>
                  </div>
                </div>
                <div v-else class="py-5">
                  <div class="text-4xl mb-3">📸</div>
                  <p class="text-[#3a4a6b] text-sm font-medium">Klik atau drag foto makanan</p>
                  <p class="text-[#1f2d42] text-[11px] mt-1">JPG, PNG max 2MB</p>
                </div>
              </div>
              <input ref="fileInput" type="file" accept="image/*" class="hidden" @change="handleFileChange" />
            </div>

            <div class="grid grid-cols-2 gap-3">
              <div>
                <label class="text-[#3a4a6b] text-xs font-semibold uppercase tracking-wider mb-2 block">Nama Menu</label>
                <input v-model="newMenu.nama" placeholder="Nasi Goreng" class="w-full bg-[#070b12] border border-[#1a2540] rounded-xl px-4 py-2.5 text-white text-sm placeholder-[#1f2d42] focus:outline-none focus:border-[#00d4a1]/50 transition-all" />
              </div>
              <div>
                <label class="text-[#3a4a6b] text-xs font-semibold uppercase tracking-wider mb-2 block">Harga (Rp)</label>
                <input v-model="newMenu.harga" type="number" placeholder="15000" class="w-full bg-[#070b12] border border-[#1a2540] rounded-xl px-4 py-2.5 text-white text-sm placeholder-[#1f2d42] focus:outline-none focus:border-[#00d4a1]/50 transition-all" />
              </div>
            </div>

            <div>
              <label class="text-[#3a4a6b] text-xs font-semibold uppercase tracking-wider mb-2 block">Kategori</label>
              <div class="grid grid-cols-4 gap-2">
                <button v-for="kat in ['Makanan','Minuman','Snack','Lainnya']" :key="kat"
                  @click="newMenu.kategori = kat"
                  class="py-2 rounded-xl text-xs font-medium border transition-all"
                  :class="newMenu.kategori === kat ? 'bg-[#00d4a1]/10 border-[#00d4a1]/30 text-[#00d4a1]' : 'bg-[#070b12] border-[#1a2540] text-[#3a4a6b] hover:text-white'">
                  {{ kat }}
                </button>
              </div>
            </div>
          </div>

          <!-- Modal Footer -->
          <div class="px-6 py-4 border-t border-[#1a2540] flex gap-3 sticky bottom-0 bg-[#0d1321]">
            <button @click="showAddMenu = false" class="flex-1 bg-[#070b12] border border-[#1a2540] text-[#3a4a6b] py-2.5 rounded-xl text-sm font-semibold hover:text-white hover:border-[#1f2d42] transition-all">Batal</button>
            <button @click="addMenu" :disabled="savingMenu" class="flex-1 bg-gradient-to-r from-[#00d4a1] to-[#0096c7] text-black py-2.5 rounded-xl text-sm font-bold hover:opacity-90 disabled:opacity-50 transition-all shadow-lg shadow-[#00d4a1]/20">
              <span v-if="savingMenu">⏳ Menyimpan...</span>
              <span v-else>✅ Simpan Menu</span>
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

const router       = useRouter()
const auth         = useAuthStore()
const menus        = ref([])
const loading      = ref(true)
const savingMenu   = ref(false)
const showAddMenu  = ref(false)
const activeTab    = ref('Semua')
const previewUrl   = ref(null)
const selectedFile = ref(null)
const fileInput    = ref(null)
const sidebarOpen  = ref(false)
const searchQuery  = ref('')

const newMenu = ref({ nama: '', harga: '', kategori: 'Makanan' })

const today = computed(() => new Date().toLocaleDateString('id-ID', {
  weekday: 'long', year: 'numeric', month: 'long', day: 'numeric'
}))

const stats = ref([
  { icon: '🍽️', value: '0',    label: 'Total Menu',       change: 'Aktif',    bg: 'bg-[#00d4a1]/10', badge: 'bg-[#00d4a1]/10 text-[#00d4a1]' },
  { icon: '📋', value: '0',    label: 'Pesanan Hari Ini',  change: 'Hari ini', bg: 'bg-blue-500/10',  badge: 'bg-blue-500/10 text-blue-400' },
  { icon: '✅', value: '0',    label: 'Transaksi Lunas',   change: 'Lunas',    bg: 'bg-green-500/10', badge: 'bg-green-500/10 text-green-400' },
  { icon: '💰', value: 'Rp 0', label: 'Total Pendapatan',  change: 'Total',    bg: 'bg-amber-500/10', badge: 'bg-amber-500/10 text-amber-400' },
])

// ── Image URL helper (support Laragon & artisan serve) ───────────────────────
function getImageUrl(foto) {
  if (!foto) return ''
  if (foto.startsWith('http')) return foto
  const apiBase = import.meta.env.VITE_API_URL || 'http://localhost/api'
  const base = apiBase.replace('/api', '')
  return base + foto
}

// ── Category helpers ──────────────────────────────────────────────────────────
function categoryEmoji(kat) {
  const map = { Makanan: '🍱', Minuman: '🥤', Snack: '🍿', Lainnya: '🍽️' }
  return map[kat] || '🍽️'
}
function categoryGradient(kat) {
  const map = {
    Makanan: 'bg-gradient-to-br from-orange-900/40 to-amber-900/20',
    Minuman: 'bg-gradient-to-br from-blue-900/40 to-cyan-900/20',
    Snack:   'bg-gradient-to-br from-purple-900/40 to-pink-900/20',
    Lainnya: 'bg-gradient-to-br from-[#1a2540] to-[#0d1321]',
  }
  return map[kat] || map.Lainnya
}
function categoryAccentBg(kat) {
  const map = { Makanan: 'bg-orange-400', Minuman: 'bg-blue-400', Snack: 'bg-purple-400', Lainnya: 'bg-teal-400' }
  return map[kat] || map.Lainnya
}
function categoryTextColor(kat) {
  const map = { Makanan: 'text-orange-300', Minuman: 'text-blue-300', Snack: 'text-purple-300', Lainnya: 'text-teal-300' }
  return map[kat] || map.Lainnya
}
function categoryBadge(kat) {
  const map = {
    Makanan: 'bg-orange-500/15 text-orange-400',
    Minuman: 'bg-blue-500/15 text-blue-400',
    Snack:   'bg-purple-500/15 text-purple-400',
    Lainnya: 'bg-[#1a2540] text-[#3a4a6b]',
  }
  return map[kat] || map.Lainnya
}

const filteredMenus = computed(() => {
  let list = menus.value
  if (activeTab.value !== 'Semua') list = list.filter(m => m.kategori === activeTab.value)
  if (searchQuery.value.trim()) {
    const q = searchQuery.value.toLowerCase()
    list = list.filter(m => m.nama.toLowerCase().includes(q))
  }
  return list
})

function handleFileChange(e) {
  const file = e.target.files[0]
  if (!file) return
  selectedFile.value = file
  previewUrl.value   = URL.createObjectURL(file)
}

function handleDrop(e) {
  const file = e.dataTransfer.files[0]
  if (!file) return
  selectedFile.value = file
  previewUrl.value   = URL.createObjectURL(file)
}

async function fetchMenus() {
  try {
    const res = await api.get('/menus')
    menus.value = res.data
    stats.value[0].value = res.data.length.toString()
  } catch (e) {
    console.error(e)
  } finally {
    loading.value = false
  }
}

async function addMenu() {
  savingMenu.value = true
  try {
    const formData = new FormData()
    formData.append('nama', newMenu.value.nama)
    formData.append('harga', newMenu.value.harga)
    formData.append('kategori', newMenu.value.kategori)
    if (selectedFile.value) formData.append('foto', selectedFile.value)

    await api.post('/menus', formData, {
      headers: { 'Content-Type': 'multipart/form-data' }
    })

    newMenu.value      = { nama: '', harga: '', kategori: 'Makanan' }
    previewUrl.value   = null
    selectedFile.value = null
    showAddMenu.value  = false
    fetchMenus()
  } catch (e) {
    console.error(e)
  } finally {
    savingMenu.value = false
  }
}

async function deleteMenu(id) {
  if (!confirm('Hapus menu ini?')) return
  await api.delete(`/menus/${id}`)
  fetchMenus()
}

function handleLogout() {
  auth.logout()
  router.push('/login')
}

onMounted(fetchMenus)
</script>

<style scoped>
.modal-enter-active, .modal-leave-active { transition: all 0.25s ease; }
.modal-enter-from, .modal-leave-to { opacity: 0; transform: translateY(20px) scale(0.97); }
@media (min-width: 640px) {
  .modal-enter-from, .modal-leave-to { transform: scale(0.95); }
}
</style>