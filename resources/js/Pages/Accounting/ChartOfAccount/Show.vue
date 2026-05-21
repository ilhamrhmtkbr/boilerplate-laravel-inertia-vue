<script setup>
import { reactive }     from 'vue'
import { router, Link } from '@inertiajs/vue3'
import AppLayout    from '@/Layouts/AppLayout.vue'
import CardWrapper  from '@/Components/Common/CardWrapper.vue'
import DataWrapper  from '@/Components/Common/DataWrapper.vue'
import Button       from '@/Components/Common/Button.vue'
import SectionTitle from '@/Components/Common/SectionTitle.vue'
import Breadcrumb   from '@/Components/Common/Breadcrumb.vue'
import Modal        from '@/Components/Common/Modal.vue'
import Toast        from '@/Components/Common/Toast.vue'

const props = defineProps({
  chartOfAccount: { type: Object, required: true },
  flash: { type: Object, default: () => ({}) },
})

const deleteModal = reactive({ show: false })
const toast       = reactive({ show: false, message: '', type: 'success' })

const detailItems = [
  { label: 'ID',         value: props.chartOfAccount.id         ?? '-' },
  { label: 'Name',       value: props.chartOfAccount.name       ?? '-' },
  // TODO: add more entity-specific fields
  { label: 'Created At', value: props.chartOfAccount.created_at ?? '-' },
  { label: 'Updated At', value: props.chartOfAccount.updated_at ?? '-' },
]

const executeDelete = () => {
  router.delete(route('accounting.chart-of-accounts.destroy', props.chartOfAccount.id), {
    preserveScroll: true,
    onSuccess: () => router.visit(route('accounting.chart-of-accounts.index')),
    onError: (err) => {
      deleteModal.show = false
      toast.show=true; toast.message=err?.message ?? 'Failed to delete.'; toast.type='danger'
      setTimeout(()=>{toast.show=false},4000)
    },
  })
}

const downloadPdf = () => window.open(route('accounting.chart-of-accounts.pdf', props.chartOfAccount.id), '_blank')
</script>

<template>
  <AppLayout>
    <div class="grid gap-[var(--xs)]">
      <SectionTitle :text="'Chart Of Accounts: ' + chartOfAccount.name" />
      <Breadcrumb />
    </div>

    <div class="flex items-center flex-wrap gap-[var(--m)]">
      <Link :href="route('accounting.chart-of-accounts.edit', chartOfAccount.id)"><Button text="Edit" variant="success" /></Link>
      <Button text="Download PDF"  variant="primary" type="outline" @click="downloadPdf" />
      <Button text="Delete"        variant="danger"  type="outline" @click="deleteModal.show = true" />
      <Link :href="route('accounting.chart-of-accounts.index')"><Button text="Back to List" variant="primary" type="outline" /></Link>
    </div>

    <CardWrapper>
      <h2 class="font-medium text-[length:var(--l)]">Chart Of Accounts Details</h2>
      <hr class="my-[var(--m)]" />
      <DataWrapper :items="detailItems" />
    </CardWrapper>

    <Modal :is-open="deleteModal.show" title="Confirm Delete" @close="deleteModal.show = false">
      <div class="text-center grid gap-[var(--m)]">
        <div class="text-[length:var(--xx)]">🗑️</div>
        <p class="font-medium">Delete <span class="text-danger font-bold">{{ chartOfAccount.name }}</span>?</p>
        <p class="text-[length:var(--s)] text-link">This action cannot be undone.</p>
        <div class="flex justify-center gap-[var(--m)] mt-[var(--m)]">
          <Button text="Cancel"      variant="primary" type="outline" @click="deleteModal.show = false" />
          <Button text="Yes, Delete" variant="danger"                 @click="executeDelete" />
        </div>
      </div>
    </Modal>

    <Toast :show="toast.show" :message="toast.message" :type="toast.type" @close="toast.show = false" />
  </AppLayout>
</template>
