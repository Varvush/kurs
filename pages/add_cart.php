<?php
session_start();
include '../inc/db.php';

// 🔒 Если не авторизован — перенаправляем на вход
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

$client_id = $_SESSION['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) {
    $product_id = (int)$_POST['product_id'];
    $quantity   = max(1, (int)($_POST['quantity'] ?? 1));

    // 1. Ищем корзину клиента
    $stmt = $mysqli->prepare("SELECT id FROM orders WHERE status = 'cart' AND client_id = ? LIMIT 1");
    $stmt->bind_param("i", $client_id);
    $stmt->execute();
    $order = $stmt->get_result()->fetch_assoc();

    // 2. Если корзины нет — создаём
    if (!$order) {
        $stmt_create = $mysqli->prepare("INSERT INTO orders (client_id, status) VALUES (?, 'cart')");
        $stmt_create->bind_param("i", $client_id);
        $stmt_create->execute();
        $order_id = $mysqli->insert_id;
    } else {
        $order_id = $order['id'];
    }

    // 3. Берём актуальную цену
    $price_stmt = $mysqli->prepare("SELECT price FROM products WHERE id = ?");
    $price_stmt->bind_param("i", $product_id);
    $price_stmt->execute();
    $product_data = $price_stmt->get_result()->fetch_assoc();

    if (!$product_data) {
        die("Товар не найден");
    }
    $price = $product_data['price'];

    // 4. Проверяем, есть ли товар уже в корзине
    $check = $mysqli->prepare("SELECT id, quantity FROM orders_item WHERE order_id = ? AND product_id = ?");
    $check->bind_param("ii", $order_id, $product_id);
    $check->execute();
    $existing = $check->get_result()->fetch_assoc();

    if ($existing) {
        $new_qty = $existing['quantity'] + $quantity;
        $upd = $mysqli->prepare("UPDATE orders_item SET quantity = ? WHERE id = ?");
        $upd->bind_param("ii", $new_qty, $existing['id']);
        $upd->execute();
    } else {
        // type "d" для цены (decimal/float), остальные "i" (integer)
        $ins = $mysqli->prepare("INSERT INTO orders_item (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
        $ins->bind_param("iiid", $order_id, $product_id, $quantity, $price);
        $ins->execute();
    }

    header("Location: cart.php");
    exit;
}
?>