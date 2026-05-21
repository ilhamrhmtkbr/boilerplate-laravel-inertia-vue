<script setup>
import { computed }  from 'vue'
import { usePage }   from '@inertiajs/vue3'
import AppLayout    from '@/Layouts/AppLayout.vue'
import CardWrapper  from '@/Components/Common/CardWrapper.vue'
import SectionTitle from '@/Components/Common/SectionTitle.vue'

const auth = computed(() => usePage().props?.auth)
</script>

<template>
  <AppLayout>
    <SectionTitle text="Dashboard" />
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-[var(--m)]">
      <CardWrapper>
        <p class="text-[length:var(--s)] text-link">Welcome back,</p>
        <h2 class="font-bold text-[length:var(--xx)]">{{ auth?.user?.name ?? 'User' }}</h2>
        <p class="text-[length:var(--s)] text-link">{{ auth?.user?.email ?? '' }}</p>
      </CardWrapper>
      <!-- TODO: stat cards, charts, recent activity widgets -->
    </div>
  </AppLayout>
</template>
