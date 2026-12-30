# .env untuk Inertia Vue + session auth

```dotenv
APP_URL=http://localhost:8000
SESSION_DRIVER=database
SESSION_SECURE_COOKIE=false   # true di production (HTTPS)
SESSION_SAME_SITE=lax

# Kosongkan bila tidak memakai login Google
GOOGLE_CLIENT_ID=
VITE_GOOGLE_CLIENT_ID="${GOOGLE_CLIENT_ID}"
GOOGLE_AUTO_REGISTER=false

# Default aktif hanya bila APP_ENV=production
RECAPTCHA_ENABLED=false
RECAPTCHA_SITE_KEY=
VITE_RECAPTCHA_SITE_KEY="${RECAPTCHA_SITE_KEY}"
RECAPTCHA_SECRET_KEY=
RECAPTCHA_MIN_SCORE=0.5

DDD_PDF_MAX_ROWS=500

# Wajib diisi agar email reset password benar-benar terkirim
MAIL_MAILER=log

# Bahasa pesan: en atau id
APP_LOCALE=id

# Notifikasi Slack untuk error (tanpa kode). LOG_LEVEL berlaku juga untuk log file.
LOG_STACK=single,slack
LOG_SLACK_WEBHOOK_URL=https://hooks.slack.com/services/xxx
LOG_LEVEL=error
```
