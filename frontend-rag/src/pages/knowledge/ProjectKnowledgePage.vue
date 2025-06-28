<template>
  <MainLayout>
    <div class="p-6">
      <!-- Back button and header -->
      <div class="flex items-center mb-6">
        <BackButton 
          to="/knowledge" 
          text="Back" 
          custom-class="mr-4"
        />
        <h1 class="text-2xl font-bold">Project Knowledge: {{ projectName }}</h1>
      </div>
      
      <div class="flex justify-between items-center mb-6">
        <div></div>
        <!-- Create Knowledge Button -->
        <button
          @click="openCreateModal"
          class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition-colors"
        >
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
          </svg>
          Add Knowledge
        </button>
      </div>

      <!-- Statistics Cards -->
      <div class="mb-6">
        <StatCard
          title="Knowledge Entries"
          :value="totalKnowledge"
          :subtitle="'Knowledge for ' + projectName"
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
                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"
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
                placeholder="Search by title or content..."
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

      <!-- Loading state -->
      <div v-if="loading" class="bg-white rounded-lg shadow p-6 flex justify-center">
        <div class="text-center">
          <div class="spinner-border text-blue-600" role="status">
            <svg class="animate-spin h-8 w-8 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
          </div>
          <p class="mt-2 text-gray-600">Loading knowledge entries...</p>
        </div>
      </div>

      <!-- No knowledge found message -->
      <div v-else-if="filteredKnowledge.length === 0" class="bg-white rounded-lg shadow p-6 text-center">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto text-gray-400 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <h3 class="text-lg font-medium text-gray-900">No Knowledge Entries Found</h3>
        <p class="mt-2 text-gray-600">
          This project doesn't have any knowledge entries yet or your search didn't match any entries.
        </p>
        <button 
          @click="resetSearch"
          class="mt-4 inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
        >
          Reset Search
        </button>
      </div>

      <!-- Knowledge DataTable -->
      <DataTable
        v-else
        title="Knowledge Entries"
        :columns="columns"
        :data="filteredKnowledge"
        has-actions
        :loading="false"
      >
        <template #cell-rowNumber="{ value }">
          {{ value }}
        </template>

        <template #cell-content="{ value }">
          <div class="line-clamp-2 max-w-md">{{ value }}</div>
        </template>

        <template #cell-type="{ value }">
          <span
            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium"
            :class="{
              'bg-blue-100 text-blue-800': value === 'Documentation',
              'bg-purple-100 text-purple-800': value === 'FAQ',
              'bg-green-100 text-green-800': value === 'Tutorial',
              'bg-yellow-100 text-yellow-800': value === 'Troubleshooting',
              'bg-gray-100 text-gray-800': !['Documentation', 'FAQ', 'Tutorial', 'Troubleshooting'].includes(value)
            }"
          >
            {{ value }}
          </span>
        </template>

        <template #actions="{ item }">
          <div class="flex space-x-2 justify-end w-full">
            <!-- View Button -->
            <button
              @click="viewKnowledgeDetails(item.id)"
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
              @click="editKnowledge(item.id)"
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
              @click="confirmDeleteKnowledge(item.id)"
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
    
    <!-- Add Create Knowledge Modal -->
    <CreateKnowledgeModal 
      :is-open="isCreateModalOpen" 
      :project-id="projectId"
      @close="closeCreateModal" 
      @create-success="handleKnowledgeCreated" 
    />
    
    <!-- Edit Knowledge Modal -->
    <EditKnowledgeModal
      :is-open="isEditModalOpen"
      :knowledge="selectedKnowledge"
      @close="closeEditModal"
      @update-success="handleKnowledgeUpdated"
    />
  </MainLayout>
</template>

<script>
import { ref, onMounted, computed } from "vue";
import { useRoute, useRouter } from "vue-router";
import MainLayout from "../../layouts/MainLayout.vue";
import StatCard from "../../components/common/StatCard.vue";
import DataTable from "../../components/common/DataTable.vue";
import BackButton from "../../components/common/BackButton.vue";
import CreateKnowledgeModal from "../../components/knowledge/CreateKnowledgeModal.vue";
import EditKnowledgeModal from "../../components/knowledge/EditKnowledgeModal.vue";
import knowledgeService from "../../services/knowledgeService";
import projectService from "../../services/projectService";

