Ringkasan Isi Laporan:
1. Analisis Struktur: Menjelaskan fungsi masing-masing file, mulai dari file JSON sebagai pengganti database hingga Controller sebagai pengolah data.

2. Mekanisme AJAX: Penjelasan teknis bagaimana JavaScript fetch() berkomunikasi dengan Route Laravel secara asinkron (tanpa reload).

3. Panduan Instalasi: Langkah-langkah terminal yang diperlukan dari awal hingga server berjalan.

4. Tampilan: Menggunakan Tailwind CSS untuk menjamin antarmuka yang elegan dan responsif.

Controller (Logika)
Controller menggunakan library File dari Laravel untuk mengambil konten dari direktori resources. Data tersebut kemudian dikirim kembali ke klien dengan header application/json.

AJAX (Interaktivitas)
1. Pada sisi client, digunakan Fetch API. Alurnya adalah:

2. User mengklik tombol.

3. JavaScript mengirim request ke URL /get-mahasiswa.

4. Setelah data diterima, JavaScript melakukan perulangan (looping) untuk membuat elemen kartu (card) secara dinamis.

5. Elemen dimasukkan ke dalam DOM (dataContainer) sehingga muncul di layar tanpa reload.

Cara Penggunaan

Persiapan:
1. Pastikan Anda sudah menginstall PHP dan Composer.

2. Buat project Laravel baru atau gunakan yang sudah ada.

Langkah-langkah:
1. Salin File JSON: Letakkan file mahasiswa.json di dalam folder resources/json/.

2. Setup Controller: Buat MahasiswaController dan masukkan fungsi getData().

3. Konfigurasi Route: Tambahkan route di web.php.

4. Jalankan Aplikasi:
Buka terminal di folder project, lalu jalankan: