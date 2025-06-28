<template>
  <div class="fixed inset-0 z-50 overflow-y-auto" v-if="isOpen">
    <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center">
      <div class="fixed inset-0 transition-opacity" aria-hidden="true">
        <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
      </div>

      <!-- Modal panel -->
      <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
        <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
          <div class="sm:flex sm:items-start">
            <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
              <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">
                Assign Projects to User
              </h3>
              
              <div class="mt-2">
                <p class="text-sm text-gray-500 mb-4">
                  Select projects to assign to {{ userName }}
                </p>
                
                <!-- Error message if any -->
                <div v-if="error" class="bg-red-50 border-l-4 border-red-400 p-4 mb-4">
                  <div class="flex">
                    <div class="flex-shrink-0">
                      <svg class="h-5 w-5 text-red-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                      </svg>
                    </div>
                    <div class="ml-3">
                      <p class="text-sm text-red-700">{{ error }}</p>
                    </div>
                  </div>
                </div>
                
                <!-- Project selection rows -->
                <div v-for="(selection, index) in projectSelections" :key="index" class="flex items-center mb-3">
                  <div class="w-full relative">
                    <input 
                      type="text" 
                      class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                      v-model="selection.searchText"
                      placeholder="Search and select a project"
                      @focus="selection.dropdownOpen = true"
                      @input="filterProjects(index)"
                    />
                    
                    <!-- Dropdown -->
                    <div 
                      v-if="selection.dropdownOpen" 
                      class="absolute z-10 mt-1 w-full bg-white shadow-lg rounded-md py-1 text-base ring-1 ring-black ring-opacity-5 sm:text-sm"
                      style="max-height: 200px; overflow-y: auto;"
                    >
                      <div 
                        v-for="project in selection.filteredProjects" 
                        :key="project.id"
                        class="cursor-pointer select-none relative py-2 pl-3 pr-9 hover:bg-gray-100"
                        @click="selectProject(index, project)"
                      >
                        {{ project.name }}
                      </div>
                      <div v-if="selection.filteredProjects.length === 0" class="py-2 pl-3 pr-9 text-gray-500 italic">
                        No projects found
                      </div>
                    </div>
                  </div>
                  
                  <!-- Delete button -->
                  <button
                    @click="removeProjectSelection(index)"
                    class="ml-2 flex-shrink-0 inline-flex items-center justify-center p-2 border border-transparent rounded-full text-red-600 hover:bg-red-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500"
                  >
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                  </button>
                </div>
                
                <!-- Add project button -->
                <button
                  @click="addProjectSelection"
                  class="mt-2 flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                >
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                  </svg>
                  Add Project
                </button>
              </div>
            </div>
          </div>
        </div>
        
        <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
          <!-- Assign button -->
          <button
            @click="assignProjects"
            type="button"
            class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:ml-3 sm:w-auto sm:text-sm"
            :disabled="loading || !hasSelectedProjects"
          >
            <svg v-if="loading" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            {{ loading ? 'Assigning...' : 'Assign Projects' }}
          </button>
          
          <!-- Cancel button -->
          <button
            @click="closeModal"
            type="button"
            class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm"
          >
            Cancel
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { ref, computed, watch } from 'vue';
import projectService from '../../services/projectService';
import userService from '../../services/userService';
import { AssignProjectDTO } from '../../services/dto/user/AssignProjectDTO';

export default {
  name: 'AssignProjectModal',
  props: {
    isOpen: {
      type: Boolean,
      default: false
    },
    userId: {
      type: [Number, String],
      required: true
    },
    userName: {
      type: String,
      default: 'User'
    },
    currentProjects: {
      type: Array,
      default: () => []
    }
  },
  emits: ['close', 'projects-assigned'],
  setup(props, { emit }) {
    const allProjects = ref([]);
    const projectSelections = ref([]);
    const loading = ref(false);
    const error = ref('');

    // Check if we have selected any projects
    const hasSelectedProjects = computed(() => {
      return projectSelections.value.some(selection => selection.selectedProject !== null);
    });

    // Initialize with one empty row
    const addProjectSelection = () => {
      projectSelections.value.push({
        selectedProject: null,
        searchText: '',
        dropdownOpen: false,
        filteredProjects: [...allProjects.value]
      });
    };

    const removeProjectSelection = (index) => {
      projectSelections.value.splice(index, 1);
      if (projectSelections.value.length === 0) {
        addProjectSelection();
      }
    };

    const filterProjects = (index) => {
      const selection = projectSelections.value[index];
      const searchTerm = selection.searchText.toLowerCase();
      
      // Filter projects based on search term and exclude already selected projects
      selection.filteredProjects = allProjects.value.filter(project => {
        // Filter by name
        const matchesSearch = project.name.toLowerCase().includes(searchTerm);
        
        // Exclude projects that are already selected in other rows
        const notSelectedElsewhere = projectSelections.value.every((s, i) => {
          return i === index || s.selectedProject?.id !== project.id;
        });
        
        // Exclude projects already assigned to the user
        const notAlreadyAssigned = !props.currentProjects.some(p => p.id === project.id);
        
        return matchesSearch && notSelectedElsewhere && notAlreadyAssigned;
      });
    };

    const selectProject = (index, project) => {
      projectSelections.value[index].selectedProject = project;
      projectSelections.value[index].searchText = project.name;
      projectSelections.value[index].dropdownOpen = false;
      
      // Update filtered projects for all other selections
      projectSelections.value.forEach((selection, i) => {
        if (i !== index) {
          filterProjects(i);
        }
      });
    };

    const closeModal = () => {
      emit('close');
    };

    const fetchProjects = async () => {
      try {
        loading.value = true;
        const response = await projectService.getAllProjects();
        allProjects.value = response.projects || [];
        
        // Initialize first row
        if (projectSelections.value.length === 0) {
          addProjectSelection();
        }
      } catch (err) {
        console.error('Failed to fetch projects:', err);
        error.value = 'Failed to load projects. Please try again.';
      } finally {
        loading.value = false;
      }
    };

    const assignProjects = async () => {
      try {
        error.value = '';
        
        // Get selected project IDs
        const selectedProjectIds = projectSelections.value
          .map(selection => selection.selectedProject?.id)
          .filter(id => id !== undefined && id !== null);
        
        if (selectedProjectIds.length === 0) {
          error.value = 'Please select at least one project to assign.';
          return;
        }
        
        loading.value = true;
        const assignProjectDto = new AssignProjectDTO(selectedProjectIds);
        
        await userService.assignProjects(props.userId, assignProjectDto);
        
        // Success! Close modal and notify parent
        emit('projects-assigned');
        closeModal();
      } catch (err) {
        console.error('Failed to assign projects:', err);
        error.value = err.response?.data?.message || 'Failed to assign projects. Please try again.';
      } finally {
        loading.value = false;
      }
    };

    // Watch for prop changes
    watch(() => props.isOpen, (newVal) => {
      if (newVal) {
        // Reset state when modal opens
        projectSelections.value = [];
        error.value = '';
        fetchProjects();
      }
    });

    return {
      projectSelections,
      loading,
      error,
      hasSelectedProjects,
      addProjectSelection,
      removeProjectSelection,
      filterProjects,
      selectProject,
      closeModal,
      assignProjects
    };
  }
};
</script>
