# Laravel ERP — Blade Complete Boilerplate Generator

Boilerplate generator untuk membangun **ERP / CRUD system Laravel berbasis Blade** dengan arsitektur **DDD (Domain-Driven Design) + Clean Architecture + Onion Architecture**.

Generator ini otomatis membuat struktur project enterprise-ready dengan pemisahan layer yang jelas:

- **Domain**
- **Application**
- **Infrastructure**
- **Presentation**
- **Blade Views**

Cocok untuk:

- ERP System
- Inventory Management
- POS / Accounting
- Admin Panel
- Internal Company System
- Enterprise CRUD Application

---

## ✨ Features

### 🏛 Clean Architecture (DDD / Onion)

Menggunakan pendekatan **Domain-Driven Design** agar codebase scalable, maintainable, dan mudah di-test.

### Generated Layers per Entity

Untuk setiap entity, generator akan membuat:

#### ① Domain Layer

- Entity
- Repository Interface
- Domain Service

#### ② Application Layer

- DTO
- GetListAction
- GetByIdAction
- CreateAction
- UpdateAction
- DeleteAction

#### ③ Infrastructure Layer

- Eloquent Model
- Repository Implementation
- Excel Export

#### ④ Presentation Layer

- Blade Controller
- Form Requests
- Json Resource
- Resource Collection
- PDF Blade View (List)
- PDF Blade View (Detail)

#### ⑤ Blade Views

- Index Page
- Create Page
- Edit Page
- Show Page

---

## 🔐 Authentication System

Menggunakan **Laravel Session Authentication (`web guard`)**.

### Included Features

✅ Login Session (`Auth::attempt()`)

✅ Session Regeneration

✅ CSRF Protection

✅ Protected Routes via Middleware

✅ Google One Tap Login

✅ Google OAuth ID Token Validation

✅ reCAPTCHA v3 Protection

✅ Forgot Password

✅ Reset Password

✅ Laravel Password Broker

### Generated Auth Pages

```txt
resources/views/auth/

├── login.blade.php
├── register.blade.php
├── forgot-password.blade.php
└── reset-password.blade.php
```

---

## 📁 Project Structure

```txt
app/
├── Domain/
│   └── User/
│       ├── Entities/
│       ├── Repositories/
│       └── Services/
│
├── Application/
│   └── User/
│       ├── DTOs/
│       └── Actions/
│
├── Infrastructure/
│   └── Persistence/
│       ├── Models/
│       ├── Repositories/
│       └── Exports/
│
└── Presentation/
    └── Http/
        ├── Controllers/
        ├── Requests/
        └── Resources/
```

---

## 📦 Requirements

Pastikan project Laravel sudah tersedia.

### Package Required

Install dependency berikut:

```bash
composer require maatwebsite/excel barryvdh/laravel-dompdf
```

---

## 🚀 Installation

### 1. Masuk ke Project Laravel

```bash
cd your-laravel-project
```

### 2. Jalankan Generator

```bash
bash setup-project-blade.sh
```

### Available Flags

#### `--force`

Overwrite file yang sudah ada.

```bash
bash setup-project-blade.sh --force
```

#### `--with-components`

Auto generate reusable Blade components.

```bash
bash setup-project-blade.sh --with-components
```

Gabungkan keduanya:

```bash
bash setup-project-blade.sh --force --with-components
```

---

## 🧩 Blade Components

Boilerplate menggunakan reusable Blade components dari script:

```bash
generate-components-blade.sh
```

Generate manual:

```bash
bash generate-components-blade.sh resources/views
```

Atau gunakan:

```bash
--with-components
```

untuk auto-generate saat setup.

---

## 📄 Generated Files

### Per Entity (~23 Files)

```txt
Domain
├── Entity
├── RepositoryInterface
└── DomainService

Application
├── DTO
├── GetListAction
├── GetByIdAction
├── CreateAction
├── UpdateAction
└── DeleteAction

Infrastructure
├── EloquentModel
├── Repository
└── ExcelExport

Presentation
├── BladeController
├── StoreRequest
├── UpdateRequest
├── JsonResource
├── ResourceCollection
├── PDF List View
└── PDF Detail View

Blade Views
├── index.blade.php
├── create.blade.php
├── edit.blade.php
└── show.blade.php
```

---

## 🔧 Next Steps

Setelah generator selesai:

### 1. Install dependency

```bash
composer require maatwebsite/excel barryvdh/laravel-dompdf
```

### 2. Jalankan migration

```bash
php artisan migrate
```

### 3. Register Providers

Tambahkan provider di:

```txt
bootstrap/providers.php
```

### 4. Setup Guest Alias

Tambahkan alias middleware di:

```txt
bootstrap/app.php
```

### 5. Generate Blade Components

```bash
bash generate-components-blade.sh resources/views
```

Atau gunakan:

```bash
bash setup-project-blade.sh --with-components
```

### 6. Read ENV Configuration

Baca file:

```txt
ENV_ADDITIONS_BLADE.md
```

untuk konfigurasi tambahan seperti:

- Google One Tap
- reCAPTCHA v3
- Mail Configuration
- PDF
- Export Excel

---

## 🛡 Security

Security bawaan yang sudah disiapkan:

- CSRF Protection
- Session Regeneration
- reCAPTCHA v3
- Google ID Token Verification
- Auth Middleware
- Password Broker
- Form Request Validation

---

## 🎯 Why This Boilerplate?

Karena project Laravel besar biasanya cepat berantakan:

❌ Fat Controller  
❌ Business logic bercampur  
❌ Query tersebar  
❌ Sulit maintenance

Boilerplate ini memisahkan tanggung jawab dengan jelas:

```txt
Domain → Business Rules
Application → Use Cases
Infrastructure → Database / External
Presentation → HTTP Layer
Blade → UI Layer
```

Sehingga:

✅ Scalable  
✅ Maintainable  
✅ Testable  
✅ Enterprise Ready  
✅ Consistent Structure

---

## 📌 Example Usage

Generate ERP CRUD system dengan struktur enterprise:

```bash
bash setup-project-blade.sh --with-components
```

Lalu tinggal buat migration & entity sesuai kebutuhan.

---

## 🤝 Contributing

Pull request dan improvement sangat terbuka.

Kalau menemukan bug atau punya ide improvement, silakan buat issue atau PR.

---

## 📄 License

MIT License

---

## ⭐ Support

Kalau project ini membantu, jangan lupa kasih **star** di repository GitHub ⭐
