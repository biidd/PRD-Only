# QRIS Quick Access

## 1. Product Overview

**Product Name:** QRIS Quick Access  
**Product Type:** Web Application Prototype  
**Framework:** Next.js  
**Language:** TypeScript  
**Styling:** Tailwind CSS

QRIS Quick Access merupakan prototipe aplikasi web yang dirancang berdasarkan permasalahan akses QRIS pada aplikasi SeaBank. Proyek ini berfokus pada penyediaan akses awal menuju fitur QRIS dari halaman login agar pengguna dapat memulai proses pembayaran dengan lebih praktis.

Aplikasi ini dikembangkan untuk kebutuhan pembelajaran UX Design dan Vibe Coding, bukan sebagai aplikasi resmi SeaBank.

## 2. Background

Berdasarkan hasil wawancara terhadap tiga responden, ditemukan bahwa pengguna perlu melakukan login terlebih dahulu sebelum mencari dan mengakses fitur QRIS.

Ketika aplikasi dibuka, pengguna diarahkan ke halaman login yang belum menyediakan akses QRIS. Pengguna harus menyelesaikan proses login, kemudian mencari menu QRIS pada halaman utama.

Kondisi tersebut menjadi dasar pengembangan solusi berupa akses QRIS dari halaman login dengan tetap mempertahankan proses autentikasi sebelum transaksi.

## 3. Problem Statement

Pengguna membutuhkan proses awal akses QRIS yang lebih praktis karena saat ini mereka harus login terlebih dahulu sebelum dapat mencari menu QRIS.

## 4. Product Goals

1. Menyediakan akses QRIS dari halaman login.
2. Mengurangi langkah yang diperlukan untuk memulai proses QRIS.
3. Membuat akses QRIS mudah dikenali.
4. Mempertahankan proses autentikasi sebelum transaksi.
5. Menyediakan antarmuka yang sederhana dan mudah dipahami.

## 5. Target Users

Target pengguna adalah pengguna aplikasi perbankan digital yang menggunakan QRIS untuk melakukan pembayaran.

Berdasarkan penelitian awal, kebutuhan yang diperhatikan terutama berasal dari pengguna yang merasa proses mencari QRIS setelah login kurang praktis dan pengguna yang membutuhkan tampilan akses yang lebih jelas.

## 6. User Needs

1. Pengguna membutuhkan akses QRIS dari halaman login.
2. Pengguna membutuhkan tombol QRIS yang mudah ditemukan.
3. Pengguna membutuhkan alur akses QRIS yang lebih sederhana.
4. Pengguna baru membutuhkan petunjuk penggunaan.
5. Pengguna membutuhkan autentikasi yang aman sebelum transaksi.

## 7. Functional Requirements

| ID | Requirement |
|---|---|
| FR-01 | Sistem menampilkan halaman login. |
| FR-02 | Sistem menyediakan tombol akses QRIS pada halaman login. |
| FR-03 | Sistem mengarahkan pengguna ke autentikasi ketika tombol QRIS dipilih. |
| FR-04 | Sistem menampilkan halaman pemindaian QRIS setelah autentikasi berhasil. |
| FR-05 | Sistem menampilkan simulasi status transaksi. |

## 8. User Experience Requirements

| ID | Requirement |
|---|---|
| UX-01 | Akses QRIS terlihat jelas pada halaman login. |
| UX-02 | Tombol QRIS mudah dikenali pengguna. |
| UX-03 | Alur menuju pemindaian QRIS dibuat sederhana. |
| UX-04 | Petunjuk penggunaan menggunakan bahasa yang mudah dipahami. |
| UX-05 | Proses autentikasi tetap dilakukan sebelum transaksi. |
| UX-06 | Status transaksi ditampilkan secara jelas. |

## 9. User Stories

1. As a SeaBank user, I want to access QRIS from the login page, so that I can start the QRIS payment process more easily.
2. As a user, I want to see a clearly visible QRIS button, so that I can recognize the access quickly.
3. As a user, I want to complete authentication before scanning QRIS, so that my account remains secure.
4. As a new user, I want to receive simple instructions, so that I can understand how to access QRIS.
5. As a user, I want to see the transaction status, so that I know whether the simulated payment is successful or unsuccessful.

## 10. Application Flow

1. User opens the application.
2. System displays the login page.
3. User selects the QRIS access button.
4. System displays the authentication page.
5. User completes the authentication simulation.
6. System displays the QRIS scanning page.
7. User performs the QRIS scanning simulation.
8. System displays the transaction status.

## 11. Scope and Limitations

### Included
- Login interface prototype.
- QRIS access from the login page.
- Authentication simulation.
- QRIS scanning interface prototype.
- Transaction status simulation.

### Excluded
- Real bank account integration.
- Real payment processing.
- Real QRIS settlement.
- Access to SeaBank customer data.
- Production banking authentication.

## 12. Success Criteria

1. Users can identify the QRIS access button on the login page.
2. Users can follow the flow from login page to QRIS scanning.
3. Authentication is required before entering the scanning interface.
4. The transaction simulation displays a clear status.
5. The application can be accessed through a deployed web URL.

## 13. Development Technology

- Next.js
- React
- TypeScript
- Tailwind CSS
- GitHub
- Vercel

## 14. Project Status

Initial product requirements drafted. Implementation and usability evaluation will be conducted in subsequent development stages.
