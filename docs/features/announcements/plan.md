\# Feature Development Plan: Pengumuman (Announcements)



\*\*Proyek:\*\* SI-RUSUNAWA  

\*\*Fitur:\*\* Pengumuman (Announcements)  

\*\*Modul:\*\* Backend Laravel REST API  

\*\*Lokasi:\*\* `docs/features/announcements/plan.md`  

\*\*Status:\*\* Dalam Pengembangan



\## 1. Tujuan Fitur



Fitur Pengumuman dikembangkan untuk memudahkan administrator dalam menyampaikan informasi penting kepada mahasiswa atau penghuni Rusunawa melalui sistem SI-RUSUNAWA.



Administrator dapat membuat, melihat, memperbarui, menerbitkan, dan menghapus pengumuman. Mahasiswa yang sudah login dapat melihat daftar pengumuman yang telah diterbitkan serta membaca detail pengumuman.



\## 2. Rencana Tahapan Pengembangan



\### Langkah 1. Analisis Kebutuhan Fitur



Mengidentifikasi kebutuhan sistem dan menentukan hak akses setiap pengguna.



\- Admin memiliki hak untuk mengelola pengumuman.

\- Mahasiswa memiliki hak untuk melihat pengumuman.

\- Pengumuman memiliki judul dan isi.

\- Pengumuman dapat diterbitkan agar dapat dilihat mahasiswa.

\- Pengelolaan pengumuman harus dilindungi autentikasi dan otorisasi.



\*\*Output:\*\* Daftar kebutuhan fungsional fitur Pengumuman.



\### Langkah 2. Perancangan Database dan ERD



Merancang struktur tabel pengumuman yang akan digunakan dalam database SI-RUSUNAWA.



\- Membuat tabel `announcements`.

\- Menentukan atribut yang dibutuhkan.

\- Menentukan relasi pengumuman dengan pengguna sebagai pembuat.

\- Menentukan tipe data dan aturan relasi.

\- Menyesuaikan ERD dengan struktur database yang sudah ada.



\*\*Output:\*\* Struktur database dan dokumentasi ERD fitur Pengumuman.



\### Langkah 3. Pembuatan Migration dan Model



Membuat migration untuk tabel pengumuman serta model `Announcement`.



\- Membuat migration tabel `announcements`.

\- Menambahkan kolom sesuai rancangan database.

\- Menentukan foreign key apabila diperlukan.

\- Membuat model `Announcement`.

\- Mengatur `$fillable` dan relasi model.

\- Menjalankan migration dan memeriksa struktur tabel.



\*\*Output:\*\* Migration dan model Announcement yang dapat digunakan Laravel.



\### Langkah 4. Implementasi AnnouncementController



Mengembangkan controller untuk menangani proses pengelolaan pengumuman.



\- Membuat method `index` untuk mahasiswa.

\- Membuat method `show` untuk detail mahasiswa.

\- Membuat method `adminIndex` untuk daftar pengumuman admin.

\- Membuat method `adminShow` untuk detail admin.

\- Membuat method `store` untuk menambahkan pengumuman.

\- Membuat method `update` untuk memperbarui pengumuman.

\- Membuat method `publish` untuk menerbitkan pengumuman.

\- Membuat method `destroy` untuk menghapus pengumuman.



\*\*Output:\*\* AnnouncementController dengan seluruh method yang dibutuhkan.



\### Langkah 5. Integrasi API Routes



Mendaftarkan seluruh endpoint pengumuman ke dalam `routes/api.php`.



Endpoint mahasiswa:

\- `GET /api/announcements`

\- `GET /api/announcements/{id}`



Endpoint administrator:

\- `GET /api/admin/announcements`

\- `GET /api/admin/announcements/{id}`

\- `POST /api/admin/announcements`

\- `PUT /api/admin/announcements/{id}`

\- `PATCH /api/admin/announcements/{id}/publish`

\- `DELETE /api/admin/announcements/{id}`



Seluruh endpoint pengumuman menggunakan middleware autentikasi. Endpoint pengelolaan admin menggunakan middleware admin.



\*\*Output:\*\* Delapan endpoint API Pengumuman berhasil didaftarkan dan diverifikasi.



\### Langkah 6. Validasi dan Keamanan API



Memastikan data pengumuman yang masuk sesuai aturan sistem serta membatasi akses berdasarkan peran pengguna.



\- Memvalidasi judul dan isi pengumuman.

