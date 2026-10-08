# Roti Rasa — Versi Promo & Alergen

Perubahan:
1. Navbar: Beranda, Katalog, Promo, Tentang Kami, Kontak, Hubungi Kami.
2. Tambah tabel `promos` untuk mengelola promo dari admin.
3. Admin dapat tambah, edit, hapus, aktif/nonaktifkan promo.
4. Promo aktif yang masih berada dalam periode tampil otomatis pada menu Promo.
5. Produk memiliki kolom `alergen` dan admin dapat mengubahnya.
6. Alergen ditampilkan pada setiap kartu produk.

## Database baru
Jika database belum pernah dibuat, import `database.sql`.

Jika database `toko_roti` yang lama sudah dipakai, jalankan `update_database.sql` satu kali untuk:
- menambahkan kolom `products.alergen`
- membuat tabel `promos`

## Admin
Login melalui `admin/login.php`.
Akun demo bawaan:
- username: admin
- password: admin123



assets/style.css 
index.php. (ini dashboard)
katalog.php
promo.php
tentang.php
hubungi.php