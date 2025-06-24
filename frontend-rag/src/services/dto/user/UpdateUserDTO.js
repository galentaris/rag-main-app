/**
 * Mewakili payload data untuk memperbarui pengguna.
 */
export class UpdateUserDTO {
    /**
     * @param {object} data
     * @param {string | null} data.name
     * @param {string | null} data.email
     * @param {number | null} data.role_id
     */
    constructor({ name = null, email = null, role_id = null }) {
        this.name = name;
        this.email = email;
        this.role_id = role_id;
    }

    /**
     * Mengonversi DTO menjadi objek plain untuk dikirim via API.
     * @returns {object}
     */
    toApiPayload() {
        const payload = {};
        if (this.name) payload.name = this.name;
        if (this.email) payload.email = this.email;
        if (this.role_id !== null) payload.role_id = this.role_id;
        return payload;
    }
}