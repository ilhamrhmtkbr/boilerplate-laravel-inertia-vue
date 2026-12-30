<script setup>
import { useForm, Link } from '@inertiajs/vue3'
import AppLayout    from '@/Layouts/AppLayout.vue'
import CardWrapper  from '@/Components/Common/CardWrapper.vue'
import FormField    from '@/Components/Common/FormField.vue'
import Button       from '@/Components/Common/Button.vue'
import SectionTitle from '@/Components/Common/SectionTitle.vue'
import Breadcrumb   from '@/Components/Common/Breadcrumb.vue'
import Toast        from '@/Components/Common/Toast.vue'
import useFlashToast from '@/Utils/useFlashToast'

const form  = useForm({ name: '' })
const { toast, showToast, closeToast } = useFlashToast()

const submit = () => {
  form.post(route('accounting.chart-of-accounts.store'), {
    preserveScroll: true,
    onError: (errors) => showToast(errors.general ?? 'Please check the form and try again.', 'danger'),
  })
}
</script>

<template>
  <AppLayout>
    <div class="grid gap-[var(--xs)]">
      <SectionTitle text="Create Chart Of Account" />
      <Breadcrumb />
    </div>

    <CardWrapper>
      <h2 class="font-medium text-[length:var(--l)]">New Chart Of Account</h2>
      <p class="text-[length:var(--s)] text-link">Fill in the details to create a new record.</p>
      <hr class="my-[var(--m)]" />
      <div class="grid grid-cols-1 md:grid-cols-2 gap-[var(--m)]">
        <FormField v-model="form.name" id="name" label="Name" :error="form.errors.name" />
        <!-- TODO: add more FormField for entity-specific fields -->
      </div>
      <div class="flex items-center gap-[var(--m)] mt-[var(--l)]">
        <Button text="Save Chart Of Account" :loading="form.processing" @click="submit" />
        <Link :href="route('accounting.chart-of-accounts.index')"><Button text="Cancel" variant="primary" type="outline" /></Link>
      </div>
    </CardWrapper>

    <Toast :show="toast.show" :message="toast.message" :type="toast.type" @close="closeToast" />
  </AppLayout>
</template>
