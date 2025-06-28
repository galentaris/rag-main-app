<template>
  <MainLayout>
    <div class="p-6">
      <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Project Management</h1>
        
        <!-- Create Project Button -->
        <button
          @click="openCreateModal"
          class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition-colors"
        >
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
          </svg>
          Create Project
        </button>
      </div>

      <!-- Statistics Cards -->
      <div class="mb-6">
        <StatCard
          title="Total Projects"
          :value="totalProjects"
          subtitle="All projects"
          bg-color="bg-blue-600"
        >
          <template #icon>
            <svg
              xmlns="http://www.w3.org/2000/svg"
              class="h-6 w-6"
              fill="none"
              viewBox="0 0 24 24"
              stroke="currentColor"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a2 2 0 012-2h2a2 2 0 012 2v5m-4 0h4"
              />
            </svg>
          </template>
        </StatCard>
      </div>

      <!-- Search Filter -->
      <div class="p-4 bg-white rounded-lg shadow mb-6">
        <div class="flex flex-col md:flex-row md:items-center space-y-4 md:space-y-0 md:space-x-4">
          <!-- Search -->
          <div class="flex-1">
            <label for="search" class="sr-only">Search</label>
            <div class="relative">
              <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                  <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                </svg>
              </div>
              <input
                id="search"
                type="text"
                class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md leading-5 bg-white placeholder-gray-500 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                placeholder="Search by project name..."
                v-model="searchInput"
                @input="handleSearch"
              />
            </div>
          </div>
          
          <!-- Reset button -->
          <div>
            <button 
              type="button" 
              class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
              @click="resetSearch"
            >
              Reset
            </button>
          </div>
        </div>
      </div>

      <!-- Projects DataTable -->
      <DataTable
        title="Projects List"
        :columns="columns"
        :data="filteredProjects"
        has-actions
        :loading="loading"
      >
        <template #cell-rowNumber="{ value }">
          {{ value }}
        </template>

        <template #actions="{ item }">
          <div class="flex space-x-2 justify-end w-full">
            <!-- View Button -->
            <button
              @click="viewProjectDetails(item.id)"
              class="inline-flex items-center px-2.5 py-1.5 border border-blue-300 shadow-sm text-xs font-medium rounded text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors"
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
                  d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"
                />
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"
                />
              </svg>
              View
            </button>

            <!-- Edit Button -->
            <button
              @click="editProject(item.id)"
              class="inline-flex items-center px-2.5 py-1.5 border border-yellow-300 shadow-sm text-xs font-medium rounded text-white bg-yellow-500 hover:bg-yellow-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500 transition-colors"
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
                  d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"
                />
              </svg>
              Edit
            </button>

            <!-- Delete Button -->
            <button
              @click="confirmDeleteProject(item.id)"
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
                  d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
                />
              </svg>
              Delete
            </button>
          </div>
        </template>
      </DataTable>
    </div>
    
    <!-- Create Project Modal -->
    <CreateProjectModal 
      :is-open="isCreateModalOpen" 
      @close="closeCreateModal" 
      @create-success="handleProjectCreated" 
    />
    
    <!-- Edit Project Modal -->
    <EditProjectModal
      :is-open="isEditModalOpen"
      :project="selectedProject"
      @close="closeEditModal"
      @update-success="handleProjectUpdated"
    />
  </MainLayout>
</template>

<script>
import { ref, onMounted, computed } from "vue";
import { useRouter } from "vue-router";
import MainLayout from "../../layouts/MainLayout.vue";
import StatCard from "../../components/common/StatCard.vue";
import DataTable from "../../components/common/DataTable.vue";
import CreateProjectModal from "../../components/project/CreateProjectModal.vue";
import EditProjectModal from "../../components/project/EditProjectModal.vue";
import projectService from "../../services/projectService";

export default {
  name: "ListProjectPage",
  components: {
    MainLayout,
    StatCard,
    DataTable,
    CreateProjectModal,
    EditProjectModal
  },
  setup() {
    const router = useRouter();
    const projects = ref([]);
    const loading = ref(true);
    const searchInput = ref('');
    const isCreateModalOpen = ref(false);
    const isEditModalOpen = ref(false);
    const selectedProject = ref(null);

    const columns = [
      { key: "rowNumber", label: "#" },
      { key: "name", label: "Project Name" },
    ];

    const totalProjects = computed(() => {
      return projects.value.length;
    });

    const filteredProjects = computed(() => {
      let result = projects.value;

      // Apply search filter
      if (searchInput.value) {
        const searchTerm = searchInput.value.toLowerCase();
        result = result.filter(
          (project) => project.name?.toLowerCase().includes(searchTerm)
        );
      }

      return result.map((item, idx) => ({
        ...item,
        rowNumber: idx + 1, // Nomor urut mulai dari 1
      }));
    });

    const fetchProjects = async () => {
      try {
        loading.value = true;
        const response = await projectService.getAllProjects();
        projects.value = response.projects || [];
      } catch (error) {
        console.error("Failed to fetch projects:", error);
      } finally {
        loading.value = false;
      }
    };

    const handleSearch = () => {
      // The filtering is handled by the computed property
    };

    const resetSearch = () => {
      searchInput.value = '';
    };

    const openCreateModal = () => {
      isCreateModalOpen.value = true;
    };

    const closeCreateModal = () => {
      isCreateModalOpen.value = false;
    };

    const handleProjectCreated = async () => {
      // Refresh the project list
      await fetchProjects();
    };

    const createNewProject = () => {
      openCreateModal();
    };

    const viewProjectDetails = (projectId) => {
      router.push(`/admin/projects/${projectId}`);
    };

    const editProject = async (projectId) => {
      try {
        loading.value = true;
        const response = await projectService.getProjectById(projectId);
        selectedProject.value = response.project;
        isEditModalOpen.value = true;
      } catch (error) {
        console.error("Failed to fetch project details:", error);
      } finally {
        loading.value = false;
      }
    };
    
    const closeEditModal = () => {
      isEditModalOpen.value = false;
      selectedProject.value = null;
    };
    
    const handleProjectUpdated = async () => {
      // Refresh the project list
      await fetchProjects();
    };

    const confirmDeleteProject = async (projectId) => {
      if (confirm("Are you sure you want to delete this project?")) {
        try {
          await projectService.deleteProject(projectId);
          await fetchProjects(); // Refresh the list
        } catch (error) {
          console.error("Failed to delete project:", error);
        }
      }
    };

    onMounted(() => {
      fetchProjects();
    });

    return {
      projects,
      loading,
      columns,
      totalProjects,
      filteredProjects,
      searchInput,
      isCreateModalOpen,
      isEditModalOpen,
      selectedProject,
      handleSearch,
      resetSearch,
      createNewProject,
      openCreateModal,
      closeCreateModal,
      handleProjectCreated,
      viewProjectDetails,
      editProject,
      closeEditModal,
      handleProjectUpdated,
      confirmDeleteProject,
    };
  },
};
</script>
