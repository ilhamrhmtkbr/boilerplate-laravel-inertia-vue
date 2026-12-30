// DIBUAT OTOMATIS dari MODULES setiap generate. Jangan diedit.

export const navItems = [
  { type: 'link', to: '/dashboard', svg: 'dashboard', text: 'Dashboard' },
  { type: 'sublinks', svg: 'accounting', text: 'Accounting', links: [
    { to: '/accounting/chart-of-accounts', svg: 'chart-of-accounts', text: 'Chart Of Account' },
  ] },
]
