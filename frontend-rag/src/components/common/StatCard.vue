<template>
  <div class="bg-white rounded-lg shadow-md p-6 flex flex-col">
    <h3 class="text-lg font-medium text-gray-700 mb-2">{{ title }}</h3>
    <div class="flex items-center">
      <div class="flex-shrink-0">
        <div class="h-12 w-12 rounded-lg" :class="bgColor">
          <div class="h-full w-full flex items-center justify-center">
            <span class="text-white">
              <slot name="icon"></slot>
            </span>
          </div>
        </div>
      </div>
      <div class="ml-4">
        <div class="text-3xl font-bold">{{ value }}</div>
        <div class="text-sm text-gray-500">{{ subtitle }}</div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: "StatCard",
  props: {
    title: {
      type: String,
      required: true,
    },
    value: {
      type: [Number, String],
      required: true,
    },
    subtitle: {
      type: String,
      default: "",
    },
    bgColor: {
      type: String,
      default: "bg-blue-600",
    },
  },
};
</script>