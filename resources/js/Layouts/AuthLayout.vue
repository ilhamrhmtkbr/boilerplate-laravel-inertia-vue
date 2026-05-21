<script setup>
defineProps({
  title:    { type: String, default: 'ERP System' },
  subtitle: { type: String, default: '' },
})
</script>

<template>
  <div class="min-h-[100dvh] flex items-center justify-center bg-bg px-[var(--m)]">
    <div class="w-full max-w-[440px] grid gap-[var(--m)]">

      <!-- Brand -->
      <div class="text-center grid gap-[var(--xs)]">
        <img :src="'/assets/images/logo.svg'" alt="Logo" class="w-12 h-12 mx-auto"
             onerror="this.style.display='none'" />
        <h1 class="text-[length:var(--xx)] font-bold">{{ title }}</h1>
        <p v-if="subtitle" class="text-[length:var(--s)] text-link">{{ subtitle }}</p>
      </div>

      <!-- Card -->
      <div class="bg-surface rounded-[var(--radius-m)] p-[var(--xx)]
                  shadow-[var(--box-shadow)] border border-line">
        <slot />
      </div>

      <!-- reCAPTCHA notice -->
      <p class="text-[length:var(--xs)] text-link text-center">
        Protected by reCAPTCHA v3 &mdash;
        <a href="https://policies.google.com/privacy" target="_blank" class="text-primary hover:underline">Privacy</a>
        &amp;
        <a href="https://policies.google.com/terms" target="_blank" class="text-primary hover:underline">Terms</a>
      </p>

    </div>
  </div>
</template>
