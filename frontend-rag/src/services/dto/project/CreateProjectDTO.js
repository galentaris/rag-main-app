/**
 * Data Transfer Object for project creation
 * Matches the backend CreateProjectDTO structure
 */
export class CreateProjectDTO {
    /**
     * @param {object} data
     * @param {string} data.name - Project name
     */
    constructor({ name }) {
        this.name = name;
    }

    /**
     * Validate the DTO data
     * @returns {boolean} - True if valid
     * @throws {Error} - If validation fails
     */
    validate() {
        if (!this.name) {
            throw new Error('Project name is required');
        }
        
        return true;
    }

    /**
     * Convert DTO to API payload
     * @returns {object} - API payload
     */
    toApiPayload() {
        this.validate();
        
        return {
            name: this.name
        };
    }
}
