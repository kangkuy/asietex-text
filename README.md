# PT Asietex Sinar Indopratama Test

## Features

* crud
* transaksi
* autentikasi
* relasi

## Requirements

* PHP >= 8.2
* Composer
* MySQL / MariaDB

## Installation

### 1. Clone Repository

```bash
git clone https://github.com/kangkuy/asietex-text.git
cd asietex-text
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Copy Environment File

```bash
cp .env.example .env
```

Windows:

```cmd
copy .env.example .env
```

### 4. Configure Environment

Edit file `.env` sesuai konfigurasi database.

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=asietex_db
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Generate Application Key

```bash
php artisan key:generate
```

### 6. Run Migration & Seeder

```bash
php artisan migrate --seed
```

atau

```bash
php artisan migrate:fresh --seed
```

### 7. Start Development Server

```bash
php artisan serve
```

Aplikasi dapat diakses melalui:

```
http://127.0.0.1:8000
```

## Default Account

Super Admin

```
Email    : superadmin@example.com
Password : 1234
```
