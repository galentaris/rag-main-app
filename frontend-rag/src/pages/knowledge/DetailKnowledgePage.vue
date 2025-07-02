<template>
  <MainLayout>
    <div class="p-6">
      <!-- Back button and header -->
      <div class="flex items-center mb-6">
        <BackButton 
          :to="getBackUrl()" 
          text="Back" 
          custom-class="mr-4"
        />
        <h1 class="text-2xl font-bold">Knowledge Details</h1>
      </div>

      <!-- Loading state -->
      <div v-if="loading" class="bg-white rounded-lg shadow-md p-8 mb-6 flex justify-center">
        <div class="text-center">
          <div class="spinner-border text-blue-600" role="status">
            <svg class="animate-spin h-10 w-10 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
          </div>
          <p class="mt-2 text-gray-600">Loading knowledge information...</p>
        </div>
      </div>

      <div v-else-if="error" class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-6" role="alert">
        <strong class="font-bold">Error!</strong>
        <span class="block sm:inline"> {{ error }}</span>
      </div>

      <!-- Knowledge information -->
      <div v-else class="mb-6">
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
          <h2 class="text-xl font-semibold mb-4 text-gray-800 border-b pb-2">Knowledge Information</h2>
          
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="mb-4">
              <p class="text-sm text-gray-500 mb-1">Title</p>
              <p class="font-medium">{{ knowledge.title || 'N/A' }}</p>
            </div>
            
            <div class="mb-4">
              <p class="text-sm text-gray-500 mb-1">Type</p>
              <span
                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium"
                :class="{
                  'bg-blue-100 text-blue-800': knowledge.type === 'Documentation',
                  'bg-purple-100 text-purple-800': knowledge.type === 'FAQ',
                  'bg-green-100 text-green-800': knowledge.type === 'Tutorial',
                  'bg-yellow-100 text-yellow-800': knowledge.type === 'Troubleshooting',
                  'bg-gray-100 text-gray-800': !['Documentation', 'FAQ', 'Tutorial', 'Troubleshooting'].includes(knowledge.type)
                }"
              >
                {{ knowledge.type || 'N/A' }}
              </span>
            </div>
            
            <div class="mb-4">
              <p class="text-sm text-gray-500 mb-1">Project</p>
              <p class="font-medium">{{ knowledge.project?.name || 'N/A' }}</p>
            </div>
            
            <div class="mb-4">
              <p class="text-sm text-gray-500 mb-1">Created By</p>
              <p class="font-medium">{{ knowledge.creator?.name || 'N/A' }}</p>
            </div>
            
            <div class="mb-4">
              <p class="text-sm text-gray-500 mb-1">Created At</p>
              <p class="font-medium">{{ formatDate(knowledge.created_at) }}</p>
            </div>
            
            <div class="mb-4">
              <p class="text-sm text-gray-500 mb-1">Last Updated</p>
              <p class="font-medium">{{ formatDate(knowledge.updated_at) }}</p>
            </div>
            
            <div class="col-span-2 mb-4">
              <p class="text-sm text-gray-500 mb-1">Content</p>
              <p class="font-medium">{{ knowledge.content || 'N/A' }}</p>
            </div>
          </div>
        </div>

        <!-- File Preview and Edit -->
        <div class="bg-white rounded-lg shadow-md p-6">
          <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-semibold text-gray-800">File Preview</h2>
            <div class="flex space-x-3">
              <button 
                @click="toggleEdit" 
                class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
              >
                <svg v-if="!isEditing" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                </svg>
                <svg v-else xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
                {{ isEditing ? 'Cancel' : 'Edit' }}
              </button>
              
              <button
                v-if="isEditing"
                @click="saveChanges"
                class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
                :disabled="saving"
              >
                <svg v-if="saving" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <svg v-else xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                {{ saving ? 'Saving...' : 'Save Changes' }}
              </button>
            </div>
          </div>

          <!-- File content display/edit -->
          <div v-if="fileLoading" class="flex justify-center py-8">
            <div class="text-center">
              <div class="spinner-border text-blue-600" role="status">
                <svg class="animate-spin h-8 w-8 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
              </div>
              <p class="mt-2 text-gray-600">Loading file content...</p>
            </div>
          </div>
          
          <div v-else-if="fileError" class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
            <strong class="font-bold">Error!</strong>
            <span class="block sm:inline"> {{ fileError }}</span>
          </div>
          
          <div v-else>
            <!-- Edit mode -->
            <div v-if="isEditing" class="mb-4">
              <textarea 
                v-model="fileContent" 
                class="w-full h-96 px-3 py-2 text-gray-700 border rounded-lg focus:outline-none focus:border-blue-500"
                placeholder="File content goes here..."
              ></textarea>
            </div>
            
            <!-- Preview mode -->
            <div v-else class="prose max-w-none border rounded-lg p-4 bg-gray-50 text-gray-900">
              <div v-if="isMarkdown" v-html="renderedMarkdown" class="text-gray-900"></div>
              <pre v-else class="whitespace-pre-wrap text-gray-900">{{ fileContent }}</pre>
            </div>
          </div>
        </div>
      </div>
    </div>
  </MainLayout>
</template>

<script>
import { ref, onMounted, computed } from "vue";
import { useRoute } from "vue-router";
import MainLayout from "../../layouts/MainLayout.vue";
import BackButton from "../../components/common/BackButton.vue";
import knowledgeService from "../../services/knowledgeService";
import { marked } from 'marked';
import { UpdateKnowledgeDTO } from "../../services/dto/knowledge/UpdateKnowledgeDTO";

