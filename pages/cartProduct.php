<?php
session_start();
include '../inc/header.php';
include '../inc/db.php';

$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$image = '';
if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){
    $current_path = $_FILES['image']['tmp_name'];
    $filename = $_FILES['image']['name'];
    $parts = explode('.', $filename);
    $extension = strtolower(end($parts));
    $new_filename = uniqid() . '.' . $extension;
    $new_path = __DIR__ . '/../assets/image/product/' . $new_filename;
    if (move_uploaded_file($current_path, $new_path)) {
        $image = '/assets/image/product/' . $new_filename;
    }
}

$stmt_prod = $mysqli->prepare("SELECT id, name, price, image, description, category_id FROM products WHERE id = ?");
$stmt_prod->bind_param("i", $product_id);
$stmt_prod->execute();
$product = $stmt_prod->get_result()->fetch_assoc();

if (!$product) {
    echo '<div class="container"><h2>Товар не найден</h2></div>';
    include '../inc/footer.php';
    exit;
}

$stmt_cat = $mysqli->prepare("SELECT name, katalog_id FROM categories WHERE id = ?");
$stmt_cat->bind_param("i", $product['category_id']);
$stmt_cat->execute();
$category = $stmt_cat->get_result()->fetch_assoc();

$katalog_name = "Каталог";
$room_link = "/pages/categories.php";

if ($category && $category['katalog_id'] > 0) {
    $stmt_kat = $mysqli->prepare("SELECT name, id FROM katalog WHERE id = ?");
    $stmt_kat->bind_param("i", $category['katalog_id']);
    $stmt_kat->execute();
    $katalog = $stmt_kat->get_result()->fetch_assoc();

    if ($katalog) {
        $katalog_name = $katalog['name'];
        $room_link = "/pages/categories.php?id=" . $katalog['id'];
    }
}

$sql_chars = "SELECT c.name, cp.value 
              FROM characteristics c
              JOIN characteristic_product cp ON c.id = cp.characteristiс_id
              WHERE cp.product_id = ?";
$stmt_chars = $mysqli->prepare($sql_chars);
$stmt_chars->bind_param("i", $product_id);
$stmt_chars->execute();
$result_chars = $stmt_chars->get_result();
?>

    <section class="product-card">
        <div class="product-wrapper">

            <div class="breadcrumbs">
                <a href="/">Главная</a>
                <span>/</span>
                <a href="/index.php">Каталог</a>
                <span>/</span>
                <a href="<?php echo htmlspecialchars($room_link ?? '#'); ?>">
                    <?php echo htmlspecialchars($katalog_name ?? 'Каталог'); ?>
                </a>
                <span>/</span>

                <?php if (!empty($category) && isset($category['id'], $category['name'])): ?>
                    <a href="<?php echo htmlspecialchars($room_link ?? '#'); ?>&subcat=<?php echo htmlspecialchars($category['id']); ?>">
                        <?php echo htmlspecialchars($category['name']); ?>
                    </a>
                    <span>/</span>
                <?php endif; ?>

                <span style="color: #000;"><?php echo htmlspecialchars($product['name']); ?></span>
            </div>

            <div class="product-top">
                <div class="image-gallery">
                    <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                </div>

                <div class="product-info">
                    <div class="product-title-row">
                        <h1><?php echo htmlspecialchars($product['name']); ?></h1>
                        <img src="../assets/image/love.svg" alt="В избранное" class="love-btn">
                    </div>

                    <div class="price">
                        <p><?php echo number_format($product['price'], 0, ',', ' '); ?> ₽</p>
                    </div>

                    <p class="description">
                        <?php echo nl2br(htmlspecialchars($product['description'])); ?>
                    </p>

                    <div class="product-actions">
                        <form method="POST" action="add_cart.php" class="cart-form">
                            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" class="buy-btn">В корзину</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="product-details-bottom">
                <div class="info-block">
                    <h3>Характеристики</h3>
                    <ul class="specs-list">
                        <?php if ($result_chars && $result_chars->num_rows > 0): ?>
                            <?php while ($row = $result_chars->fetch_assoc()): ?>
                                <li>
                                    <span class="spec-name"><?php echo htmlspecialchars($row['name']); ?>:</span>
                                    <span class="spec-value"><?php echo htmlspecialchars($row['value']); ?></span>
                                </li>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <li><p class="empty-text">Характеристики пока не заполнены.</p></li>
                        <?php endif; ?>
                    </ul>
                </div>

                <div class="info-block">
                    <h3>Отзывы</h3>
                    <div class="reviews-content">
                        <p class="empty-text">Отзывов пока нет. Будьте первым!</p>
                    </div>
                </div>
            </div>

        </div>
    </section>

<?php include '../inc/footer.php'; ?>