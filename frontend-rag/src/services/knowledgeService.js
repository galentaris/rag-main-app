import { laravelApi } from './api';
import { CreateKnowledgeDTO } from './dto/knowledge/CreateKnowledgeDTO';
import { UpdateKnowledgeDTO } from './dto/knowledge/UpdateKnowledgeDTO';

const knowledgeService = {
    /**
     * Get all knowledges
     * @returns {Promise<Array>} List of knowledges
     */
    async getAllKnowledges() {
        const response = await laravelApi.get('/api/knowledge');
        return response.data;
    },

    /**
     * Get knowledge by ID
     * @param {number} id - Knowledge ID
     * @returns {Promise<Object>} Knowledge details
     */
    async getKnowledgeById(id) {
        const response = await laravelApi.get(`/api/knowledge/${id}`);
        return response.data;
    },

    /**
     * Get knowledges by project ID
     * @param {number} projectId - Project ID
     * @returns {Promise<Array>} List of knowledges for the project
     */
    async getKnowledgesByProject(projectId) {
        const response = await laravelApi.get(`/api/knowledge/project`, {
            params: { project_id: projectId }
        });
        return response.data;
    },

    /**
     * Create a new knowledge
     * @param {Object} knowledgeData - Knowledge data
     * @returns {Promise<Object>} Created knowledge
     */
    async createKnowledge(knowledgeData) {
        const dto = new CreateKnowledgeDTO(knowledgeData);
        const formData = dto.toFormData();
        
        const response = await laravelApi.post('/api/knowledge', formData, {
            headers: {
                'Content-Type': 'multipart/form-data'
            }
        });
        return response.data;
    },

    /**
     * Update knowledge details
     * @param {number} id - Knowledge ID
     * @param {Object} knowledgeData - Knowledge data
     * @returns {Promise<Object>} Updated knowledge
     */
    async updateKnowledge(id, knowledgeData) {
        const dto = new UpdateKnowledgeDTO(knowledgeData);
        const formData = dto.toFormData();
        
        const response = await laravelApi.post(`/api/knowledge/${id}`, formData, {
            headers: {
                'Content-Type': 'multipart/form-data'
            }        
        });
        return response.data;
    },

    /**
     * Delete a knowledge
     * @param {number} id - Knowledge ID
     * @returns {Promise<Object>} Success message
     */
    async deleteKnowledge(id) {
        const response = await laravelApi.delete(`/api/knowledge/${id}`);
        return response.data;
    },

    /**
     * Get file content by knowledge ID using the streamFile endpoint
     * @param {number} knowledgeId - Knowledge ID
     * @returns {Promise<string>} File content
     */
    async getFileContent(knowledgeId) {
        if (!knowledgeId) {
            return Promise.resolve('');
        }
        try {
            const response = await laravelApi.get(`/api/knowledge/${knowledgeId}/file`, {
                responseType: 'text'
            });
            return response.data;
        } catch (error) {
            console.error('Error fetching file content:', error);
            throw error;
        }
    }
};

export default knowledgeService;
