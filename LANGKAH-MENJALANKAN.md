# Modul 09 - Routing dan Bundling Asset di Laravel 13

Project ini sudah berisi seluruh kode Bab 2 sampai Bab 5 + Tugas 2.
Bootstrap, Bootstrap Icons, Sass sudah ada di package.json, Tailwind sudah dihapus,
dan file .env sudah dibuat (APP_KEY terisi, session/cache memakai file, tanpa database).

## Cara menjalankan (sekali saja)
Buka folder ini di VS Code, buka Terminal (Ctrl+`), lalu:

    composer install
    npm install

## Setiap kali mau melihat hasilnya (2 terminal)
Terminal 1:   npm run dev
Terminal 2:   php artisan serve

Buka http://localhost:8000  (otomatis ke /routing)

## Urutan screenshot untuk laporan
1. Halaman welcome (Bab 4): route '/' sudah di-redirect, jadi buka dulu
   file routes/web.php, beri comment pada baris `Route::redirect('/', '/routing');`,
   buka http://localhost:8000, screenshot, lalu hapus comment-nya.
2. Halaman 404 (5.9): beri comment pada blok `Route::fallback(...)` di paling bawah,
   buka http://localhost:8000/title/this-is-my-title, screenshot, lalu hapus comment-nya.
3. Output tiap tautan di /routing (lihat tabel 5.16 di modul).
4. Route priority 5.11: screenshot kondisi 1 ("This is Route One"), lalu comment route
   pertama /route_priority/{rpId}, refresh, screenshot kondisi 2 ("This is Route 2").
5. php artisan route:list --except-vendor
6. Tugas 2: http://localhost:8000/tugas2  (file: resources/views/tugas2.blade.php).
   Ganti isinya dengan web statis praktikum minggu lalu milikmu.

## Upload ke GitHub
    git init
    git add .
    git commit -m "Modul 9"
    git branch -M main
    git remote add origin <URL repository>
    git push -u origin main
