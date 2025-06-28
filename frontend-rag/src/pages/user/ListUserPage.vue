<template>
  <MainLayout>
    <div class="p-6">
      <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">User Management</h1>
        
        <!-- Create Account Button -->
        <button
          @click="openCreateModal"
          class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition-colors"
        >
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
          </svg>
          Create Account
        </button>
      </div>


      <!-- Statistics Cards -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <StatCard
          title="Total Users"
          :value="userStats.total || 0"
          subtitle="All registered users"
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
                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"
              />
            </svg>
          </template>
        </StatCard>

        <StatCard
          title="Admin Users"
          :value="userStats.admin || 0"
          subtitle="Admin role"
          bg-color="bg-purple-600"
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
                d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z"
              />
            </svg>
          </template>
        </StatCard>

        <StatCard
          title="PIC Project"
          :value="userStats.pic || 0"
          subtitle="PIC Project role"
          bg-color="bg-green-600"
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
                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"
              />
            </svg>
          </template>
        </StatCard>
      </div>

      <!-- Filters -->
      <UserFilter @filter-change="handleFilterChange" />

      <!-- User DataTable -->
      <DataTable
        title="Users List"
        :columns="columns"
        :data="filteredUsers"
        has-actions
        :loading="loading"
      >
        <template #cell-index="{ index }">
          {{ index + 1 }}
        </template>

        <template #cell-role="{ value }">
          <span
            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium"
            :class="{
              'bg-purple-100 text-purple-800': value === 'Admin',
              'bg-green-100 text-green-800': value === 'PIC Project',
            }"
          >
            {{ value }}
          </span>
        </template>

        <template #actions="{ item }">
          <div class="flex space-x-2 justify-end w-full">
            <!-- View Button -->
            <button
              @click="viewUserDetails(item.id)"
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
              @click="openEditModal(item)"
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
              @click="confirmDeleteUser(item.id)"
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

    <!-- User Edit Modal -->
    <EditUserModal 
      :is-open="isEditModalOpen" 
      :user="selectedUser"
      @close="closeEditModal"
      @update-success="handleUpdateSuccess"
    />

    <!-- User Create Modal -->
    <CreateUserModal
      :is-open="isCreateModalOpen"
      @close="closeCreateModal"
      @create-success="handleCreateSuccess"
    />
  </MainLayout>
</template>

<script>
import { ref, onMounted, computed } from "vue";
import { useRouter } from "vue-router";
import MainLayout from "../../layouts/MainLayout.vue";
import StatCard from "../../components/common/StatCard.vue";
import DataTable from "../../components/common/DataTable.vue";
import UserFilter from "../../components/user/UserFilter.vue";
import EditUserModal from "../../components/user/EditUserModal.vue";
import CreateUserModal from "../../components/user/CreateUserModal.vue";
import userService from "../../services/userService";

export default {
  name: "ListUserPage",
  components: {
    MainLayout,
    StatCard,
    DataTable,
    UserFilter,
    EditUserModal,
    CreateUserModal,
  },
  setup() {
    const router = useRouter();
    const users = ref([]);
    const loading = ref(true);
    const filters = ref({
      search: "",
      role: "",
    });
    
    // Modal state
    const isEditModalOpen = ref(false);
    const isCreateModalOpen = ref(false);
    const selectedUser = ref(null);

    const columns = [
      { key: "rowNumber", label: "#" },
      { key: "name", label: "Name" },
      { key: "email", label: "Email" },
      { key: "role.name", label: "Role" },
    ];

    const userStats = computed(() => {
      console.log("user: ", users.value);
      return {
        total: users.value.length,
        admin: users.value.filter((user) => user.role?.name === "Admin").length,
        pic: users.value.filter((user) => user.role?.name === "PIC Project")
          .length,
      };
    });

    const filteredUsers = computed(() => {
      let result = users.value;

      // Apply search filter
      if (filters.value.search) {
        const searchTerm = filters.value.search.toLowerCase();
        result = result.filter(
          (user) =>
            user.name?.toLowerCase().includes(searchTerm) ||
            user.email?.toLowerCase().includes(searchTerm)
        );
      }

      // Apply role filter
      if (filters.value.role) {
        result = result.filter(
          (user) => user.role?.name === filters.value.role
        );
      }

      return result.map((item, idx) => ({
        ...item,
        rowNumber: idx + 1, // Nomor urut mulai dari 1
      }));
    });

    const fetchUsers = async () => {
      try {
        loading.value = true;
        const response = await userService.getAllUsers();
        users.value = response.user || [];
      } catch (error) {
        console.error("Failed to fetch users:", error);
      } finally {
        loading.value = false;
      }
    };

    const handleFilterChange = (newFilters) => {
      filters.value = newFilters;
    };

    const viewUserDetails = (userId) => {
      router.push(`/admin/users/${userId}`);
    };

    // Modal methods
    const openEditModal = (user) => {
      selectedUser.value = user;
      isEditModalOpen.value = true;
    };

    const closeEditModal = () => {
      isEditModalOpen.value = false;
      selectedUser.value = null;
    };

    const openCreateModal = () => {
      isCreateModalOpen.value = true;
    };

    const closeCreateModal = () => {
      isCreateModalOpen.value = false;
    };

    const handleUpdateSuccess = async () => {
      await fetchUsers(); // Refresh the user list
    };

    const handleCreateSuccess = async () => {
      await fetchUsers(); // Refresh the user list
    };

    const confirmDeleteUser = async (userId) => {
      if (confirm("Are you sure you want to delete this user?")) {
        try {
          await userService.deleteUser(userId);
          await fetchUsers(); // Refresh the list
        } catch (error) {
          console.error("Failed to delete user:", error);
        }
      }
    };

    onMounted(() => {
      fetchUsers();
    });

    return {
      users,
      loading,
      columns,
      userStats,
      filteredUsers,
      handleFilterChange,
      viewUserDetails,
      confirmDeleteUser,
      // Modal related
      isEditModalOpen,
      isCreateModalOpen,
      selectedUser,
      openEditModal,
      closeEditModal,
      openCreateModal,
      closeCreateModal,
      handleUpdateSuccess,
      handleCreateSuccess
    };
  },
};
</script>
