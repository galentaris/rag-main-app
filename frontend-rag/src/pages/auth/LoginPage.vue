<template>
  <div class="min-h-screen flex items-center justify-center bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8">
      <div>
        <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">
          Sign in to your account
        </h2>
      </div>
      <form class="mt-8 space-y-6" @submit.prevent="handleLogin">
        <div class="rounded-md shadow-sm -space-y-px">
          <TextInput
            id="email"
            type="email"
            v-model="form.email"
            label="Email address"
            placeholder="Enter your email"
          />
          <TextInput
            id="password"
            type="password"
            v-model="form.password"
            label="Password"
            placeholder="Enter your password"
          />
        </div>

        <div>
          <PrimaryButton
            class="w-full"
            :disabled="loading"
          >
            {{ loading ? 'Signing in...' : 'Sign in' }}
          </PrimaryButton>
        </div>
      </form>
    </div>
  </div>
</template>

<script>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import authService from '../../services/authService'
import { LoginUserDTO } from '../../services/dto/auth/LoginUserDTO'
import TextInput from '../../components/common/TextInput.vue'
import PrimaryButton from '../../components/common/PrimaryButton.vue'

export default {
  name: 'LoginPage',
  components: {
    TextInput,
    PrimaryButton
  },
  setup() {
    const router = useRouter()
    const loading = ref(false)
    const form = ref({
      email: '',
      password: ''
    })

    const handleLogin = async () => {
      try {
        loading.value = true
        const loginDto = new LoginUserDTO(form.value)
        await authService.login(loginDto)
        router.push('/')
      } catch (error) {
        console.error('Login failed:', error)
      } finally {
        loading.value = false
      }
    }

    return {
      form,
      loading,
      handleLogin
    }
  }
}
</script>