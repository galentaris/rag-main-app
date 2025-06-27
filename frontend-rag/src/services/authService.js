import { laravelApi } from './api';
import { LoginUserDTO } from './dto/auth/LoginUserDTO';
import { RegisterUserDTO } from './dto/auth/RegisterUserDTO';

const authService = {
    /**
     * Login a user
     * @param {object|LoginUserDTO} credentials - Login credentials
     * @returns {Promise<object>} Login response with token and user data
     */
    async login(credentials) {
        let loginData;
        
        // Convert to DTO if not already
        if (!(credentials instanceof LoginUserDTO)) {
            loginData = new LoginUserDTO(credentials).toApiPayload();
        } else {
            loginData = credentials.toApiPayload();
        }
        
        await laravelApi.get('/sanctum/csrf-cookie');

        const res = await laravelApi.post('/api/login', loginData);
        localStorage.setItem('auth_token', res.data.token);

        if (res.data.user && res.data.user.role) {
            localStorage.setItem('user_role', res.data.user.role.name);
        }

        return res.data;
    },

    /**
     * Register a new user
     * @param {object|RegisterUserDTO} data - Registration data
     * @returns {Promise<object>} Registration response with token and user data
     */
    async register(data) {
        let registerData;
        
        // Convert to DTO if not already
        if (!(data instanceof RegisterUserDTO)) {
            registerData = new RegisterUserDTO(data).toApiPayload();
        } else {
            registerData = data.toApiPayload();
        }
        
        await laravelApi.get('/sanctum/csrf-cookie');

        const res = await laravelApi.post('/api/register', registerData);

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