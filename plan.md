# Rencana Tugas 8

Setiap langkah menghasilkan satu commit dengan subjek persis seperti di bawah.

| Langkah | Subjek commit | Kriteria selesai |
| --- | --- | --- |
| 1 | `docs: define maintenance notes and implementation plan` | PRD maksimal satu halaman, memuat empat bagian, dan mendefinisikan aturan status dengan hasil yang dapat diuji. |
| 2 | `feat: add maintenance notes schema` | ERD cocok dengan migrasi dan skema dapat diterapkan serta di-rollback pada database uji. |
| 3 | `docs: specify maintenance notes API` | Kontrak OpenAPI valid dan mencantumkan autentikasi, payload serta respons 200, 201, 401, 404, dan 422 sesuai operasi. |
| 4 | `test: reject maintenance notes for available gear` | Tes ter-commit dan gagal karena endpoint belum tersedia. Bukti terminal menampilkan status aktual dan ekspektasi tes. |
| 5 | `feat: implement maintenance notes API` | Tes langkah 4 lulus tanpa perubahan isi. Operasi baca dan tulis sesuai kontrak. |
| 6 | `feat: show maintenance notes in gear details` | Build frontend lulus. Pada Docker Compose, staf bisa menambahkan catatan dari halaman detail dan masih melihatnya setelah halaman dimuat ulang. |
