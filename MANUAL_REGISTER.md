# Cara registrasi (API / manual DB)

Jika pendaftaran melalui UI belum ada atau Anda ingin menambah pengguna langsung, ada dua cara:

1) Melalui API (direkomendasikan)

Contoh curl:

```bash
curl -X POST "http://localhost/bengkelServisApp/api.php/auth/register" \
  -H "Content-Type: application/json" \
  -d '{"name":"Budi", "email":"budi@example.com", "password":"secret123", "role":"pelanggan"}'
```

Response sukses: {"status":"success"}

2) Manual langsung ke database

Gunakan PHP CLI untuk membuat hash password:

```bash
php -r "echo password_hash('secret123', PASSWORD_DEFAULT);"
```

Masukkan hasil hash ke SQL:

```sql
INSERT INTO users (name, email, password, role)
VALUES ('Budi', 'budi@example.com', '<HASH>', 'pelanggan');
```

Catatan: set role='admin' jika Anda ingin membuat akun admin.