export default {
  name: "ProjectKnowledgePage",
  components: {
    MainLayout,
    StatCard,
    DataTable,
    BackButton,
    CreateKnowledgeModal,
    EditKnowledgeModal
  },
  setup() {
    const route = useRoute();
    const router = useRouter();
    const projectId = route.params.id;
    const knowledgeList = ref([]);
    const loading = ref(true);
    const searchInput = ref('');
    const projectName = ref('Project');
    const isCreateModalOpen = ref(false);
    const isEditModalOpen = ref(false);
    const selectedKnowledge = ref(null);

    const columns = [
      { key: "rowNumber", label: "#" },
      { key: "title", label: "Title" },
      { key: "content", label: "Content" },
      { key: "type", label: "Type" }
    ];

    const totalKnowledge = computed(() => {
      return knowledgeList.value.length;
    });

    const filteredKnowledge = computed(() => {
      let result = knowledgeList.value;

      // Apply search filter
      if (searchInput.value) {
        const searchTerm = searchInput.value.toLowerCase();
        result = result.filter(
          (item) => 
            item.title?.toLowerCase().includes(searchTerm) || 
            item.content?.toLowerCase().includes(searchTerm)
        );
      }

      return result.map((item, idx) => ({
        ...item,
        rowNumber: idx + 1
      }));
    });

    const fetchProjectDetails = async () => {
      try {
        const response = await projectService.getProjectById(projectId);
        if (response.project) {
          projectName.value = response.project.name || 'Project';
        }
      } catch (error) {
        console.error("Failed to fetch project details:", error);
      }
    };

    const fetchProjectKnowledge = async () => {
      try {
        loading.value = true;
        const response = await knowledgeService.getKnowledgesByProject(projectId);
        knowledgeList.value = response.knowledge || [];
      } catch (error) {
        console.error("Failed to fetch knowledge:", error);
      } finally {
        loading.value = false;
      }
    };

    const handleSearch = () => {
      // Filtering is handled by the computed property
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

    const handleKnowledgeCreated = async () => {
      await fetchProjectKnowledge(); // Refresh the list
    };

    const viewKnowledgeDetails = (id) => {
      router.push(`/projects/${projectId}/knowledge/${id}`);
    };

    const editKnowledge = async (id) => {
      try {
        loading.value = true;
        const response = await knowledgeService.getKnowledgeById(id);
        selectedKnowledge.value = response.knowledge;
        isEditModalOpen.value = true;
      } catch (error) {
        console.error("Failed to fetch knowledge details:", error);
      } finally {
        loading.value = false;
      }
    };
    
    const closeEditModal = () => {
      isEditModalOpen.value = false;
      selectedKnowledge.value = null;
    };
    
    const handleKnowledgeUpdated = async () => {
      await fetchProjectKnowledge(); // Refresh the list
    };

    const confirmDeleteKnowledge = async (id) => {
      if (confirm("Are you sure you want to delete this knowledge entry?")) {
        try {
          await knowledgeService.deleteKnowledge(id);
          await fetchProjectKnowledge(); // Refresh the list
        } catch (error) {
          console.error("Failed to delete knowledge:", error);
        }
      }
    };

    onMounted(() => {
      fetchProjectDetails();
      fetchProjectKnowledge();
    });

    return {
      projectId,
      projectName,
      knowledgeList,
      loading,
      columns,
      totalKnowledge,
      filteredKnowledge,
      searchInput,
      isCreateModalOpen,
      isEditModalOpen,
      selectedKnowledge,
      handleSearch,
      resetSearch,
      openCreateModal,
      closeCreateModal,
      handleKnowledgeCreated,
      viewKnowledgeDetails,
      editKnowledge,
      closeEditModal,
      handleKnowledgeUpdated,
      confirmDeleteKnowledge,
    };
  },
};
</script>
