<template>
  <div class="min-h-screen bg-[#070b12] font-sans">

    <!-- SIDEBAR (sama seperti dashboard) -->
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
        <a class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-[#64748b] hover:text-white hover:bg-[#1a2540] text-sm font-medium transition-all cursor-pointer">
          <span>📋</span> Riwayat Transaksi
        </a>
        <a class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-[#64748b] hover:text-white hover:bg-[#1a2540] text-sm font-medium transition-all cursor-pointer">
          <span>📈</span> Laporan
        </a>
        <div class="px-3 py-2 mt-4 mb-2">
          <p class="text-[#3a4a6b] text-[10px] font-bold uppercase tracking-widest">Pengaturan</p>
        </div>
        <router-link to="/settings" class="flex items-center gap-3 px-3 py-2.5 rounded-xl bg-gradient-to-r from-[#00d4a1]/10 to-transparent border border-[#00d4a1]/20 text-[#00d4a1] text-sm font-semibold">
          <span>⚙️</span> Pengaturan
        </router-link>
      </nav>

      <div class="px-4 py-4 border-t border-[#1a2540]">
        <div class="flex items-center gap-3 mb-3">
          <div class="w-8 h-8 rounded-full bg-gradient-to-br from-[#00d4a1] to-[#0096c7] flex items-center justify-center text-xs font-bold text-black">K</div>
          <div class="flex-1 min-w-0">
            <p class="text-white text-xs font-semibold">{{ profile.name }}</p>
            <p class="text-[#3a4a6b] text-xs truncate">{{ profile.email }}</p>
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
          <h1 class="text-white font-bold text-lg">Pengaturan</h1>
          <p class="text-[#3a4a6b] text-xs">Kelola profil dan konfigurasi sistem</p>
        </div>
      </header>

      <div class="px-8 py-6 max-w-4xl">

        <!-- Tab Navigation -->
        <div class="flex gap-1 bg-[#0d1321] border border-[#1a2540] rounded-xl p-1 w-fit mb-6">
          <button v-for="tab in tabs" :key="tab.id" @click="activeTab = tab.id"
            class="px-4 py-2 rounded-lg text-sm font-medium transition-all flex items-center gap-2"
            :class="activeTab === tab.id ? 'bg-[#00d4a1] text-black' : 'text-[#64748b] hover:text-white'">
            <span>{{ tab.icon }}</span> {{ tab.label }}
          </button>
        </div>

        <!-- ── TAB: PROFIL ── -->
        <div v-if="activeTab === 'profil'" class="space-y-4">
          <div class="bg-[#0d1321] border border-[#1a2540] rounded-2xl overflow-hidden">
            <div class="px-6 py-5 border-b border-[#1a2540]">
              <h2 class="text-white font-bold">Profil Kasir</h2>
              <p class="text-[#3a4a6b] text-xs mt-0.5">Ubah informasi akun kamu</p>
            </div>
            <div class="px-6 py-6">
              <!-- Avatar -->
              <div class="flex items-center gap-5 mb-6 pb-6 border-b border-[#1a2540]">
                <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-[#00d4a1] to-[#0096c7] flex items-center justify-center text-2xl font-bold text-black shadow-lg shadow-[#00d4a1]/20">
                  {{ profile.name.charAt(0) }}
                </div>
                <div>
                  <p class="text-white font-semibold">{{ profile.name }}</p>
                  <p class="text-[#3a4a6b] text-sm">{{ profile.email }}</p>
                  <span class="text-[10px] bg-[#00d4a1]/10 text-[#00d4a1] border border-[#00d4a1]/20 px-2 py-0.5 rounded-full mt-1 inline-block">Kasir Aktif</span>
                </div>
              </div>

              <!-- Form -->
              <div class="grid grid-cols-2 gap-4">
                <div>
                  <label class="text-[#3a4a6b] text-xs font-semibold uppercase tracking-wider mb-2 block">Nama Lengkap</label>
                  <input v-model="profile.name" class="w-full bg-[#070b12] border border-[#1a2540] rounded-xl px-4 py-2.5 text-white text-sm focus:outline-none focus:border-[#00d4a1]/50 transition-all" />
                </div>
                <div>
                  <label class="text-[#3a4a6b] text-xs font-semibold uppercase tracking-wider mb-2 block">Email</label>
                  <input v-model="profile.email" type="email" class="w-full bg-[#070b12] border border-[#1a2540] rounded-xl px-4 py-2.5 text-white text-sm focus:outline-none focus:border-[#00d4a1]/50 transition-all" />
                </div>
                <div>
                  <label class="text-[#3a4a6b] text-xs font-semibold uppercase tracking-wider mb-2 block">No. Telepon</label>
                  <input v-model="profile.phone" placeholder="08xxxxxxxxxx" class="w-full bg-[#070b12] border border-[#1a2540] rounded-xl px-4 py-2.5 text-white text-sm placeholder-[#1f2d42] focus:outline-none focus:border-[#00d4a1]/50 transition-all" />
                </div>
                <div>
                  <label class="text-[#3a4a6b] text-xs font-semibold uppercase tracking-wider mb-2 block">Jabatan</label>
                  <input value="Kasir" disabled class="w-full bg-[#070b12] border border-[#1a2540] rounded-xl px-4 py-2.5 text-[#3a4a6b] text-sm cursor-not-allowed" />
                </div>
              </div>

              <button @click="saveProfile" class="mt-5 bg-gradient-to-r from-[#00d4a1] to-[#0096c7] text-black font-bold px-6 py-2.5 rounded-xl text-sm hover:opacity-90 transition-all shadow-lg shadow-[#00d4a1]/20">
                💾 Simpan Perubahan
              </button>
            </div>
          </div>

          <!-- Ganti Password -->
          <div class="bg-[#0d1321] border border-[#1a2540] rounded-2xl overflow-hidden">
            <div class="px-6 py-5 border-b border-[#1a2540]">
              <h2 class="text-white font-bold">Ganti Password</h2>
              <p class="text-[#3a4a6b] text-xs mt-0.5">Pastikan password baru minimal 8 karakter</p>
            </div>
            <div class="px-6 py-6">
              <div class="grid grid-cols-1 gap-4 max-w-md">
                <div>
                  <label class="text-[#3a4a6b] text-xs font-semibold uppercase tracking-wider mb-2 block">Password Lama</label>
                  <input v-model="password.old" type="password" placeholder="••••••••" class="w-full bg-[#070b12] border border-[#1a2540] rounded-xl px-4 py-2.5 text-white text-sm placeholder-[#1f2d42] focus:outline-none focus:border-[#00d4a1]/50 transition-all" />
                </div>
                <div>
                  <label class="text-[#3a4a6b] text-xs font-semibold uppercase tracking-wider mb-2 block">Password Baru</label>
                  <input v-model="password.new" type="password" placeholder="••••••••" class="w-full bg-[#070b12] border border-[#1a2540] rounded-xl px-4 py-2.5 text-white text-sm placeholder-[#1f2d42] focus:outline-none focus:border-[#00d4a1]/50 transition-all" />
                </div>
                <div>
                  <label class="text-[#3a4a6b] text-xs font-semibold uppercase tracking-wider mb-2 block">Konfirmasi Password</label>
                  <input v-model="password.confirm" type="password" placeholder="••••••••" class="w-full bg-[#070b12] border border-[#1a2540] rounded-xl px-4 py-2.5 text-white text-sm placeholder-[#1f2d42] focus:outline-none focus:border-[#00d4a1]/50 transition-all" />
                </div>
              </div>
              <button @click="changePassword" class="mt-5 bg-[#1a2540] hover:bg-[#1f2d42] border border-[#1f2d42] text-white font-semibold px-6 py-2.5 rounded-xl text-sm transition-all">
                🔒 Ganti Password
              </button>
            </div>
          </div>
        </div>

        <!-- ── TAB: KANTIN ── -->
        <div v-if="activeTab === 'kantin'" class="space-y-4">
          <div class="bg-[#0d1321] border border-[#1a2540] rounded-2xl overflow-hidden">
            <div class="px-6 py-5 border-b border-[#1a2540]">
              <h2 class="text-white font-bold">Informasi Kantin</h2>
              <p class="text-[#3a4a6b] text-xs mt-0.5">Data kantin yang tampil di struk pembayaran</p>
            </div>
            <div class="px-6 py-6 space-y-4">
              <div class="grid grid-cols-2 gap-4">
                <div>
                  <label class="text-[#3a4a6b] text-xs font-semibold uppercase tracking-wider mb-2 block">Nama Kantin</label>
                  <input v-model="kantin.nama" placeholder="Kantin Kampus" class="w-full bg-[#070b12] border border-[#1a2540] rounded-xl px-4 py-2.5 text-white text-sm placeholder-[#1f2d42] focus:outline-none focus:border-[#00d4a1]/50 transition-all" />
                </div>
                <div>
                  <label class="text-[#3a4a6b] text-xs font-semibold uppercase tracking-wider mb-2 block">No. Telepon Kantin</label>
                  <input v-model="kantin.phone" placeholder="08xxxxxxxxxx" class="w-full bg-[#070b12] border border-[#1a2540] rounded-xl px-4 py-2.5 text-white text-sm placeholder-[#1f2d42] focus:outline-none focus:border-[#00d4a1]/50 transition-all" />
                </div>
              </div>
              <div>
                <label class="text-[#3a4a6b] text-xs font-semibold uppercase tracking-wider mb-2 block">Alamat</label>
                <textarea v-model="kantin.alamat" rows="2" placeholder="Jl. Kampus No. 1..." class="w-full bg-[#070b12] border border-[#1a2540] rounded-xl px-4 py-2.5 text-white text-sm placeholder-[#1f2d42] focus:outline-none focus:border-[#00d4a1]/50 transition-all resize-none"></textarea>
              </div>
              <div class="grid grid-cols-2 gap-4">
                <div>
                  <label class="text-[#3a4a6b] text-xs font-semibold uppercase tracking-wider mb-2 block">Jam Buka</label>
                  <input v-model="kantin.jamBuka" type="time" class="w-full bg-[#070b12] border border-[#1a2540] rounded-xl px-4 py-2.5 text-white text-sm focus:outline-none focus:border-[#00d4a1]/50 transition-all" />
                </div>
                <div>
                  <label class="text-[#3a4a6b] text-xs font-semibold uppercase tracking-wider mb-2 block">Jam Tutup</label>
                  <input v-model="kantin.jamTutup" type="time" class="w-full bg-[#070b12] border border-[#1a2540] rounded-xl px-4 py-2.5 text-white text-sm focus:outline-none focus:border-[#00d4a1]/50 transition-all" />
                </div>
              </div>
              <button @click="saveKantin" class="bg-gradient-to-r from-[#00d4a1] to-[#0096c7] text-black font-bold px-6 py-2.5 rounded-xl text-sm hover:opacity-90 transition-all shadow-lg shadow-[#00d4a1]/20">
                💾 Simpan
              </button>
            </div>
          </div>
        </div>

        <!-- ── TAB: PEMBAYARAN ── -->
        <div v-if="activeTab === 'pembayaran'" class="space-y-4">
          <div class="bg-[#0d1321] border border-[#1a2540] rounded-2xl overflow-hidden">
            <div class="px-6 py-5 border-b border-[#1a2540]">
              <h2 class="text-white font-bold">Konfigurasi Midtrans</h2>
              <p class="text-[#3a4a6b] text-xs mt-0.5">Setting payment gateway untuk QRIS</p>
            </div>
            <div class="px-6 py-6 space-y-4">

              <!-- Mode toggle -->
              <div class="flex items-center justify-between bg-[#070b12] border border-[#1a2540] rounded-xl px-5 py-4">
                <div>
                  <p class="text-white text-sm font-semibold">Mode Sandbox</p>
                  <p class="text-[#3a4a6b] text-xs mt-0.5">Aktifkan untuk testing tanpa uang nyata</p>
                </div>
                <button @click="payment.sandbox = !payment.sandbox"
                  class="w-12 h-6 rounded-full transition-all relative"
                  :class="payment.sandbox ? 'bg-[#00d4a1]' : 'bg-[#1a2540]'">
                  <span class="absolute top-0.5 w-5 h-5 bg-white rounded-full shadow transition-all"
                    :class="payment.sandbox ? 'left-6' : 'left-0.5'"></span>
                </button>
              </div>

              <div>
                <label class="text-[#3a4a6b] text-xs font-semibold uppercase tracking-wider mb-2 block">Server Key</label>
                <input v-model="payment.serverKey" type="password" placeholder="SB-Mid-server-xxxxxxxx" class="w-full bg-[#070b12] border border-[#1a2540] rounded-xl px-4 py-2.5 text-white text-sm placeholder-[#1f2d42] focus:outline-none focus:border-[#00d4a1]/50 transition-all font-mono" />
              </div>
              <div>
                <label class="text-[#3a4a6b] text-xs font-semibold uppercase tracking-wider mb-2 block">Client Key</label>
                <input v-model="payment.clientKey" type="password" placeholder="SB-Mid-client-xxxxxxxx" class="w-full bg-[#070b12] border border-[#1a2540] rounded-xl px-4 py-2.5 text-white text-sm placeholder-[#1f2d42] focus:outline-none focus:border-[#00d4a1]/50 transition-all font-mono" />
              </div>

              <!-- Status -->
              <div class="flex items-center gap-3 bg-[#00d4a1]/5 border border-[#00d4a1]/10 rounded-xl px-4 py-3">
                <span class="w-2 h-2 rounded-full bg-[#00d4a1] animate-pulse"></span>
                <p class="text-[#00d4a1] text-xs">Midtrans {{ payment.sandbox ? 'Sandbox' : 'Production' }} — Siap digunakan</p>
              </div>

              <button @click="savePayment" class="bg-gradient-to-r from-[#00d4a1] to-[#0096c7] text-black font-bold px-6 py-2.5 rounded-xl text-sm hover:opacity-90 transition-all shadow-lg shadow-[#00d4a1]/20">
                💾 Simpan Konfigurasi
              </button>
            </div>
          </div>
        </div>

        <!-- ── TAB: NOTIFIKASI ── -->
        <div v-if="activeTab === 'notifikasi'">
          <div class="bg-[#0d1321] border border-[#1a2540] rounded-2xl overflow-hidden">
            <div class="px-6 py-5 border-b border-[#1a2540]">
              <h2 class="text-white font-bold">Preferensi Notifikasi</h2>
              <p class="text-[#3a4a6b] text-xs mt-0.5">Atur notifikasi yang ingin kamu terima</p>
            </div>
            <div class="px-6 py-6 space-y-3">
              <div v-for="notif in notifikasi" :key="notif.id"
                class="flex items-center justify-between bg-[#070b12] border border-[#1a2540] rounded-xl px-5 py-4 hover:border-[#1f2d42] transition-all">
                <div class="flex items-center gap-3">
                  <span class="text-xl">{{ notif.icon }}</span>
                  <div>
                    <p class="text-white text-sm font-medium">{{ notif.label }}</p>
                    <p class="text-[#3a4a6b] text-xs">{{ notif.desc }}</p>
                  </div>
                </div>
                <button @click="notif.active = !notif.active"
                  class="w-12 h-6 rounded-full transition-all relative flex-shrink-0"
                  :class="notif.active ? 'bg-[#00d4a1]' : 'bg-[#1a2540]'">
                  <span class="absolute top-0.5 w-5 h-5 bg-white rounded-full shadow transition-all"
                    :class="notif.active ? 'left-6' : 'left-0.5'"></span>
                </button>
              </div>

              <button @click="saveNotif" class="mt-2 bg-gradient-to-r from-[#00d4a1] to-[#0096c7] text-black font-bold px-6 py-2.5 rounded-xl text-sm hover:opacity-90 transition-all shadow-lg shadow-[#00d4a1]/20">
                💾 Simpan Preferensi
              </button>
            </div>
          </div>
        </div>

      </div>
    </main>

    <!-- Toast Notification -->
    <Transition name="toast">
      <div v-if="toast.show" class="fixed bottom-6 right-6 z-50 bg-[#0d1321] border border-[#00d4a1]/30 rounded-2xl px-5 py-3 flex items-center gap-3 shadow-2xl">
        <span class="w-2 h-2 rounded-full bg-[#00d4a1]"></span>
        <p class="text-white text-sm font-medium">{{ toast.message }}</p>
      </div>
    </Transition>

  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'

const router = useRouter()
const auth   = useAuthStore()

const activeTab = ref('profil')

const tabs = [
  { id: 'profil',      icon: '👤', label: 'Profil' },
  { id: 'kantin',      icon: '🏪', label: 'Kantin' },
  { id: 'pembayaran',  icon: '💳', label: 'Pembayaran' },
  { id: 'notifikasi',  icon: '🔔', label: 'Notifikasi' },
]

const profile  = ref({ name: 'Kasir 1', email: 'kasir@kantin.com', phone: '' })
const password = ref({ old: '', new: '', confirm: '' })
const kantin   = ref({ nama: 'Kantin Kampus', phone: '', alamat: '', jamBuka: '07:00', jamTutup: '17:00' })
const payment  = ref({ sandbox: true, serverKey: '', clientKey: '' })

const notifikasi = ref([
  { id: 1, icon: '💳', label: 'Pembayaran Masuk',   desc: 'Notifikasi saat ada pembayaran berhasil', active: true },
  { id: 2, icon: '📋', label: 'Pesanan Baru',        desc: 'Notifikasi saat ada pesanan masuk',      active: true },
  { id: 3, icon: '⚠️', label: 'Stok Menipis',        desc: 'Peringatan saat menu hampir habis',      active: false },
  { id: 4, icon: '📊', label: 'Laporan Harian',      desc: 'Ringkasan transaksi setiap hari',        active: true },
  { id: 5, icon: '🔒', label: 'Login Baru',           desc: 'Notifikasi saat ada login ke akun',      active: false },
])

const toast = ref({ show: false, message: '' })

function showToast(msg) {
  toast.value = { show: true, message: msg }
  setTimeout(() => toast.value.show = false, 3000)
}

function saveProfile()  { showToast('✅ Profil berhasil disimpan!') }
function changePassword() {
  if (password.value.new !== password.value.confirm) { showToast('❌ Konfirmasi password tidak cocok!'); return }
  showToast('✅ Password berhasil diubah!')
  password.value = { old: '', new: '', confirm: '' }
}
function saveKantin()   { showToast('✅ Data kantin berhasil disimpan!') }
function savePayment()  { showToast('✅ Konfigurasi pembayaran disimpan!') }
function saveNotif()    { showToast('✅ Preferensi notifikasi disimpan!') }

function handleLogout() {
  auth.logout()
  router.push('/login')
}
</script>

<style scoped>
.toast-enter-active, .toast-leave-active { transition: all 0.3s ease; }
.toast-enter-from, .toast-leave-to { opacity: 0; transform: translateY(20px); }
</style>