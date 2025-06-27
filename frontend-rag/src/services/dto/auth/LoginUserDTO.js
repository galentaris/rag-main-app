/**
 * Data Transfer Object for user login
 * Matches the backend LoginUserDTO structure
 */
export class LoginUserDTO {
    /**
     * @param {object} data
     * @param {string} data.email - User's email
     * @param {string} data.password - User's password
     */
    constructor({ email, password }) {
        this.email = email;
        this.password = password;
    }

    /**
     * Validate the DTO data
     * @returns {boolean} - True if valid
     * @throws {Error} - If validation fails
     */
    validate() {
        if (!this.email) {
            throw new Error('Email is required');
        }
        
        if (!this.password) {
            throw new Error('Password is required');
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
            email: this.email,
            password: this.password
        };
    }
}
