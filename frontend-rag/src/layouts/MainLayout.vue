<template>
  <div class="flex min-h-screen bg-gray-50">
    <!-- Sidebar -->
    <Sidebar />
    
    <!-- Main Content -->
    <div 
      class="flex-1 overflow-auto transition-all duration-300"
      :class="{'pl-3': true}"
    >
      <div class="p-4">
        <!-- Content goes here -->
        <slot></slot>
      </div>
    </div>
  </div>
</template>

<script>
import Sidebar from '../components/common/Sidebar.vue'

export default {
  name: 'MainLayout',
  components: {
    Sidebar
  },
  data() {
    return {
      isSidebarCollapsed: false
    }
  },
  mounted() {
    // You can add event bus listening here if you want to sync sidebar state
    // across components
  }
}
</script>