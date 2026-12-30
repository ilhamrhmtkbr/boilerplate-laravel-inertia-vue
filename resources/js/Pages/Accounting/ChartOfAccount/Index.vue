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
import useFlashToast from '@/Utils/useFlashToast'
import useCan        from '@/Utils/useCan'

const props = defineProps({
  items:   { type: Object, default: () => ({ data: [], meta: { current_page: 1, last_page: 1, per_page: 15, total: 0 } }) },
  filters: { type: Object, default: () => ({ search: '', sort: 'created_at:desc', per_page: 15 }) },
})

const search  = ref(props.filters.search   ?? '')
const sort    = ref(props.filters.sort     ?? 'created_at:desc')
const perPage = ref(props.filters.per_page ?? 15)
const loading = ref(false)

const deleteModal = reactive({ show: false, targetId: null, targetName: '' })
const { toast, showToast, closeToast } = useFlashToast()
const can = useCan('accounting.chart-of-accounts')

const query = () => ({ search: search.value || undefined, sort: sort.value, per_page: perPage.value })

const fetchData = (page = 1) => {
  loading.value = true
  router.get(route('accounting.chart-of-accounts.index'), { ...query(), page },
    { preserveState: true, preserveScroll: true, onFinish: () => { loading.value = false } })
}

let searchTimer = null
watch(search, () => { clearTimeout(searchTimer); searchTimer = setTimeout(() => fetchData(1), 450) })

const onSortChange    = (val) => { sort.value = val; fetchData(1) }
const onPerPageChange = (val) => { perPage.value = val; fetchData(1) }

const confirmDelete = (id, name) => { deleteModal.show = true; deleteModal.targetId = id; deleteModal.targetName = name }
const executeDelete = () => {
  if (!deleteModal.targetId) return
  router.delete(route('accounting.chart-of-accounts.destroy', deleteModal.targetId), {
    preserveScroll: true,
    onSuccess: () => { deleteModal.show = false },
    onError: (errors) => { deleteModal.show = false; showToast(errors.general ?? 'Failed to delete.', 'danger') },
  })
}

const headers = ['No.', 'Name', 'Created At', 'Actions']
</script>

<template>
  <AppLayout>
    <div class="flex items-start justify-between flex-wrap gap-[var(--m)]">
      <SectionTitle text="Chart Of Account" />
      <Link v-if="can('create')" :href="route('accounting.chart-of-accounts.create')"><Button text="+ Add Chart Of Account" /></Link>
    </div>

    <!-- Toolbar -->
    <div class="flex items-center flex-wrap gap-[var(--m)]">
      <input v-model="search" type="search" placeholder="Search Chart Of Account..."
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
        :value="sort"
        @change="onSortChange"
      />

      <ExportDocs
        v-if="can('export')"
        :export-pdf-url="route('accounting.chart-of-accounts.export.pdf', query())"
        :export-excel-url="route('accounting.chart-of-accounts.export.excel', query())"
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
              <Link v-if="can('update')" :href="route('accounting.chart-of-accounts.edit', item.id)" class="text-success hover:underline font-medium text-[length:var(--s)]">Edit</Link>
              <button v-if="can('delete')" @click="confirmDelete(item.id, item.name)"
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
        No Chart Of Account found{{ search ? ' matching "' + search + '"' : '' }}.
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

    <Toast :show="toast.show" :message="toast.message" :type="toast.type" @close="closeToast" />
  </AppLayout>
</template>
