import { laravelApi } from './api';
import { CreateProjectDTO } from './dto/project/CreateProjectDTO';

const projectService = {
    /**
     * Get all projects
     * @returns {Promise<Array>} List of projects
     */
    async getAllProjects() {
        const response = await laravelApi.get('/api/projects');
        return response.data;
    },

    /**
     * Get project by ID
     * @param {number} id - Project ID
     * @returns {Promise<Object>} Project details
     */
    async getProjectById(id) {
        const response = await laravelApi.get(`/api/projects/${id}`);
        return response.data;
    },

    /**
     * Create a new project
     * @param {Object} projectData - Project data containing name
     * @returns {Promise<Object>} Created project
     */
    async createProject(projectData) {
        const dto = new CreateProjectDTO({ name: projectData.name });
        const response = await laravelApi.post('/api/projects', dto.toApiPayload());
        return response.data;
    },

    /**
     * Update project details
     * @param {number} id - Project ID
     * @param {Object} projectData - Project data
     * @returns {Promise<Object>} Updated project
     */
    async updateProject(id, projectData) {
        const response = await laravelApi.put(`/api/projects/${id}`, projectData);
        return response.data;
    },

    /**
     * Delete a project
     * @param {number} id - Project ID
     * @returns {Promise<Object>} Success message
     */
    async deleteProject(id) {
        const response = await laravelApi.delete(`/api/projects/${id}`);
        return response.data;
    },

    /**
     * Assign users to a project
     * @param {number} id - Project ID
     * @param {Object} assignUserDto - DTO containing user IDs to assign
     * @returns {Promise<Object>} Success message
     */
    async assignUsers(id, assignUserDto) {
        const response = await laravelApi.post(
            `/api/projects/${id}/assign-users`, 
            assignUserDto.toApiPayload()
        );
        return response.data;
    },

    /**
     * Unassign users from a project
     * @param {number} id - Project ID
     * @param {Object} unassignUserDto - DTO containing user IDs to unassign
     * @returns {Promise<Object>} Success message
     */
    async unassignUsers(id, unassignUserDto) {
        const response = await laravelApi.post(
            `/api/projects/${id}/unassign-users`, 
            unassignUserDto.toApiPayload()
        );
        return response.data;
    }
};

export default projectService;
