# Data catatan perawatan

`gear_items` 1 — N `maintenance_notes` N — 1 `users`.

| Kolom `maintenance_notes` | Tipe | Aturan |
| --- | --- | --- |
| `id` | BIGINT | Primary key |
| `gear_item_id` | BIGINT | NOT NULL, FK ke `gear_items.id`, cascade saat alat dihapus |
| `author_id` | BIGINT | NOT NULL, FK ke `users.id`, restrict saat pencatat dihapus |
| `body` | VARCHAR(500) | NOT NULL, PostgreSQL menolak isi kosong atau hanya spasi |
| `created_at` | TIMESTAMP | NOT NULL, default waktu database |

Indeks `(gear_item_id, created_at, id)` mendukung pembacaan riwayat per alat. Catatan bersifat append-only lewat API. Status alat diperiksa saat menulis dalam transaksi yang mengunci baris alat, karena catatan lama harus tetap valid setelah alat keluar dari perawatan.
