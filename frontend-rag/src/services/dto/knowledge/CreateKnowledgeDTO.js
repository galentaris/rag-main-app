/**
 * Data Transfer Object for knowledge creation
 * Matches the backend CreateKnowledgeDTO structure
 */
export class CreateKnowledgeDTO {
    /**
     * @param {object} data
     * @param {string} data.title - Knowledge title
     * @param {string} data.type - Knowledge type (general/specific)
     * @param {string|null} data.content - Knowledge content
     * @param {File|null} data.file - Knowledge file (md/txt)
     * @param {number|null} data.projectId - Project ID for specific knowledge
     */
    constructor({ title, type, content = null, file = null, projectId = null }) {
        this.title = title;
        this.type = type;
        this.content = content;
        this.file = file;
        this.projectId = projectId;
    }

    /**
     * Validate the DTO data
     * @returns {boolean} - True if valid
     * @throws {Error} - If validation fails
     */
    validate() {
        if (!this.title) {
            throw new Error('Knowledge title is required');
        }
        
        if (!this.type || !['general', 'specific'].includes(this.type)) {
            throw new Error('Valid knowledge type (general/specific) is required');
        }
        
        if (this.type === 'specific' && !this.projectId) {
            throw new Error('Project ID is required for specific knowledge');
        }
        
        if (!this.content && !this.file) {
            throw new Error('Either content or file must be provided');
        }
        
        return true;
    }

    /**
     * Convert DTO to FormData for API upload
     * @returns {FormData} - FormData object for API payload
     */
    toFormData() {
        this.validate();
        
        const formData = new FormData();
        formData.append('title', this.title);
        formData.append('type', this.type);
        
        if (this.content) {
            formData.append('content', this.content);
        }
        
        if (this.file) {
            formData.append('file', this.file);
        }
        
        if (this.projectId) {
            formData.append('project_id', this.projectId);
        }
        
        return formData;
    }
}
