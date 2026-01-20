# Laravel Auth Project

Proyek ini adalah **base setup untuk Laravel multi authentication** dengan sistem role-based access control yang siap pakai. Dirancang untuk mempercepat proses development aplikasi Laravel yang membutuhkan autentikasi dengan multiple roles (seperti Administrator dan User).

## Fitur yang Sudah Disiapkan

- ✅ User Registration & Login (dengan Breeze)
- ✅ Role-based Access Control (RBAC)
- ✅ Model User dengan relationship ke Role
- ✅ Migration untuk tabel roles dan penambahan role_id ke users
- ✅ Seeder untuk roles (Administrator, User) dan default admin user dan default admin user
- ✅ Middleware dan helper method untuk cek role
- ✅ **Admin Panel dengan Sidebar Navigation**
- ✅ **User Management (CRUD Operations)**
  - List users dengan pagination
  - Create new user dengan role assignment
  - Edit user (name, email, password, role)
  - Delete user dengan confirmation dialog
- ✅ **UI Components Modern**
  - Alert notifications
  - Confirmation dialogs
  - Password visibility toggle
  - Dark mode support
- ✅ Dashboard sederhana
- ✅ UI responsive dengan Tailwind CSS
- ✅ Docker setup lengkap untuk development

Dengan setup ini, Anda dapat langsung mulai coding fitur bisnis tanpa perlu setup autentikasi dari nol.

## Tech Stack

- **Backend**: Laravel 12.47.0 (PHP Framework)
- **PHP**: 8.3.30
- **Database**: MySQL 8.0
- **Web Server**: Nginx
- **Frontend Build Tool**: Vite (Node.js 20)
- **Containerization**: Docker & Docker Compose
- **Package Manager**: Composer (PHP), npm (Node.js)
- **Frontend Framework**: Alpine.js untuk interaktivitas
- **Styling**: Tailwind CSS dengan dark mode support

## Admin Features

### Admin Panel
- **Dashboard**: Halaman utama admin dengan navigasi sidebar
- **Role-based Access**: Hanya user dengan role Administrator yang dapat mengakses
- **Responsive Design**: Sidebar yang collapsible untuk mobile dan desktop

### User Management (CRUD)
- **List Users**: Tabel dengan pagination menampilkan semua users beserta role mereka
- **Create User**: Form untuk membuat user baru dengan validasi
  - Name, Email, Password, Confirm Password, Role selection
  - Password visibility toggle
- **Edit User**: Form untuk mengedit user existing
  - Update name, email, role
  - Optional password change (leave blank to keep current)
  - Password visibility toggle
- **Delete User**: Hapus user dengan confirmation dialog
- **Validation**: Server-side validation dengan error messages

### UI Components
- **Page Headers**: Komponen header yang konsisten di semua halaman
- **Alerts**: Notifikasi success/error messages
- **Confirmation Dialogs**: Modal untuk konfirmasi aksi destructive
- **Password Toggle**: Eye icon untuk show/hide password
- **Dark Mode**: Support untuk tema gelap/terang

### Security Features
- **CSRF Protection**: Semua form dilindungi CSRF token
- **Input Validation**: Validasi comprehensive untuk semua input
- **Password Hashing**: Password di-hash menggunakan bcrypt
- **Role Authorization**: Middleware untuk kontrol akses berdasarkan role

## Prerequisites

Sebelum menjalankan proyek ini, pastikan Anda telah menginstall:

- Docker & Docker Compose
- Git

## Installation & Setup

### 1. Clone Repository

```bash
git clone <repository-url>
cd struktur-organisasi
```

### 2. Setup Environment

Salin file environment example:

```bash
cp src/.env.example src/.env
```

Edit `src/.env` dan sesuaikan konfigurasi database:

```env
DB_CONNECTION=mysql
DB_HOST=db
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=root
DB_PASSWORD=root
```

### 3. Run Application with Docker

Jalankan semua service menggunakan Docker Compose:

```bash
USER_ID=$(id -u) GROUP_ID=$(id -g) docker compose up -d --build
```

Perintah ini akan:
- Membangun dan menjalankan container PHP-FPM (app)
- Menjalankan container Nginx (web server)
- Menjalankan container MySQL (database)
- Menjalankan container Node.js untuk development frontend

