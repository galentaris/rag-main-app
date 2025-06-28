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
                Assign Users to Project
              </h3>
              
              <div class="mt-2">
                <p class="text-sm text-gray-500 mb-4">
                  Select users to assign to {{ projectName }}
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
                
                <!-- User selection rows -->
                <div v-for="(selection, index) in userSelections" :key="index" class="flex items-center mb-3">
                  <div class="w-full relative">
                    <input 
                      type="text" 
                      class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                      v-model="selection.searchText"
                      placeholder="Search and select a user"
                      @focus="selection.dropdownOpen = true"
                      @input="filterUsers(index)"
                    />
                    
                    <!-- Dropdown -->
                    <div 
                      v-if="selection.dropdownOpen" 
                      class="absolute z-10 mt-1 w-full bg-white shadow-lg max-h-60 rounded-md py-1 text-base ring-1 ring-black ring-opacity-5 overflow-auto focus:outline-none sm:text-sm"
                    >
                      <div 
                        v-for="user in selection.filteredUsers" 
                        :key="user.id"
                        class="cursor-pointer select-none relative py-2 pl-3 pr-9 hover:bg-gray-100"
                        @click="selectUser(index, user)"
                      >
                        {{ user.name }} ({{ user.email }})
                      </div>
                      <div v-if="selection.filteredUsers.length === 0" class="py-2 pl-3 pr-9 text-gray-500 italic">
                        No users found
                      </div>
                    </div>
                  </div>
                  
                  <!-- Delete button -->
                  <button
                    @click="removeUserSelection(index)"
                    class="ml-2 flex-shrink-0 inline-flex items-center justify-center p-2 border border-transparent rounded-full text-red-600 hover:bg-red-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500"
                  >
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                  </button>
                </div>
                
                <!-- Add user button -->
                <button
                  @click="addUserSelection"
                  class="mt-2 flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                >
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                  </svg>
                  Add User
                </button>
              </div>
            </div>
          </div>
        </div>
        
        <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
          <!-- Assign button -->
          <button
            @click="assignUsers"
            type="button"
            class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:ml-3 sm:w-auto sm:text-sm"
            :disabled="loading || !hasSelectedUsers"
          >
            <svg v-if="loading" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            {{ loading ? 'Assigning...' : 'Assign Users' }}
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
import userService from '../../services/userService';
import projectService from '../../services/projectService';
import { AssignUserDTO } from '../../services/dto/project/AssignUserDTO';

export default {
  name: 'AssignUserModal',
  props: {
    isOpen: {
      type: Boolean,
      default: false
    },
    projectId: {
      type: [Number, String],
      required: true
    },
    projectName: {
      type: String,
      default: 'Project'
    },
    currentUsers: {
      type: Array,
      default: () => []
    }
  },
  emits: ['close', 'users-assigned'],
  setup(props, { emit }) {
    const allUsers = ref([]);
    const userSelections = ref([]);
    const loading = ref(false);
    const error = ref('');

    // Check if we have selected any users
    const hasSelectedUsers = computed(() => {
      return userSelections.value.some(selection => selection.selectedUser !== null);
    });

    // Initialize with one empty row
    const addUserSelection = () => {
      userSelections.value.push({
        selectedUser: null,
        searchText: '',
        dropdownOpen: false,
        filteredUsers: [...allUsers.value]
      });
    };

    const removeUserSelection = (index) => {
      userSelections.value.splice(index, 1);
      if (userSelections.value.length === 0) {
        addUserSelection();
      }
    };

    const filterUsers = (index) => {
      const selection = userSelections.value[index];
      const searchTerm = selection.searchText.toLowerCase();
      
      // Filter users based on search term and exclude already selected users
      selection.filteredUsers = allUsers.value.filter(user => {
        // Filter by name or email
        const matchesSearch = user.name.toLowerCase().includes(searchTerm) || 
                             user.email.toLowerCase().includes(searchTerm);
        
        // Exclude users that are already selected in other rows
        const notSelectedElsewhere = userSelections.value.every((s, i) => {
          return i === index || s.selectedUser?.id !== user.id;
        });
        
        // Exclude users already assigned to the project
        const notAlreadyAssigned = !props.currentUsers.some(u => u.id === user.id);
        
        return matchesSearch && notSelectedElsewhere && notAlreadyAssigned;
      });
    };

    const selectUser = (index, user) => {
      userSelections.value[index].selectedUser = user;
      userSelections.value[index].searchText = `${user.name} (${user.email})`;
      userSelections.value[index].dropdownOpen = false;
      
      // Update filtered users for all other selections
      userSelections.value.forEach((selection, i) => {
        if (i !== index) {
          filterUsers(i);
        }
      });
    };

    const closeModal = () => {
      emit('close');
    };

    const fetchUsers = async () => {
      try {
        loading.value = true;
        const response = await userService.getAllUsers();
        allUsers.value = response.user || [];
        
        // Initialize first row
        if (userSelections.value.length === 0) {
          addUserSelection();
        }
      } catch (err) {
        console.error('Failed to fetch users:', err);
        error.value = 'Failed to load users. Please try again.';
      } finally {
        loading.value = false;
      }
    };

    const assignUsers = async () => {
      try {
        error.value = '';
        
        // Get selected user IDs
        const selectedUserIds = userSelections.value
          .map(selection => selection.selectedUser?.id)
          .filter(id => id !== undefined && id !== null);
        
        if (selectedUserIds.length === 0) {
          error.value = 'Please select at least one user to assign.';
          return;
        }
        
        loading.value = true;
        const assignUserDto = new AssignUserDTO(selectedUserIds);
        
        await projectService.assignUsers(props.projectId, assignUserDto);
        
        // Success! Close modal and notify parent
        emit('users-assigned');
        closeModal();
      } catch (err) {
        console.error('Failed to assign users:', err);
        error.value = err.response?.data?.message || 'Failed to assign users. Please try again.';
      } finally {
        loading.value = false;
      }
    };

    // Watch for prop changes
    watch(() => props.isOpen, (newVal) => {
      if (newVal) {
        // Reset state when modal opens
        userSelections.value = [];
        error.value = '';
        fetchUsers();
      }
    });

    return {
      userSelections,
      loading,
      error,
      hasSelectedUsers,
      addUserSelection,
      removeUserSelection,
      filterUsers,
      selectUser,
      closeModal,
      assignUsers
    };
  }
};
</script>
