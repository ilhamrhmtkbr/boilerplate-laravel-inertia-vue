<script setup>
import { ref, reactive, onMounted } from 'vue'
import { useForm }                  from '@inertiajs/vue3'
import AuthLayout from '@/Layouts/AuthLayout.vue'
import FormField  from '@/Components/Common/FormField.vue'
import Button     from '@/Components/Common/Button.vue'
import Toast      from '@/Components/Common/Toast.vue'
import { loadRecaptcha, getRecaptchaToken } from '@/Utils/recaptcha.js'

defineProps({ status: { type: String, default: '' } })

const recaptchaReady = ref(false)
onMounted(async () => { await loadRecaptcha(); recaptchaReady.value = true })

const form  = useForm({ email: '', recaptcha_token: '' })
const sent  = ref(false)
const toast = reactive({ show: false, message: '', type: 'success' })

const submit = async () => {
  form.recaptcha_token = await getRecaptchaToken('forgot_password')
  form.post(route('password.email'), {
    onSuccess: () => {
      sent.value = true
      toast.show = true; toast.message = 'Reset link sent! Check your email.'; toast.type = 'success'
      setTimeout(() => { toast.show = false }, 5000)
    },
    onError: (errors) => {
      toast.show = true
      toast.message = errors?.general ?? errors?.email ?? errors?.recaptcha_token ?? 'Failed to send reset link.'
      toast.type = 'danger'
      setTimeout(() => { toast.show = false }, 4000)
    },
  })
}
</script>

<template>
  <AuthLayout title="ERP System" subtitle="Reset your password">

    <!-- Success state -->
    <div v-if="sent" class="text-center grid gap-[var(--m)] py-[var(--m)]">
      <div class="text-[length:var(--xx)]">📧</div>
      <p class="font-medium">Check your inbox!</p>
      <p class="text-[length:var(--s)] text-link">
        We sent a reset link to <strong>{{ form.email }}</strong>.
      </p>
      <a :href="route('login')" class="text-primary hover:underline text-[length:var(--s)]">Back to Sign In</a>
    </div>

    <!-- Form state -->
    <div v-else class="grid gap-[var(--m)]">
      <p class="text-[length:var(--s)] text-link">
        Enter your registered email and we'll send a reset link.
      </p>

      <FormField v-model="form.email" id="email" label="Email"
        type="email" placeholder="you@company.com" :error="form.errors.email" />

      <Button text="Send Reset Link" :loading="form.processing || !recaptchaReady" class="w-full" @click="submit" />

      <p class="text-center text-[length:var(--s)] text-link">
        Remember your password?
        <a :href="route('login')" class="text-primary hover:underline font-medium">Sign In</a>
      </p>
    </div>

  </AuthLayout>

  <Toast :show="toast.show" :message="toast.message" :type="toast.type" @close="toast.show = false" />
</template>
