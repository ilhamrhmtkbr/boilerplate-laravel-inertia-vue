/**
 * recaptcha.js — lazy-loads reCAPTCHA v3 and exposes getToken().
 *
 * Usage:
 *   import { loadRecaptcha, getRecaptchaToken } from '@/Utils/recaptcha.js'
 *
 *   onMounted(async () => {
 *     await loadRecaptcha()
 *     recaptchaReady.value = true
 *   })
 *
 *   const token = await getRecaptchaToken('login')
 */

let loaded = false

export const loadRecaptcha = () => {
  const siteKey = import.meta.env.VITE_RECAPTCHA_SITE_KEY
  if (!siteKey || loaded) return Promise.resolve()

  return new Promise((resolve) => {
    const script   = document.createElement('script')
    script.src     = `https://www.google.com/recaptcha/api.js?render=${siteKey}`
    script.async   = true
    script.defer   = true
    script.onload  = () => { loaded = true; resolve() }
    script.onerror = () => resolve()   // degrade gracefully in dev
    document.head.appendChild(script)
  })
}

export const getRecaptchaToken = async (action = 'login') => {
  const siteKey = import.meta.env.VITE_RECAPTCHA_SITE_KEY
  if (!siteKey || typeof window.grecaptcha === 'undefined') return ''
  return new Promise((resolve) => {
    window.grecaptcha.ready(() => {
      window.grecaptcha
        .execute(siteKey, { action })
        .then(resolve)
        .catch(() => resolve(''))
    })
  })
}
