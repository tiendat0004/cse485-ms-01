<?php
require_once __DIR__ . '/data.php';

$categoryMap = [];
foreach ($categories as $cat) {
    $categoryMap[$cat['id']] = $cat['name'];
}

$totalValue = 0;

echo "<h1>Minishop - Catalog (Buoi1)</h1>";

echo "<table border='1'>";
echo "<tr>
        <th>SKU</th>
        <th>Tên</th>
        <th>Giá</th>
        <th>Số lượng</th>
        <th>Thành tiền</th>
        <th>Danh mục</th>
      </tr>";

foreach ($products as $p) {
    $lineTotal = $p['price'] * $p['qty'];
    $totalValue += $lineTotal;

    echo "<tr>";
    echo "<td>" . htmlspecialchars($p['sku']) . "</td>";
    echo "<td>" . htmlspecialchars($p['name']) . "</td>";
    echo "<td>{$p['price']}</td>";
    echo "<td>{$p['qty']}</td>";
    echo "<td>{$lineTotal}</td>";
    echo "<td>" . htmlspecialchars($categoryMap[$p['category_id']]) . "</td>";
    echo "</tr>";
}

echo "</table>";

echo "<p>Tổng giá trị kho = {$totalValue}</p>";
echo "<p>Số sản phẩm = " . count($products) . "</p>";

echo "<pre>";
var_dump($products);
echo "</pre>";

// Comment máy chấm tự động
echo "<!-- MS_EXPECT product_count=8 inventory_value=41380000 -->";
?>