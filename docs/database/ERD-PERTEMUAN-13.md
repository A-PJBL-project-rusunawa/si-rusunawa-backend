

\# ERD SI-RUSUNAWA

\## Pengembangan Fitur Pengumuman - Pertemuan 13



\### 1. Deskripsi

Sistem SI-RUSUNAWA memiliki fitur pengelolaan pengguna,

kamar, fasilitas kamar, dan pemesanan kamar.



Pada Pertemuan 13 ditambahkan fitur Pengumuman

(Announcements) untuk menyampaikan informasi resmi

kepada mahasiswa penghuni rusunawa.



\### 2. Entitas Baru



\#### announcements

\- id: BIGINT, Primary Key

\- admin\_id: BIGINT, Foreign Key ke users.id

\- title: VARCHAR

\- content: TEXT

\- created\_at: TIMESTAMP

\- updated\_at: TIMESTAMP



\### 3. Relasi

\- users (1) ---- (N) announcements

\- users (1) ---- (N) bookings

\- rooms (1) ---- (N) bookings

\- rooms (1) ---- (N) room\_facilities



\### 4. Aturan Bisnis

1\. Hanya pengguna dengan role admin yang dapat

&#x20;  membuat pengumuman.

2\. Admin hanya dapat mengelola pengumuman melalui

&#x20;  endpoint khusus admin.

3\. Mahasiswa dapat melihat daftar pengumuman.

4\. Mahasiswa dapat membaca detail pengumuman.

5\. Setiap pengumuman memiliki satu admin pembuat.

6\. Jika admin dihapus, kebijakan penghapusan atau

&#x20;  pelestarian pengumumannya harus ditentukan

&#x20;  sebelum migration dibuat.



\### 5. Catatan

ERD ini merupakan rancangan perubahan Pertemuan 13.

Struktur kolom tabel lama harus dicocokkan kembali

dengan migration database aktual sebelum implementasi.



