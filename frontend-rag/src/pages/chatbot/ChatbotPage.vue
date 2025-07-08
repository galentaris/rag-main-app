<template>
  <MainLayout>
    <div class="h-full flex flex-col p-4">
      <!-- Header -->
      <div class="flex justify-between items-center mb-4 p-2">
        <h1 class="text-2xl font-bold">TeraMedik Helpdesk</h1>
        
        <!-- Project selector -->
        <div class="w-64">
          <select
            v-model="selectedProjectId"
            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
            :disabled="loading"
          >
            <option value="">Select a project</option>
            <option v-for="project in projects" :key="project.id" :value="project.id">
              {{ project.name }}
            </option>
          </select>
        </div>
      </div>
      
      <!-- Chat container -->
      <div class="flex-grow bg-white rounded-lg shadow-md flex flex-col">
        <!-- Messages area -->
        <div
          ref="messagesContainer"
          class="flex-grow p-4 overflow-y-auto"
          style="max-height: calc(100vh - 230px);"
        >
          <!-- Welcome message -->
          <div v-if="messages.length === 0" class="flex flex-col items-center justify-center h-full text-center p-6">
            <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mb-4">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
              </svg>
            </div>
            <h2 class="text-xl font-semibold mb-2">Welcome to TeraMedik Helpdesk</h2>
            <p class="text-gray-600 mb-4">Select a project and start asking questions about TeraMedik products.</p>
          </div>

          <!-- Message bubbles -->
          <div v-for="(msg, index) in messages" :key="index" class="mb-4">
            <!-- User message -->
            <div v-if="msg.role === 'user'" class="flex justify-end">
              <div class="bg-blue-600 text-white rounded-lg py-2 px-4 max-w-[80%]">
                <p>{{ msg.content }}</p>
              </div>
            </div>
            
            <!-- Bot message -->
            <div v-else class="flex justify-start">
              <div class="bg-gray-200 text-gray-800 rounded-lg py-2 px-4 max-w-[80%]">
                <p style="white-space: pre-line">{{ msg.content }}</p>
                
                <!-- Token usage info - small text at bottom of bot message -->
                <div v-if="msg.tokenInfo" class="mt-2 text-xs text-gray-500 border-t border-gray-300 pt-1">
                  <p>Tokens: {{ msg.tokenInfo.total_tokens }} ({{ msg.tokenInfo.prompt_tokens }} prompt, {{ msg.tokenInfo.completion_tokens }} completion)</p>
                </div>
              </div>
            </div>
          </div>

          <!-- Loading indicator -->
          <div v-if="loading" class="flex justify-start mb-4">
            <div class="bg-gray-200 text-gray-800 rounded-lg py-2 px-4 flex items-center">
              <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-gray-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
              </svg>
              <span>Thinking...</span>
            </div>
          </div>
        </div>
        
        <!-- Input area -->
        <div class="p-4 border-t">
          <form @submit.prevent="sendMessage" class="flex w-full max-w-full">
            <input
              v-model="userInput"
              type="text"
              placeholder="Type your question here..."
              class="flex-grow min-w-0 px-4 py-2 border border-gray-300 rounded-l-md focus:outline-none focus:ring-2 focus:ring-blue-500"
              :disabled="loading || !selectedProjectId"
            />
            <button
              type="submit"
              class="flex-shrink-0 px-4 py-2 bg-blue-600 text-white rounded-r-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:bg-blue-400"
              :disabled="loading || !userInput.trim() || !selectedProjectId"
            >
              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                <path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z" />
              </svg>
            </button>
          </form>
          <div v-if="!selectedProjectId" class="mt-2 text-sm text-red-500">
            Please select a project to start chatting
          </div>
        </div>
      </div>
    </div>
  </MainLayout>
</template>

<script>
import { ref, onMounted, nextTick, watch } from 'vue';
import MainLayout from '../../layouts/MainLayout.vue';
import chatbotService from '../../services/chatbotService';
import projectService from '../../services/projectService';

export default {
  name: 'ChatbotPage',
  components: {
    MainLayout,
  },
  setup() {
    const userInput = ref('');
    const messages = ref([]);
    const loading = ref(false);
    const messagesContainer = ref(null);
    const projects = ref([]);
    const selectedProjectId = ref('');

    // Fetch projects for the dropdown
    const fetchProjects = async () => {
      try {
        const response = await projectService.getAllProjects();
        projects.value = response.projects || [];
        
        // If user only has one project, select it automatically
        if (projects.value.length === 1) {
          selectedProjectId.value = projects.value[0].id;
        }
      } catch (error) {
        console.error('Failed to fetch projects:', error);
      }
    };

    // Scroll to bottom of messages
    const scrollToBottom = async () => {
      await nextTick();
      if (messagesContainer.value) {
        messagesContainer.value.scrollTop = messagesContainer.value.scrollHeight;
      }
    };

    // Send message to chatbot
    const sendMessage = async () => {
      const messageText = userInput.value.trim();
      if (!messageText || !selectedProjectId.value || loading.value) return;

      // Add user message
      messages.value.push({
        content: messageText,
        role: 'user',
      });
      
      // Clear input field
      userInput.value = '';
      
      // Auto scroll
      await scrollToBottom();
      
      // Set loading state
      loading.value = true;
      
      try {
        // Call chatbot API
        const response = await chatbotService.askQuestion(
          selectedProjectId.value, 
          messageText
        );
        
        // Add bot response
        messages.value.push({
          content: response.answer,
          role: 'bot',
          tokenInfo: response.token_usage
        });
        
        // Auto scroll
        await scrollToBottom();
      } catch (error) {
        console.error('Error getting response:', error);
        
        // Add error message
        messages.value.push({
          content: "Sorry, I couldn't process your request. Please try again later.",
          role: 'bot',
        });
      } finally {
        loading.value = false;
        await scrollToBottom();
      }
    };

    // Watch for project changes to clear messages
    watch(selectedProjectId, (newProjectId) => {
      if (newProjectId) {
        messages.value = [];
      }
    });

    onMounted(() => {
      fetchProjects();
    });

    return {
      userInput,
      messages,
      loading,
      sendMessage,
      messagesContainer,
      projects,
      selectedProjectId,
    };
  },
};
</script>
