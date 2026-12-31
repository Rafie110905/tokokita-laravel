# TokoKita: CRUD Game (Laravel + Breeze)
Butuh PHP, Composer, Node.js, MySQL (Laragon/XAMPP).

1. composer create-project laravel/laravel tokokita && cd tokokita
2. composer require laravel/breeze --dev && php artisan breeze:install blade
3. Salin folder app, database, routes, resources dari paket ini ke dalam tokokita.
4. Tambahkan di baris paling bawah routes/web.php:  require __DIR__.'/products.php';
5. npm install @alpinejs/mask, lalu di resources/js/app.js tambahkan sebelum Alpine.start():
   import mask from '@alpinejs/mask'; Alpine.plugin(mask);
6. Buat database "tokokita", lalu sesuaikan pengaturan DB di `.env` Laravel dengan contoh pada `.env.example`. Jangan commit `.env` karena berisi konfigurasi lokal/rahasia.
7. php artisan migrate && php artisan storage:link
8. npm run dev, dan di terminal lain: php artisan serve
9. Daftar akun, lalu buka /products
