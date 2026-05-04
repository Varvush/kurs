<?php
session_start();
include '../inc/db.php';

if (!isset($_SESSION['id'])) {
    include '../inc/header.php';
    ?>
    <section class="cart-page">
        <h2>Корзина</h2>
        <div class="cart-empty">
            <p>Для просмотра корзины необходимо <a href="login.php" style="color:#e65c00; text-decoration:underline;">войти в аккаунт</a></p>
        </div>
    </section>
    <?php
    include '../inc/footer.php';
    exit;
}

$client_id = $_SESSION['id'] ?? null;
$session_id = session_id();

if ($client_id) {
    $stmt = $mysqli->prepare("SELECT id FROM orders WHERE status = 'cart' AND client_id = ? ORDER BY id DESC LIMIT 1");
    $stmt->bind_param("i", $client_id);
} else {
    $stmt = $mysqli->prepare("SELECT id FROM orders WHERE status = 'cart' AND client_id IS NULL AND session_id = ? ORDER BY id DESC LIMIT 1");
    $stmt->bind_param("s", $session_id);
}

$stmt->execute();
$res = $stmt->get_result();
$order = $res->fetch_assoc();

if (!$order) {
    include '../inc/header.php';
    ?>
    <section class="cart-page">
        <h2>Корзина</h2>
        <div class="cart-empty">
            <p>Ваша корзина пуста</p>
            <a href="katalog.php" class="btn-catalog">Перейти в каталог</a>
        </div>
    </section>
    <?php
    include '../inc/footer.php';
    exit;
}

$order_id = $order['id'];
$total_price = 0;

$stmt_items = $mysqli->prepare("
    SELECT oi.quantity, p.id, p.name, p.image, p.price
    FROM orders_item oi
    JOIN products p ON oi.product_id = p.id
    WHERE oi.order_id = ?
");
$stmt_items->bind_param("i", $order_id);
$stmt_items->execute();
$result = $stmt_items->get_result();

if ($result->num_rows === 0) {
    include '../inc/header.php';
    ?>
    <section class="cart-page">
        <h2>Корзина</h2>
        <div class="cart-empty">
            <p>Ваша корзина пуста</p>
            <a href="katalog.php" class="btn-catalog">Перейти в каталог</a>
        </div>
    </section>
    <?php
    include '../inc/footer.php';
    exit;
}
?>

    <section class="cart-page">
        <h2>Ваша корзина</h2>
        <div class="cart-container">
            <?php while ($product = $result->fetch_assoc()):
                $qty = $product['quantity'];
                $subtotal = $product['price'] * $qty;
                $total_price += $subtotal;
                ?>
                <div class="cart-item">
                    <div class="cart-img">
                        <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                    </div>

                    <div class="cart-details">
                        <h3><?php echo htmlspecialchars($product['name']); ?></h3>

                        <div class="cart-specs">
                            <?php
                            $stmt_char = $mysqli->prepare("SELECT c.name, cp.value 
                                                       FROM characteristics c
                                                       JOIN characteristic_product cp ON c.id = cp.characteristic_id
                                                       WHERE cp.product_id = ?");
                            $stmt_char->bind_param("i", $product['id']);
                            $stmt_char->execute();
                            $res_char = $stmt_char->get_result();

                            while ($char = $res_char->fetch_assoc()) {
                                echo '<p><span class="spec-label">' . htmlspecialchars($char['name']) . ':</span> ' . htmlspecialchars($char['value']) . '</p>';
                            }
                            ?>
                        </div>

                        <div class="cart-bottom">
                            <p class="qty-text">Количество: <?php echo $qty; ?> шт.</p>
                            <p class="price-cart"><?php echo number_format($subtotal, 0, ',', ' '); ?> ₽</p>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>

        <div class="cart-total-block">
            <p>Итого к оплате:</p>
            <p class="total-price"><?php echo number_format($total_price, 0, ',', ' '); ?> ₽</p>
            <button class="checkout-btn">Оформить заказ</button>
        </div>
    </section>

<?php include '../inc/footer.php'; ?>