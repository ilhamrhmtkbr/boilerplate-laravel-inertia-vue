<script setup>
import { reactive }      from 'vue'
import { useForm, Link } from '@inertiajs/vue3'
import AppLayout    from '@/Layouts/AppLayout.vue'
import CardWrapper  from '@/Components/Common/CardWrapper.vue'
import FormField    from '@/Components/Common/FormField.vue'
import Button       from '@/Components/Common/Button.vue'
import SectionTitle from '@/Components/Common/SectionTitle.vue'
import Breadcrumb   from '@/Components/Common/Breadcrumb.vue'
import Toast        from '@/Components/Common/Toast.vue'

const props = defineProps({
  generalLedger: { type: Object, required: true },
})

const form  = useForm({ name: props.generalLedger?.name ?? '' })
const toast = reactive({ show: false, message: '', type: 'success' })

const submit = () => {
  form.put(route('accounting.general-ledgers.update', props.generalLedger.id), {
    preserveScroll: true,
    onSuccess: () => { toast.show=true; toast.message='General Ledgers updated successfully!'; toast.type='success'; setTimeout(()=>{toast.show=false},3000) },
    onError:   () => { toast.show=true; toast.message='Please check the form and try again.'; toast.type='danger'; setTimeout(()=>{toast.show=false},4000) },
  })
}
</script>

<template>
  <AppLayout>
    <div class="grid gap-[var(--xs)]">
      <SectionTitle :text="'Edit General Ledgers: ' + generalLedger.name" />
      <Breadcrumb />
    </div>

    <CardWrapper>
      <h2 class="font-medium text-[length:var(--l)]">Edit General Ledgers</h2>
      <p class="text-[length:var(--s)] text-link">Update the information below.</p>
      <hr class="my-[var(--m)]" />
      <div class="grid grid-cols-1 md:grid-cols-2 gap-[var(--m)]">
        <FormField v-model="form.name" id="name" label="Name" :error="form.errors.name" />
        <!-- TODO: add more FormField for entity-specific fields -->
      </div>
      <div class="flex items-center gap-[var(--m)] mt-[var(--l)]">
        <Button text="Update General Ledgers" :loading="form.processing" @click="submit" />
        <Link :href="route('accounting.general-ledgers.show', generalLedger.id)"><Button text="View Detail" variant="primary" type="outline" /></Link>
        <Link :href="route('accounting.general-ledgers.index')"><Button text="Back to List" variant="primary" type="outline" /></Link>
      </div>
    </CardWrapper>

    <Toast :show="toast.show" :message="toast.message" :type="toast.type" @close="toast.show = false" />
  </AppLayout>
</template>
