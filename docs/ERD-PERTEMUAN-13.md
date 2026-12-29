# ERD SI-RUSUNAWA - PERTEMUAN 13

## 1. Deskripsi

Entity Relationship Diagram (ERD) SI-RUSUNAWA menggambarkan struktur database yang digunakan dalam sistem pengelolaan rumah susun mahasiswa.

Pada Pertemuan 13, proyek dikembangkan dengan menambahkan fitur baru yaitu Pengumuman (Announcements) untuk menyampaikan informasi kepada mahasiswa atau penghuni rusunawa.

## 2. Struktur Tabel Existing

### A. Tabel users

| Kolom | Tipe Data | Keterangan |
|---|---|---|
| id | BIGINT | Primary Key |
| name | VARCHAR | Nama pengguna |
| email | VARCHAR | Unique |
| email_verified_at | TIMESTAMP | Nullable |
| password | VARCHAR | Password |
| remember_token | VARCHAR | Token login |
| nim | VARCHAR | Unique, Nullable |
| phone | VARCHAR | Nullable |
| role | VARCHAR | Default: mahasiswa |
| created_at | TIMESTAMP | Waktu dibuat |
| updated_at | TIMESTAMP | Waktu diperbarui |

### B. Tabel rooms

| Kolom | Tipe Data | Keterangan |
|---|---|---|
| id | BIGINT | Primary Key |
| room_number | VARCHAR | Unique |
| building | VARCHAR | Nullable |
| type | VARCHAR | Nullable |
| capacity | INTEGER | Default: 1 |
| price | DECIMAL(12,2) | Default: 0 |
| description | TEXT | Nullable |
| status | VARCHAR | Default: available |
| created_at | TIMESTAMP | Waktu dibuat |
| updated_at | TIMESTAMP | Waktu diperbarui |

### C. Tabel room_facilities

| Kolom | Tipe Data | Keterangan |
|---|---|---|
| id | BIGINT | Primary Key |
| room_id | BIGINT | Foreign Key ke rooms.id |
| facility_name | VARCHAR | Nama fasilitas |
| description | TEXT | Nullable |
| created_at | TIMESTAMP | Waktu dibuat |
| updated_at | TIMESTAMP | Waktu diperbarui |

Foreign Key:
- room_id mengarah ke rooms.id.
- ON DELETE CASCADE.

### D. Tabel bookings

| Kolom | Tipe Data | Keterangan |
|---|---|---|
| id | BIGINT | Primary Key |
| user_id | BIGINT | Foreign Key ke users.id |
| room_id | BIGINT | Foreign Key ke rooms.id |
| nim | VARCHAR | NIM mahasiswa |
| phone | VARCHAR | Nullable |
| booking_date | DATE | Tanggal pemesanan |
| check_in_date | DATE | Tanggal check-in |
| notes | TEXT | Nullable |
| status | VARCHAR | Default: pending |
| admin_notes | TEXT | Nullable |
| checked_in_at | TIMESTAMP | Nullable |
| checked_out_at | TIMESTAMP | Nullable |
| created_at | TIMESTAMP | Waktu dibuat |
| updated_at | TIMESTAMP | Waktu diperbarui |

Foreign Key:
- user_id mengarah ke users.id (ON DELETE CASCADE).
- room_id mengarah ke rooms.id (ON DELETE RESTRICT).

## 3. Relasi Antar Tabel Existing

1. Satu user dapat memiliki banyak booking.
2. Satu room dapat memiliki banyak booking.
3. Satu room dapat memiliki banyak room_facilities.

## 4. ERD Existing

