<template>
  <div class="flex min-h-screen bg-gray-50">
    <!-- Sidebar -->
    <AppSidebar ref="sidebar" @toggle-sidebar="handleToggleSidebar" />

    <!-- Mobile Toggle Button (Fixed position) -->
    <button 
      @click="toggleMobileSidebar" 
      class="lg:hidden fixed top-4 left-4 z-50 bg-blue-600 text-white p-2 rounded-md"
    >
      <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
      </svg>
    </button>
    
    <!-- Main Content -->
    <div 
      class="flex-1 overflow-auto transition-all duration-300"
    >
      <!-- Add padding left on mobile to prevent content being hidden by toggle button -->
      <div class="lg:p-4 p-4 pt-16 lg:pt-4">
        <!-- App header for mobile - Replace TeraMedik logo that would be hidden by button -->
        <div class="lg:hidden mb-4 flex justify-center">
          <h1 class="text-xl font-bold text-blue-800">TeraMedik</h1>
        </div>
        
        <!-- Content goes here -->
        <slot></slot>
      </div>
    </div>
  </div>
</template>

<script>
import AppSidebar from '../components/common/AppSidebar.vue'

export default {
  name: 'MainLayout',
  components: {
    AppSidebar
  },
  data() {
    return {
      isSidebarCollapsed: false
    }
  },
  methods: {
    handleToggleSidebar(collapsed) {
      this.isSidebarCollapsed = collapsed
    },    toggleMobileSidebar() {
      // Use ref to access sidebar component
      if (this.$refs.sidebar) {
        this.$refs.sidebar.isCollapsed = !this.$refs.sidebar.isCollapsed
      }
    }
  }
}
</script>