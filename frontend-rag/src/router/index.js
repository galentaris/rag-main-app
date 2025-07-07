import { createRouter, createWebHistory } from 'vue-router'
import LoginPage from '../pages/auth/LoginPage.vue'
import HomePage from '../pages/common/HomePage.vue'
import ListUserPage from '../pages/user/ListUserPage.vue'
import ListProjectPage from '../pages/project/ListProjectPage.vue'
import DetailUserPage from '../pages/user/DetailUserPage.vue'
import DetailProjectPage from '../pages/project/DetailProjectPage.vue'
import KnowledgePageWrapper from '../pages/knowledge/KnowledgePageWrapper.vue'
import ProjectKnowledgePage from '../pages/knowledge/ProjectKnowledgePage.vue'
import DetailKnowledgePage from '../pages/knowledge/DetailKnowledgePage.vue'
import authService from '../services/authService'
import ProfilePage from '../pages/profile/ProfilePage.vue'
import ChatbotPage from '../pages/chatbot/ChatbotPage.vue'

const routes = [
  {
    path: '/login',
    name: 'Login',
    component: LoginPage,
    meta: { requiresGuest: true }
  },
  {
    path: '/',
    name: 'Home',
    component: HomePage,
    meta: { requiresAuth: true }
  }, 
  {
    path: '/admin/users',
    name: 'AdminUsers',
    component: ListUserPage,
    meta: { 
      requiresAuth: true,
      role: 'Admin' 
    }
  },
  {
    path: '/admin/projects',
    name: 'AdminProjects',
    component: ListProjectPage,
    meta: { 
      requiresAuth: true,
      role: 'Admin' 
    }
  },
  {
    path: '/admin/users/:id',
    name: 'UserDetails',
    component: DetailUserPage,
    meta: { 
      requiresAuth: true,
      role: 'Admin' 
    }
  },
  {
    path: '/admin/projects/:id',
    name: 'ProjectDetails',
    component: DetailProjectPage,
    meta: { 
      requiresAuth: true,
      role: 'Admin' 
    }
  },
  {
    path: '/knowledge',
    name: 'Knowledge',
    component: KnowledgePageWrapper,
    meta: { 
      requiresAuth: true,
    }
  },
  {
    path: '/projects/:id/knowledge',
    name: 'ProjectKnowledge',
    component: ProjectKnowledgePage,
    meta: { 
      requiresAuth: true,
    }
  },
  {
    path: '/admin/knowledge/:id',
    name: 'KnowledgeDetails',
    component: DetailKnowledgePage,
    meta: { 
      requiresAuth: true,
    }
  },
  {
    path: '/projects/:projectId/knowledge/:id',
    name: 'ProjectKnowledgeDetails',
    component: DetailKnowledgePage,
    meta: { 
      requiresAuth: true,
    }
  },
  {
    path: '/profile',
    name: 'Profile',
    component: ProfilePage,
    meta: { requiresAuth: true }
  },
  {
    path: '/chatbot',
    name: 'ChatbotPage',
    component: ChatbotPage,
    meta: {
      requiresAuth: true,
      allowedRoles: ['User', 'Admin', 'PIC Project'] // All roles can access
    }
  }

]

const router = createRouter({
  history: createWebHistory(),
  routes
})

router.beforeEach(async (to, from, next) => {
    const requiresAuth = to.matched.some(record => record.meta.requiresAuth);
    const requiresGuest = to.matched.some(record => record.meta.requiresGuest);
    const requiredRole = to.meta.role;
    const token = localStorage.getItem('auth_token');

    // Case 1: Route memerlukan auth
    if (requiresAuth) {
        if (token) {
            try {
                await authService.checkAuthStatus();

                // Cek role jika route memerlukan role tertentu
                if (requiredRole) {
                    const userRole = authService.getUserRole();
                    
                    if (userRole !== requiredRole) {
                        return next('/'); // nanti diubah ke halaman yang sesuai (Unauthorized)
                    }
                }

                next();
            } catch (error) {
                console.error('Authentication check failed:', error);
                localStorage.removeItem('auth_token');
                localStorage.removeItem('user_role');
                next('/login');
            }
        } else {
            next('/login');
        }
    }
    // Case 2: Route memerlukan guest
    else if (requiresGuest && token) {
        try {
            await authService.checkAuthStatus();
            next('/');
        } catch (error) {
            console.error('Authentication check failed:', error);
            localStorage.removeItem('auth_token');
            localStorage.removeItem('user_role');
            next();
        }
    }
    else {
        next();
    }
});

export default router