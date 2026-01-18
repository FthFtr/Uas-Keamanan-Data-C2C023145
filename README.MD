Aplikasi Simulasi Keamanan Web (Vulnerable & Secure)
Gambaran Umum

Aplikasi ini merupakan aplikasi web sederhana berbasis PHP yang dijalankan pada lingkungan localhost menggunakan XAMPP. Aplikasi dikembangkan dalam dua versi, yaitu versi rentan dan versi aman, dengan tujuan sebagai media pembelajaran untuk memahami kerentanan keamanan web serta cara mitigasinya. Seluruh pengujian dilakukan secara terbatas dan tidak bersifat destruktif.

1. Deskripsi Kerentanan
a. Modul Login

Mekanisme login pada versi rentan masih menggunakan kredensial yang ditulis langsung di dalam kode program

Password yang digunakan sederhana dan mudah ditebak

Tidak terdapat pembatasan jumlah percobaan login

Kondisi ini memungkinkan terjadinya percobaan login berulang (brute force)

b. Modul Komentar

Data komentar yang dimasukkan pengguna langsung ditampilkan kembali ke halaman

Tidak dilakukan penyaringan terhadap karakter atau script berbahaya

Pengguna dapat menyisipkan kode HTML atau JavaScript

Modul ini berpotensi mengalami serangan Cross-Site Scripting (XSS)

c. Modul File Viewer

Nama file ditentukan melalui parameter URL tanpa validasi

Aplikasi tidak membatasi file apa saja yang boleh diakses

Pengguna dapat mencoba mengakses file lain di dalam direktori aplikasi

Kondisi ini menunjukkan adanya risiko Local File Inclusion (LFI)

2. Teknik Mitigasi yang Diterapkan
a. Modul Login

Password tidak lagi disimpan dalam bentuk teks asli, melainkan di-hash menggunakan bcrypt

Proses pengecekan login dilakukan dengan fungsi verifikasi yang aman

Jumlah percobaan login dibatasi untuk mencegah penyalahgunaan

Ditambahkan CSRF token sebagai perlindungan terhadap permintaan palsu

Input pengguna diperiksa sebelum diproses

b. Modul Komentar

Input komentar disaring menggunakan fungsi sanitasi

Karakter berbahaya tidak dapat dieksekusi oleh browser

CSRF token diterapkan untuk memastikan permintaan berasal dari pengguna yang sah

Diberlakukan pengecekan agar komentar tidak kosong

c. Modul File Viewer

Akses file dibatasi dengan daftar file yang diizinkan (whitelist)

Nama file diproses untuk mencegah manipulasi path

Sistem memastikan file benar-benar ada sebelum ditampilkan

File di luar daftar tidak dapat diakses

3. Analisis Risiko Singkat
a. Modul Login

Dampak: Akun dapat diakses oleh pihak yang tidak berwenang

Kemungkinan: Tinggi pada versi tanpa pengamanan

Prioritas Perbaikan: Tinggi

b. Modul Komentar

Dampak: Script berbahaya dapat dijalankan di browser pengguna

Kemungkinan: Sedang, tergantung interaksi pengguna

Prioritas Perbaikan: Sedang hingga tinggi

c. Modul File Viewer

Dampak: File internal aplikasi berpotensi terbuka

Kemungkinan: Sedang

Prioritas Perbaikan: Tinggi