### 4. Generate Application Key

Setelah container berjalan, generate application key:

```bash
docker compose exec app php artisan key:generate
```

Ini akan membuat APP_KEY di file .env.

### 5. Setup Database & Default Users

Setelah container berjalan, jalankan migration dan seeder:

```bash
docker compose exec app php artisan migrate
docker compose exec app php artisan db:seed
```

Ini akan membuat:
- Tabel database yang diperlukan
- Role Administrator dan User
- User admin default: `admin@example.com` / `password123`
- User demo: `user@example.com` / `password123`

### 6. Access Application

Buka browser dan akses: http://localhost:8000

**Login Credentials:**
- **Admin**: admin@example.com / password123
- **User**: user@example.com / password123

## Available Commands

### Docker Commands

- Start containers: `USER_ID=$(id -u) GROUP_ID=$(id -g) docker compose up -d`
- Stop containers: `docker compose down`
- View logs: `docker compose logs -f`
- Enter app container: `docker compose exec app bash`
- Laravel commands: `docker compose exec app php artisan <command>`

### Laravel Commands

- Run migrations: `docker compose exec app php artisan migrate`
- Run seeders: `docker compose exec app php artisan db:seed`
- Create new migration: `docker compose exec app php artisan make:migration`
- Run tests: `docker compose exec app php artisan test`
- Create controller: `docker compose exec app php artisan make:controller`
- Create model: `docker compose exec app php artisan make:model`
- Create middleware: `docker compose exec app php artisan make:middleware`

### Testing

Jalankan test suite:

```bash
docker compose exec app php artisan test
```

#### Manual Testing Checklist

**Admin Panel:**
- [ ] Login sebagai Administrator redirect ke admin dashboard
- [ ] Login sebagai User tetap di dashboard regular
- [ ] Akses langsung `/admin/dashboard` tanpa auth redirect ke login
- [ ] Akses admin routes tanpa role Administrator return 403

**User CRUD:**
- [ ] List users menampilkan pagination
- [ ] Create user dengan validasi lengkap
- [ ] Edit user tanpa password change
- [ ] Edit user dengan password change
- [ ] Delete user dengan confirmation
- [ ] Role assignment bekerja dengan benar

**UI Components:**
- [ ] Password toggle berfungsi di create/edit forms
- [ ] Alert messages muncul setelah actions
- [ ] Confirmation dialog mencegah accidental delete
- [ ] Dark mode toggle berfungsi
- [ ] Responsive design di mobile/desktop

### Frontend Commands

- Development server: `docker compose exec node npm run dev`
- Build for production: `docker compose exec node npm run build`
- Preview build: `docker compose exec node npm run preview`
- Install packages: `docker compose exec node npm install`

## Usage Guide

### Admin Panel Access
1. Login sebagai user dengan role Administrator
2. Akses `/admin/dashboard` atau klik menu Admin di sidebar
3. Gunakan sidebar navigation untuk navigasi antar halaman admin

### User Management
1. **View Users**: Akses menu "Users" di sidebar untuk melihat list semua users
2. **Add User**: Klik tombol "Add New User" untuk membuat user baru
3. **Edit User**: Klik icon edit di tabel users untuk mengubah data user
4. **Delete User**: Klik icon delete dan konfirmasi untuk menghapus user

### Password Management
- Saat create user: Password wajib diisi dengan konfirmasi
- Saat edit user: Password optional (kosongkan untuk tetap menggunakan password lama)
- Gunakan eye icon untuk toggle visibility password

### Role Assignment
- Administrator: Akses penuh ke admin panel
- User: Akses terbatas ke dashboard regular

## API Endpoints (Future Enhancement)

Project ini dapat dikembangkan menjadi API dengan menambahkan:
- API routes untuk mobile app
- JWT authentication
- Rate limiting
- API documentation dengan Swagger/OpenAPI

## Project Structure

