# Catatan perawatan FrameVault

## Masalah
Staf dapat melihat status alat, tetapi belum bisa mencatat setiap tindakan perawatan beserta pencatat dan waktunya.

## Penggunanya siapa
Staf studio yang sudah masuk ke FrameVault. Riwayat dan formulir tersedia di halaman detail alat.

## Out of scope
Penyuntingan atau penghapusan catatan secara terpisah, lampiran, jadwal perawatan, dan notifikasi.

## Acceptance criteria
1. Untuk alat berstatus `maintenance`, staf dapat menyimpan catatan berisi 1–500 karakter setelah spasi awal dan akhir dibuang. API mengembalikan 201 dan menyimpan identitas staf yang sedang login serta waktu pencatatan.
2. Untuk alat berstatus `available` atau `in_use`, permintaan dengan isi valid menghasilkan 422 pada field `equipment_status`, tanpa menambah catatan.
3. Isi kosong, hanya spasi, atau lebih dari 500 karakter menghasilkan 422 pada field `body`, tanpa menambah catatan.
4. Riwayat tetap bisa dibaca setelah status alat berubah. Entri terbaru tampil terlebih dahulu, dengan nama pencatat dan waktu.
5. Endpoint hanya tersedia bagi staf yang login. Alat yang tidak ditemukan menghasilkan 404.
