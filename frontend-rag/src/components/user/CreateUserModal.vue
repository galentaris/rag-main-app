<template>
  <div v-if="isOpen" class="fixed inset-0 z-50 overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen p-4">
      <!-- Backdrop -->
      <div class="fixed inset-0 transition-opacity bg-black bg-opacity-50" @click="closeModal"></div>
      
      <!-- Modal -->
      <div class="relative w-full max-w-md p-6 bg-white rounded-lg shadow-xl">
        <!-- Header -->
        <div class="flex items-center justify-between mb-4">
          <h3 class="text-lg font-medium text-gray-900">Create New User</h3>
          <button @click="closeModal" class="text-gray-400 hover:text-gray-500 focus:outline-none">
            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>
        
        <!-- Form -->
        <form @submit.prevent="handleSubmit">
          <div class="space-y-4">
            <FormInput
              id="create-name"
              label="Name"
              v-model="form.name"
              placeholder="Enter Name"
              required
            />
            
            <FormInput
              id="create-email"
              type="email"
              label="Email"
              v-model="form.email"
              placeholder="Enter email"
              required
            />
            
            <FormInput
              id="create-password"
              type="password"
              label="Password"
              v-model="form.password"
              placeholder="Enter password"
              required
            />
            
            <FormInput
              id="create-password-confirmation"
              type="password"
              label="Confirm Password"
              v-model="form.password_confirmation"
              placeholder="Confirm password"
              required
            />
            
            <div class="mb-4">
              <label for="create-role" class="block text-sm font-medium text-gray-700 mb-1">
                Role
                <span class="text-red-500">*</span>
              </label>
              <select
                id="create-role"
                v-model="form.role_id"
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                required
              >
                <option value="">Select a role</option>
                <option value="1">Admin</option>
                <option value="2">PIC Project</option>
              </select>
            </div>
          </div>
          
          <div class="mt-6 flex justify-end space-x-3">
            <button
              type="button"
              @click="closeModal"
              class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
              Cancel
            </button>
            <button
              type="submit"
              class="px-4 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
              :disabled="loading"
            >
              {{ loading ? 'Creating...' : 'Create User' }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script>
import { ref } from 'vue';
import FormInput from '../common/FormInput.vue';
import authService from '../../services/authService';
import { RegisterUserDTO } from '../../services/dto/auth/RegisterUserDTO';

export default {
  name: 'CreateUserModal',
  components: {
    FormInput
  },
  props: {
    isOpen: {
      type: Boolean,
      default: false
    }
  },
  emits: ['close', 'create-success'],
  setup(props, { emit }) {
    const loading = ref(false);
    const form = ref({
      name: '',
      email: '',
      password: '',
      password_confirmation: '',
      role_id: ''
    });
    
    const closeModal = () => {
      emit('close');
    };
    
    const handleSubmit = async () => {
      try {
        loading.value = true;
        
        const registerDto = new RegisterUserDTO(form.value);
        await authService.register(registerDto);
        emit('create-success');
        resetForm();
        closeModal();
      } catch (error) {
        console.error('Failed to create user:', error);
      } finally {
        loading.value = false;
      }
    };
    
    const resetForm = () => {
      form.value = {
        name: '',
        email: '',
        password: '',
        password_confirmation: '',
        role_id: ''
      };
    };
    
    return {
      form,
      loading,
      closeModal,
      handleSubmit
    };
  }
}
</script>
