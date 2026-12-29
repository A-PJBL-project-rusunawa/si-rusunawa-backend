\# Baseline Testing – SI-RUSUNAWA



\*\*Proyek:\*\* SI-RUSUNAWA  

\*\*Fitur Baru:\*\* Pengumuman (Announcements)  

\*\*Jenis Pengujian:\*\* Baseline Testing  

\*\*Lokasi:\*\* `docs/features/announcements/baseline\_test.md`  

\*\*Tujuan:\*\* Memastikan fitur lama berjalan normal sebelum perubahan kode berikutnya.



\## 1. Tujuan Pengujian



Baseline Testing dilakukan untuk mengetahui kondisi awal sistem SI-RUSUNAWA sebelum dilakukan perubahan dan penambahan fitur Pengumuman.



Pengujian ini bertujuan memastikan bahwa fitur autentikasi, informasi kamar, informasi fasilitas, pemesanan kamar, serta pengelolaan pemesanan oleh administrator tetap berjalan dengan baik.



Hasil pengujian digunakan sebagai pembanding untuk memastikan bahwa implementasi fitur baru tidak merusak fungsi sistem yang telah tersedia.



\## 2. Lingkungan Pengujian



| Komponen | Keterangan |

|---|---|

| Backend Framework | Laravel 13.43.0 |

| Bahasa Pemrograman | PHP 8.5.0 |

| Database | SQLite |

| API Testing | Postman |

| API Base URL | http://127.0.0.1:8000/api |

| Authentication | Laravel Sanctum |

| Database Testing | SQLite |



\## 3. Daftar Baseline Test Flow



\### Flow 1. Autentikasi Pengguna



\*\*Tujuan:\*\* Memastikan proses autentikasi pengguna berjalan dengan benar.



\*\*Skenario pengujian:\*\*



1\. Mengirim request login menggunakan akun mahasiswa.

2\. Memastikan sistem menerima email dan password yang valid.

3\. Memastikan sistem memberikan token autentikasi.

4\. Mengakses endpoint profil pengguna.

5\. Memastikan informasi pengguna ditampilkan.

6\. Menguji proses logout.

7\. Memastikan token tidak dapat digunakan kembali setelah logout.



\*\*Endpoint yang diuji:\*\*



| Method | Endpoint |

|---|---|

| POST | `/api/login` |

| GET | `/api/user` |

| POST | `/api/logout` |



\*\*Hasil yang diharapkan:\*\*

\- Login berhasil dengan kredensial valid.

\- Token Sanctum diberikan.

\- Profil pengguna dapat diakses.

\- Logout berhasil.

\- Token yang sudah dicabut tidak dapat digunakan kembali.



\*\*Status:\*\* Belum diuji.



\### Flow 2. Informasi Kamar



\*\*Tujuan:\*\* Memastikan mahasiswa dapat melihat informasi kamar yang tersedia.



\*\*Skenario pengujian:\*\*



1\. Mengirim request untuk mendapatkan daftar kamar.

2\. Memastikan sistem menampilkan data kamar.

3\. Memilih salah satu ID kamar.

4\. Mengirim request detail kamar.

5\. Memastikan detail kamar ditampilkan dengan benar.

6\. Menguji ID kamar yang tidak tersedia.



\*\*Endpoint yang diuji:\*\*



| Method | Endpoint |

|---|---|

| GET | `/api/rooms` |

| GET | `/api/rooms/{id}` |



\*\*Hasil yang diharapkan:\*\*

\- Daftar kamar berhasil ditampilkan.

\- Detail kamar sesuai dengan ID yang diminta.

\- Kamar yang tidak ditemukan menghasilkan respons error yang sesuai.



\*\*Status:\*\* Belum diuji.



\### Flow 3. Informasi Fasilitas Kamar



\*\*Tujuan:\*\* Memastikan sistem dapat menampilkan fasilitas berdasarkan kamar yang dipilih.



\*\*Skenario pengujian:\*\*



1\. Memilih salah satu kamar yang tersedia.

2\. Mengambil ID kamar.

3\. Mengirim request daftar fasilitas kamar.

4\. Memastikan fasilitas yang ditampilkan sesuai dengan kamar tersebut.

5\. Menguji ID kamar yang tidak ditemukan.



\*\*Endpoint yang diuji:\*\*



| Method | Endpoint |

|---|---|

| GET | `/api/rooms/{roomId}/facilities` |



\*\*Hasil yang diharapkan:\*\*

\- Data fasilitas berhasil ditampilkan.

\- Fasilitas sesuai dengan kamar yang dipilih.

\- Respons error diberikan apabila kamar tidak ditemukan.



\*\*Status:\*\* Belum diuji.



