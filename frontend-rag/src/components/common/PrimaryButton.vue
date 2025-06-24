<template>
  <button
    class="px-4 py-2 bg-[#33A1FD] text-white rounded-lg hover:bg-[#2b86d4] transition-colors duration-200 disabled:bg-gray-400 disabled:cursor-not-allowed"
    :disabled="disabled"
    @click="$emit('click')"
  >
    <slot></slot>
  </button>
</template>

<script>
export default {
  name: 'PrimaryButton',
  props: {
    disabled: {
      type: Boolean,
      default: false
    }
  }
}
</script>