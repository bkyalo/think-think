<?php
require __DIR__ . '/config/db.php';

echo "Starting Database Seeder...\n";

// Disable foreign key checks for truncation
$conn->exec("SET FOREIGN_KEY_CHECKS = 0;");

$tablesToTruncate = [
    'mpesa_transactions', 'sale_items', 'sales', 'requisition_items', 'requisitions',
    'stock_movements', 'items', 'itemCategory', 'units', 'suppliers', 'users', 'roles', 'price_cycles'
];

foreach ($tablesToTruncate as $t) {
    try {
        $conn->exec("TRUNCATE TABLE $t");
        echo "Truncated $t\n";
    } catch (Exception $e) {
        echo "Could not truncate $t: " . $e->getMessage() . "\n";
    }
}
$conn->exec("SET FOREIGN_KEY_CHECKS = 1;");

function randomDate($start_date, $end_date) {
    $min = strtotime($start_date);
    $max = strtotime($end_date);
    $val = rand($min, $max);
    return date('Y-m-d H:i:s', $val);
}

$endDate = date('Y-m-d 23:59:59', strtotime('-1 day'));
$startDate = date('Y-m-d 00:00:00', strtotime('-90 days'));

// 1. Roles
$roles = ['Admin', 'Manager', 'Cashier', 'Inventory Clerk'];
$roleIds = [];
$stmt = $conn->prepare("INSERT INTO roles (name, permissions) VALUES (?, ?)");
foreach ($roles as $r) {
    $stmt->execute([$r, '[]']);
    $roleIds[$r] = $conn->lastInsertId();
}

// 2. Users (20)
$firstNames = ['Kamau', 'Njoroge', 'Ochieng', 'Kipkorir', 'Mutua', 'Wanjiku', 'Atieno', 'Moraa', 'Nekesa', 'Amina', 'Brian', 'Kelvin', 'Dennis', 'Emmanuel', 'Faith', 'Grace', 'Mercy', 'Joy', 'Victor', 'Collins'];
$lastNames = ['Mwangi', 'Ndungu', 'Odhiambo', 'Kibet', 'Kioko', 'Nyambura', 'Akinyi', 'Kemunto', 'Wafula', 'Hassan', 'Otieno', 'Kariuki', 'Mutuku', 'Wanjala', 'Muthoni', 'Wangari', 'Chebet', 'Kiprop', 'Maina', 'Njeri'];
$userIds = [];
$stmt = $conn->prepare("INSERT INTO users (name, email, password, username, role_id, created_at) VALUES (?, ?, ?, ?, ?, ?)");
$pass = password_hash('password123', PASSWORD_DEFAULT);
for ($i = 0; $i < 20; $i++) {
    $name = $firstNames[array_rand($firstNames)] . ' ' . $lastNames[array_rand($lastNames)];
    $username = strtolower(str_replace(' ', '.', $name)) . rand(10, 99);
    $email = $username . '@example.com';
    $role_id = $roleIds[array_rand($roleIds)];
    $stmt->execute([$name, $email, $pass, $username, $role_id, randomDate($startDate, $endDate)]);
    $userIds[] = $conn->lastInsertId();
}

// 3. Units (10)
$units = [
    ['Pieces', 'pcs'], ['Bales', 'bls'], ['Pairs', 'prs'], ['Kgs', 'kg'],
    ['Dozens', 'dz'], ['Sets', 'sets'], ['Bundles', 'bndl'], ['Sacks', 'sck'],
    ['Boxes', 'box'], ['Packets', 'pkt']
];
$unitAbbrs = [];
$stmt = $conn->prepare("INSERT INTO units (measure_name, abbreviation) VALUES (?, ?)");
foreach ($units as $u) {
    $stmt->execute([$u[0], $u[1]]);
    $unitAbbrs[] = $u[1];
}

