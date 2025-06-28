/**
 * Data Transfer Object for project update
 * Matches the backend UpdateProjectDTO structure
 */
export class UpdateProjectDTO {
    /**
     * @param {object} data
     * @param {string|null} data.name - Project name
     */
    constructor({ name = null }) {
        this.name = name;
    }

    /**
     * Validate the DTO data
     * @returns {boolean} - True if valid
     * @throws {Error} - If validation fails
     */
    validate() {
        // Name can be null for partial updates, but if provided should not be empty
        if (this.name !== null && this.name.trim() === '') {
            throw new Error('Project name cannot be empty');
        }
        
        return true;
    }

    /**
     * Convert DTO to API payload
     * @returns {object} - API payload
     */
    toApiPayload() {
        this.validate();
        
        const payload = {};
        if (this.name !== null) {
            payload.name = this.name;
        }
        
        return payload;
    }
}
