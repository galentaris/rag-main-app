<template>
  <MainLayout>
    <div class="p-6">
      <!-- Back button and header -->
      <div class="flex items-center mb-6">
        <BackButton 
          to="/admin/projects" 
          text="Back" 
          custom-class="mr-4"
        />
        <h1 class="text-2xl font-bold">Project Details</h1>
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
          <p class="mt-2 text-gray-600">Loading project information...</p>
        </div>
      </div>

      <div v-else-if="error" class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-6" role="alert">
        <strong class="font-bold">Error!</strong>
        <span class="block sm:inline"> {{ error }}</span>
      </div>

      <!-- Project information -->
      <div v-else class="bg-white rounded-lg shadow-md p-6 mb-6">
        <div>
          <h2 class="text-xl font-semibold mb-4 text-gray-800 border-b pb-2">Project Information</h2>
          
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="mb-4">
              <p class="text-sm text-gray-500 mb-1">Project Name</p>
              <p class="font-medium">{{ project.name || 'N/A' }}</p>
            </div>
            
            <div class="mb-4">
              <p class="text-sm text-gray-500 mb-1">Created At</p>
              <p class="font-medium">{{ formatDate(project.created_at) }}</p>
            </div>
            
            <div class="mb-4">
              <p class="text-sm text-gray-500 mb-1">Last Updated</p>
              <p class="font-medium">{{ formatDate(project.updated_at) }}</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Users Section -->
      <div class="bg-white rounded-lg shadow-md p-6">
        <!-- Users header with assign user button -->
        <div class="flex justify-between items-center mb-4">
          <h2 class="text-xl font-semibold text-gray-800">Assigned Users</h2>
          <button
            @click="openAssignUserModal"
            class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition-colors"
          >
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
            </svg>
            Assign User
          </button>
        </div>
        
        <!-- Users table -->
        <DataTable
          title="Project's Users"
          :columns="userColumns"
          :data="projectUsers"
          has-actions
          :loading="loadingUsers"
          emptyMessage="No users assigned to this project"
        >
          <template #cell-rowNumber="{ value }">
            {{ value }}
          </template>

          <template #cell-role_name="{ value }">
            <span
              class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium"
              :class="{
                'bg-purple-100 text-purple-800': value === 'Admin',
                'bg-green-100 text-green-800': value === 'PIC Project',
              }"
            >
              {{ value || 'N/A' }}
            </span>
          </template>
          
          <template #actions="{ item }">
            <div class="flex space-x-2 justify-end w-full">
              <!-- Unassign User Button -->
              <button
                @click="unassignUser(item.id)"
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

    <!-- Assign User Modal -->
    <AssignUserModal
      :is-open="showAssignUserModal"
      :project-id="projectId"
      :project-name="project.name || 'Project'"
      :current-users="projectUsers"
      @close="showAssignUserModal = false"
      @users-assigned="handleUsersAssigned"
    />
  </MainLayout>
</template>

<script>
import { ref, onMounted } from "vue";
import { useRoute } from "vue-router";
import MainLayout from "../../layouts/MainLayout.vue";
import DataTable from "../../components/common/DataTable.vue";
import BackButton from "../../components/common/BackButton.vue";
import AssignUserModal from "../../components/project/AssignUserModal.vue";
import projectService from "../../services/projectService";
import { UnassignUserDTO } from "../../services/dto/project/UnassignUserDTO";

export default {
  name: "DetailProjectPage",
  components: {
    MainLayout,
    DataTable,
    BackButton,
    AssignUserModal,
  },
  setup() {
    const route = useRoute();
    const projectId = route.params.id;
    
    const project = ref({});
    const loading = ref(true);
    const loadingUsers = ref(true);
    const error = ref(null);
    const projectUsers = ref([]);
    const showAssignUserModal = ref(false);

    const userColumns = [
      { key: "rowNumber", label: "#" },
      { key: "name", label: "Name" },
      { key: "email", label: "Email" },
      { key: "role_name", label: "Role" },
    ];

    // Fetch project details
    const fetchProjectDetails = async () => {
      try {
        loading.value = true;
        const response = await projectService.getProjectById(projectId);
        project.value = response.project || {};
        
        // Get users if they're included in the response
        if (response.project && response.project.users) {
          projectUsers.value = response.project.users.map((user, idx) => ({
            ...user,
            rowNumber: idx + 1,
            role_name: user.role?.name
          }));
        }
        
        loadingUsers.value = false;
      } catch (err) {
        console.error("Failed to fetch project:", err);
        error.value = "Failed to load project information. Please try again later.";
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

    const openAssignUserModal = () => {
      showAssignUserModal.value = true;
    };

    const handleUsersAssigned = async () => {
      // Refresh project data to update the users list
      try {
        loadingUsers.value = true;
        const response = await projectService.getProjectById(projectId);
        project.value = response.project || {};
        
        // Update the users list
        if (response.project && response.project.users) {
          projectUsers.value = response.project.users.map((user, idx) => ({
            ...user,
            rowNumber: idx + 1
          }));
        } else {
          projectUsers.value = [];
        }
      } catch (err) {
        console.error('Failed to refresh project data:', err);
        error.value = 'Users were assigned, but failed to refresh data.';
      } finally {
        loadingUsers.value = false;
      }
    };

    const unassignUser = async (userId) => {
      if (!confirm(`Are you sure you want to unassign this user?`)) {
        return;
      }

      try {
        loadingUsers.value = true;
        
        // Create DTO with the single user ID in an array
        const unassignUserDto = new UnassignUserDTO([userId]);
        
        // Call the unassign API
        await projectService.unassignUsers(projectId, unassignUserDto);
        
        // Refresh project data to update the users list
        const response = await projectService.getProjectById(projectId);
        project.value = response.project || {};
        
        // Update the users list
        if (response.project && response.project.users) {
          projectUsers.value = response.project.users.map((user, idx) => ({
            ...user,
            rowNumber: idx + 1
          }));
        } else {
          projectUsers.value = [];
        }
        
        // Show success message
        alert('User successfully unassigned from project');
      } catch (err) {
        console.error('Failed to unassign user:', err);
        alert('Failed to unassign user. Please try again.');
      } finally {
        loadingUsers.value = false;
      }
    };

    onMounted(fetchProjectDetails);

    return {
      project,
      projectId,
      loading,
      loadingUsers,
      error,
      projectUsers,
      userColumns,
      formatDate,
      showAssignUserModal,
      openAssignUserModal,
      handleUsersAssigned,
      unassignUser
    };
  },
};
</script>
