<?php

// Konfigurasi khusus toko ChizCuit. Diubah di sini, berlaku di semua tempat
// (controller, model, view) lewat config('chizcuit.xxx').

return [
    'outlet' => [
        'name' => 'ChizCuit Pamulang',
        'address' => 'Jl. Melati Raya No. 18, Pamulang Barat, Kec. Pamulang, Kota Tangerang Selatan, Banten 15417, Indonesia',
        'short_address' => 'Jl. Melati Raya No. 18, Pamulang Barat, Tangerang Selatan',
    ],

    // Jam buka 10.00-18.00, Senin-Minggu (sesuai prototipe).
    'open_hour' => 10,
    'close_hour' => 18,

    // Pajak 10% dari subtotal.
    'tax_rate' => 0.10,

    // Ongkir delivery (Rp). Pickup = 0.
    'delivery_fees' => [
        'Grab' => 12000,
        'Gojek' => 11000,
    ],
    'courier_labels' => [
        'Grab' => 'GrabExpress',
        'Gojek' => 'GoSend',
    ],

    // Slot waktu: "Sekarang" + rentang 1 jam selama jam buka.
    'time_slots' => [
        'Sekarang',
        '10.00-11.00', '11.00-12.00', '12.00-13.00', '13.00-14.00',
        '14.00-15.00', '15.00-16.00', '16.00-17.00', '17.00-18.00',
    ],

    'payment_methods' => ['QRIS', 'Transfer', 'Bayar di kasir'],

    'menu_categories' => [
        'ChizCuit' => 42000,
        'Bogel ChizCuit' => 18000,
    ],
];
