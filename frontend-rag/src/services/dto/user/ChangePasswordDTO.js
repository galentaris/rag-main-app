/**
 * Mewakili payload data untuk mengubah password pengguna.
 */
export class ChangePasswordDTO {
    /**
     * @param {object} data
     * @param {string} data.new_password - Password baru
     * @param {string} data.confirm_password - Konfirmasi password baru
     */
    constructor({ new_password, confirm_password }) {
        this.new_password = new_password;
        this.confirm_password = confirm_password;
    }

    /**
     * Validasi data password
     * @returns {boolean}
     * @throws {Error} Jika validasi gagal
     */
    validate() {
        if (!this.new_password) {
            throw new Error("Password baru tidak boleh kosong");
        }
        
        if (!this.confirm_password) {
            throw new Error("Konfirmasi password tidak boleh kosong");
        }
        
        if (this.new_password !== this.confirm_password) {
            throw new Error("Password dan konfirmasi password tidak cocok");
        }
        
        return true;
    }

    /**
     * Mengonversi DTO menjadi objek plain untuk dikirim via API.
     * @returns {object}
     */
    toApiPayload() {
        this.validate();
        
        return {
            new_password: this.new_password,
            confirm_password: this.confirm_password
        };
    }
}