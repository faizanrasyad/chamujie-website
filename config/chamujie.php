<?php

// Data sementara (statis). Nanti diganti pembacaan Google Sheets via App\Services\SheetService.
return [
    'wa_number' => '6287754167157', // GANTI dengan nomor WhatsApp admin Chamujie (format 62...)
    'socials' => [
        'instagram' => 'https://instagram.com/chamujie',
        'threads'   => 'https://www.threads.net/@chamujie',
],
    'usp' => [
        ['title' => '🔥 Slow-Roasted', 'description' => 'Aroma karamel panggang yang khas'],
        ['title' => '🕑 Made-to-Order', 'description' => 'Selalu diseduh segar, diproses maksimal 2 hari'],
        ['title' => '🏅 Zero Essence', 'description' => '100% daun teh asli & susu segar'],
    ],
    'sizes' => [
        ['id' => '250ml', 'label' => '250ml', 'note' => '1 Personal Serving'],
        ['id' => '500ml', 'label' => '500ml', 'note' => '2 Generous Servings'],
        ['id' => '1L', 'label' => '1L', 'note' => '4–5 Servings'],
    ],
    'products' => [
        ['id' => 'roasted', 'name' => 'Royal Roasted Milk Tea', 'prices' => ['250ml' => 15000, '500ml' => 30000, '1L' => 57000], 'badge' => 'Best Seller', 'image' => 'images/menu-royal-roasted-milk-tea.jpg',
         'desc' => 'Racikan andalan dari daun teh hitam dan oolong yang dipanggang perlahan, diseduh dengan susu segar lembut serta sentuhan karamel gula aren.'],
        ['id' => 'green', 'name' => 'Royal Green Tea', 'prices' => ['250ml' => 16000, '500ml' => 32000, '1L' => 60000], 'badge' => 'Best Seller', 'image' => 'images/menu-royal-green-tea.jpg',
         'desc' => 'Teh hijau panggang yang segar dengan susu creamy dan aroma herbal yang lembut.'],
        ['id' => 'chathai', 'name' => 'Royal Cha Thai', 'prices' => ['250ml' => 16000, '500ml' => 32000, '1L' => 60000], 'badge' => null, 'image' => 'images/menu-royal-cha-thai.jpg',
         'desc' => 'Thai tea khas dengan rasa rempah hangat dan susu segar yang creamy.'],
    ],
    'stores' => [
        ['area' => 'East Java • Malang', 'name' => 'YES MART (belakang ITN)', 'address' => 'Jl. Bendungan Kedung Ombo No.7, Sumbersari, Lowokwaru, Malang City, East Java', 'hours' => 'Daily, 07:00–22:00 WIB', 'stock' => '14 bottles in chiller', 'map' => 'https://maps.app.goo.gl/eascAcxXaQZfM4vQA'],
    ],
    'bazaars' => [],
];

//tes
