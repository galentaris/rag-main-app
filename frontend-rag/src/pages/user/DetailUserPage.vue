<template>
  <MainLayout>
    <div class="p-6">
      <!-- Back button and header -->
      <div class="flex items-center mb-6">
        <BackButton 
          to="/admin/users" 
          text="Back" 
          custom-class="mr-4"
        />
        <h1 class="text-2xl font-bold">User Details</h1>
      </div>

      <!-- Loading state -->
      <div v-if="loading" class="bg-white rounded-lg shadow-md p-8 mb-6 flex justify-center">
        <div class="text-center">
          <div class="spinner-border text-blue-600" role="status">
            <svg class="animate-spin h-10 w-10 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
          </div>
          <p class="mt-2 text-gray-600">Loading user information...</p>
        </div>
      </div>

      <div v-else-if="error" class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-6" role="alert">
        <strong class="font-bold">Error!</strong>
        <span class="block sm:inline"> {{ error }}</span>
      </div>

      <!-- User information -->
      <div v-else class="bg-white rounded-lg shadow-md p-6 mb-6">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
          <!-- Left column - Basic info -->
          <div>
            <h2 class="text-xl font-semibold mb-4 text-gray-800 border-b pb-2">Basic Information</h2>
            
            <div class="mb-4">
              <p class="text-sm text-gray-500 mb-1">Name</p>
              <p class="font-medium">{{ user.name || 'N/A' }}</p>
            </div>
            
            <div class="mb-4">
              <p class="text-sm text-gray-500 mb-1">Email</p>
              <p class="font-medium">{{ user.email || 'N/A' }}</p>
            </div>

            <div class="mb-4">
              <p class="text-sm text-gray-500 mb-1">Role</p>
              <span
                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium"
                :class="{
                  'bg-purple-100 text-purple-800': user.role?.name === 'Admin',
                  'bg-green-100 text-green-800': user.role?.name === 'PIC Project',
                }"
              >
                {{ user.role?.name || 'N/A' }}
              </span>
            </div>
          </div>
          
          <!-- Right column - Account info -->
          <div>
            <h2 class="text-xl font-semibold mb-4 text-gray-800 border-b pb-2">Account Information</h2>
            
            <div class="mb-4">
              <p class="text-sm text-gray-500 mb-1">Created At</p>
              <p class="font-medium">{{ formatDate(user.created_at) }}</p>
            </div>
            
            <div class="mb-4">
              <p class="text-sm text-gray-500 mb-1">Last Updated</p>
              <p class="font-medium">{{ formatDate(user.updated_at) }}</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Projects Section -->
      <div class="bg-white rounded-lg shadow-md p-6">
        <!-- Projects header with assign project button -->
        <div class="flex justify-between items-center mb-4">
          <h2 class="text-xl font-semibold text-gray-800">Assigned Projects</h2>
          <button
            @click="openAssignProjectModal"
            class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition-colors"
          >
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
            </svg>
            Assign Project
          </button>
        </div>
        
        <!-- Projects table -->
        <DataTable
          title="User's Projects"
          :columns="projectColumns"
          :data="userProjects"
          has-actions
          :loading="loadingProjects"
          emptyMessage="No projects assigned to this user"
        >
          <template #cell-rowNumber="{ value }">
            {{ value }}
          </template>
          
          <template #actions="{ item }">
            <div class="flex space-x-2 justify-end w-full">
              <!-- Unassign Project Button -->
              <button
                @click="unassignProject(item.id)"
                class="inline-flex items-center px-2.5 py-1.5 border border-red-300 shadow-sm text-xs font-medium rounded text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-colors"
              >
                <svg
                  xmlns="http://www.w3.org/2000/svg"
                  class="h-4 w-4 mr-1"
                  fill="none"
                  viewBox="0 0 24 24"
                  stroke="currentColor"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M6 18L18 6M6 6l12 12"
                  />
                </svg>
                Unassign
              </button>
            </div>
          </template>
        </DataTable>
      </div>
    </div>

    <!-- Assign Project Modal -->
    <AssignProjectModal
      :is-open="showAssignProjectModal"
      :user-id="userId"
      :user-name="user.name || 'User'"
      :current-projects="userProjects"
      @close="showAssignProjectModal = false"
      @projects-assigned="handleProjectsAssigned"
    />
  </MainLayout>
