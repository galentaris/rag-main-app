<template>
  <div v-if="isOpen" class="fixed inset-0 z-50 overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen p-4">
      <!-- Backdrop -->
      <div class="fixed inset-0 transition-opacity bg-black bg-opacity-50" @click="closeModal"></div>
      
      <!-- Modal -->
      <div class="relative w-full max-w-md p-6 bg-white rounded-lg shadow-xl">
        <!-- Header -->
        <div class="flex items-center justify-between mb-4">
          <h3 class="text-lg font-medium text-gray-900">Edit Project</h3>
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
              id="edit-project-name"
              label="Project Name"
              v-model="form.name"
              placeholder="Enter project name"
              required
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
              {{ loading ? 'Saving...' : 'Save Changes' }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script>
import { ref, watch } from 'vue';
import FormInput from '../common/FormInput.vue';
import { UpdateProjectDTO } from '../../services/dto/project/UpdateProjectDTO';
import projectService from '../../services/projectService';

export default {
  name: 'EditProjectModal',
  components: {
    FormInput
  },
  props: {
    isOpen: {
      type: Boolean,
      default: false
    },
    project: {
      type: Object,
      default: () => ({})
    }
  },
  emits: ['close', 'update-success'],
  setup(props, { emit }) {
    const loading = ref(false);
    const form = ref({
      name: ''
    });
    
    // Initialize form with project data when modal opens or project changes
    watch(() => [props.isOpen, props.project], () => {
      if (props.isOpen && props.project) {
        form.value = {
          name: props.project.name || ''
        };
      }
    }, { immediate: true });
    
    const closeModal = () => {
      emit('close');
    };
    
    const handleSubmit = async () => {
      try {
        loading.value = true;
        
        const updateDto = new UpdateProjectDTO({
          name: form.value.name
        });
        
        await projectService.updateProject(props.project.id, updateDto.toApiPayload());
        emit('update-success');
        closeModal();
      } catch (error) {
        console.error('Failed to update project:', error);
      } finally {
        loading.value = false;
      }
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
