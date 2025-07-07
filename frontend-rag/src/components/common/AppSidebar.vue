<template>
  <div class="sidebar-wrapper relative">
    <!-- Overlay untuk Mobile -->
    <div 
      v-if="!isCollapsed && isMobileView" 
      class="fixed inset-0 bg-black bg-opacity-50 z-40 lg:hidden"
      @click="isCollapsed = true"
    ></div>

    <!-- Main Sidebar -->
    <aside 
      :class=" [
        'bg-blue-800 text-white transition-all duration-300 ease-in-out min-h-screen z-50',
        isCollapsed ? (isMobileView ? '-translate-x-full' : 'w-16') : 'w-64',
        isMobileView ? 'fixed left-0 top-0' : 'lg:sticky lg:top-0 lg:h-screen'
      ]"
    >
      <!-- Logo Section -->
      <div class="p-4 flex items-center justify-between">
        <h2 class="font-bold text-xl" :class="{ 'hidden': isCollapsed && !isMobileView }">TeraMedik</h2>
        <button 
          @click="toggleSidebar"
          class="hidden lg:block text-white p-1 rounded focus:outline-none"
        >
          <svg v-if="!isCollapsed" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7" />
          </svg>
          <svg v-else xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7" />
          </svg>
        </button>
      </div>

      <!-- Navigation Menu -->
      <nav class="mt-8">
        <ul class="space-y-2 px-2">
          <!-- Dashboard Link - For All -->
          <li>
            <router-link 
              to="/" 
              class="flex items-center p-3 rounded-lg hover:bg-blue-700 transition-colors"
              :class="{ 'justify-center': isCollapsed && !isMobileView }"
              @click="isMobileView && (isCollapsed = true)"
            >
              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
              </svg>
              <span v-if="!isCollapsed || isMobileView" class="ml-3">Dashboard</span>
            </router-link>
          </li>

          <!-- Chatbot Link - For All Users -->
          <li v-if="userRole === 'User'">
            <router-link 
              to="/chatbot" 
              class="flex items-center p-3 rounded-lg hover:bg-blue-700 transition-colors"
              :class="{ 'justify-center': isCollapsed && !isMobileView }"
              @click="isMobileView && (isCollapsed = true)"
            >
              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
              </svg>
              <span v-if="!isCollapsed || isMobileView" class="ml-3">Helpdesk AI</span>
            </router-link>
          </li>

          <!-- Admin Link -->
          <li v-if="userRole === 'Admin'">
            <router-link 
              to="/admin/users" 
              class="flex items-center p-3 rounded-lg hover:bg-blue-700 transition-colors"
              :class="{ 'justify-center': isCollapsed && !isMobileView }"
              @click="isMobileView && (isCollapsed = true)"
            >
              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
              </svg>
              <span v-if="!isCollapsed || isMobileView" class="ml-3">Manage Users</span>
            </router-link>
          </li>

          <!-- Add Project Management Link for Admin -->
          <li v-if="userRole === 'Admin'">
            <router-link 
              to="/admin/projects" 
              class="flex items-center p-3 rounded-lg hover:bg-blue-700 transition-colors"
              :class="{ 'justify-center': isCollapsed && !isMobileView }"
              @click="isMobileView && (isCollapsed = true)"
            >
              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a2 2 0 012-2h2a2 2 0 012 2v5m-4 0h4" />
              </svg>
              <span v-if="!isCollapsed || isMobileView" class="ml-3">Manage Projects</span>
            </router-link>
          </li>

          <!-- Knowledge Management Link - For PIC Project and Admin -->
          <li v-if="userRole === 'PIC Project' || userRole === 'Admin'">
            <router-link 
              to="/knowledge" 
              class="flex items-center p-3 rounded-lg hover:bg-blue-700 transition-colors"
              :class="{ 'justify-center': isCollapsed && !isMobileView }"
              @click="isMobileView && (isCollapsed = true)"
            >
              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
              </svg>
              <span v-if="!isCollapsed || isMobileView" class="ml-3">Manage Knowledge</span>
            </router-link>
          </li>
        </ul>
      </nav>
      
      <!-- User Profile & Logout Section -->
      <div class="absolute bottom-0 left-0 right-0 py-4">
        <div v-if="!isCollapsed || isMobileView" class="mb-4 px-3 relative">
          <!-- User info with click and hover effect -->
          <div 
            class="flex items-center p-2 rounded-lg hover:bg-blue-700 transition-colors cursor-pointer"
            @click="toggleProfileMenu"
          >
            <div class="flex-shrink-0">
              <div class="h-8 w-8 rounded-full bg-blue-600 flex items-center justify-center">
                <span class="text-sm font-bold">{{ userInitials }}</span>
              </div>
            </div>
            <div class="ml-3">
              <p class="text-sm font-medium">{{ userName }}</p>
              <p class="text-xs text-blue-300">{{ userRole }}</p>
            </div>
          </div>
          
          <!-- Profile dropdown menu - fixed position -->
          <div 
            v-if="showProfileMenu" 
            class="absolute left-0 bottom-full mb-2 w-full bg-blue-700 rounded-md shadow-lg overflow-hidden z-50"
          >
            <div class="py-1">
              <router-link 
                to="/profile" 
                class="block px-4 py-2 text-sm text-white hover:bg-blue-600"
                @click="closeProfileMenu"
              >
                <div class="flex items-center">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                  </svg>
                  View Profile
                </div>
              </router-link>
            </div>
          </div>
        </div>

        <button 
          @click="handleLogout"
          class="flex items-center p-4 rounded-lg hover:bg-red-700 transition-colors"
          :class="[
            isCollapsed && !isMobileView ? 'w-16 justify-center mx-auto' : 'w-full',
          ]"
          :disabled="isLoggingOut"
        >
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
          </svg>
          <span v-if="!isCollapsed || isMobileView" class="ml-3">
            {{ isLoggingOut ? 'Logging out...' : 'Logout' }}
          </span>
        </button>
      </div>
    </aside>
  </div>
