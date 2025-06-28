<template>
  <div v-if="isOpen" class="fixed inset-0 z-50 overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen p-4">
      <!-- Backdrop -->
      <div class="fixed inset-0 transition-opacity bg-black bg-opacity-50" @click="closeModal"></div>
      
      <!-- Modal -->
      <div class="relative w-full max-w-2xl p-6 bg-white rounded-lg shadow-xl">
        <!-- Header -->
        <div class="flex items-center justify-between mb-4">
          <h3 class="text-lg font-medium text-gray-900">Edit Knowledge</h3>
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
            <!-- Title field -->
            <FormInput
              id="knowledge-title-edit"
              label="Title"
              v-model="form.title"
              placeholder="Enter knowledge title"
              required
            />
            
            <!-- Project selection (only for PIC Project role) - Searchable dropdown -->
            <div v-if="userRole === 'PIC Project'" class="mb-4">
              <label for="project-search-edit" class="block text-sm font-medium text-gray-700 mb-1">
                Project
                <span class="text-red-500">*</span>
              </label>
              <div class="relative">
                <input
                  id="project-search-edit"
                  type="text"
                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                  placeholder="Search and select a project"
                  v-model="projectSearchText"
                  @focus="showProjectDropdown = true"
                  @input="filterProjects"
                  required
                />
                
                <!-- Dropdown for project selection -->
                <div 
                  v-if="showProjectDropdown" 
                  class="absolute z-10 mt-1 w-full bg-white shadow-lg max-h-60 rounded-md py-1 text-base ring-1 ring-black ring-opacity-5 overflow-auto focus:outline-none sm:text-sm"
                >
                  <div 
                    v-for="project in filteredProjects" 
                    :key="project.id"
                    class="cursor-pointer select-none relative py-2 pl-3 pr-9 hover:bg-gray-100"
                    @click="selectProject(project)"
                  >
                    {{ project.name }}
                  </div>
                  <div 
                    v-if="filteredProjects.length === 0" 
                    class="py-2 pl-3 pr-9 text-gray-500 italic"
                  >
                    No projects found
                  </div>
                </div>
              </div>
              <p v-if="projectError" class="mt-1 text-sm text-red-600">{{ projectError }}</p>
            </div>
            
            <!-- Content field (textarea) -->
            <div class="mb-4">
              <label for="knowledge-content-edit" class="block text-sm font-medium text-gray-700 mb-1">
                Content
              </label>
              <textarea
                id="knowledge-content-edit"
                v-model="form.content"
                rows="6"
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                placeholder="Enter knowledge content"
              ></textarea>
            </div>
            
            <!-- Current file info if exists -->
            <div v-if="currentFileName" class="mb-4 p-3 bg-gray-50 rounded-md">
              <p class="text-sm text-gray-700 mb-1">Current file: <span class="font-medium">{{ currentFileName }}</span></p>
              <p class="text-xs text-gray-500">Upload a new file below to replace it, or leave empty to keep the current file.</p>
            </div>
            
            <!-- File upload field (optional during edit) -->
            <div class="mb-4">
              <label for="knowledge-file-edit" class="block text-sm font-medium text-gray-700 mb-1">
                File Attachment (Markdown or Text files only)
              </label>
              <input
                id="knowledge-file-edit"
                type="file"
                @change="handleFileChange"
                accept=".md,.txt"
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
              />
              <p class="mt-1 text-xs text-gray-500">Allowed file types: .md, .txt (Max 10MB)</p>
              <p v-if="fileError" class="mt-1 text-sm text-red-600">{{ fileError }}</p>
            </div>
            
            <!-- Type field (hidden, automatically set) -->
            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700 mb-1">
                Type
              </label>
              <div class="px-3 py-2 border border-gray-300 rounded-md bg-gray-50">
                {{ userRole === 'Admin' ? 'General' : 'Specific' }}
              </div>
              <p class="mt-1 text-xs text-gray-500">
                {{ userRole === 'Admin' ? 'Admin can only manage general knowledge' : 'PIC Project can only manage specific knowledge' }}
              </p>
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
              {{ loading ? 'Saving...' : 'Save Changes' }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script>
import { ref, onMounted, computed, watch } from 'vue';
import FormInput from '../common/FormInput.vue';
import knowledgeService from '../../services/knowledgeService';
import projectService from '../../services/projectService';
import authService from '../../services/authService';
import { UpdateKnowledgeDTO } from '../../services/dto/knowledge/UpdateKnowledgeDTO';

export default {
  name: 'EditKnowledgeModal',
  components: {
    FormInput
  },
  props: {
    isOpen: {
      type: Boolean,
      default: false
    },
    knowledge: {
      type: Object,
      default: () => ({})
    }
  },
  emits: ['close', 'update-success'],
  setup(props, { emit }) {
    const loading = ref(false);
    const error = ref('');
    const projectError = ref('');
    const fileError = ref('');
    const projects = ref([]);
    const userRole = ref(authService.getUserRole() || '');
    const showProjectDropdown = ref(false);
    const projectSearchText = ref('');
    const filteredProjects = ref([]);
    const currentFileName = ref('');
    
    const form = ref({
      id: null,
      title: '',
      content: '',
      type: '',
      projectId: null,
      file: null
    });
    
    // Automatically set the type based on user role
    const knowledgeType = computed(() => {
      return userRole.value === 'Admin' ? 'general' : 'specific';
    });
    
    // Watch for knowledge data changes and populate form
    watch(() => [props.isOpen, props.knowledge], () => {
      if (props.isOpen && props.knowledge) {
        populateForm();
      }
    }, { immediate: true });
    
    const populateForm = () => {
      if (props.knowledge) {
        form.value = {
          id: props.knowledge.id,
          title: props.knowledge.title || '',
          content: props.knowledge.content || '',
          type: props.knowledge.type || knowledgeType.value,
          projectId: props.knowledge.project?.id || null,
          file: null
        };
        
        // If project exists, set the search text
        if (props.knowledge.project) {
          projectSearchText.value = props.knowledge.project.name || '';
        }
        
        // Set current file name if exists
        const filePath = props.knowledge.file_path;
        if (filePath) {
          const pathParts = filePath.split('/');
          currentFileName.value = pathParts[pathParts.length - 1];
        } else {
          currentFileName.value = '';
        }
      }
    };
    
    // Filter projects based on search text
    const filterProjects = () => {
      const searchTerm = projectSearchText.value.toLowerCase();
      filteredProjects.value = projects.value.filter(project => 
        project.name.toLowerCase().includes(searchTerm)
      );
    };
    
    // Select a project from the dropdown
    const selectProject = (project) => {
      form.value.projectId = project.id;
      projectSearchText.value = project.name;
      showProjectDropdown.value = false;
      projectError.value = '';
    };
    
    // Close dropdown when clicking outside
    const closeDropdownOnClickOutside = (event) => {
      if (showProjectDropdown.value && !event.target.closest('#project-search-edit')) {
        showProjectDropdown.value = false;
      }
    };
    
    // Load user's projects if they are a PIC Project
    const fetchProjects = async () => {
      if (userRole.value === 'PIC Project') {
        try {
          const response = await projectService.getAllProjects();
          projects.value = response.projects || [];
          filteredProjects.value = [...projects.value];
        } catch (err) {
          console.error('Failed to fetch projects:', err);
          error.value = 'Failed to load projects. Please try again.';
        }
      }
    };
    
    // Watch for modal open to fetch projects
    watch(() => props.isOpen, (isOpen) => {
      if (isOpen) {
        fetchProjects();
        
        // Add event listener for closing dropdown when clicking outside
        setTimeout(() => {
          document.addEventListener('click', closeDropdownOnClickOutside);
        }, 100);
      } else {
        document.removeEventListener('click', closeDropdownOnClickOutside);
      }
    });
    
    const handleFileChange = (event) => {
      const file = event.target.files[0];
      if (file) {
        // Check file type
        const validTypes = ['.md', '.txt', 'text/markdown', 'text/plain'];
        const fileType = file.type || file.name.substring(file.name.lastIndexOf('.'));
        
        if (!validTypes.some(type => fileType.includes(type))) {
          error.value = 'Invalid file type. Only Markdown (.md) and Text (.txt) files are allowed.';
          event.target.value = '';
          form.value.file = null;
          return;
        }
        
        // Check file size (10MB max)
        const maxSize = 10 * 1024 * 1024; // 10MB in bytes
        if (file.size > maxSize) {
          error.value = 'File is too large. Maximum size is 10MB.';
          event.target.value = '';
          form.value.file = null;
          return;
        }
        
        form.value.file = file;
        error.value = '';
      }
    };
    
    const validateForm = () => {
      error.value = '';
      projectError.value = '';
      fileError.value = '';
      
      if (!form.value.title.trim()) {
        error.value = 'Title is required';
        return false;
      }
      
      if (userRole.value === 'PIC Project' && !form.value.projectId) {
        projectError.value = 'Please select a project';
        return false;
      }
      
      return true;
    };
    
    const handleSubmit = async () => {
      if (!validateForm()) return;
      
      try {
        loading.value = true;
        
        const updateData = {
          title: form.value.title,
          content: form.value.content,
          type: knowledgeType.value
        };
        
        // Add project ID for specific knowledge
        if (knowledgeType.value === 'specific') {
          updateData.projectId = form.value.projectId;
        }
        
        // Add file if selected
        if (form.value.file) {
          updateData.file = form.value.file;
        }
        
        const updateDto = new UpdateKnowledgeDTO(updateData);
        await knowledgeService.updateKnowledge(form.value.id, updateDto);
        
        emit('update-success');
        closeModal();
      } catch (err) {
        console.error('Failed to update knowledge:', err);
        error.value = err.response?.data?.message || 'Failed to update knowledge. Please try again.';
      } finally {
        loading.value = false;
      }
    };
    
    const resetForm = () => {
      form.value = {
        id: null,
        title: '',
        content: '',
        type: '',
        projectId: null,
        file: null
      };
      projectSearchText.value = '';
      error.value = '';
      projectError.value = '';
      fileError.value = '';
      showProjectDropdown.value = false;
      currentFileName.value = '';
    };
    
    const closeModal = () => {
      resetForm();
      emit('close');
    };
    
    onMounted(() => {
      if (props.isOpen) {
        fetchProjects();
        document.addEventListener('click', closeDropdownOnClickOutside);
      }
    });
    
    return {
      form,
      loading,
      error,
      projectError,
      fileError,
      projects,
      userRole,
      showProjectDropdown,
      projectSearchText,
      filteredProjects,
      currentFileName,
      filterProjects,
      selectProject,
      handleFileChange,
      handleSubmit,
      closeModal,
      resetForm
    };
  }
};
</script>
