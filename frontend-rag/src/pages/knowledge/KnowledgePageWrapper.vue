<template>
  <component :is="knowledgeComponent"></component>
</template>

<script>
import { computed, defineComponent } from 'vue';
import ListKnowledgeAdmin from './ListKnowledgeAdmin.vue';
import ListKnowledgePIC from './ListKnowledgePIC.vue';
import authService from '../../services/authService';

export default defineComponent({
  name: 'KnowledgePageWrapper',
  components: {
    ListKnowledgeAdmin,
    ListKnowledgePIC
  },
  setup() {
    const knowledgeComponent = computed(() => {
      const userRole = authService.getUserRole();
      return userRole === 'Admin' ? 'ListKnowledgeAdmin' : 'ListKnowledgePIC';
    });
    
    return {
      knowledgeComponent
    };
  }
});
</script>
