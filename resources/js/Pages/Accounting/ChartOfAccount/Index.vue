<script setup>
import { ref, reactive, watch } from 'vue'
import { router, Link }         from '@inertiajs/vue3'
import AppLayout      from '@/Layouts/AppLayout.vue'
import Table          from '@/Components/Common/Table.vue'
import Pagination     from '@/Components/Common/Pagination.vue'
import Filter         from '@/Components/Common/Filter.vue'
import ExportDocs     from '@/Components/Common/ExportDocs.vue'
import Button         from '@/Components/Common/Button.vue'
import NoData         from '@/Components/Common/NoData.vue'
import Toast          from '@/Components/Common/Toast.vue'
import LoadingSpinner from '@/Components/Common/LoadingSpinner.vue'
import SectionTitle   from '@/Components/Common/SectionTitle.vue'
import Modal          from '@/Components/Common/Modal.vue'

const props = defineProps({
  items:   { type: Object, default: () => ({ data: [], meta: { current_page:1, last_page:1, per_page:15, total:0 } }) },
  filters: { type: Object, default: () => ({ search:'', sort:'created_at', order:'desc', per_page:15 }) },
  flash:   { type: Object, default: () => ({}) },
})

const search  = ref(props.filters.search   ?? '')
const sort    = ref(props.filters.sort     ?? 'created_at')
const order   = ref(props.filters.order    ?? 'desc')
const perPage = ref(props.filters.per_page ?? 15)
const loading = ref(false)

const toast       = reactive({ show: false, message: '', type: 'success' })
const deleteModal = reactive({ show: false, targetId: null, targetName: '' })

if (props.flash?.success) {
  toast.show = true; toast.message = props.flash.success; toast.type = 'success'
  setTimeout(() => { toast.show = false }, 3500)
}
if (props.flash?.error) {
  toast.show = true; toast.message = props.flash.error; toast.type = 'danger'
  setTimeout(() => { toast.show = false }, 4000)
}

const fetchData = (page = 1) => {
  loading.value = true
  router.get(route('accounting.chart-of-accounts.index'), {
    search: search.value || undefined, sort: sort.value || undefined,
    order: order.value || undefined, per_page: perPage.value || undefined, page,
  }, { preserveState: true, preserveScroll: true, onFinish: () => { loading.value = false } })
}

let searchTimer = null
watch(search, () => { clearTimeout(searchTimer); searchTimer = setTimeout(() => fetchData(1), 450) })

const sortBy   = (col) => { sort.value === col ? order.value = order.value === 'asc' ? 'desc' : 'asc' : (sort.value = col, order.value = 'desc'); fetchData(1) }
const sortIcon = (col) => sort.value !== col ? '⇅' : order.value === 'asc' ? '↑' : '↓'
const onPerPageChange = (val) => { perPage.value = val; fetchData(1) }

const confirmDelete = (id, name) => { deleteModal.show = true; deleteModal.targetId = id; deleteModal.targetName = name }
const executeDelete = () => {
  if (!deleteModal.targetId) return
  router.delete(route('accounting.chart-of-accounts.destroy', deleteModal.targetId), {
    preserveScroll: true,
    onSuccess: () => { deleteModal.show = false; toast.show = true; toast.message = 'Chart Of Accounts deleted.'; toast.type = 'success'; setTimeout(() => { toast.show = false }, 3000) },
    onError: (err) => { deleteModal.show = false; toast.show = true; toast.message = err?.message ?? 'Failed to delete.'; toast.type = 'danger'; setTimeout(() => { toast.show = false }, 4000) },
  })
}

const headers = ['No.', 'Name', 'Created At', 'Actions']
</script>

<template>
  <AppLayout>
    <div class="flex items-start justify-between flex-wrap gap-[var(--m)]">
      <SectionTitle text="Chart Of Accounts" />
      <Link :href="route('accounting.chart-of-accounts.create')"><Button text="+ Add Chart Of Accounts" /></Link>
    </div>

    <!-- Toolbar -->
    <div class="flex items-center flex-wrap gap-[var(--m)]">
      <input v-model="search" type="search" placeholder="Search Chart Of Accounts..."
        class="border border-line rounded-[var(--radius-s)] px-[var(--m)] py-[calc(var(--m)/2)]
               text-[length:var(--s)] bg-surface outline-none focus:border-primary
               focus:ring-2 focus:ring-transprimary transition-all w-full max-w-[300px]" />

      <Filter title="Sort By"
        :filters="[
          { label: 'Name A–Z',  value: 'name:asc'        },
          { label: 'Name Z–A',  value: 'name:desc'       },
          { label: 'Newest',    value: 'created_at:desc' },
          { label: 'Oldest',    value: 'created_at:asc'  },
        ]"
        :value="sort + ':' + order"
        @change="(val) => { const [s,o] = val.split(':'); sort=s; order=o; fetchData(1) }"
      />

      <ExportDocs
        :export-pdf-url="route('accounting.chart-of-accounts.export.pdf')"
        :export-excel-url="route('accounting.chart-of-accounts.export.excel')"
      />

      <LoadingSpinner v-if="loading" size="var(--l)" />
    </div>

    <!-- Table -->
    <div v-if="items.data?.length > 0">
      <Table :headers="headers" :items="items.data">
        <template #row="{ item, index }">
          <td class="text-center text-[length:var(--s)]">
            {{ (items.meta.current_page - 1) * items.meta.per_page + index + 1 }}.
          </td>
          <td class="min-w-[175px] font-medium hover:text-primary">
            <Link :href="route('accounting.chart-of-accounts.show', item.id)">{{ item.name ?? '-' }}</Link>
          </td>
          <td class="text-[length:var(--s)] text-link whitespace-nowrap">{{ item.created_at ?? '-' }}</td>
          <td class="whitespace-nowrap">
            <div class="flex items-center gap-[var(--m)]">
              <Link :href="route('accounting.chart-of-accounts.show', item.id)" class="text-primary hover:underline font-medium text-[length:var(--s)]">View</Link>
              <Link :href="route('accounting.chart-of-accounts.edit', item.id)" class="text-success hover:underline font-medium text-[length:var(--s)]">Edit</Link>
              <button @click="confirmDelete(item.id, item.name)"
                class="text-danger hover:underline font-medium text-[length:var(--s)] bg-transparent border-none p-0 cursor-pointer">Delete</button>
            </div>
          </td>
        </template>
      </Table>
      <Pagination
        :current-page="items.meta.current_page"
        :total-pages="items.meta.last_page"
        :per-page="items.meta.per_page"
        @update:currentPage="fetchData"
        @update:perPage="onPerPageChange"
      />
    </div>

    <div v-else-if="!loading" class="flex flex-col items-center justify-center py-[var(--xx)]">
      <NoData />
      <p class="text-link text-[length:var(--s)] mt-[var(--m)]">
        No Chart Of Accounts found{{ search ? ' matching "' + search + '"' : '' }}.
      </p>
    </div>

    <Modal :is-open="deleteModal.show" title="Confirm Delete" @close="deleteModal.show = false">
      <div class="text-center grid gap-[var(--m)]">
        <div class="text-[length:var(--xx)]">🗑️</div>
        <p class="font-medium">Delete <span class="text-danger font-bold">{{ deleteModal.targetName }}</span>?</p>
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
