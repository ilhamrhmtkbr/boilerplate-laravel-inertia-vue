<script setup>
import { ref, reactive, onMounted } from 'vue'
import { useForm }                  from '@inertiajs/vue3'
import AuthLayout from '@/Layouts/AuthLayout.vue'
import FormField  from '@/Components/Common/FormField.vue'
import Button     from '@/Components/Common/Button.vue'
import Toast      from '@/Components/Common/Toast.vue'
import { loadRecaptcha, getRecaptchaToken } from '@/Utils/recaptcha.js'

const recaptchaReady = ref(false)
onMounted(async () => { await loadRecaptcha(); recaptchaReady.value = true })

const form = useForm({
  name: '', email: '', password: '',
  password_confirmation: '', recaptcha_token: '',
})

const showPassword = ref(false)
const showConfirm  = ref(false)
const toast        = reactive({ show: false, message: '', type: 'danger' })

const submit = async () => {
  form.recaptcha_token = await getRecaptchaToken('register')
  form.post(route('register.store'), {
    onError: (errors) => {
      const first = errors.general ?? Object.values(errors)[0] ?? 'Registration failed.'
      toast.show = true; toast.message = first; toast.type = 'danger'
      setTimeout(() => { toast.show = false }, 4000)
    },
  })
}
</script>

<template>
  <AuthLayout title="ERP System" subtitle="Create your account">
    <div class="grid gap-[var(--m)]">

      <FormField v-model="form.name" id="name" label="Full Name"
        placeholder="John Doe" :error="form.errors.name" />

      <FormField v-model="form.email" id="email" label="Email"
        type="email" placeholder="you@company.com" :error="form.errors.email" />

      <div class="relative">
        <FormField v-model="form.password" id="password" label="Password"
          :type="showPassword ? 'text' : 'password'" placeholder="Min. 8 characters" :error="form.errors.password" />
        <button type="button" @click="showPassword = !showPassword"
          class="absolute right-[var(--m)] top-[calc(var(--l)+var(--s))] text-[length:var(--xs)] text-link hover:text-primary">
          {{ showPassword ? 'Hide' : 'Show' }}
        </button>
      </div>

      <div class="relative">
        <FormField v-model="form.password_confirmation" id="password_confirmation"
          label="Confirm Password" :type="showConfirm ? 'text' : 'password'"
          placeholder="Re-enter password" :error="form.errors.password_confirmation" />
        <button type="button" @click="showConfirm = !showConfirm"
          class="absolute right-[var(--m)] top-[calc(var(--l)+var(--s))] text-[length:var(--xs)] text-link hover:text-primary">
          {{ showConfirm ? 'Hide' : 'Show' }}
        </button>
      </div>

      <Button text="Create Account" :loading="form.processing || !recaptchaReady" class="w-full" @click="submit" />

      <p class="text-center text-[length:var(--s)] text-link">
        Already have an account?
        <a :href="route('login')" class="text-primary hover:underline font-medium">Sign In</a>
      </p>

    </div>
  </AuthLayout>

  <Toast :show="toast.show" :message="toast.message" :type="toast.type" @close="toast.show = false" />
</template>