\- Memastikan data yang dikirim sesuai kebutuhan.

\- Memastikan mahasiswa tidak dapat mengakses endpoint pengelolaan admin.

\- Memastikan pengguna tanpa autentikasi tidak dapat mengakses endpoint yang dilindungi.

\- Menangani pengumuman yang tidak ditemukan.

\- Memastikan pengumuman yang belum diterbitkan tidak ditampilkan kepada mahasiswa.



\*\*Output:\*\* API memiliki validasi data dan pembatasan hak akses sesuai peran pengguna.



\### Langkah 7. Pengujian API Menggunakan Postman



Melakukan pengujian terhadap seluruh endpoint Pengumuman.



\- Menguji proses login administrator.

\- Menguji pembuatan pengumuman.

\- Menguji daftar pengumuman admin.

\- Menguji detail pengumuman admin.

\- Menguji pembaruan pengumuman.

\- Menguji proses penerbitan pengumuman.

\- Menguji daftar pengumuman mahasiswa.

\- Menguji detail pengumuman mahasiswa.

\- Menguji penghapusan pengumuman.

\- Menguji akses tanpa login dan akses berdasarkan role.



\*\*Output:\*\* Hasil pengujian API beserta bukti screenshot dan status respons HTTP.



\### Langkah 8. Dokumentasi API Contract



Mendokumentasikan seluruh endpoint Pengumuman agar dapat digunakan sebagai acuan pengembangan frontend dan integrasi aplikasi Flutter.



Dokumentasi mencakup:



\- Daftar endpoint dan HTTP method.

\- Tujuan setiap endpoint.

\- Kebutuhan autentikasi.

\- Hak akses admin dan mahasiswa.

\- Parameter request.

\- Format body JSON.

\- Contoh response JSON.

\- Kode status HTTP.

\- Contoh pesan kesalahan validasi.



\*\*Output:\*\* Dokumentasi API Contract fitur Pengumuman.



\### Langkah 9. Refactoring dan Pemeriksaan Kualitas Kode



Melakukan pemeriksaan dan perbaikan kode setelah implementasi fitur selesai.



\- Memeriksa struktur controller.

\- Memastikan penamaan method konsisten.

\- Menghindari duplikasi kode.

\- Memeriksa relasi model.

\- Memeriksa validasi dan penanganan error.

\- Menjalankan pemeriksaan sintaks PHP.

\- Menjalankan pengujian Laravel.

\- Memastikan endpoint lama tetap berjalan.



\*\*Output:\*\* Kode fitur Pengumuman yang lebih terstruktur dan teruji.



\### Langkah 10. Finalisasi dan Version Control



Menyelesaikan dokumentasi dan mempersiapkan fitur untuk digabungkan ke branch pengembangan.



\- Memeriksa seluruh hasil implementasi.

\- Memastikan pengujian berhasil.

\- Melengkapi dokumentasi fitur.

\- Menyimpan bukti screenshot pengujian.

\- Membuat commit secara atomik.

\- Mengunggah perubahan ke branch fitur.

\- Membuat Pull Request menuju branch `dev`.

\- Melakukan review dan merge setelah disetujui.



\*\*Output:\*\* Fitur Pengumuman siap diintegrasikan ke pengembangan utama SI-RUSUNAWA.



\## 3. Kriteria Keberhasilan



Fitur Pengumuman dinyatakan berhasil apabila:



1\. Admin dapat membuat pengumuman.

2\. Admin dapat melihat daftar dan detail pengumuman.

3\. Admin dapat memperbarui pengumuman.

4\. Admin dapat menerbitkan pengumuman.

5\. Admin dapat menghapus pengumuman.

6\. Mahasiswa dapat melihat pengumuman yang telah diterbitkan.

7\. Hak akses pengguna berjalan sesuai role.

8\. Seluruh endpoint berhasil diuji menggunakan Postman.

9\. Dokumentasi API Contract tersedia.

10\. Fitur tidak mengganggu endpoint API SI-RUSUNAWA yang sudah ada.



\## 4. Status Pengembangan



Rencana pengembangan terdiri dari 10 langkah. Pelaksanaan dan penyelesaian setiap langkah akan diverifikasi berdasarkan hasil implementasi, pengujian, dan dokumentasi.



\*\*Catatan:\*\* Status penyelesaian setiap tahapan harus diperbarui berdasarkan hasil pekerjaan yang benar-benar telah dilakukan.

