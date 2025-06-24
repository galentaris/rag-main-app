import { laravelApi } from './api';

const profileService = {
    async getProfile() {
        const res = await laravelApi.get('/api/profile');
        return res.data;
    },
}

export default profileService;