\### Flow 4. Pemesanan Kamar oleh Mahasiswa



\*\*Tujuan:\*\* Memastikan mahasiswa dapat melakukan dan mengelola pemesanan kamar.



\*\*Skenario pengujian:\*\*



1\. Login menggunakan akun mahasiswa.

2\. Mendapatkan token autentikasi.

3\. Memilih kamar yang tersedia.

4\. Mengirim request pemesanan kamar.

5\. Memastikan pemesanan berhasil dibuat.

6\. Melihat daftar pemesanan milik mahasiswa.

7\. Melihat detail pemesanan berdasarkan ID.

8\. Menguji pembatalan pemesanan menggunakan data pengujian khusus.



\*\*Endpoint yang diuji:\*\*



| Method | Endpoint |

|---|---|

| POST | `/api/bookings` |

| GET | `/api/my-bookings` |

| GET | `/api/bookings/{id}` |

| DELETE | `/api/bookings/{id}` |



\*\*Contoh request body pemesanan:\*\*



```json

{

&#x20;   "room\_id": 1,

&#x20;   "check\_in\_date": "2027-01-15",

&#x20;   "notes": "Baseline testing pemesanan kamar"

}

```



\*\*Hasil yang diharapkan:\*\*

\- Mahasiswa dapat membuat pemesanan.

\- Data pemesanan tersimpan di database.

\- Mahasiswa dapat melihat pemesanan miliknya.

\- Detail pemesanan dapat ditampilkan.

\- Pembatalan pemesanan berjalan sesuai aturan sistem.



\*\*Status:\*\* Belum diuji.



\### Flow 5. Pengelolaan Pemesanan oleh Admin



\*\*Tujuan:\*\* Memastikan administrator dapat mengelola pemesanan mahasiswa.



\*\*Skenario pengujian:\*\*



1\. Login menggunakan akun administrator.

2\. Mendapatkan token autentikasi admin.

3\. Mengakses daftar seluruh pemesanan.

4\. Melihat detail pemesanan mahasiswa.

5\. Mengubah status pemesanan sesuai aturan sistem.

6\. Menguji proses check-in pada pemesanan yang memenuhi persyaratan.

7\. Menguji proses check-out pada pemesanan yang telah check-in.

8\. Memastikan perubahan data tersimpan dengan benar.



\*\*Endpoint yang diuji:\*\*



| Method | Endpoint |

|---|---|

| GET | `/api/admin/bookings` |

| GET | `/api/admin/bookings/{id}` |

| PATCH | `/api/admin/bookings/{id}/status` |

| POST | `/api/admin/bookings/{id}/check-in` |

| POST | `/api/admin/bookings/{id}/check-out` |



\*\*Hasil yang diharapkan:\*\*

\- Admin dapat melihat seluruh pemesanan.

\- Admin dapat melihat detail pemesanan.

\- Admin dapat memperbarui status pemesanan.

\- Check-in hanya berhasil jika persyaratan terpenuhi.

\- Check-out hanya berhasil jika pemesanan telah check-in.

\- Perubahan tersimpan di database.



\*\*Status:\*\* Belum diuji.



\## 4. Rekapitulasi Hasil Pengujian



| No. | Flow Pengujian | Status |

|---|---|---|

| 1 | Autentikasi Pengguna | Belum diuji |

| 2 | Informasi Kamar | Belum diuji |

| 3 | Informasi Fasilitas | Belum diuji |

| 4 | Pemesanan Kamar Mahasiswa | Belum diuji |

| 5 | Pengelolaan Pemesanan Admin | Belum diuji |



\*\*Total:\*\* 5 Flow Pengujian.



\## 5. Dokumentasi Bukti Pengujian



Setiap flow harus memiliki bukti pengujian berupa screenshot Postman yang memperlihatkan:



\- HTTP method dan endpoint.

\- Request yang dikirim.

\- Response dari server.

\- HTTP status code.

\- Hasil pengujian.



Screenshot disimpan dalam folder:



`docs/features/announcements/screenshots/baseline/`



\## 6. Kesimpulan



Baseline Testing digunakan sebagai acuan kondisi awal fitur-fitur SI-RUSUNAWA sebelum perubahan kode berikutnya.



Seluruh lima flow harus diuji menggunakan Postman. Hasil pengujian, baik berhasil maupun gagal, dicatat sesuai respons aktual sistem.



Apabila ditemukan kegagalan pada fitur lama, masalah tersebut harus dicatat dan dianalisis sebelum melanjutkan pengembangan fitur baru.



\*\*Catatan:\*\* Pengujian ini merupakan baseline pada kondisi proyek saat dokumentasi dibuat, bukan bukti pengujian historis sebelum implementasi awal fitur Pengumuman.