// 4. Categories (20)
$categories = [
    "Men's Shirts", "Women's Dresses", "Kids' Wear", "Denim Jackets", "Official Shoes", 
    "Sneakers", "Handbags", "Sweaters", "T-Shirts", "Trousers", 
    "Skirts", "Shorts", "Blouses", "Suits", "Activewear", 
    "Swimwear", "Winter Coats", "Scarves", "Hats", "Belts"
];
$catNames = [];
$stmt = $conn->prepare("INSERT INTO itemCategory (category_name, unit, category_type, tax_type, created_at) VALUES (?, ?, ?, ?, ?)");
foreach ($categories as $c) {
    $stmt->execute([$c, $unitAbbrs[array_rand($unitAbbrs)], 'goods', 'VAT', randomDate($startDate, $endDate)]);
    $catNames[] = $c;
}

// 5. Suppliers (14)
$suppliers = [
    "Gikomba Wholesalers", "Toi Market Suppliers", "Eastleigh Distributors", "Muthurwa Traders", 
    "Kongowea Imports", "Kibuye Garments", "Nyamakima Stores", "Kamukunji Supplies", 
    "Luthuli Importers", "River Road Retailers", "Ndunyu Logistics", "Kamakis Thrift", 
    "Juja Mitumba", "Ruiru Bales"
];
$supplierIds = [];
$stmt = $conn->prepare("INSERT INTO suppliers (company_name, contact_name, email, phone, city, postal_code, country, address_line1, status, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
$cities = ['Nairobi', 'Mombasa', 'Kisumu', 'Nakuru', 'Eldoret', 'Thika', 'Machakos'];
foreach ($suppliers as $s) {
    $contact = $firstNames[array_rand($firstNames)] . ' ' . $lastNames[array_rand($lastNames)];
    $email = strtolower(str_replace(' ', '', $s)) . '@gmail.com';
    $phone = '07' . rand(10000000, 99999999);
    $city = $cities[array_rand($cities)];
    $stmt->execute([$s, $contact, $email, $phone, $city, '00100', 'Kenya', 'Street ' . rand(1, 50), 'active', randomDate($startDate, $endDate)]);
    $supplierIds[] = $conn->lastInsertId();
}

// 6. Items (70)
$itemData = [];
$stmt = $conn->prepare("INSERT INTO items (sku_code, item_name, category, unit, buying_price, selling_price, min_stock, tax_type, barcode, status, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
$adjectives = ['Vintage', 'Grade A', 'Premium', 'Classic', 'Casual', 'Formal', 'Trendy', 'Imported', 'Designer', 'Mixed'];
for ($i = 1; $i <= 70; $i++) {
    $cat = $catNames[array_rand($catNames)];
    $name = $adjectives[array_rand($adjectives)] . ' ' . $cat . ' ' . rand(1, 100);
    $buy = rand(5, 50) * 100;
    $sell = $buy + (rand(2, 10) * 100);
    $sku = 'SKU-' . str_pad($i, 4, '0', STR_PAD_LEFT);
    $barcode = 'BC-' . rand(1000000, 9999999);
    $unit = $unitAbbrs[array_rand($unitAbbrs)];
    $stmt->execute([$sku, $name, $cat, $unit, $buy, $sell, 10, 'VAT', $barcode, 'active', randomDate($startDate, $endDate)]);
    
    $itemData[] = [
        'id' => $conn->lastInsertId(),
        'barcode' => $barcode,
        'name' => $name,
        'buy' => $buy,
        'sell' => $sell
    ];
}

// 7. Initial Stock Movements
$stmt = $conn->prepare("INSERT INTO stock_movements (item_name, quantity, movement_type, created_at, barcode, price) VALUES (?, ?, ?, ?, ?, ?)");
foreach ($itemData as $item) {
    $qty = rand(50, 200);
    $stmt->execute([$item['name'], $qty, 'IN', $startDate, $item['barcode'], $item['buy']]);
}

// 8. Procurement (Requisitions -> 34)
$reqStmt = $conn->prepare("INSERT INTO requisitions (requisition_date, due_date, status, supplier, created_at) VALUES (?, ?, ?, ?, ?)");
$reqItemStmt = $conn->prepare("INSERT INTO requisition_items (requisition_id, item_code, description, quantity, price, total) VALUES (?, ?, ?, ?, ?, ?)");

for ($i = 0; $i < 34; $i++) {
    $rDate = randomDate($startDate, $endDate);
    $supplier = $supplierIds[array_rand($supplierIds)];
    $reqStmt->execute([substr($rDate, 0, 10), date('Y-m-d', strtotime($rDate . ' + 7 days')), 'approved', $supplier, $rDate]);
    $reqId = $conn->lastInsertId();
    
    $numItems = rand(2, 6);
    for ($j = 0; $j < $numItems; $j++) {
        $item = $itemData[array_rand($itemData)];
        $qty = rand(10, 50);
        $total = $qty * $item['buy'];
        $reqItemStmt->execute([$reqId, $item['barcode'], $item['name'], $qty, $item['buy'], $total]);
        // Add stock IN movement for received items
        $stmt->execute([$item['name'], $qty, 'IN', $rDate, $item['barcode'], $item['buy']]);
    }
}

// 9. Extra Stock Adjustments (40)
for ($i = 0; $i < 40; $i++) {
    $item = $itemData[array_rand($itemData)];
    $qty = rand(-5, 5);
    if ($qty == 0) $qty = -1;
    $stmt->execute([$item['name'], $qty, 'ADJUSTMENT', randomDate($startDate, $endDate), $item['barcode'], $item['buy']]);
}

// 10. Sales (500)
$saleStmt = $conn->prepare("INSERT INTO sales (receipt_no, total_amount, payment_method, cash_paid, mpesa_paid, change_amount, mpesa_receipt, user_id, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
$saleItemStmt = $conn->prepare("INSERT INTO sale_items (sale_id, barcode, quantity, price, total) VALUES (?, ?, ?, ?, ?)");
$mpesaStmt = $conn->prepare("INSERT INTO mpesa_transactions (mpesa_receipt, phone, amount, transaction_date, matched, created_at) VALUES (?, ?, ?, ?, ?, ?)");

for ($i = 0; $i < 500; $i++) {
    $sDate = randomDate($startDate, $endDate);
    $receiptNo = 'RCT-' . strtoupper(substr(md5(uniqid()), 0, 6));
    $user = $userIds[array_rand($userIds)];
    
    $numItems = rand(1, 5);
    $total = 0;
    $sItems = [];
    for ($j = 0; $j < $numItems; $j++) {
        $item = $itemData[array_rand($itemData)];
        $qty = rand(1, 3);
        $subtotal = $qty * $item['sell'];
        $total += $subtotal;
        $sItems[] = ['barcode' => $item['barcode'], 'name' => $item['name'], 'qty' => $qty, 'price' => $item['sell'], 'subtotal' => $subtotal];
        
        // Stock OUT movement
        $stmt->execute([$item['name'], -$qty, 'OUT', $sDate, $item['barcode'], $item['sell']]);
    }
    
    // Payment method
    $rand = rand(1, 100);
    $method = 'cash';
    $cashPaid = 0;
    $mpesaPaid = 0;
    $change = 0;
    $mpesaReceipt = null;
    
    if ($rand <= 70) {
        $method = 'cash';
        $cashPaid = ceil($total / 500) * 500; // Round up to nearest 500
        if ($cashPaid < $total) $cashPaid = $total;
        $change = $cashPaid - $total;
    } elseif ($rand <= 90) {
        $method = 'mpesa';
        $mpesaPaid = $total;
        $mpesaReceipt = 'MP' . strtoupper(substr(md5(uniqid()), 0, 8));
    } else {
        $method = 'split';
        $cashPaid = floor($total / 2);
        $mpesaPaid = $total - $cashPaid;
        $mpesaReceipt = 'MP' . strtoupper(substr(md5(uniqid()), 0, 8));
    }
    
    $saleStmt->execute([$receiptNo, $total, $method, $cashPaid, $mpesaPaid, $change, $mpesaReceipt, $user, $sDate]);
    $saleId = $conn->lastInsertId();
    
    foreach ($sItems as $si) {
        $saleItemStmt->execute([$saleId, $si['barcode'], $si['qty'], $si['price'], $si['subtotal']]);
    }
    
    // If M-Pesa or Split, log to mpesa_transactions
    if ($mpesaReceipt) {
        $phone = '2547' . rand(10000000, 99999999);
        $mpesaStmt->execute([$mpesaReceipt, $phone, $mpesaPaid, substr($sDate, 0, 10), 1, $sDate]);
    }
}

echo "Database seeded successfully with 3 months of realistic Kenyan Thrift Shop data!\n";
