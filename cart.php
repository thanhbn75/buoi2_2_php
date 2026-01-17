<?php
session_start();

$products = [
    1 => "Sản phẩm A",
    2 => "Sản phẩm B",
    3 => "Sản phẩm C"
];

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if (isset($_GET['add'])) {
    $productId = (int) $_GET['add'];
    $_SESSION['cart'][] = $productId;

    header("Location: cart.php");
    exit();
}

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Giỏ hàng đơn giản</title>
</head>
<body>
    <h2>Danh sách sản phẩm</h2>

    <ul>
        <?php foreach ($products as $id => $name): ?>
            <li>
                <?= $name ?>
                <a href="?add=<?= $id ?>">[Thêm vào giỏ]</a>
            </li>
        <?php endforeach; ?>
    </ul>

    <hr>

    <h3>Giỏ hàng của bạn</h3>

    <?php if (empty($_SESSION['cart'])): ?>
        <p>Giỏ hàng trống</p>
    <?php else: ?>
        <ul>
            <?php foreach ($_SESSION['cart'] as $itemId): ?>
                <li>ID sản phẩm: <?= $itemId ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</body>
</html>
