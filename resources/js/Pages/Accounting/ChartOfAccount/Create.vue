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

const form  = useForm({ name: '' })
const toast = reactive({ show: false, message: '', type: 'success' })

const submit = () => {
  form.post(route('accounting.chart-of-accounts.store'), {
    preserveScroll: true,
    onSuccess: () => { toast.show=true; toast.message='Chart Of Accounts created successfully!'; toast.type='success'; form.reset(); setTimeout(()=>{toast.show=false},3000) },
    onError:   () => { toast.show=true; toast.message='Please check the form and try again.'; toast.type='danger'; setTimeout(()=>{toast.show=false},4000) },
  })
}
</script>

<template>
  <AppLayout>
    <div class="grid gap-[var(--xs)]">
      <SectionTitle text="Create Chart Of Accounts" />
      <Breadcrumb />
    </div>

    <CardWrapper>
      <h2 class="font-medium text-[length:var(--l)]">New Chart Of Accounts</h2>
      <p class="text-[length:var(--s)] text-link">Fill in the details to create a new record.</p>
      <hr class="my-[var(--m)]" />
      <div class="grid grid-cols-1 md:grid-cols-2 gap-[var(--m)]">
        <FormField v-model="form.name" id="name" label="Name" :error="form.errors.name" />
        <!-- TODO: add more FormField for entity-specific fields -->
      </div>
      <div class="flex items-center gap-[var(--m)] mt-[var(--l)]">
        <Button text="Save Chart Of Accounts" :loading="form.processing" @click="submit" />
        <Link :href="route('accounting.chart-of-accounts.index')"><Button text="Cancel" variant="primary" type="outline" /></Link>
      </div>
    </CardWrapper>

    <Toast :show="toast.show" :message="toast.message" :type="toast.type" @close="toast.show = false" />
  </AppLayout>
</template>