```
src/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/
│   │   │   │   ├── UserController.php  # CRUD operations untuk users
│   │   │   └── AdminController.php     # Dashboard admin
│   │   ├── Middleware/
│   │   │   └── CheckRole.php           # Middleware untuk role authorization
│   │   └── Requests/                   # Form request classes (jika diperlukan)
│   ├── Models/
│   │   ├── User.php                    # User model dengan role relationship
│   │   └── Role.php                    # Role model
│   └── Providers/
├── database/
│   ├── migrations/
│   │   ├── *_create_roles_table.php
│   │   └── *_add_role_id_to_users_table.php
│   └── seeders/
│       ├── DatabaseSeeder.php
│       ├── RoleSeeder.php
│       └── UserSeeder.php             # Seeder untuk default admin & demo users
├── resources/
│   ├── views/
│   │   ├── admin/
│   │   │   ├── dashboard.blade.php
│   │   │   └── users/
│   │   │       ├── index.blade.php     # List users
│   │   │       ├── create.blade.php    # Create user form
│   │   │       └── edit.blade.php      # Edit user form
│   │   ├── components/
│   │   │   ├── page-header.blade.php   # Header component
│   │   │   ├── alert.blade.php         # Alert notifications
│   │   │   └── confirm-dialog.blade.php # Confirmation dialogs
│   │   ├── layouts/
│   │   │   ├── admin.blade.php         # Admin layout dengan sidebar
│   │   │   └── app.blade.php
│   └── js/
├── routes/
│   ├── web.php                         # Routes dengan admin prefix
│   └── auth.php
├── public/
└── docker/
    ├── php/
    │   └── Dockerfile
    └── nginx/
        └── default.conf
```

## Routes & Controllers

### Admin Routes
```php
// Admin Dashboard
GET /admin/dashboard

// User Management (Resource Routes)
GET    /admin/users          # List users
GET    /admin/users/create   # Show create form
POST   /admin/users          # Store new user
GET    /admin/users/{id}/edit # Show edit form
PUT    /admin/users/{id}     # Update user
DELETE /admin/users/{id}     # Delete user
```

### Controllers
- **AdminController**: Menangani dashboard admin
- **Admin\UserController**: Menangani semua operasi CRUD untuk users
  - `index()`: Menampilkan list users dengan pagination
  - `create()`: Menampilkan form create user
  - `store()`: Menyimpan user baru
  - `edit()`: Menampilkan form edit user
  - `update()`: Update data user
  - `destroy()`: Hapus user

### Middleware
- **CheckRole**: Memastikan user memiliki role yang diperlukan untuk mengakses route admin

## Troubleshooting

### Port Conflicts

Jika port 8000 atau 3307 sudah digunakan, edit `docker-compose.yml`:

```yaml
nginx:
  ports:
    - "8001:80"  # Ubah dari 8000 ke 8001

db:
  ports:
    - "3308:3306"  # Ubah dari 3307 ke 3308
```

### Database Connection Issues

Pastikan container database sudah running:

```bash
docker compose ps
```

Jika masih bermasalah, cek logs:

```bash
docker compose logs db
```

### Permission Issues

Jika ada masalah permission di Linux:

```bash
sudo chown -R $USER:$USER .
```

## Future Enhancements

### Admin Panel Improvements
- [ ] Dashboard statistics (total users, active users, etc.)
- [ ] User search and filtering
- [ ] Bulk actions (delete multiple users)
- [ ] User activity logs/audit trail
- [ ] Export users to CSV/Excel
- [ ] User profile pictures upload

### Security Enhancements
- [ ] Two-factor authentication (2FA)
- [ ] Password strength requirements
- [ ] Account lockout after failed attempts
- [ ] Session management
- [ ] IP whitelist/blacklist

### UI/UX Improvements
- [ ] Advanced data tables dengan sorting
- [ ] Real-time notifications
- [ ] Loading states dan skeleton screens
- [ ] Better error handling dan user feedback
- [ ] Keyboard shortcuts
- [ ] Accessibility improvements (ARIA labels, screen reader support)

### API Development
- [ ] RESTful API untuk mobile app integration
- [ ] API authentication dengan Sanctum/Passport
- [ ] API documentation dengan Swagger
- [ ] Rate limiting dan throttling
- [ ] API versioning

### Performance & Scalability
- [ ] Database indexing optimization
- [ ] Caching dengan Redis
- [ ] Queue system untuk email notifications
- [ ] Database connection pooling
- [ ] CDN integration untuk assets

### DevOps & Deployment
- [ ] CI/CD pipeline setup
- [ ] Automated testing
- [ ] Docker production setup
- [ ] Monitoring dan logging
- [ ] Backup strategies

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
