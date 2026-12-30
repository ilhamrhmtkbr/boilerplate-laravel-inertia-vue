import { reactive, watch } from 'vue'
import { usePage } from '@inertiajs/vue3'

/** Toast untuk pesan dari server (sudah diterjemahkan) dan pesan dari halaman. */
export default function useFlashToast() {
  const page = usePage()
  const toast = reactive({ show: false, message: '', type: 'success' })
  let timer = null

  const closeToast = () => { toast.show = false }
  const showToast = (message, type = 'success') => {
    Object.assign(toast, { show: true, message, type })
    clearTimeout(timer)
    timer = setTimeout(closeToast, 3500)
  }

  watch(() => page.props.flash, (flash) => {
    if (flash?.success) showToast(flash.success)
    else if (flash?.error) showToast(flash.error, 'danger')
  }, { immediate: true })

  return { toast, showToast, closeToast }
}