</template>

<script>
import { ref, onMounted } from "vue";
import { useRoute } from "vue-router";
import MainLayout from "../../layouts/MainLayout.vue";
import DataTable from "../../components/common/DataTable.vue";
import BackButton from "../../components/common/BackButton.vue";
import AssignProjectModal from "../../components/user/AssignProjectModal.vue";
import userService from "../../services/userService";
import { UnassignProjectDTO } from "../../services/dto/user/UnassignProjectDTO";

export default {
  name: "DetailUserPage",
  components: {
    MainLayout,
    DataTable,
    BackButton,
    AssignProjectModal,
  },
  setup() {
    const route = useRoute();
    const userId = route.params.id;
    
    const user = ref({});
    const loading = ref(true);
    const loadingProjects = ref(true);
    const error = ref(null);
    const userProjects = ref([]);
    const showAssignProjectModal = ref(false);

    const projectColumns = [
      { key: "rowNumber", label: "#" },
      { key: "name", label: "Project Name" },
    ];

    // Fetch user details
    const fetchUserDetails = async () => {
      try {
        loading.value = true;
        const response = await userService.getUserById(userId);
        user.value = response.user || {};
        
        // Get projects if they're included in the response
        if (response.user && response.user.projects) {
          userProjects.value = response.user.projects.map((project, idx) => ({
            ...project,
            rowNumber: idx + 1
          }));
        }
        
        loadingProjects.value = false;
      } catch (err) {
        console.error("Failed to fetch user:", err);
        error.value = "Failed to load user information. Please try again later.";
      } finally {
        loading.value = false;
      }
    };

    const formatDate = (dateString) => {
      if (!dateString) return 'N/A';
      
      const date = new Date(dateString);
      return date.toLocaleString('en-US', {
        year: 'numeric', 
        month: 'short', 
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
      });
    };

    const openAssignProjectModal = () => {
      showAssignProjectModal.value = true;
    };

    const handleProjectsAssigned = async () => {
      // Refresh user data to update the projects list
      try {
        loadingProjects.value = true;
        const response = await userService.getUserById(userId);
        user.value = response.user || {};
        
        // Update the projects list
        if (response.user && response.user.projects) {
          userProjects.value = response.user.projects.map((project, idx) => ({
            ...project,
            rowNumber: idx + 1
          }));
        } else {
          userProjects.value = [];
        }
      } catch (err) {
        console.error('Failed to refresh user data:', err);
        error.value = 'Projects were assigned, but failed to refresh data.';
      } finally {
        loadingProjects.value = false;
      }
    };

    const unassignProject = async (projectId) => {
      if (!confirm(`Are you sure you want to unassign this project?`)) {
        return;
      }

      try {
        loadingProjects.value = true;
        
        // Create DTO with the single project ID in an array
        const unassignProjectDto = new UnassignProjectDTO([projectId]);
        
        // Call the unassign API
        await userService.unassignProjects(userId, unassignProjectDto);
        
        // Refresh user data to update the projects list
        const response = await userService.getUserById(userId);
        user.value = response.user || {};
        
        // Update the projects list
        if (response.user && response.user.projects) {
          userProjects.value = response.user.projects.map((project, idx) => ({
            ...project,
            rowNumber: idx + 1
          }));
        } else {
          userProjects.value = [];
        }
        
        // Show success message
        alert('Project successfully unassigned from user');
      } catch (err) {
        console.error('Failed to unassign project:', err);
        alert('Failed to unassign project. Please try again.');
      } finally {
        loadingProjects.value = false;
      }
    };

    onMounted(fetchUserDetails);

    return {
      user,
      userId,
      loading,
      loadingProjects,
      error,
      userProjects,
      projectColumns,
      formatDate,
      showAssignProjectModal,
      openAssignProjectModal,
      handleProjectsAssigned,
      unassignProject
    };
  },
};
</script>
