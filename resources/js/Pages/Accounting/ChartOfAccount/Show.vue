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
import useFlashToast from '@/Utils/useFlashToast'
import useCan        from '@/Utils/useCan'

const props = defineProps({
  record: { type: Object, required: true },
})

const deleteModal = reactive({ show: false })
const { toast, showToast, closeToast } = useFlashToast()
const can = useCan('accounting.chart-of-accounts')

const detailItems = [
  { label: 'ID',         value: props.record.id         ?? '-' },
  { label: 'Name',       value: props.record.name       ?? '-' },
  // TODO: add more entity-specific fields
  { label: 'Created At', value: props.record.created_at ?? '-' },
  { label: 'Updated At', value: props.record.updated_at ?? '-' },
]

const executeDelete = () => {
  router.delete(route('accounting.chart-of-accounts.destroy', props.record.id), {
    preserveScroll: true,
    onError: (errors) => {
      deleteModal.show = false
      showToast(errors.general ?? 'Failed to delete.', 'danger')
    },
  })
}

const downloadPdf = () => window.open(route('accounting.chart-of-accounts.pdf', props.record.id), '_blank')
</script>

<template>
  <AppLayout>
    <div class="grid gap-[var(--xs)]">
      <SectionTitle :text="'Chart Of Account: ' + record.name" />
      <Breadcrumb />
    </div>

    <div class="flex items-center flex-wrap gap-[var(--m)]">
      <Link v-if="can('update')" :href="route('accounting.chart-of-accounts.edit', record.id)"><Button text="Edit" variant="success" /></Link>
      <Button text="Download PDF"  variant="primary" type="outline" @click="downloadPdf" />
      <Button v-if="can('delete')" text="Delete" variant="danger"  type="outline" @click="deleteModal.show = true" />
      <Link :href="route('accounting.chart-of-accounts.index')"><Button text="Back to List" variant="primary" type="outline" /></Link>
    </div>

    <CardWrapper>
      <h2 class="font-medium text-[length:var(--l)]">Chart Of Account Details</h2>
      <hr class="my-[var(--m)]" />
      <DataWrapper :items="detailItems" />
    </CardWrapper>

    <Modal :is-open="deleteModal.show" title="Confirm Delete" @close="deleteModal.show = false">
      <div class="text-center grid gap-[var(--m)]">
        <div class="text-[length:var(--xx)]">🗑️</div>
        <p class="font-medium">Delete <span class="text-danger font-bold">{{ record.name }}</span>?</p>
        <p class="text-[length:var(--s)] text-link">This action cannot be undone.</p>
        <div class="flex justify-center gap-[var(--m)] mt-[var(--m)]">
          <Button text="Cancel"      variant="primary" type="outline" @click="deleteModal.show = false" />
          <Button text="Yes, Delete" variant="danger"                 @click="executeDelete" />
        </div>
      </div>
    </Modal>

    <Toast :show="toast.show" :message="toast.message" :type="toast.type" @close="closeToast" />
  </AppLayout>
</template>
