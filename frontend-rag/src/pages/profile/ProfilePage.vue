<template>
  <MainLayout>
    <div class="p-6">
      <h1 class="text-2xl font-bold mb-6">My Profile</h1>

      <!-- Loading state -->
      <div v-if="loading" class="bg-white rounded-lg shadow-md p-8 mb-6 flex justify-center">
        <div class="text-center">
          <div class="spinner-border text-blue-600" role="status">
            <svg class="animate-spin h-10 w-10 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
          </div>
          <p class="mt-2 text-gray-600">Loading profile information...</p>
        </div>
      </div>

      <div v-else-if="error" class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-6" role="alert">
        <strong class="font-bold">Error!</strong>
        <span class="block sm:inline"> {{ error }}</span>
      </div>

      <!-- User information -->
      <div v-else class="bg-white rounded-lg shadow-md p-6 mb-6">
        <div class="flex items-center justify-center mb-6">
          <div class="h-24 w-24 rounded-full bg-blue-600 flex items-center justify-center">
            <span class="text-3xl font-bold text-white">{{ userInitials }}</span>
          </div>
        </div>
        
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
    </div>
  </MainLayout>
</template>

<script>
import { ref, onMounted, computed } from "vue";
import MainLayout from "../../layouts/MainLayout.vue";
import profileService from "../../services/profileService";

export default {
  name: "ProfilePage",
  components: {
    MainLayout,
  },
  setup() {
    const user = ref({});
    const loading = ref(true);
    const loadingProjects = ref(true);
    const error = ref(null);
    const userProjects = ref([]);

    const projectColumns = [
      { key: "rowNumber", label: "#" },
      { key: "name", label: "Project Name" },
    ];

    // Calculate initials from user name
    const userInitials = computed(() => {
      if (!user.value.name) return 'U';
      return user.value.name
        .split(' ')
        .map(n => n[0])
        .join('')
        .toUpperCase();
    });

    // Fetch user profile
    const fetchUserProfile = async () => {
      try {
        loading.value = true;
        loadingProjects.value = true;
        
        const response = await profileService.getProfile();
        user.value = response.user || {};
        
        // Process projects if available
        if (response.user && response.user.projects) {
          userProjects.value = response.user.projects.map((project, idx) => ({
            ...project,
            rowNumber: idx + 1
          }));
        } else {
          userProjects.value = [];
        }
        
      } catch (err) {
        console.error("Failed to fetch profile:", err);
        error.value = "Failed to load profile information. Please try again later.";
      } finally {
        loading.value = false;
        loadingProjects.value = false;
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

    onMounted(fetchUserProfile);

    return {
      user,
      loading,
      loadingProjects,
      error,
      userProjects,
      projectColumns,
      formatDate,
      userInitials
    };
  },
};
</script>
