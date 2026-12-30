import { usePage } from '@inertiajs/vue3'

/** const can = useCan('finance.accounts');  can('create') */
export default function useCan(resource) {
  const page = usePage()

  return (action) => {
    const { auth } = page.props
    return auth.roles.includes('admin') || auth.permissions.includes(`${resource}.${action}`)
  }
}
