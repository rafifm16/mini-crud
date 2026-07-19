# Mini CRUD Artikel (CodeIgniter 4)

## 0. Requirements

- PHP 8.2.12
- Composer 2.10.2
- MySQL / MariaDB
- XAMPP (PHP 8.2.12)

## 1. Migration

```bash
php spark migrate
```

Ini akan membuat tabel `articles` dan `feedback` secara otomatis.

## 2. Running Server

```bash
php spark serve
```

## 3. Website

| URL                                   | Name Site               |
| ------------------------------------- | ----------------------- |
| http://localhost:8080/                | Form Feedback (Public ) |
| http://localhost:8080/admin/dashboard | Dashboard (Admin)       |
| http://localhost:8080/admin/artikel   | List Article (Admin)    |
| http://localhost:8080/admin/feedback  | List Feedback (Admin)   |

## 4. Note

- Terdapat dua lapis validasi form, di level Model (`validationRules`) dan di Controller (`$this->validate()`).
  Ketika data tidak sesuai (misal judul < 5 karakter, email tidak valid), pesan error otomatis muncul di atas form.
- Pesan sukses (tambah/edit/hapus artikel, hapus feedback, kirim feedback) ditampilkan menggunakan SweetAlert2 melalui session flashdata — tetap muncul walau halaman sudah redirect.
- Tombol hapus (artikel & feedback) menggunakan SweetAlert2 `confirm` dialog sebelum benar-benar submit form hapus, supaya tidak terhapus tidak sengaja.
