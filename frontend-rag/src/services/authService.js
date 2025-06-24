import { laravelApi } from './api';

const authService = {
    async login(credentials) {
        await laravelApi.get('/sanctum/csrf-cookie');

        const res = await laravelApi.post('/api/login', credentials);
        localStorage.setItem('auth_token', res.data.token);

        if (res.data.user && res.data.user.role) {
            localStorage.setItem('user_role', res.data.user.role.name);
        }

        return res.data;
    },

    async register(data) {
        await laravelApi.get('/sanctum/csrf-cookie');

        const res = await laravelApi.post('/api/register', data);
        localStorage.setItem('auth_token', res.data.token);

        if (res.data.user && res.data.user.role) {
            localStorage.setItem('user_role', res.data.user.role.name);
        }

        return res.data;
    },

    async logout() {
        await laravelApi.post('/api/logout');
        localStorage.removeItem('auth_token');
        localStorage.removeItem('user_role');
    },

    checkAuthStatus() {
        return laravelApi.get('/api/auth/status');
    },

    getUserRole() {
        return localStorage.getItem('user_role');
    },
};

export default authService;