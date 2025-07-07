import axios from 'axios';
import router from '../router/index.js';

const laravelApi = axios.create({
    baseURL: import.meta.env.VITE_API_BASE_URL,
    withCredentials: true,
    headers: {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
    }
});


// --- Instance untuk API FastAPI ---
const fastApi = axios.create({
    baseURL: import.meta.env.VITE_FASTAPI_BASE_URL,
    headers: {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
    }
});

// === INTERCEPTOR UNTUK OTENTIKASI LARAVEL ===
laravelApi.interceptors.request.use(config => {
    const token = localStorage.getItem('auth_token');
    
    if (token) {
        config.headers.Authorization = `Bearer ${token}`;
    }
    
    return config;
}, error => {
    return Promise.reject(error);
});
// ============================================

// === INTERCEPTOR UNTUK RESPONSE (menangani error 401) ===
laravelApi.interceptors.response.use(
  response => response,
  // Jika ada error
  error => {
    if (error.response && error.response.status === 401) {
      localStorage.removeItem('auth_token');
      router.push('/login');
      console.error("Sesi Anda telah berakhir. Silakan login kembali.");
    }
    return Promise.reject(error);
  }
);
// =======================================================


export { laravelApi, fastApi };