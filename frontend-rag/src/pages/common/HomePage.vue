<template>
  <MainLayout>
    <div class="p-6">
      <h1 class="text-2xl font-bold mb-6">Dashboard</h1>
      
      <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-semibold mb-4">Welcome to TeraMedik</h2>
        <p class="text-gray-600">
          Select an option from the sidebar to begin working.
        </p>
      </div>
    </div>
  </MainLayout>
</template>

<script>
import MainLayout from '../../layouts/MainLayout.vue'

export default {
  name: 'HomePage',
  components: {
    MainLayout
  }
}
</script>