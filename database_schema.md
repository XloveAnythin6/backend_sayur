# Database Schema Design

Berikut adalah rancangan skema database untuk fitur **Login (Autentikasi)** dan **Manajemen Menu**. Skema ini dirancang menggunakan pendekatan Relasional (SQL) yang kompatibel dengan SQLite (untuk lokal Flutter) atau MySQL/PostgreSQL (untuk backend).

## 1. Modul Login (Users)

Tabel ini menyimpan data pengguna untuk keperluan autentikasi.

### Tabel: `users`

| Kolom | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id` | INTEGER (PK) | Primary Key, Auto Increment |
| `username` | VARCHAR(50) | Unik, untuk login |
| `password` | VARCHAR(255) | Hash password (jangan simpan plain text) |
| `full_name` | VARCHAR(100) | Nama lengkap pengguna |
| `role` | VARCHAR(20) | Peran user (misal: `admin`, `staff`, `cashier`) |
| `created_at` | DATETIME | Waktu pembuatan akun |
| `last_login` | DATETIME | Waktu terakhir login (opsional) |

```sql
CREATE TABLE users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    username TEXT NOT NULL UNIQUE,
    password TEXT NOT NULL,
    full_name TEXT,
    role TEXT DEFAULT 'staff',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP
);
```

---

## 2. Modul Menu

Modul ini terdiri dari Kategori dan Item Menu.

### Tabel: `categories`

Mengelompokkan menu agar lebih rapi (misal: Makanan, Minuman, Snack).

| Kolom | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id` | INTEGER (PK) | Primary Key, Auto Increment |
| `name` | VARCHAR(50) | Nama kategori |
| `icon_path` | VARCHAR(255) | Path asset atau URL icon kategori (opsional) |

```sql
CREATE TABLE categories (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    icon_path TEXT
);
```

### Tabel: `menu_items`

Menyimpan daftar menu yang dijual.

| Kolom | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id` | INTEGER (PK) | Primary Key, Auto Increment |
| `category_id` | INTEGER (FK) | Foreign Key ke tabel `categories` |
| `name` | VARCHAR(100) | Nama menu |
| `description` | TEXT | Deskripsi singkat menu |
| `price` | DECIMAL(10,2) | Harga satuan |
| `image_path` | VARCHAR(255) | Path gambar menu |
| `is_available` | BOOLEAN | Status ketersediaan (1 = Ada, 0 = Habis) |
| `created_at` | DATETIME | Waktu ditambahkan |

```sql
CREATE TABLE menu_items (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    category_id INTEGER NOT NULL,
    name TEXT NOT NULL,
    description TEXT,
    price REAL NOT NULL,
    image_path TEXT,
    is_available INTEGER DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories (id) ON DELETE CASCADE
);
```

## Relasi Antar Tabel

```mermaid
erDiagram
    USERS {
        int id pk
        string username
        string password
        string role
    }
    CATEGORIES {
        int id pk
        string name
    }
    MENU_ITEMS {
        int id pk
        int category_id fk
        string name
        double price
    }

    CATEGORIES ||--|{ MENU_ITEMS : contains
```
