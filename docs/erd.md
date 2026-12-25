# ERD: Tempo Sore

Kolom `created_at` dan `updated_at` ada di semua tabel dan tidak digambar. Tabel bawaan Laravel (session, reset password, dan lainnya) juga tidak digambar.

```mermaid
erDiagram
    users ||--o{ addresses : memiliki
    users ||--o{ cart_items : menyimpan
    users ||--o{ orders : membuat
    categories ||--o{ products : mengelompokkan
    products ||--o{ product_variants : memiliki
    products ||--o{ product_images : memiliki
    product_variants ||--o{ cart_items : dipilih
    product_variants ||--o{ order_items : dibeli
    orders ||--|{ order_items : berisi
    product_variants ||--o{ stock_movements : mencatat
    orders |o--o{ stock_movements : menyebabkan
    users |o--o{ stock_movements : menyesuaikan
    orders ||--o| payments : dibayar

    users {
        bigint id PK
        string name
        string email UK
        string password
        string role "customer | admin"
    }
    addresses {
        bigint id PK
        bigint user_id FK
        string recipient_name
        string phone
        string street
        string district
        string city
        string province
        string postal_code
        boolean is_default
    }
    categories {
        bigint id PK
        string name
        string slug UK
        string starts_at "nullable, jam seperti 16.30"
        string tagline "nullable"
        string photo "nullable"
    }
    products {
        bigint id PK
        bigint category_id FK
        string name
        string slug UK
        text description
        int price "unsigned, rupiah"
        int sale_price "nullable, lebih rendah dari price"
        date sale_starts_on "nullable"
        date sale_ends_on "nullable, termasuk hari itu"
        boolean is_active
        string material "nullable"
        string fit "nullable"
        text care "nullable"
        string size_guide "nullable, kunci di config/shop.php"
    }
    product_variants {
        bigint id PK
        bigint product_id FK
        string sku UK
        string size
        string color
        int stock "unsigned"
        boolean is_active
    }
    product_images {
        bigint id PK
        bigint product_id FK
        string path
        string alt_text
        string color "nullable, sama dengan warna varian"
        int sort_order "terkecil = foto utama"
    }
    stock_movements {
        bigint id PK
        bigint product_variant_id FK
        bigint order_id FK "nullable"
        bigint user_id FK "nullable, admin"
        int change "positif atau negatif"
        int stock_after "unsigned"
        string reason
    }
    messages {
        bigint id PK
        string name
        string email
        string order_number "nullable, teks bebas"
        text body
        datetime handled_at "nullable"
    }
    cart_items {
        bigint id PK
        bigint user_id FK
        bigint product_variant_id FK
        int quantity "unsigned"
    }
    orders {
        bigint id PK
        bigint user_id FK
        string order_number UK
        string status
        string recipient_name "salinan"
        string phone "salinan"
        text shipping_address "salinan"
        bigint subtotal "unsigned"
        bigint shipping_cost "unsigned"
        bigint total "unsigned"
        string courier "nullable"
        string tracking_number "nullable"
        datetime expires_at
        datetime paid_at "nullable"
        datetime shipped_at "nullable"
        datetime completed_at "nullable"
    }
    order_items {
        bigint id PK
        bigint order_id FK
        bigint product_variant_id FK
        string product_name "salinan"
        string sku "salinan"
        string size "salinan"
        string color "salinan"
        int unit_price "salinan, harga yang dibayar"
        int normal_price "nullable, salinan harga sebelum diskon"
        int quantity "unsigned"
    }
    payments {
        bigint id PK
        bigint order_id FK, UK
        string redirect_url "nullable, halaman bayar Midtrans"
        string transaction_id "nullable, unik"
        string payment_type "nullable"
        string status "status dari Midtrans"
        bigint gross_amount "unsigned"
    }
    settings {
        string key PK "nama di config/shop.php"
        int value "unsigned"
    }
    size_guides {
        string key PK "kunci di config/shop.php"
        text measurements "JSON, ukuran ke angka per kolom"
    }
```

## Constraint dan index tambahan

| Tabel | Aturan | Alasan |
|---|---|---|
| `product_variants` | unik (`product_id`, `size`, `color`) | Tidak ada varian ganda |
| `cart_items` | unik (`user_id`, `product_variant_id`) | Varian sama cukup menambah jumlah |
| `orders` | index (`status`, `expires_at`) | Mencari pesanan kedaluwarsa dan filter admin |
| `order_items` → `product_variants` | `restrictOnDelete` | Varian yang pernah dibeli tidak bisa terhapus |
| `products` → `categories` | `restrictOnDelete` | Kategori berisi produk tidak bisa terhapus |

## Keputusan desain

- **Stok ada di varian**, karena M/Hitam dan L/Putih habis secara terpisah.
- **Harga ada di produk**, sama untuk semua varian. Jika nanti ukuran besar lebih mahal, pindahkan ke varian.
- **Uang disimpan sebagai bilangan bulat rupiah**, bukan `float`, agar tidak ada selisih pembulatan.
- **Pesanan menyimpan salinan** alamat, nama produk, dan harga, agar riwayat tidak berubah saat data asal diedit.
- **Stok dikurangi saat checkout** dan dikembalikan saat batal/kedaluwarsa. Pengembalian hanya dilakukan bersama perubahan status dari `pending_payment`, atau dari `paid` saat admin membatalkan, sehingga terjadi tepat satu kali.
- **`orders.order_number` dipakai sebagai `order_id` Midtrans.** Satu pesanan punya satu baris pembayaran, dibuat setelah Midtrans memberi alamat halaman bayar.
- **"Perlu refund" tidak butuh kolom sendiri**: pesanan `cancelled`/`expired` dengan pembayaran berstatus `settlement` atau `capture`. Setelah dana kembali, status pembayaran menjadi `refund`.
