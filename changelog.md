# Changelog

Seluruh perubahan penting pada proyek QRIS Quick Access dicatat berdasarkan tahapan pengembangan.

## Versi 0.1.0 - Perencanaan Produk

**Tahap: Penyusunan PRD**

- Menentukan latar belakang dan permasalahan akses QRIS.
- Menetapkan tujuan pengembangan QRIS Quick Access.
- Menentukan target pengguna dan kebutuhan pengguna.
- Menyusun kebutuhan fungsional dan kebutuhan UX.
- Menentukan ruang lingkup serta batasan prototipe.
- Menyusun alur penggunaan aplikasi.

## Versi 0.2.0 - Pengembangan Halaman Login

**Tahap: Implementasi Antarmuka Awal**

- Membuat struktur awal proyek menggunakan Next.js.
- Mengembangkan halaman login.
- Menambahkan elemen antarmuka PIN.
- Menambahkan tombol akses QRIS pada halaman login.
- Mengatur navigasi langsung menuju halaman QRIS tanpa login.

## Versi 0.3.0 - Pengembangan Fitur QRIS

**Tahap: Implementasi Halaman Pemindaian**

- Membuat halaman pemindaian QRIS.
- Menambahkan simulasi proses pemindaian QRIS.
- Menampilkan informasi merchant dan nominal transaksi contoh.
- Menambahkan navigasi menuju halaman hasil transaksi.
- Menyesuaikan tampilan halaman QRIS dengan tema antarmuka aplikasi.

## Versi 0.4.0 - Pengembangan Halaman Hasil

**Tahap: Implementasi Hasil Transaksi**

- Membuat halaman hasil transaksi.
- Menampilkan informasi merchant dan metode pembayaran.
- Menambahkan status keberhasilan transaksi simulasi.
- Menambahkan informasi bahwa transaksi tidak menggunakan pembayaran sungguhan.
- Menambahkan navigasi kembali ke halaman login.

## Versi 0.5.0 - Pengujian dan Penyempurnaan

**Tahap: Pengujian Prototipe**

- Menguji navigasi dari halaman login menuju QRIS.
- Menguji simulasi pemindaian QRIS.
- Menguji navigasi menuju halaman hasil transaksi.
- Memeriksa konsistensi tampilan ant halaman.
- Memperbaiki tampilan berdasarkan hasil pengujian.

## Versi 0.6.0 - Persiapan Repositori

**Tahap: Integrasi Source Code**

- Menggabungkan source code aplikasi dengan repositori PRD-Only.
- Mempertahankan dokumentasi README dan changelog.
- Menyiapkan file konfigurasi proyek.
- Melakukan pengujian ulang setelah integrasi.
- Menyiapkan repositori untuk publikasi dan deployment.

## Versi 0.7.0 - Dokumentasi Pengujian dan Deployment

- Memperbarui status proyek setelah deployment ke Vercel.
- Mendokumentasikan URL prototipe yang dapat diakses secara online.
- Menambahkan hasil enam skenario pengujian fungsional dasar.
- Memastikan alur akses QRIS tanpa login berjalan sesuai kebutuhan prototipe.
- Memastikan navigasi kembali ke halaman masuk berfungsi.

## Versi 0.8.0 - Konversi ke PHP

**Tahap: Migrasi ke PHP Native**

- Mengonversi implementasi antarmuka dari Next.js (`src/app/page.tsx`, `src/app/qris/page.tsx`, `src/app/result/page.tsx`) menjadi PHP (`index.php`, `qris.php`, `result.php`, dan `includes/layout.php`) tanpa mengubah bentuk UI, tata letak, warna, maupun alur interaksi.
- Mengekstrak stylesheet Tailwind CSS terkompilasi ke `assets/styles.css` agar tampilan antarmuka tetap identik tanpa dependensi build Node.js.
- Menghapus file konfigurasi dan source code Next.js (`src/`, `public/`, `package.json`, `package-lock.json`, `next.config.ts`, `tsconfig.json`, `eslint.config.mjs`, `AGENTS.md`).
- Memperbarui dokumentasi proyek untuk mencerminkan penggunaan PHP Native dan struktur file terbaru.
