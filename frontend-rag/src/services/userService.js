import { laravelApi } from './api';
import { UpdateUserDTO } from './dto/user/UpdateUserDTO';
import { ChangePasswordDTO } from './dto/user/ChangePasswordDTO';

const userService = {
    /**
     * Get all users with their roles
     * @returns {Promise<Array>} List of users
     */
    async getAllUsers() {
        const response = await laravelApi.get('/api/users');
        return response.data;
    },

    /**
     * Get user by ID
     * @param {number} id - User ID
     * @returns {Promise<Object>} User details
     */
    async getUserById(id) {
        const response = await laravelApi.get(`/api/users/${id}`);
        return response.data;
    },

    /**
     * Update user details
     * @param {number} id - User ID
     * @param {UpdateUserDTO} updateUserDto
     * @returns {Promise<Object>} Updated user
     */
    async updateUser(id, updateUserDto) {
        if (!(updateUserDto instanceof UpdateUserDTO)) {
            throw new Error("Data harus berupa instance dari UpdateUserDTO.");
        }

        const payload = updateUserDto.toApiPayload();

        if (Object.keys(payload).length === 0) {
            console.warn("Tidak ada data yang diupdate.");
            return;
        }

        const response = await laravelApi.put(`/api/users/${id}`, payload);
        return response.data;
    },

    /**
     * Change user's password
     * @param {number} id - User ID
     * @param {ChangePasswordDTO} changePasswordDto
     * @returns {Promise<Object>} Success message
     */
    async changePassword(id, changePasswordDto) {
        if (!(changePasswordDto instanceof ChangePasswordDTO)) {
            throw new Error("Data harus berupa instance dari ChangePasswordDTO.");
        }

        const payload = changePasswordDto.toApiPayload();
        
        const response = await laravelApi.put(`/api/users/${id}/change-password`, payload);
        return response.data;
    },

    /**
     * Delete a user (soft delete)
     * @param {number} id - User ID
     * @returns {Promise<Object>} Success message
     */
    async deleteUser(id) {
        const response = await laravelApi.delete(`/api/users/${id}`);
        return response.data;
    },
};

export default userService;