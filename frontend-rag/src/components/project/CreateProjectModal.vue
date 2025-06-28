<template>
  <div v-if="isOpen" class="fixed inset-0 z-50 overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen p-4">
      <!-- Backdrop -->
      <div class="fixed inset-0 transition-opacity bg-black bg-opacity-50" @click="closeModal"></div>
      
      <!-- Modal -->
      <div class="relative w-full max-w-md p-6 bg-white rounded-lg shadow-xl">
        <!-- Header -->
        <div class="flex items-center justify-between mb-4">
          <h3 class="text-lg font-medium text-gray-900">Create New Project</h3>
          <button @click="closeModal" class="text-gray-400 hover:text-gray-500 focus:outline-none">
            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>
        
        <!-- Error message if any -->
        <div v-if="error" class="mb-4 p-3 bg-red-50 border-l-4 border-red-500 text-red-700">
          {{ error }}
        </div>
        
        <!-- Form -->
        <form @submit.prevent="handleSubmit">
          <div class="space-y-4">
            <FormInput
              id="create-project-name"
              label="Project Name"
              v-model="form.name"
              placeholder="Enter project name"
              required
              :error="nameError"
            />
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
              {{ loading ? 'Creating...' : 'Create Project' }}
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
import projectService from '../../services/projectService';
import { CreateProjectDTO } from '../../services/dto/project/CreateProjectDTO';

export default {
  name: 'CreateProjectModal',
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
    const error = ref('');
    const nameError = ref('');
    const form = ref({
      name: ''
    });
    
    const closeModal = () => {
      resetForm();
      emit('close');
    };
    
    const handleSubmit = async () => {
      try {
        // Reset error states
        error.value = '';
        nameError.value = '';
        
        if (!form.value.name.trim()) {
          nameError.value = 'Project name is required';
          return;
        }
        
        loading.value = true;
        
        const createProjectDto = new CreateProjectDTO({
          name: form.value.name.trim()
        });
        
        await projectService.createProject(createProjectDto.toApiPayload());
        
        emit('create-success');
        resetForm();
        closeModal();
      } catch (err) {
        console.error('Failed to create project:', err);
        error.value = err.response?.data?.message || 'Failed to create project. Please try again.';
        
        // Check for specific validation errors
        if (err.response?.data?.errors?.name) {
          nameError.value = err.response.data.errors.name[0];
        }
      } finally {
        loading.value = false;
      }
    };
    
    const resetForm = () => {
      form.value = {
        name: ''
      };
      error.value = '';
      nameError.value = '';
    };
    
    return {
      form,
      loading,
      error,
      nameError,
      closeModal,
      handleSubmit
    };
  }
}
</script>
