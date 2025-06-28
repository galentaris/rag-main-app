/**
 * Data Transfer Object for knowledge updates
 * Matches the backend UpdateKnowledgeDTO structure
 */
export class UpdateKnowledgeDTO {
    /**
     * @param {object} data
     * @param {string|null} data.title - Knowledge title
     * @param {string|null} data.type - Knowledge type (general/specific)
     * @param {string|null} data.content - Knowledge content
     * @param {File|null} data.file - Knowledge file (md/txt)
     * @param {number|null} data.projectId - Project ID for specific knowledge
     */
    constructor({ title = null, type = null, content = null, file = null, projectId = null }) {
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
        // For update, we only need to validate fields that are provided
        if (this.type && !['general', 'specific'].includes(this.type)) {
            throw new Error('Valid knowledge type (general/specific) is required');
        }
        
        if (this.type === 'specific' && !this.projectId) {
            throw new Error('Project ID is required for specific knowledge');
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
        
        if (this.title !== null) {
            formData.append('title', this.title);
        }
        
        if (this.type !== null) {
            formData.append('type', this.type);
        }
        
        if (this.content !== null) {
            formData.append('content', this.content);
        }
        
        if (this.file !== null) {
            formData.append('file', this.file);
        }
        
        if (this.projectId !== null) {
            formData.append('project_id', this.projectId);
        }
        
        return formData;
    }
}
