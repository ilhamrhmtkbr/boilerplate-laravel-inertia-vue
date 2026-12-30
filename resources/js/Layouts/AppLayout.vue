<script setup>
import { computed, ref } from 'vue'
import { usePage }       from '@inertiajs/vue3'
import BottomNav      from './Components/BottomNav.vue'
import ContentHeader  from './Components/ContentHeader.vue'
import Sidebar        from './Components/Sidebar.vue'
import ContentFooter  from './Components/ContentFooter.vue'
import ContentSection from './Components/ContentSection.vue'
import { navItems }   from '@/Config/sidebarNav.js'

const isSidebarCollapsed = ref(false)
const showSidebar        = ref(true)
const page               = usePage()
const authUser           = computed(() => page.props?.auth?.user ?? null)

const containerPadLeft = computed(() => {
  if (!showSidebar.value) return 'pl-[var(--m)]'
  return isSidebarCollapsed.value
    ? 'p-[var(--m)_var(--m)_var(--m)_calc(var(--width-sidebar-collapse)+var(--m)*2)]'
    : 'pl-[calc(var(--width-sidebar-expanded)+var(--m)*2)] max-[800px]:pl-[var(--m)]'
})
</script>

<template>
  <BottomNav />
  <Sidebar
    :isSidebarCollapsed="isSidebarCollapsed"
    :showSidebar="showSidebar"
    :navItems="navItems"
    @toggle="isSidebarCollapsed = !isSidebarCollapsed"
  />
  <main :class="['transition-all duration-300 w-full max-w-[1920px] box-border min-h-[100dvh] mx-auto pr-[var(--m)] pt-[var(--m)] pb-[var(--m)]', containerPadLeft]">
    <ContentHeader @toggle-show="showSidebar = !showSidebar" />
    <ContentSection><slot /></ContentSection>
    <ContentFooter />
  </main>
</template>