</template>

<script>
import authService from '../../services/authService'
import profileService from '../../services/profileService'

export default {
  name: 'AppSidebar',
  data() {
    return {
      isCollapsed: false,
      isMobileView: false,
      isLoggingOut: false,
      userRole: authService.getUserRole() || 'Unknown',
      userName: 'Loading...',
      windowWidth: window.innerWidth,
      showProfileMenu: false
    }
  },
  async created() {
    try {
      const profileApi = await profileService.getProfile()
      const name = profileApi.user.name || 'Unknown User'
      this.userName = name
    } catch (error) {
      console.error('Failed to load user name:', error)
      this.userName = 'Unknown User'
    }
    
    // Check initial window size
    this.checkWindowSize()
    
    // Add resize listener
    window.addEventListener('resize', this.checkWindowSize)
  },
  beforeUnmount() {
    // Remove resize listener when component is destroyed
    window.removeEventListener('resize', this.checkWindowSize)
  },
  computed: {
    userInitials() {
      return this.userName.split(' ')
        .map(n => n[0])
        .join('')
        .toUpperCase();
    }
  },
  methods: {
    checkWindowSize() {
      this.windowWidth = window.innerWidth
      this.isMobileView = window.innerWidth < 1024 // lg breakpoint
      
      // Auto collapse on mobile
      if (this.isMobileView) {
        this.isCollapsed = true
      }
    },
    toggleSidebar() {
      this.isCollapsed = !this.isCollapsed
      this.$emit('toggle-sidebar', this.isCollapsed)
    },
    toggleProfileMenu() {
      this.showProfileMenu = !this.showProfileMenu;
    },
    closeProfileMenu() {
      this.showProfileMenu = false;
    },
    async handleLogout() {
      try {
        this.isLoggingOut = true
        await authService.logout()
        this.$router.push('/login')
      } catch (error) {
        console.error('Logout failed:', error)
      } finally {
        this.isLoggingOut = false
      }
    }
  }
}
</script>