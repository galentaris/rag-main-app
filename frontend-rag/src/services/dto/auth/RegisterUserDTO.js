/**
 * Data Transfer Object for user registration
 * Matches the backend RegisterUserDTO structure
 */
export class RegisterUserDTO {
    /**
     * @param {object} data
     * @param {string} data.name - User's name
     * @param {string} data.email - User's email
     * @param {string} data.password - User's password
     * @param {string} data.password_confirmation - Password confirmation
     * @param {number|string} data.role_id - Role ID
     */
    constructor({ name, email, password, password_confirmation, role_id }) {
        this.name = name;
        this.email = email;
        this.password = password;
        this.password_confirmation = password_confirmation;
        this.role_id = role_id;
    }

    /**
     * Validate the DTO data
     * @returns {boolean} - True if valid
     * @throws {Error} - If validation fails
     */
    validate() {
        if (!this.name) {
            throw new Error('Name is required');
        }
        
        if (!this.email) {
            throw new Error('Email is required');
        }
        
        if (!this.password) {
            throw new Error('Password is required');
        }
        
        if (!this.password_confirmation) {
            throw new Error('Password confirmation is required');
        }
        
        if (this.password !== this.password_confirmation) {
            throw new Error('Passwords do not match');
        }
        
        if (!this.role_id) {
            throw new Error('Role is required');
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
            name: this.name,
            email: this.email,
            password: this.password,
            password_confirmation: this.password_confirmation,
            role_id: parseInt(this.role_id)
        };
    }
}
