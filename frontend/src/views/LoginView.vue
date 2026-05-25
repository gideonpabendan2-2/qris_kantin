<template>
  <div class="min-h-screen bg-[#0a0e17] flex items-center justify-center p-4">
    <!-- Background grid -->
    <div class="fixed inset-0 bg-[linear-gradient(rgba(0,212,161,0.03)_1px,transparent_1px),linear-gradient(90deg,rgba(0,212,161,0.03)_1px,transparent_1px)] bg-[size:40px_40px]"></div>

    <!-- Glow -->
    <div class="fixed top-0 right-0 w-[600px] h-[600px] bg-[radial-gradient(ellipse,rgba(0,212,161,0.08)_0%,transparent_70%)] pointer-events-none"></div>

    <div class="relative w-full max-w-md">
      <!-- Logo -->
      <div class="text-center mb-8">
        <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-gradient-to-br from-[#00d4a1] to-[#00b4d8] mb-4 shadow-lg shadow-[#00d4a1]/20">
          <span class="text-2xl">🏪</span>
        </div>
        <h1 class="text-2xl font-bold text-white tracking-tight">QRIS Kantin</h1>
        <p class="text-slate-500 text-sm mt-1">Sistem Pembayaran Digital</p>
      </div>

      <!-- Card -->
      <div class="bg-[#111827] border border-[#1f2d42] rounded-2xl p-8 shadow-2xl">
        <h2 class="text-lg font-semibold text-white mb-1">Selamat Datang 👋</h2>
        <p class="text-slate-500 text-sm mb-6">Masuk ke akun kasir kamu</p>

        <form @submit.prevent="handleLogin" class="space-y-4">
          <!-- Email -->
          <div>
            <label class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2 block">Email</label>
            <div class="relative">
              <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-500">📧</span>
              <input
                v-model="form.email"
                type="email"
                placeholder="kasir@kantin.com"
                class="w-full bg-[#0a0e17] border border-[#1f2d42] rounded-xl pl-10 pr-4 py-3 text-white text-sm placeholder-slate-600 focus:outline-none focus:border-[#00d4a1] focus:ring-1 focus:ring-[#00d4a1]/30 transition-all"
              />
            </div>
          </div>

          <!-- Password -->
          <div>
            <label class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2 block">Password</label>
            <div class="relative">
              <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-500">🔒</span>
              <input
                v-model="form.password"
                :type="showPass ? 'text' : 'password'"
                placeholder="••••••••"
                class="w-full bg-[#0a0e17] border border-[#1f2d42] rounded-xl pl-10 pr-10 py-3 text-white text-sm placeholder-slate-600 focus:outline-none focus:border-[#00d4a1] focus:ring-1 focus:ring-[#00d4a1]/30 transition-all"
              />
              <button type="button" @click="showPass = !showPass" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-500 hover:text-slate-300 text-xs">
                {{ showPass ? '🙈' : '👁️' }}
              </button>
            </div>
          </div>

          <!-- Error -->
          <div v-if="error" class="bg-red-500/10 border border-red-500/20 rounded-xl px-4 py-3 text-red-400 text-sm">
            ⚠️ {{ error }}
          </div>

          <!-- Button -->
          <button
            type="submit"
            :disabled="loading"
            class="w-full bg-gradient-to-r from-[#00d4a1] to-[#00b4d8] hover:opacity-90 disabled:opacity-50 text-black font-bold py-3 rounded-xl transition-all shadow-lg shadow-[#00d4a1]/20 mt-2"
          >
            <span v-if="loading">⏳ Memproses...</span>
            <span v-else>Masuk →</span>
          </button>
        </form>
      </div>

      <p class="text-center text-slate-600 text-xs mt-6">QRIS Kantin v1.0 · Powered by Midtrans</p>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'

const router   = useRouter()
const auth     = useAuthStore()
const form     = ref({ email: '', password: '' })
const loading  = ref(false)
const error    = ref('')
const showPass = ref(false)

async function handleLogin() {
  loading.value = true
  error.value   = ''
  try {
    await auth.login(form.value.email, form.value.password)
    router.push('/dashboard')
  } catch (e) {
    error.value = 'Email atau password salah!'
  } finally {
    loading.value = false
  }
}
</script>