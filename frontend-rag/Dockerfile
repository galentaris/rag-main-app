# Gunakan base image Node.js
FROM node:20-alpine

# Set working directory di dalam container
WORKDIR /app

# Copy package.json dan package-lock.json
COPY package.json ./
COPY package-lock.json ./

# Install dependensi
RUN npm install

# Copy sisa kode aplikasi
COPY . .

# Expose port yang digunakan oleh Vite dev server
EXPOSE 5173

# Jalankan dev server
# Opsi --host diperlukan agar server bisa diakses dari luar container
CMD ["npm", "run", "dev", "--", "--host"]