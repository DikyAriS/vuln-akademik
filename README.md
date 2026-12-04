# Vuln Akademik — Aplikasi Web Rentan untuk Uji Keamanan (Lab Lokal)

Aplikasi web Sistem Informasi Akademik berbasis PHP/MySQL yang sengaja dibuat rentan untuk latihan *web vulnerability testing* di lingkungan lokal. Versi hasil perbaikan (*remediated*) tersedia pada repositori [`safe-akademik`](https://github.com/DikyAriS/safe-akademik).

> **Peringatan:** Hanya untuk dijalankan di server lokal (`localhost`) untuk keperluan pembelajaran keamanan web. Jangan dideploy ke server publik.

## Daftar Celah Sengaja Ditanam

* **SQL Injection (Auth Bypass & CRUD):** `index.php`, `siswa.php`, `detail.php`, `siswa_tambah.php`, `siswa_edit.php`, `siswa_hapus.php`.
* **Reflected XSS:** Parameter pencarian `$_GET['search']` pada `siswa.php`.
* **Stored XSS:** Input catatan nilai (`notes`) dan komentar dosen (`comment`) pada `detail.php`.