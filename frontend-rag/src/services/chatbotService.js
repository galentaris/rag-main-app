import { fastApi } from './api';

class ChatbotService {
  async askQuestion(projectId, question) {
    try {
      const response = await fastApi.post('/api/chatbot/ask', {
        project_id: projectId,
        question: question
      });
      return response.data;
    } catch (error) {
      console.error('Error asking question:', error);
      throw error;
    }
  }
}

export default new ChatbotService();
