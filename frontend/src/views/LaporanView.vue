<template>
  <div class="min-h-screen bg-[#070b12] font-sans">

    <!-- SIDEBAR -->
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
        <router-link to="/riwayat" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-[#64748b] hover:text-white hover:bg-[#1a2540] text-sm font-medium transition-all">
          <span>📋</span> Riwayat Transaksi
        </router-link>
        <router-link to="/laporan" class="flex items-center gap-3 px-3 py-2.5 rounded-xl bg-gradient-to-r from-[#00d4a1]/10 to-transparent border border-[#00d4a1]/20 text-[#00d4a1] text-sm font-semibold">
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

    <!-- MAIN -->
    <main class="ml-64 min-h-screen">

      <!-- Topbar -->
      <header class="bg-[#0d1321]/80 backdrop-blur border-b border-[#1a2540] px-8 py-4 flex items-center justify-between sticky top-0 z-30">
        <div>
          <h1 class="text-white font-bold text-lg">Laporan</h1>
          <p class="text-[#3a4a6b] text-xs">Ringkasan pendapatan dan transaksi</p>
        </div>
        <!-- Filter periode -->
        <div class="flex items-center gap-2 bg-[#0d1321] border border-[#1a2540] rounded-xl p-1">
          <button v-for="p in ['Hari Ini','Minggu Ini','Bulan Ini']" :key="p"
            @click="periode = p"
            class="px-3 py-1.5 rounded-lg text-xs font-medium transition-all"
            :class="periode === p ? 'bg-[#00d4a1] text-black' : 'text-[#64748b] hover:text-white'">
            {{ p }}
          </button>
        </div>
      </header>

      <div class="px-8 py-6">

        <!-- Stats Cards -->
        <div class="grid grid-cols-4 gap-4 mb-6">
          <div v-for="stat in stats" :key="stat.label"
            class="bg-[#0d1321] border border-[#1a2540] rounded-2xl p-5 hover:border-[#1f2d42] transition-all">
            <div class="flex items-start justify-between mb-4">
              <div class="w-10 h-10 rounded-xl flex items-center justify-center text-lg" :class="stat.bg">{{ stat.icon }}</div>
              <span class="text-[10px] font-semibold px-2 py-1 rounded-full" :class="stat.badgeClass">{{ stat.change }}</span>
            </div>
            <p class="text-2xl font-bold text-white">{{ stat.value }}</p>
            <p class="text-[#3a4a6b] text-xs mt-1">{{ stat.label }}</p>
          </div>
        </div>

        <div class="grid grid-cols-3 gap-4">

          <!-- Grafik Pendapatan (simulasi bar chart) -->
          <div class="col-span-2 bg-[#0d1321] border border-[#1a2540] rounded-2xl p-6">
            <div class="flex items-center justify-between mb-6">
              <div>
                <h2 class="text-white font-bold">Pendapatan Harian</h2>
                <p class="text-[#3a4a6b] text-xs mt-0.5">7 hari terakhir</p>
              </div>
              <span class="text-[#00d4a1] text-xs bg-[#00d4a1]/10 border border-[#00d4a1]/20 px-3 py-1 rounded-full">Minggu Ini</span>
            </div>
            <!-- Bar chart simulasi -->
            <div class="flex items-end gap-3 h-40">
              <div v-for="(bar, i) in chartData" :key="i" class="flex-1 flex flex-col items-center gap-2">
                <span class="text-[10px] text-[#3a4a6b]">{{ bar.value > 0 ? 'Rp ' + bar.value + 'k' : '' }}</span>
                <div class="w-full rounded-t-lg transition-all duration-500 relative group"
                  :style="{ height: bar.height + 'px' }"
                  :class="i === 6 ? 'bg-gradient-to-t from-[#00d4a1] to-[#0096c7] shadow-lg shadow-[#00d4a1]/20' : 'bg-[#1a2540] hover:bg-[#1f2d42]'">
                </div>
                <span class="text-[10px] text-[#3a4a6b]">{{ bar.day }}</span>
              </div>
            </div>
          </div>

          <!-- Menu Terlaris -->
          <div class="bg-[#0d1321] border border-[#1a2540] rounded-2xl p-6">
            <h2 class="text-white font-bold mb-1">Menu Terlaris</h2>
            <p class="text-[#3a4a6b] text-xs mb-5">Top 5 minggu ini</p>
            <div class="space-y-4">
              <div v-for="(item, i) in topMenus" :key="i" class="flex items-center gap-3">
                <div class="w-6 h-6 rounded-lg flex items-center justify-center text-xs font-bold flex-shrink-0"
                  :class="i === 0 ? 'bg-amber-500/20 text-amber-400' : i === 1 ? 'bg-slate-500/20 text-slate-400' : 'bg-[#1a2540] text-[#3a4a6b]'">
                  {{ i + 1 }}
                </div>
                <div class="flex-1 min-w-0">
                  <p class="text-white text-xs font-medium truncate">{{ item.nama }}</p>
                  <div class="w-full bg-[#1a2540] rounded-full h-1 mt-1">
                    <div class="h-1 rounded-full bg-gradient-to-r from-[#00d4a1] to-[#0096c7] transition-all"
                      :style="{ width: item.persen + '%' }"></div>
                  </div>
                </div>
                <span class="text-[#3a4a6b] text-xs flex-shrink-0">{{ item.terjual }}x</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Tabel Transaksi -->
        <div class="bg-[#0d1321] border border-[#1a2540] rounded-2xl mt-4 overflow-hidden">
          <div class="px-6 py-5 border-b border-[#1a2540] flex items-center justify-between">
            <div>
              <h2 class="text-white font-bold">Riwayat Transaksi</h2>
              <p class="text-[#3a4a6b] text-xs mt-0.5">{{ transaksi.length }} transaksi ditemukan</p>
            </div>
            <button class="bg-[#1a2540] hover:bg-[#1f2d42] border border-[#1f2d42] text-[#00d4a1] text-xs font-semibold px-4 py-2 rounded-xl transition-all flex items-center gap-2">
              📥 Export CSV
            </button>
          </div>

          <!-- Empty state -->
          <div v-if="transaksi.length === 0" class="text-center py-16">
            <div class="text-4xl mb-3">📊</div>
            <p class="text-white font-semibold">Belum ada transaksi</p>
            <p class="text-[#3a4a6b] text-sm mt-1">Transaksi akan muncul setelah ada pembayaran</p>
          </div>

          <!-- Table -->
          <div v-else class="overflow-x-auto">
            <table class="w-full">
              <thead>
                <tr class="border-b border-[#1a2540]">
                  <th class="text-left px-6 py-3 text-[#3a4a6b] text-xs font-semibold uppercase tracking-wider">ID</th>
                  <th class="text-left px-6 py-3 text-[#3a4a6b] text-xs font-semibold uppercase tracking-wider">Waktu</th>
                  <th class="text-left px-6 py-3 text-[#3a4a6b] text-xs font-semibold uppercase tracking-wider">Item</th>
                  <th class="text-left px-6 py-3 text-[#3a4a6b] text-xs font-semibold uppercase tracking-wider">Total</th>
                  <th class="text-left px-6 py-3 text-[#3a4a6b] text-xs font-semibold uppercase tracking-wider">Status</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="t in transaksi" :key="t.id" class="border-b border-[#1a2540] hover:bg-[#0a0f1a] transition-all">
                  <td class="px-6 py-4 text-[#3a4a6b] text-xs font-mono">#{{ t.id }}</td>
                  <td class="px-6 py-4 text-white text-xs">{{ t.waktu }}</td>
                  <td class="px-6 py-4 text-white text-xs">{{ t.item }}</td>
                  <td class="px-6 py-4 text-[#00d4a1] text-xs font-bold">{{ t.total }}</td>
                  <td class="px-6 py-4">
                    <span class="text-[10px] font-bold px-2 py-1 rounded-full"
                      :class="t.status === 'Lunas' ? 'bg-green-500/10 text-green-400 border border-green-500/20' : 'bg-amber-500/10 text-amber-400 border border-amber-500/20'">
                      {{ t.status }}
                    </span>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

      </div>
    </main>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'

const router  = useRouter()
const auth    = useAuthStore()
const periode = ref('Minggu Ini')

const stats = ref([
  { icon: '💰', value: 'Rp 0',  label: 'Total Pendapatan',  change: '+0%',  bg: 'bg-[#00d4a1]/10', badgeClass: 'bg-[#00d4a1]/10 text-[#00d4a1]' },
  { icon: '📋', value: '0',     label: 'Total Transaksi',   change: '0 tx', bg: 'bg-blue-500/10',  badgeClass: 'bg-blue-500/10 text-blue-400' },
  { icon: '✅', value: '0',     label: 'Transaksi Lunas',   change: '0%',   bg: 'bg-green-500/10', badgeClass: 'bg-green-500/10 text-green-400' },
  { icon: '🍽️', value: '0',    label: 'Item Terjual',       change: '0 item',bg: 'bg-amber-500/10',badgeClass: 'bg-amber-500/10 text-amber-400' },
])

const chartData = ref([
  { day: 'Sen', value: 0,  height: 10 },
  { day: 'Sel', value: 0,  height: 10 },
  { day: 'Rab', value: 0,  height: 10 },
  { day: 'Kam', value: 0,  height: 10 },
  { day: 'Jum', value: 0,  height: 10 },
  { day: 'Sab', value: 0,  height: 10 },
  { day: 'Hari ini', value: 0, height: 10 },
])

const topMenus = ref([
  { nama: 'Belum ada data', terjual: 0, persen: 0 },
])

const transaksi = ref([])

function handleLogout() {
  auth.logout()
  router.push('/login')
}
</script>