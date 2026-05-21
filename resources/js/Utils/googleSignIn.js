/**
 * googleSignIn.js — initialises Google Identity Services (GSI) SDK
 * and renders the Sign In With Google button.
 *
 * Usage:
 *   import { initGoogleSignIn } from '@/Utils/googleSignIn.js'
 *
 *   onMounted(() => {
 *     initGoogleSignIn('google-btn-id', (credential) => {
 *       // credential is the raw Google ID token string
 *       handleGoogleLogin(credential)
 *     })
 *   })
 */

export const initGoogleSignIn = (buttonElementId, onCredential) => {
  const clientId = import.meta.env.VITE_GOOGLE_CLIENT_ID
  if (!clientId) {
    console.warn('[Google Sign-In] VITE_GOOGLE_CLIENT_ID not set.')
    return
  }

  const script   = document.createElement('script')
  script.src     = 'https://accounts.google.com/gsi/client'
  script.async   = true
  script.onload  = () => {
    window.google?.accounts?.id?.initialize({
      client_id:             clientId,
      callback:              (resp) => onCredential(resp.credential),
      auto_select:           false,
      cancel_on_tap_outside: true,
    })

    const el = document.getElementById(buttonElementId)
    if (el) {
      window.google?.accounts?.id?.renderButton(el, {
        theme: 'outline',
        size:  'large',
        width: '100%',
        text:  'signin_with',
      })
    }
  }
  script.onerror = () => console.warn('[Google Sign-In] Failed to load GSI script.')
  document.head.appendChild(script)
}
