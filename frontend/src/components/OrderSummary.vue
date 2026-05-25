<template>
  <div class="bg-[#111827] border border-[#1f2d42] rounded-2xl p-5 sticky top-24">
    <h2 class="text-lg font-bold text-white mb-4 flex items-center gap-2">
      🧾 <span>Ringkasan Pesanan</span>
      <span v-if="cart.length" class="ml-auto text-xs bg-[#00d4a1]/10 text-[#00d4a1] border border-[#00d4a1]/20 px-2 py-0.5 rounded-full font-semibold">
        {{ totalItems }} item
      </span>
    </h2>

    <!-- Empty state -->
    <div v-if="cart.length === 0" class="text-center py-10">
      <div class="text-4xl mb-3">🛒</div>
      <p class="text-slate-500 text-sm">Belum ada item dipilih</p>
      <p class="text-slate-600 text-xs mt-1">Klik menu untuk menambahkan</p>
    </div>

    <!-- Cart items -->
    <TransitionGroup v-else name="cart-item" tag="div" class="space-y-2 mb-4">
      <div
        v-for="item in cart"
        :key="item.menu_id"
        class="flex items-center gap-3 bg-[#0a0e17] rounded-xl p-3 border border-[#1f2d42]/50"
      >
        <!-- Item info -->
        <div class="flex-1 min-w-0">
          <p class="text-white text-sm font-medium truncate">{{ item.nama }}</p>
          <p class="text-[#00d4a1] text-xs font-semibold mt-0.5">
            Rp {{ Number(item.subtotal).toLocaleString('id-ID') }}
          </p>
        </div>

        <!-- Qty controls -->
        <div class="flex items-center gap-1.5 shrink-0">
          <button
            @click="$emit('decrease', item.menu_id)"
            class="w-6 h-6 rounded-lg bg-[#1f2d42] text-white text-sm hover:bg-red-500/20 hover:text-red-400 transition-all flex items-center justify-center"
          >−</button>
          <span class="text-white text-sm font-bold w-5 text-center">{{ item.jumlah }}</span>
          <button
            @click="$emit('increase', item.menu_id)"
            class="w-6 h-6 rounded-lg bg-[#1f2d42] text-white text-sm hover:bg-[#00d4a1]/20 hover:text-[#00d4a1] transition-all flex items-center justify-center"
          >+</button>
        </div>
      </div>
    </TransitionGroup>

    <!-- Divider + Total -->
    <div v-if="cart.length" class="border-t border-[#1f2d42] pt-4 mb-4 space-y-2">
      <div class="flex justify-between items-center text-xs text-slate-500">
        <span>Subtotal ({{ totalItems }} item)</span>
        <span>Rp {{ Number(total).toLocaleString('id-ID') }}</span>
      </div>
      <div class="flex justify-between items-center">
        <span class="text-slate-400 text-sm font-semibold">Total Bayar</span>
        <span class="text-white font-bold text-xl">Rp {{ Number(total).toLocaleString('id-ID') }}</span>
      </div>
    </div>

    <!-- Pay Button -->
    <button
      @click="$emit('pay')"
      :disabled="cart.length === 0 || loading"
      class="w-full bg-gradient-to-r from-[#00d4a1] to-[#00b4d8] text-black font-bold py-3.5 rounded-xl hover:opacity-90 disabled:opacity-40 disabled:cursor-not-allowed transition-all shadow-lg shadow-[#00d4a1]/20 flex items-center justify-center gap-2"
    >
      <span v-if="loading" class="flex items-center gap-2">
        <span class="w-4 h-4 border-2 border-black border-t-transparent rounded-full animate-spin"></span>
        Memproses...
      </span>
      <span v-else-if="cart.length === 0">🛒 Pilih Menu Dulu</span>
      <span v-else>💳 Bayar QRIS · Rp {{ Number(total).toLocaleString('id-ID') }}</span>
    </button>

    <!-- Clear cart -->
    <button
      v-if="cart.length"
      @click="$emit('clear')"
      class="w-full mt-2 text-xs text-slate-600 hover:text-red-400 transition-colors py-2"
    >
      🗑️ Kosongkan pesanan
    </button>
  </div>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
  cart:    { type: Array,   default: () => [] },
  total:   { type: Number,  default: 0 },
  loading: { type: Boolean, default: false },
})

defineEmits(['increase', 'decrease', 'pay', 'clear'])

const totalItems = computed(() => props.cart.reduce((sum, i) => sum + i.jumlah, 0))
</script>

<style scoped>
.cart-item-enter-active,
.cart-item-leave-active {
  transition: all 0.25s ease;
}
.cart-item-enter-from {
  opacity: 0;
  transform: translateX(-10px);
}
.cart-item-leave-to {
  opacity: 0;
  transform: translateX(10px);
}
</style>
