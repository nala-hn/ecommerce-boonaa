# Laporan Analisis Komponen `ProductCard.vue`

Berdasarkan analisis kode, berikut adalah kesimpulan mengenai sumber data dan atribut yang digunakan oleh komponen `ProductCard.vue`.

## Sumber Data

Komponen `ProductCard.vue` sendiri bersifat presentasional, artinya ia tidak secara langsung melakukan panggilan API. Komponen ini menerima data produk melalui `props` dari komponen induknya.

Sumber data utama untuk produk berasal dari backend Laravel, yang diakses melalui `ProductController`.

1.  **Endpoint API Utama**: Metode `index` pada `app/Http/Controllers/ProductController.php` berfungsi sebagai endpoint utama untuk mengambil data produk. Endpoint ini diakses melalui route `products.index`.

2.  **Metode Pengambilan Data**:
    *   **Halaman Daftar Produk (`/products`)**: Data produk dikirim langsung ke frontend sebagai *props* Inertia dari `ProductController`.
    *   **Halaman Landing (`/`)**: Data produk diambil dari frontend menggunakan `axios` yang melakukan panggilan GET ke route `products.index`.
    *   **Wishlist**: Data produk di dalam wishlist diambil melalui `WishlistController`, yang juga mengambil data produk terkait dari database.

## Atribut yang Digunakan

Komponen `ProductCard.vue` menggunakan atribut-atribut berikut dari objek `product` yang diterimanya:

*   `image`: Digunakan untuk menampilkan gambar utama produk.
*   `name`: Digunakan untuk menampilkan nama produk.
*   `price`: Digunakan untuk menampilkan harga produk.
*   `stock`: Digunakan untuk memeriksa ketersediaan stok, menonaktifkan tombol "Beli", dan menampilkan status "STOK HABIS".
