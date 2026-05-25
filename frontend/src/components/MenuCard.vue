<template>
  <div
    @click="$emit('add', menu)"
    class="bg-[#111827] border border-[#1f2d42] rounded-2xl overflow-hidden cursor-pointer hover:border-[#00d4a1]/40 hover:shadow-lg hover:shadow-[#00d4a1]/5 transition-all group relative"
  >
    <!-- Image / Placeholder -->
    <div class="relative h-36 overflow-hidden" :class="!menu.foto ? categoryGradient(menu.kategori) : 'bg-[#0a0e17]'">
      <img
        v-if="menu.foto"
        :src="imageUrl"
        :alt="menu.nama"
        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
      />
      <div v-else class="w-full h-full flex flex-col items-center justify-center gap-1 relative">
        <div class="absolute top-2 right-2 w-10 h-10 rounded-full opacity-10" :class="categoryAccentBg(menu.kategori)"></div>
        <div class="absolute bottom-2 left-2 w-6 h-6 rounded-full opacity-10" :class="categoryAccentBg(menu.kategori)"></div>
        <span class="text-5xl drop-shadow-lg">{{ categoryEmoji(menu.kategori) }}</span>
      </div>

      <!-- Cart badge -->
      <div
        v-if="qty > 0"
        class="absolute top-2 left-2 w-6 h-6 rounded-full bg-[#00d4a1] text-black text-xs font-bold flex items-center justify-center shadow-lg"
      >
        {{ qty }}
      </div>

      <!-- Hover overlay -->
      <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-all flex items-center justify-center">
        <span class="text-white text-sm font-bold bg-[#00d4a1] text-black px-3 py-1.5 rounded-xl shadow-lg">
          + Tambah
        </span>
      </div>
    </div>

    <!-- Info -->
    <div class="p-3">
      <h3 class="text-white font-semibold text-sm truncate">{{ menu.nama }}</h3>
      <span class="text-[10px] px-2 py-0.5 rounded-full mt-1 inline-block font-medium" :class="categoryBadge(menu.kategori)">
        {{ menu.kategori || 'Umum' }}
      </span>
      <p class="text-[#00d4a1] font-bold text-sm mt-2">
        Rp {{ Number(menu.harga).toLocaleString('id-ID') }}
      </p>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
  menu: { type: Object, required: true },
  qty:  { type: Number, default: 0 },
})

defineEmits(['add'])

const imageUrl = computed(() => {
  if (!props.menu.foto) return ''
  if (props.menu.foto.startsWith('http')) return props.menu.foto
  const apiBase = import.meta.env.VITE_API_URL || 'http://localhost/api'
  return apiBase.replace('/api', '') + props.menu.foto
})

function categoryEmoji(kat) {
  return { Makanan: '🍱', Minuman: '🥤', Snack: '🍿', Lainnya: '🍽️' }[kat] ?? '🍽️'
}
function categoryGradient(kat) {
  return {
    Makanan: 'bg-gradient-to-br from-orange-900/40 to-amber-900/20',
    Minuman: 'bg-gradient-to-br from-blue-900/40 to-cyan-900/20',
    Snack:   'bg-gradient-to-br from-purple-900/40 to-pink-900/20',
    Lainnya: 'bg-gradient-to-br from-[#1a2235] to-[#0a0e17]',
  }[kat] ?? 'bg-gradient-to-br from-[#1a2235] to-[#0a0e17]'
}
function categoryAccentBg(kat) {
  return { Makanan: 'bg-orange-400', Minuman: 'bg-blue-400', Snack: 'bg-purple-400', Lainnya: 'bg-teal-400' }[kat] ?? 'bg-teal-400'
}
function categoryBadge(kat) {
  return {
    Makanan: 'bg-orange-500/15 text-orange-400',
    Minuman: 'bg-blue-500/15 text-blue-400',
    Snack:   'bg-purple-500/15 text-purple-400',
    Lainnya: 'bg-[#1f2d42] text-slate-500',
  }[kat] ?? 'bg-[#1f2d42] text-slate-500'
}
</script>
