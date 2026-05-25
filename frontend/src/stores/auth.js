import { defineStore } from 'pinia'
import api from '../api/index'

export const useAuthStore = defineStore('auth', {
    state: () => ({
        token: localStorage.getItem('token') || null,
        user: null,
    }),

    getters: {
        isLoggedIn: (state) => !!state.token,
    },

    actions: {
        async login(email, password) {
            const response = await api.post('/login', { email, password })
            this.token = response.data.token
            this.user  = response.data.user
            localStorage.setItem('token', this.token)
        },

        logout() {
            this.token = null
            this.user  = null
            localStorage.removeItem('token')
        }
    }
})