<template>
  <div class="overflow-hidden bg-white rounded-lg shadow">
    <div v-if="showHeader" class="border-b border-gray-200 p-4 flex justify-between items-center">
      <h2 class="text-lg font-medium text-gray-900">{{ title }}</h2>
      <slot name="header-actions"></slot>
    </div>
    
    <!-- Table -->
    <div class="overflow-x-auto">
      <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
          <tr>
            <th 
              v-for="column in columns" 
              :key="column.key"
              scope="col" 
              class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
            >
              {{ column.label }}
            </th>
            <th v-if="hasActions" scope="col" class="relative px-6 py-3">
              <span class="sr-only">Actions</span>
            </th>
          </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
          <tr 
            v-for="(item, index) in data" 
            :key="getItemKey(item, index)"
            class="hover:bg-gray-50"
          >
            <td 
              v-for="column in columns" 
              :key="`${getItemKey(item, index)}-${column.key}`"
              class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"
            >
              <slot :name="`cell-${column.key}`" :item="item" :value="getValue(item, column.key)">
                {{ getValue(item, column.key) }}
              </slot>
            </td>
            <td v-if="hasActions" class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
              <slot name="actions" :item="item" :index="index"></slot>
            </td>
          </tr>
          
          <!-- Empty state -->
          <tr v-if="data.length === 0">
            <td :colspan="columns.length + (hasActions ? 1 : 0)" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">
              {{ emptyMessage }}
            </td>
          </tr>
        </tbody>
      </table>
    </div>
    
    <!-- Pagination if needed -->
    <div v-if="showPagination" class="bg-white px-4 py-3 flex items-center justify-between border-t border-gray-200 sm:px-6">
      <slot name="pagination"></slot>
    </div>
  </div>
</template>

<script>
export default {
  name: "DataTable",
  props: {
    title: {
      type: String,
      default: "",
    },
    columns: {
      type: Array,
      required: true,
    },
    data: {
      type: Array,
      required: true,
    },
    keyField: {
      type: String,
      default: "id",
    },
    hasActions: {
      type: Boolean,
      default: false,
    },
    showHeader: {
      type: Boolean,
      default: true,
    },
    showPagination: {
      type: Boolean,
      default: false,
    },
    emptyMessage: {
      type: String,
      default: "No data available",
    },
  },
  methods: {
    getItemKey(item, index) {
      return item[this.keyField] || index;
    },
    getValue(item, key) {
      // Handle nested properties like 'user.role.name'
      return key.split('.').reduce((o, i) => (o ? o[i] : null), item);
    },
  },
};
</script>