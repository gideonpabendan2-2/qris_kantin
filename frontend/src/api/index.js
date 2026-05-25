import axios from 'axios'

// Ambil dari .env Vue (VITE_API_URL), fallback ke localhost
const BASE_URL = import.meta.env.VITE_API_URL || 'http://localhost/api'

const api = axios.create({
    baseURL: BASE_URL,
    headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
    }
})

// Otomatis tambahkan token di setiap request
api.interceptors.request.use(config => {
    const token = localStorage.getItem('token')
    if (token) {
        config.headers.Authorization = `Bearer ${token}`
    }
    return config
})

export default api