export default {
  name: "DetailKnowledgePage",
  components: {
    MainLayout,
    BackButton
  },
  setup() {
    const route = useRoute();
    const knowledgeId = route.params.id;
    const projectId = route.params.projectId;
    
    const knowledge = ref({});
    const loading = ref(true);
    const error = ref(null);
    
    const fileContent = ref('');
    const fileLoading = ref(false);
    const fileError = ref(null);
    const isEditing = ref(false);
    const saving = ref(false);

    const isMarkdown = computed(() => {
      if (!knowledge.value.file_url) return false;
      return knowledge.value.file_url.endsWith('.md');
    });

    const renderedMarkdown = computed(() => {
      if (!isMarkdown.value) return '';
      return marked(fileContent.value);
    });

    const fetchKnowledgeDetails = async () => {
      try {
        loading.value = true;
        const response = await knowledgeService.getKnowledgeById(knowledgeId);
        knowledge.value = response.knowledge || {};
        
        if (knowledge.value.id) {
          await fetchFileContent(knowledge.value.id);
        }
      } catch (err) {
        console.error("Failed to fetch knowledge:", err);
        error.value = "Failed to load knowledge information. Please try again later.";
      } finally {
        loading.value = false;
      }
    };

    const fetchFileContent = async (id) => {
      try {
        fileLoading.value = true;
        // Use the knowledgeService function with knowledge ID instead of file URL
        fileContent.value = await knowledgeService.getFileContent(id);
      } catch (err) {
        console.error("Failed to fetch file content:", err);
        fileError.value = "Failed to load file content. The file might not be accessible or no longer exists.";
      } finally {
        fileLoading.value = false;
      }
    };

    const formatDate = (dateString) => {
      if (!dateString) return 'N/A';
      
      const date = new Date(dateString);
      return date.toLocaleString('en-US', {
        year: 'numeric', 
        month: 'short', 
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
      });
    };

    const getBackUrl = () => {
      // If we're in a project context, go back to project knowledge page
      if (projectId) {
        return `/projects/${projectId}/knowledge`;
      }
      // Otherwise go back to admin knowledge page
      return '/knowledge';
    };

    const toggleEdit = () => {
      isEditing.value = !isEditing.value;
    };

    const saveChanges = async () => {
      if (!fileContent.value.trim()) {
        alert('File content cannot be empty');
        return;
      }

      try {
        saving.value = true;
        
        // Extract original filename from file_path
        let originalFilename = 'document';
        if (knowledge.value.file_url) {
          const urlParts = knowledge.value.file_url.split('/');
          originalFilename = urlParts[urlParts.length - 1];
        }
        
        const isMarkdownFile = isMarkdown.value;
        const fileType = isMarkdownFile ? 'text/markdown' : 'text/plain';
        
        // Create a Blob from the content
        const blob = new Blob([fileContent.value], { type: fileType });
        
        // Create a File object using the original filename
        const fileObject = new File([blob], originalFilename, { type: fileType });
        
        // Create the update data with the file object
        const updateData = {
          file: fileObject
        };
        
        // Create an UpdateKnowledgeDTO instance and pass it to the update method
        const dto = new UpdateKnowledgeDTO(updateData);
        await knowledgeService.updateKnowledge(knowledgeId, dto);
        
        isEditing.value = false;
        alert('File content successfully updated');
        
        // Refresh the knowledge details
        await fetchKnowledgeDetails();
      } catch (err) {
        console.error('Failed to save file content:', err);
        alert('Failed to save changes. Please try again.');
      } finally {
        saving.value = false;
      }
    };

    onMounted(fetchKnowledgeDetails);

    return {
      knowledge,
      loading,
      error,
      fileContent,
      fileLoading,
      fileError,
      isEditing,
      saving,
      isMarkdown,
      renderedMarkdown,
      formatDate,
      getBackUrl,
      toggleEdit,
      saveChanges
    };
  },
};
</script>

<style>
/* Add any specific styles needed for markdown rendering */
.prose {
  font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
  line-height: 1.6;
  color: #1a202c; /* Ensuring text color is dark */
}

.prose h1 {
  font-size: 2rem;
  font-weight: 700;
  margin-top: 1.5rem;
  margin-bottom: 1rem;
}

.prose h2 {
  font-size: 1.5rem;
  font-weight: 700;
  margin-top: 1.4rem;
  margin-bottom: 0.8rem;
}

.prose h3 {
  font-size: 1.25rem;
  font-weight: 600;
  margin-top: 1.3rem;
  margin-bottom: 0.6rem;
}

.prose p {
  margin-top: 1rem;
  margin-bottom: 1rem;
  color: #1a202c; /* Ensuring paragraph text is dark */
}

.prose code {
  padding: 0.2em 0.4em;
  background-color: rgba(175, 184, 193, 0.2);
  border-radius: 6px;
  font-family: ui-monospace, SFMono-Regular, Consolas, "Liberation Mono", Menlo, monospace;
  font-size: 85%;
}

.prose pre {
  padding: 1rem;
  overflow-x: auto;
  background-color: #f6f8fa;
  border-radius: 6px;
    color: #1a202c; /* Ensuring pre text is dark */
}

.prose pre code {
  background-color: transparent;
  padding: 0;
}

.prose blockquote {
  padding-left: 1rem;
  border-left: 4px solid #d1d5db;
  color: #6b7280;
}

.prose ul, .prose ol {
  padding-left: 2rem;
}

.prose ul {
  list-style-type: disc;
}

.prose ol {
  list-style-type: decimal;
}

.prose a {
  color: #2563eb;
  text-decoration: underline;
}
</style>