```mermaid
erDiagram
    USERS ||--o{ BOOKINGS : membuat
    ROOMS ||--o{ BOOKINGS : dipesan
    ROOMS ||--o{ ROOM_FACILITIES : memiliki

    USERS {
        bigint id PK
        string name
        string email UK
        string nim UK
        string phone
        string role
    }

    ROOMS {
        bigint id PK
        string room_number UK
        string building
        string type
        integer capacity
        decimal price
        string description
        string status
    }

    ROOM_FACILITIES {
        bigint id PK
        bigint room_id FK
        string facility_name
        text description
    }

    BOOKINGS {
        bigint id PK
        bigint user_id FK
        bigint room_id FK
        string nim
        string phone
        date booking_date
        date check_in_date
        text notes
        string status
        text admin_notes
        timestamp checked_in_at
        timestamp checked_out_at
    }
```

## 5. Rencana Pengembangan Fitur Baru: Announcements

Fitur Announcements digunakan oleh admin untuk membuat dan mengelola pengumuman yang dapat dibaca oleh mahasiswa.

### A. Rencana Struktur Tabel announcements

| Kolom | Tipe Data | Keterangan |
|---|---|---|
| id | BIGINT | Primary Key |
| user_id | BIGINT | Foreign Key ke users.id |
| title | VARCHAR | Judul pengumuman |
| content | TEXT | Isi pengumuman |
| category | VARCHAR | Kategori pengumuman |
| is_published | BOOLEAN | Status publikasi |
| published_at | TIMESTAMP | Nullable |
| created_at | TIMESTAMP | Waktu dibuat |
| updated_at | TIMESTAMP | Waktu diperbarui |

### B. Relasi yang Direncanakan

1. Satu admin dapat membuat banyak pengumuman.
2. Satu pengumuman dibuat oleh satu admin.
3. announcements.user_id mengarah ke users.id.
4. Hanya pengguna dengan role admin yang dapat mengelola pengumuman.
5. Mahasiswa dapat melihat pengumuman yang telah dipublikasikan.

### C. ERD Setelah Penambahan Fitur

```mermaid
erDiagram
    USERS ||--o{ BOOKINGS : membuat
    ROOMS ||--o{ BOOKINGS : dipesan
    ROOMS ||--o{ ROOM_FACILITIES : memiliki
    USERS ||--o{ ANNOUNCEMENTS : membuat

    USERS {
        bigint id PK
        string name
        string email UK
        string nim UK
        string phone
        string role
    }

    ROOMS {
        bigint id PK
        string room_number UK
        string building
        string type
        integer capacity
        decimal price
        string status
    }

    ROOM_FACILITIES {
        bigint id PK
        bigint room_id FK
        string facility_name
        text description
    }

    BOOKINGS {
        bigint id PK
        bigint user_id FK
        bigint room_id FK
        date booking_date
        date check_in_date
        string status
        timestamp checked_in_at
        timestamp checked_out_at
    }

    ANNOUNCEMENTS {
        bigint id PK
        bigint user_id FK
        string title
        text content
        string category
        boolean is_published
        timestamp published_at
    }
```

**Catatan:** Tabel announcements merupakan rancangan pengembangan dan belum diterapkan pada database existing.

## 6. Aturan Relasi dan Penghapusan Data

| Relasi | Aturan |
|---|---|
| users -> bookings | ON DELETE CASCADE |
| rooms -> bookings | ON DELETE RESTRICT |
| rooms -> room_facilities | ON DELETE CASCADE |
| users -> announcements | Direncanakan ON DELETE RESTRICT |

Aturan penghapusan announcements akan diterapkan dan diverifikasi pada migration fitur baru.

## 7. Catatan Validasi Database

1. Sebanyak 11 migration existing berstatus Ran.
2. Tidak terdapat migration pending berdasarkan pemeriksaan migrate:status.
3. Struktur tabel users, rooms, room_facilities, dan bookings merupakan tabel existing.
4. Relasi foreign key pada tabel existing telah didokumentasikan.
5. Kolom checked_in_at dan checked_out_at telah ditambahkan melalui migration.
6. Tabel announcements belum diterapkan.
7. Database existing tidak diubah selama penyusunan dokumentasi ERD.
8. Struktur announcements akan diterapkan pada tahap implementasi fitur Pertemuan 13.