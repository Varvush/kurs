<?php
include '../inc/header.php';
include '../inc/db.php';

$katalog_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$subcat_id  = isset($_GET['subcat']) ? intval($_GET['subcat']) : 0;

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

$stmt_kat = $mysqli->prepare("SELECT name FROM katalog WHERE id = ?");
$stmt_kat->bind_param("i", $katalog_id);
$stmt_kat->execute();
$katalog = $stmt_kat->get_result()->fetch_assoc();
$katalog_name = $katalog['name'] ?? "Каталог";


$stmt_sub = $mysqli->prepare("SELECT id, name FROM categories WHERE katalog_id = ? ORDER BY name");
$stmt_sub->bind_param("i", $katalog_id);
$stmt_sub->execute();
$sub_res = $stmt_sub->get_result();


if ($subcat_id > 0) {
    $sql_prod = "SELECT p.id, p.name, p.price, p.image, c.name as category_name 
                 FROM products p 
                 LEFT JOIN categories c ON p.category_id = c.id
                 WHERE p.category_id = ?";
    $stmt_prod = $mysqli->prepare($sql_prod);
    $stmt_prod->bind_param("i", $subcat_id);
} else {
    $sql_prod = "SELECT p.id, p.name, p.price, p.image, c.name as category_name 
                 FROM products p 
                 LEFT JOIN categories c ON p.category_id = c.id
                 WHERE p.category_id IN (SELECT id FROM categories WHERE katalog_id = ?)";
    $stmt_prod = $mysqli->prepare($sql_prod);
    $stmt_prod->bind_param("i", $katalog_id);
}

$stmt_prod->execute();
$res_prod = $stmt_prod->get_result();

$current_subcat_name = "";
if ($subcat_id > 0) {
    $stmt_current = $mysqli->prepare("SELECT name FROM categories WHERE id = ?");
    $stmt_current->bind_param("i", $subcat_id);
    $stmt_current->execute();
    $current_subcat = $stmt_current->get_result()->fetch_assoc();
    $current_subcat_name = $current_subcat['name'] ?? "";
}
?>

    <section class="category-page">
        <div class="container-cat">

            <div class="breadcrumbs">
                <a href="/">Главная</a>
                <span>/</span>
                <a href="/catalog.php">Каталог</a>
                <span>/</span>
                <span style="color: #000;"><?php echo $katalog_name; ?></span>
                <?php if ($current_subcat_name): ?>
                    <span>/</span>
                    <span style="color: #000;"><?php echo $current_subcat_name; ?></span>
                <?php endif; ?>
            </div>

            <h1 class="category-main-title">
                <?php echo $current_subcat_name ? $current_subcat_name : $katalog_name; ?>
            </h1>

            <div class="subcategories-nav">
                <a href="?id=<?php echo $katalog_id; ?>"
                   class="subcat-link <?php echo empty($subcat_id) ? 'active' : ''; ?>">
                    Все
                </a>

                <?php
                while ($sub = $sub_res->fetch_assoc()):
                    ?>
                    <a href="?id=<?php echo $katalog_id; ?>&subcat=<?php echo $sub['id']; ?>"
                       class="subcat-link <?php echo $sub['id'] == $subcat_id ? 'active' : ''; ?>">
                        <?php echo $sub['name']; ?>
                    </a>
                <?php endwhile; ?>
            </div>

            <?php if ($res_prod): ?>
                <div class="category-products-grid">
                    <?php while ($product = $res_prod->fetch_assoc()): ?>
                        <a href="cartProduct.php?id=<?php echo $product['id']; ?>" class="product-item">

                            <img src="<?php echo $product['image']; ?>"
                                 alt="<?php echo $product['name']; ?>">

                            <h3 class="product-item-name"><?php echo $product['name']; ?></h3>
                            <div class="product-item-price">
                                <?php echo number_format($product['price'], 0, ',', ' '); ?> ₽
                            </div>
                        </a>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <p>
                    В этом разделе пока нет товаров
                </p>
            <?php endif; ?>

        </div>
    </section>

<?php
include '../inc/footer.php';
?>