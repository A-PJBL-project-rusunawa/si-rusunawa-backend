\# DEBUGGING CHEATSHEET — SI-RUSUNAWA



\*\*Panduan cepat identifikasi dan penanganan bug pada aplikasi SI-RUSUNAWA (Laravel Backend \& Flutter Frontend).\*\*



| Gejala | Lapisan | Cek Pertama | Cek Kedua |

|---|---|---|---|

| HTTP 404 Not Found | Routing API | Periksa endpoint pada `routes/api.php`. | Pastikan URL dan HTTP method di Flutter/Postman sesuai. |

| HTTP 401 Unauthorized | Autentikasi | Periksa token Sanctum yang dikirim pada header `Authorization: Bearer`. | Periksa token di `TokenStorage` dan status login pengguna. |

| HTTP 403 Forbidden | Middleware | Periksa role pengguna (`admin` atau `mahasiswa`). | Periksa konfigurasi `AdminMiddleware` pada route. |

| HTTP 422 Unprocessable Entity | Validasi | Periksa format JSON dan field wajib pada request. | Periksa aturan validasi di Form Request Laravel dan tampilkan pesan error per field di Flutter. |

| HTTP 500 Internal Server Error | Backend | Periksa `storage/logs/laravel.log`. | Periksa controller, query database, dan konfigurasi `.env`. |

| Data booking tidak muncul | Database/API | Periksa response endpoint melalui Postman. | Periksa query controller, relasi model, dan parsing `BookingModel` di Flutter. |

| Flutter gagal terhubung ke API | Koneksi | Pastikan Laravel berjalan pada port 8000. | Periksa `baseUrl` di `api\_config.dart`; gunakan `10.0.2.2` untuk Android Emulator. |

| Login berhasil tetapi token tidak tersimpan | Frontend | Periksa response login dari API. | Periksa proses penyimpanan dan pembacaan token pada `TokenStorage`. |



\## Alur Debugging



1\. Identifikasi gejala dan catat pesan error.

2\. Tentukan lapisan yang bermasalah: Flutter, API, middleware, atau database.

3\. Lakukan pengecekan pertama menggunakan log, Postman, atau terminal.

4\. Lanjutkan pengecekan kedua pada kode yang berkaitan.

5\. Perbaiki masalah dan jalankan pengujian ulang.



\## Perintah Debugging Laravel



```bash

php artisan route:list

php artisan optimize:clear

php artisan migrate:status

php artisan test

```



\## Perintah Debugging Flutter



```bash

flutter analyze

flutter clean

flutter pub get

flutter run

```



\*\*Catatan:\*\* Gunakan Postman untuk menguji endpoint secara terpisah sebelum memeriksa integrasi Flutter. Jangan menyimpulkan penyebab bug sebelum memeriksa bukti berupa log, response API, atau hasil pengujian.



\*\*Proyek:\*\* SI-RUSUNAWA — Laravel REST API \& Flutter Client.



\## Debugging Guide



Panduan identifikasi dan penanganan masalah pada backend Laravel dan frontend Flutter dapat dilihat pada:



\- \[Debugging Cheatsheet](docs/debugging\_cheatsheet.md)

