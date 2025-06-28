<template>
  <MainLayout>
    <div class="p-6">
      <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Project Knowledge Management</h1>
      </div>

      <!-- Statistics Cards -->
      <div class="mb-6">
        <StatCard
          title="Total Projects"
          :value="totalProjects"
          subtitle="Your assigned projects"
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
        title="Your Projects"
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
            <!-- View Knowledge Button -->
            <button
              @click="viewProjectKnowledge(item.id)"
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
                  d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"
                />
              </svg>
              View Knowledge
            </button>
          </div>
        </template>
      </DataTable>
    </div>
  </MainLayout>
</template>

<script>
import { ref, onMounted, computed } from "vue";
import { useRouter } from "vue-router";
import MainLayout from "../../layouts/MainLayout.vue";
import StatCard from "../../components/common/StatCard.vue";
import DataTable from "../../components/common/DataTable.vue";
import projectService from "../../services/projectService";

export default {
  name: "ListKnowledgePIC",
  components: {
    MainLayout,
    StatCard,
    DataTable
  },
  setup() {
    const router = useRouter();
    const projects = ref([]);
    const loading = ref(true);
    const searchInput = ref('');

    const columns = [
      { key: "rowNumber", label: "#" },
      { key: "name", label: "Project Name" }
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
        rowNumber: idx + 1
      }));
    });

    const fetchUserProjects = async () => {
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
      // Filtering is handled by the computed property
    };

    const resetSearch = () => {
      searchInput.value = '';
    };

    const viewProjectKnowledge = (projectId) => {
      router.push(`/projects/${projectId}/knowledge`);
    };

    onMounted(() => {
      fetchUserProjects();
    });

    return {
      projects,
      loading,
      columns,
      totalProjects,
      filteredProjects,
      searchInput,
      handleSearch,
      resetSearch,
      viewProjectKnowledge
    };
  },
};
</script>
