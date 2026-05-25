<template>
  <Teleport to="body">
    <Transition name="modal">
      <div v-if="show" class="fixed inset-0 z-[100] flex items-center justify-center p-4" @click.self="handleClose">
        <!-- Backdrop -->
        <div class="absolute inset-0 bg-black/70 backdrop-blur-sm"></div>

        <!-- Modal Card -->
        <div class="relative w-full max-w-sm bg-[#111827] border border-[#1f2d42] rounded-2xl shadow-2xl overflow-hidden">

          <!-- Header Glow -->
          <div class="absolute top-0 left-0 right-0 h-32 bg-gradient-to-b from-[#00d4a1]/10 to-transparent pointer-events-none"></div>

          <!-- Content -->
          <div class="relative p-6">

            <!-- ─── PENDING: Menunggu pembayaran ─── -->
            <div v-if="status === 'pending'" class="text-center">
              <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-[#00d4a1] to-[#00b4d8] flex items-center justify-center text-3xl mx-auto mb-4 shadow-lg shadow-[#00d4a1]/20 animate-pulse">
                📱
              </div>
              <h3 class="text-white font-bold text-lg mb-1">Pembayaran QRIS</h3>
              <p class="text-slate-500 text-sm mb-5">
                Total: <span class="text-[#00d4a1] font-bold">Rp {{ Number(total).toLocaleString('id-ID') }}</span>
              </p>

              <!-- Info Box -->
              <div class="bg-[#0a0e17] rounded-xl p-4 mb-5 border border-[#1f2d42]">
                <div class="flex items-center gap-3 mb-3">
                  <div class="w-8 h-8 rounded-lg bg-[#00d4a1]/10 flex items-center justify-center">
                    <span class="text-sm">💡</span>
                  </div>
                  <p class="text-slate-400 text-xs text-left">Popup pembayaran Midtrans akan segera muncul. Scan QR code menggunakan e-wallet kamu.</p>
                </div>
                <div class="flex flex-wrap gap-2 justify-center">
                  <span class="text-[10px] bg-[#1f2d42] text-slate-400 px-2 py-1 rounded-full">GoPay</span>
                  <span class="text-[10px] bg-[#1f2d42] text-slate-400 px-2 py-1 rounded-full">ShopeePay</span>
                  <span class="text-[10px] bg-[#1f2d42] text-slate-400 px-2 py-1 rounded-full">DANA</span>
                  <span class="text-[10px] bg-[#1f2d42] text-slate-400 px-2 py-1 rounded-full">OVO</span>
                  <span class="text-[10px] bg-[#1f2d42] text-slate-400 px-2 py-1 rounded-full">QRIS</span>
                </div>
              </div>

              <!-- Loading spinner -->
              <div v-if="snapLoading" class="mb-5">
                <div class="w-8 h-8 border-2 border-[#00d4a1] border-t-transparent rounded-full animate-spin mx-auto mb-2"></div>
                <p class="text-slate-500 text-xs">Membuka Midtrans Snap...</p>
              </div>

              <!-- Buttons -->
              <div class="flex gap-3">
                <button @click="handleClose" class="flex-1 bg-[#1a2235] text-slate-400 py-3 rounded-xl text-sm font-semibold hover:bg-[#1f2d42] transition-all">
                  Batal
                </button>
                <button @click="openSnap" :disabled="snapLoading" class="flex-1 bg-gradient-to-r from-[#00d4a1] to-[#00b4d8] text-black py-3 rounded-xl text-sm font-bold hover:opacity-90 disabled:opacity-50 transition-all shadow-lg shadow-[#00d4a1]/20">
                  {{ snapLoading ? '⏳ Loading...' : '💳 Bayar Sekarang' }}
                </button>
              </div>
            </div>

            <!-- ─── SUCCESS ─── -->
            <div v-else-if="status === 'success'" class="text-center">
              <div class="w-16 h-16 rounded-full bg-green-500/20 border-2 border-green-500/30 flex items-center justify-center text-3xl mx-auto mb-4">
                ✅
              </div>
              <h3 class="text-white font-bold text-lg mb-1">Pembayaran Berhasil!</h3>
              <p class="text-slate-500 text-sm mb-2">Transaksi telah dikonfirmasi</p>
              <div class="bg-[#0a0e17] rounded-xl p-3 mb-5 border border-green-500/20">
                <p class="text-green-400 font-bold text-lg">Rp {{ Number(total).toLocaleString('id-ID') }}</p>
                <p class="text-slate-500 text-xs mt-1">Order #{{ orderId }}</p>
              </div>
              <button @click="handleSuccess" class="w-full bg-gradient-to-r from-[#00d4a1] to-[#00b4d8] text-black py-3 rounded-xl text-sm font-bold hover:opacity-90 transition-all shadow-lg shadow-[#00d4a1]/20">
                ✅ Selesai
              </button>
            </div>

            <!-- ─── ERROR / CANCELLED ─── -->
            <div v-else-if="status === 'error' || status === 'closed'" class="text-center">
              <div class="w-16 h-16 rounded-full bg-red-500/20 border-2 border-red-500/30 flex items-center justify-center text-3xl mx-auto mb-4">
                {{ status === 'closed' ? '⏸️' : '❌' }}
              </div>
              <h3 class="text-white font-bold text-lg mb-1">
                {{ status === 'closed' ? 'Pembayaran Ditutup' : 'Pembayaran Gagal' }}
              </h3>
              <p class="text-slate-500 text-sm mb-5">
                {{ status === 'closed' ? 'Popup pembayaran ditutup. Kamu bisa coba lagi.' : 'Terjadi kesalahan saat memproses pembayaran.' }}
              </p>
              <div class="flex gap-3">
                <button @click="handleClose" class="flex-1 bg-[#1a2235] text-slate-400 py-3 rounded-xl text-sm font-semibold hover:bg-[#1f2d42] transition-all">
                  Tutup
                </button>
                <button @click="openSnap" class="flex-1 bg-gradient-to-r from-[#00d4a1] to-[#00b4d8] text-black py-3 rounded-xl text-sm font-bold hover:opacity-90 transition-all">
                  🔄 Coba Lagi
                </button>
              </div>
            </div>

          </div>
        </div>
      </div>
    </Transition>
  </Teleport>
</template>

<script setup>
import { ref, watch } from 'vue'

const props = defineProps({
  show: { type: Boolean, default: false },
  snapToken: { type: String, default: '' },
  total: { type: Number, default: 0 },
  orderId: { type: [Number, String], default: '' },
})

const emit = defineEmits(['close', 'success', 'error'])

const status = ref('pending')      // pending | success | error | closed
const snapLoading = ref(false)

// Auto-open Snap when modal shows with a token
watch(() => props.show, (val) => {
  if (val && props.snapToken) {
    status.value = 'pending'
    // Small delay so modal renders first
    setTimeout(() => openSnap(), 500)
  }
})

function openSnap() {
  if (!props.snapToken) return
  if (!window.snap) {
    alert('Midtrans Snap belum dimuat. Refresh halaman dan coba lagi.')
    return
  }

  snapLoading.value = true

  window.snap.pay(props.snapToken, {
    onSuccess(result) {
      snapLoading.value = false
      status.value = 'success'
      console.log('Payment success:', result)
    },
    onPending(result) {
      snapLoading.value = false
      status.value = 'success' // treat pending as success for QRIS (async confirmation)
      console.log('Payment pending:', result)
    },
    onError(result) {
      snapLoading.value = false
      status.value = 'error'
      console.error('Payment error:', result)
    },
    onClose() {
      snapLoading.value = false
      status.value = 'closed'
      console.log('Snap popup closed by user')
    }
  })
}

function handleClose() {
  status.value = 'pending'
  emit('close')
}

function handleSuccess() {
  status.value = 'pending'
  emit('success')
}
</script>

<style scoped>
.modal-enter-active,
.modal-leave-active {
  transition: all 0.3s ease;
}
.modal-enter-from,
.modal-leave-to {
  opacity: 0;
}
.modal-enter-from .relative,
.modal-leave-to .relative {
  transform: scale(0.95) translateY(10px);
}
</style>
