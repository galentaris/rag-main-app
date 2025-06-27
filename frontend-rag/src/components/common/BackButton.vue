<template>
  <button
    @click="goBack"
    class="inline-flex items-center px-3 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors"
    :class="customClass"
  >
    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
    </svg>
    {{ text }}
  </button>
</template>

<script>
import { useRouter } from 'vue-router'

export default {
  name: 'BackButton',
  props: {
    to: {
      type: [String, Object],
      default: null
    },
    text: {
      type: String,
      default: 'Back'
    },
    customClass: {
      type: String,
      default: ''
    }
  },
  setup(props) {
    const router = useRouter()
    
    const goBack = () => {
      if (props.to) {
        router.push(props.to)
      } else {
        router.back()
      }
    }
    
    return {
      goBack
    }
  }
}
</script>
