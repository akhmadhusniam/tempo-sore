<?php

return [
    // Nilai bawaan. Ongkos kirim, batas bayar, dan batas penukaran bisa diganti di Admin > Pengaturan.
    'shipping_cost' => 15000,
    'payment_hours' => 24,
    'low_stock' => 5,
    // Batas mengajukan penukaran, dihitung dari hari barang diterima.
    'exchange_days' => 7,
    // Ukuran baju jadi dalam cm; angkanya bisa diganti di Admin > Pengaturan. Admin memilih salah satu panduan ini untuk setiap produk.
    'size_guides' => [
        'kaos' => ['label' => 'Kaos dan polo', 'columns' => ['Lebar dada', 'Panjang badan', 'Panjang lengan'], 'rows' => ['S' => [49, 67, 21], 'M' => [52, 69, 22], 'L' => [55, 71, 23], 'XL' => [58, 73, 24]]],
        'singlet' => ['label' => 'Singlet', 'columns' => ['Lebar dada', 'Panjang badan'], 'rows' => ['S' => [47, 66], 'M' => [50, 68], 'L' => [53, 70], 'XL' => [56, 72]]],
        'luaran' => ['label' => 'Crewneck dan jaket', 'columns' => ['Lebar dada', 'Panjang badan', 'Panjang lengan'], 'rows' => ['S' => [54, 66, 60], 'M' => [57, 68, 61], 'L' => [60, 70, 62], 'XL' => [63, 72, 63]]],
        'celana' => ['label' => 'Celana pendek', 'columns' => ['Lingkar pinggang', 'Panjang sisi luar'], 'rows' => ['S' => ['68-76', 40], 'M' => ['74-82', 41], 'L' => ['80-88', 42], 'XL' => ['86-94', 43]]],
        'rok' => ['label' => 'Rok', 'columns' => ['Lingkar pinggang', 'Panjang rok'], 'rows' => ['S' => ['62-68', 38], 'M' => ['68-74', 39], 'L' => ['74-80', 40], 'XL' => ['80-88', 41]]],
    ],
];
