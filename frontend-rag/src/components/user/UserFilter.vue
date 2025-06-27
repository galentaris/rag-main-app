<template>
  <div class="p-4 bg-white rounded-lg shadow mb-6 z-10">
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
            placeholder="Search by name, email..."
            v-model="searchInput"
            @input="handleSearch"
          />
        </div>
      </div>
      
      <!-- Role filter -->
      <div class="w-full md:w-48">
        <label for="role-filter" class="sr-only">Filter by role</label>
        <select
          id="role-filter"
          class="block w-full pl-3 pr-10 py-2 text-base border border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md"
          v-model="roleFilter"
          @change="handleRoleFilter"
        >
          <option value="">All Roles</option>
          <option value="Admin">Admin</option>
          <option value="PIC Project">PIC Project</option>
        </select>
      </div>
      
      <!-- Reset button -->
      <div>
        <button 
          type="button" 
          class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
          @click="resetFilters"
        >
          Reset
        </button>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'UserFilter',
  data() {
    return {
      searchInput: '',
      roleFilter: ''
    }
  },
  methods: {
    handleSearch() {
      this.$emit('filter-change', {
        search: this.searchInput,
        role: this.roleFilter
      });
    },
    handleRoleFilter() {
      this.$emit('filter-change', {
        search: this.searchInput,
        role: this.roleFilter
      });
    },
    resetFilters() {
      this.searchInput = '';
      this.roleFilter = '';
      this.$emit('filter-change', {
        search: '',
        role: ''
      });
    }
  }
}
</script>