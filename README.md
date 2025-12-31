# Track Vehicle - Fleet Management System

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-10.x-red?style=for-the-badge&logo=laravel" alt="Laravel">
  <img src="https://img.shields.io/badge/PHP-8.1+-blue?style=for-the-badge&logo=php" alt="PHP">
  <img src="https://img.shields.io/badge/Tailwind-CSS-38B2AC?style=for-the-badge&logo=tailwind-css" alt="Tailwind">
</p>

Platform tracking kendaraan modern dengan tampilan real-time, manajemen driver, dan laporan perjalanan lengkap untuk bisnis Anda.

## 🌐 Live Demo

**Production URL**: [https://track.farizahmad.com/](https://track.farizahmad.com/)

## ✨ Fitur

- 📍 **Real-time GPS Tracking** - Pantau lokasi kendaraan secara akurat
- 👤 **Manajemen Driver** - Kelola driver dengan mudah dan assign trip
- 📊 **Laporan Lengkap** - Insight mendalam tentang rute perjalanan
- 🎨 **Lofi Animated UI** - Desain modern dengan animasi halus
- 📱 **Responsive Design** - Support Phone, Tablet, Desktop

## 🚀 Quick Start

### Requirements

- PHP >= 8.1
- Composer
- Node.js >= 16
- MySQL/MariaDB

### Installation

```bash
# Clone repository
git clone https://github.com/fariz7172/Track-Marketing.git
cd Track-Marketing

# Install dependencies
composer install
npm install

# Setup environment
cp .env.example .env
php artisan key:generate

# Configure database in .env
# DB_DATABASE=your_database
# DB_USERNAME=your_username
# DB_PASSWORD=your_password

# Run migrations
php artisan migrate --seed

# Build assets
npm run build

# Create storage link
php artisan storage:link

# Start server
php artisan serve
```

## 📦 Push ke GitHub

```bash
# Initialize git
git init

# Add all files
git add .

# Commit
git commit -m "Initial commit"

# Set branch name
git branch -M main

# Add remote
git remote add origin https://github.com/your-username/your-repo.git

# Push
git push -u origin main
```

## 🌍 Deploy ke Hostinger

### 1. SSH ke Server

```bash
ssh -p 65002 username@your-server-ip
```

### 2. Masuk ke Direktori

```bash
cd /home/username/domains/yourdomain.com/public_html/subdomain
```

### 3. Clone Repository

```bash
git clone https://github.com/your-username/your-repo.git .
```

### 4. Install Dependencies

```bash
composer install --no-dev --optimize-autoloader
```

### 5. Setup Environment

```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` dengan credentials Hostinger:
```env
APP_NAME="Track Vehicle"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com

DB_DATABASE=your_hostinger_db
DB_USERNAME=your_hostinger_user
DB_PASSWORD=your_password
```

### 6. Run Migrations

```bash
php artisan migrate --force
php artisan db:seed --force
```

### 7. Create Storage Link

```bash
ln -sf ../storage/app/public public/storage
```

### 8. Setup .htaccess (Root Directory)

Buat file `.htaccess` di root folder (bukan di public):

```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteRule ^(.*)$ public/$1 [L]
</IfModule>
```

### 9. Cache Config

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### 10. Set Permissions

```bash
chmod -R 755 storage bootstrap/cache
```

## 🎨 Color Palette

| Color | Hex | Usage |
|-------|-----|-------|
| Primary Blue | `#4A90B8` | 60% - Main color |
| Sage Green | `#A8C8A8` | 30% - Secondary |
| Coral/Peach | `#FFB5A7` | 10% - Accent |

## 📁 Project Structure

```
Track-Marketing/
├── app/
│   ├── Http/Controllers/
│   │   ├── Admin/          # Admin controllers
│   │   └── Driver/         # Driver controllers
│   └── Models/             # Eloquent models
├── resources/
│   ├── css/app.css         # Tailwind + Custom styles
│   └── views/
│       ├── admin/          # Admin views
│       ├── driver/         # Driver views
│       └── welcome.blade.php  # Landing page
├── routes/
│   ├── web.php             # Web routes
│   └── api.php             # API routes
└── public/
    └── build/              # Vite build output
```

## 📄 License

MIT License - see [LICENSE](LICENSE) file.

## 👨‍💻 Author

**Fariz Ahmad**
- GitHub: [@fariz7172](https://github.com/fariz7172)
