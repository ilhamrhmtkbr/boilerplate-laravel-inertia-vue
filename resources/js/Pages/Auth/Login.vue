<script setup>
import { ref, reactive, onMounted } from 'vue'
import { router, useForm }          from '@inertiajs/vue3'
import AuthLayout from '@/Layouts/AuthLayout.vue'
import FormField  from '@/Components/Common/FormField.vue'
import Button     from '@/Components/Common/Button.vue'
import Toast      from '@/Components/Common/Toast.vue'
import { loadRecaptcha, getRecaptchaToken } from '@/Utils/recaptcha.js'
import { initGoogleSignIn }                  from '@/Utils/googleSignIn.js'

const props = defineProps({
  flash: { type: Object, default: () => ({}) },
})

// ── reCAPTCHA v3 ──────────────────────────────────────────────
const recaptchaReady = ref(false)
onMounted(async () => {
  await loadRecaptcha()
  recaptchaReady.value = true
})

// ── Google One Tap ────────────────────────────────────────────
const googleLoading = ref(false)

onMounted(() => {
  initGoogleSignIn('google-btn', async (idToken) => {
    googleLoading.value = true
    const rcToken = await getRecaptchaToken('login_google')
    router.post(route('login.google'), { id_token: idToken, recaptcha_token: rcToken }, {
      onError: (errors) => {
        toast.show    = true
        toast.message = errors?.general ?? errors?.email ?? errors?.id_token ?? errors?.recaptcha_token ?? 'Google login failed.'
        toast.type    = 'danger'
        setTimeout(() => { toast.show = false }, 4000)
      },
      onFinish: () => { googleLoading.value = false },
    })
  })
})

// ── Email / Password ──────────────────────────────────────────
const form         = useForm({ email: '', password: '', remember: false, recaptcha_token: '' })
const showPassword = ref(false)
const toast        = reactive({ show: false, message: '', type: 'danger' })

// Pesan dari redirect, misalnya setelah reset password.
if (props.flash?.success) Object.assign(toast, { show: true, message: props.flash.success, type: 'success' })

const submit = async () => {
  form.recaptcha_token = await getRecaptchaToken('login')
  form.post(route('login.store'), {
    onError: (errors) => {
      toast.show    = true
      toast.message = errors?.general ?? errors?.email ?? errors?.password ?? errors?.recaptcha_token ?? 'Login failed.'
      toast.type    = 'danger'
      setTimeout(() => { toast.show = false }, 4000)
    },
  })
}
</script>

<template>
  <AuthLayout title="ERP System" subtitle="Sign in to your account">
    <div class="grid gap-[var(--m)]">

      <FormField v-model="form.email" id="email" label="Email"
        type="email" placeholder="you@company.com" :error="form.errors.email" />

      <div class="relative">
        <FormField v-model="form.password" id="password" label="Password"
          :type="showPassword ? 'text' : 'password'" placeholder="••••••••" :error="form.errors.password" />
        <button type="button" @click="showPassword = !showPassword"
          class="absolute right-[var(--m)] top-[calc(var(--l)+var(--s))]
                 text-[length:var(--xs)] text-link hover:text-primary">
          {{ showPassword ? 'Hide' : 'Show' }}
        </button>
      </div>

      <!-- Remember me + Forgot -->
      <div class="flex items-center justify-between">
        <label class="flex items-center gap-[var(--xs)] text-[length:var(--s)] text-link cursor-pointer">
          <input v-model="form.remember" type="checkbox" class="rounded border-line" />
          Remember me
        </label>
        <a :href="route('password.request')"
          class="text-[length:var(--s)] text-primary hover:underline">
          Forgot password?
        </a>
      </div>

      <Button text="Sign In" :loading="form.processing || !recaptchaReady" class="w-full" @click="submit" />

      <!-- Divider -->
      <div class="flex items-center gap-[var(--m)]">
        <div class="flex-1 h-px bg-line"></div>
        <span class="text-[length:var(--xs)] text-link">or continue with</span>
        <div class="flex-1 h-px bg-line"></div>
      </div>

      <!-- Google Sign-In (rendered by GSI SDK) -->
      <div id="google-btn" class="w-full flex justify-center"
        :class="googleLoading ? 'opacity-50 pointer-events-none' : ''" />

      <p class="text-center text-[length:var(--s)] text-link">
        Don't have an account?
        <a :href="route('register')" class="text-primary hover:underline font-medium">Sign Up</a>
      </p>

    </div>
  </AuthLayout>

  <Toast :show="toast.show" :message="toast.message" :type="toast.type" @close="toast.show = false" />
</template>
