# Laravel ERP Boilerplate — Inertia + React

A modern **Laravel ERP Boilerplate** powered by **Inertia.js + React**, built with **Clean Architecture / DDD**, complete authentication, reusable CRUD generator, and production-ready frontend components.

Built for developers who want to ship ERP/Admin Panel projects faster without repeating the same setup over and over.

---

## ✨ Features

### Backend (Laravel)

- ✅ Laravel Session Authentication
- ✅ Sanctum Stateful Authentication
- ✅ Clean Architecture / DDD Structure
- ✅ Domain → Application → Infrastructure → Presentation Layers
- ✅ CRUD Generator per Entity
- ✅ Form Request Validation
- ✅ API Resources & Resource Collections
- ✅ PDF Export (List & Detail)
- ✅ Excel Export
- ✅ Google One Tap Authentication
- ✅ reCAPTCHA v3 Integration
- ✅ Password Reset (Laravel Password Broker)
- ✅ Repository Pattern
- ✅ Service Layer
- ✅ DTO Pattern
- ✅ Action / Use Case Pattern

### Frontend (React + Inertia)

- ✅ **Frontend Components Ready to Use**
- ✅ Reusable Form Components
- ✅ CRUD Pages Generator
- ✅ Auth Pages Included
- ✅ React Hook Form Support
- ✅ Yup Validation Ready
- ✅ Loading States
- ✅ Error Handling
- ✅ Pagination
- ✅ Search & Filter
- ✅ Clean Folder Structure
- ✅ Layout System
- ✅ Responsive UI Ready
- ✅ Easy to Customize

---

## 🏗 Architecture

This boilerplate follows **Domain-Driven Design (DDD)** and **Clean Architecture** principles.

```txt
app/
├── Domain/
│   ├── Entities/
│   ├── Repositories/
│   └── Services/
│
├── Application/
│   ├── DTOs/
│   └── Actions/
│
├── Infrastructure/
│   ├── Persistence/
│   ├── Repositories/
│   └── Exports/
│
└── Presentation/
    ├── Controllers/
    ├── Requests/
    ├── Resources/
    └── PDF/
```

Each entity is fully generated with proper separation of concerns.

---

## 📦 Generated Per Entity

Each generated module includes approximately **23 files per entity**.

### ① Domain Layer
- Entity
- Repository Interface
- Domain Service

### ② Application Layer
- DTO
- GetListAction
- GetByIdAction
- CreateAction
- UpdateAction
- DeleteAction

### ③ Infrastructure Layer
- Eloquent Model
- Repository Implementation
- Excel Export

### ④ Presentation Layer
- Inertia Controller
- Store Request
- Update Request
- Json Resource
- Resource Collection
- PDF Views (List & Detail)

### ⑤ React Pages
- Index Page
- Create Page
- Edit Page
- Show Page

---

## 🔐 Authentication Included

Ready-to-use authentication system:

### Auth Pages

- `Login.jsx`
- `Register.jsx`
- `ForgotPassword.jsx`
- `ResetPassword.jsx`

### Included Features

- Email & Password Login
- Google One Tap Login
- reCAPTCHA v3 Protection
- Password Reset Flow
- Session Authentication
- Sanctum Stateful Middleware
- Protected Routes

---

## ⚛ Frontend Ready Components

This boilerplate comes with **ready-to-use frontend components** to speed up development.

Example:

```txt
resources/js/
├── Components/
│   ├── Form/
│   ├── UI/
│   ├── Table/
│   ├── Modal/
│   ├── Button/
│   └── Layout/
│
├── Pages/
│   ├── Auth/
│   └── Modules/
│
├── Layouts/
│
├── Hooks/
│
└── Utils/
```

You can immediately start building features without spending hours on setup.

---

## 🚀 Installation

### 1. Install Dependencies

```bash
composer require laravel/sanctum \
maatwebsite/excel \
barryvdh/laravel-dompdf \
inertiajs/inertia-laravel
```

Install frontend dependency:

```bash
npm install @inertiajs/react
```

---

### 2. Run Boilerplate Generator

```bash
bash setup-project-inertia-react.sh
```

Or overwrite existing files:

```bash
bash setup-project-inertia-react.sh --force
```

---

### 3. Publish Packages

```bash
php artisan vendor:publish
```

For Sanctum & Inertia.

---

### 4. Database Migration

```bash
php artisan migrate
```

---

### 5. Configure Providers

Register required providers in:

```txt
bootstrap/providers.php
```

---

### 6. Configure App Bootstrap

Follow setup instructions inside:

```txt
ENV_ADDITIONS.md
```

---

### 7. Install Frontend Packages

```bash
npm install
npm run dev
```

---

### 8. Generate Components

```bash
bash generate-components.sh
```

---

## 📁 Example Generated Module

Example generated module:

```txt
Product/
├── Domain/
├── Application/
├── Infrastructure/
├── Presentation/
└── React Pages/
```

Generated pages:

```txt
/product
/product/create
/product/:id
/product/:id/edit
```

---

## 🛠 Tech Stack

### Backend
- Laravel
- Sanctum
- Inertia.js
- DomPDF
- Laravel Excel

### Frontend
- React
- Inertia React
- React Hook Form
- Yup
- Axios

### Authentication
- Session Authentication
- Google One Tap
- reCAPTCHA v3

---

## 🎯 Why This Boilerplate?

Instead of spending days setting up:

- authentication
- DDD architecture
- reusable CRUD
- frontend structure
- form validation
- exports
- PDF generation
- reusable components

You can start building business logic immediately.

Focus on features, not repetitive setup.

---

## 📸 Included Ready Pages

- Dashboard
- Authentication Pages
- CRUD Module Pages
- Detail Page
- Form Page
- Export Features

---

## 🤝 Contributing

Pull requests are welcome.

For major changes, please open an issue first to discuss what you would like to change.

---

## 📄 License

MIT License

---

## ⭐ Support

If this project helps you, consider giving it a **star** on GitHub.
