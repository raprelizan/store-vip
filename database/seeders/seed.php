<?php

$categories = [
    'Electronics', 'Home & Kitchen', 'Beauty', 'Fitness', 'Accessories'
];

foreach ($categories as $name) {
    $stmt = $pdo->prepare('INSERT INTO categories (name, is_active, created_at) VALUES (?, 1, NOW())');
    $stmt->execute([$name]);
}

$products = [
    ['Smart Blender', 'Powerful blender for daily smoothies', 12500, 10],
    ['LED Desk Lamp', 'Minimal desk lamp with USB', 3200, 25],
    ['Wireless Earbuds', 'Noise isolation earbuds', 8200, 15],
    ['Fitness Band', 'Water resistant fitness tracker', 6500, 20],
    ['Aloe Skin Gel', 'Soothing aloe vera gel', 1800, 40],
    ['Coffee Grinder', 'Stainless steel grinder', 4500, 12],
    ['Laptop Stand', 'Ergonomic aluminum stand', 5200, 18],
    ['Travel Backpack', 'Carry-on size backpack', 7600, 14],
    ['Ceramic Diffuser', 'Aromatherapy diffuser', 3800, 22],
    ['Protein Shaker', 'Leak-proof shaker bottle', 950, 50],
];

foreach ($products as $product) {
    $stmt = $pdo->prepare('INSERT INTO products (category_id, name, description, price, stock_quantity, is_active, created_at) VALUES (?, ?, ?, ?, ?, 1, NOW())');
    $stmt->execute([1, $product[0], $product[1], $product[2], $product[3]]);
}

$wilayas = [
    'Adrar','Chlef','Laghouat','Oum El Bouaghi','Batna','Béjaïa','Biskra','Béchar','Blida','Bouira','Tamanrasset','Tébessa','Tlemcen','Tiaret','Tizi Ouzou','Algiers','Djelfa','Jijel','Sétif','Saïda','Skikda','Sidi Bel Abbès','Annaba','Guelma','Constantine','Médéa','Mostaganem','M\'Sila','Mascara','Ouargla','Oran','El Bayadh','Illizi','Bordj Bou Arréridj','Boumerdès','El Tarf','Tindouf','Tissemsilt','El Oued','Khenchela','Souk Ahras','Tipaza','Mila','Aïn Defla','Naâma','Aïn Témouchent','Ghardaïa','Relizane','Timimoun','Bordj Badji Mokhtar','Ouled Djellal','Béni Abbès','In Salah','In Guezzam','Touggourt','Djanet','El M\'Ghair','El Meniaa'
];

foreach ($wilayas as $name) {
    $stmt = $pdo->prepare('INSERT INTO shipping_wilayas (name, delivery_price, office_price, is_enabled) VALUES (?, 500, 300, 1)');
    $stmt->execute([$name]);
}
