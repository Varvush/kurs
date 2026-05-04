<?php
include 'inc/db.php';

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

$res = $mysqli->query("
  SELECT id, name, image
  FROM katalog
  WHERE name IN ('Гостиная', 'Спальня', 'Кухня', 'Детская', 'Кабинет', 'Прихожая')
");

$res_categories = $mysqli->query("
  SELECT id, name, image, katalog_id 
  FROM categories
  WHERE name IN ('Диваны', 'Кресла', 'Шкафы', 'Кровати', 'Комоды', 'Стеллажи')
");
?>

    <div class="hero">
        <img src="../assets/image/katalog/img45.jpg" alt="Интерьер" class="hero-image">
        <div class="hero-slogan">
            <h1>ПРОСТРАНСТВО</h1>
<!--            <p>Подзаголовок или описание.</p>-->
        </div>
    </div>

    <section class="categories-section">
        <div class="categories-grid">
            <?php if($res_categories > 0): ?>
                <?php while ($category = $res_categories->fetch_assoc()): ?>
                    <a href="../pages/categories.php?id=<?php echo $category['katalog_id']; ?>&subcat=<?php echo $category['id']; ?>">
                        <div class="category-card">
                            <img src="<?php echo $category['image'] ?>" class="category-bg" alt="<?php echo $category['name'] ?>">
                            <div class="card-content">
                                <h3 class="category-title"><?php echo $category['name'] ?></h3>
                                <p class="category-link">Подробнее</p>
                            </div>
                        </div>
                    </a>
                <?php endwhile; ?>
            <?php endif; ?>
        </div>
    </section>

    <section class="rooms-section">
        <h2 class="section-title">Комнаты</h2>

        <div class="rooms-grid">
            <?php if($res > 0): ?>
                <?php while ($room = $res->fetch_assoc()): ?>
                    <a href="../pages/categories.php?id=<?php echo $room['id']; ?>" class="room-card">
                        <img src="<?php echo $room['image'] ?>" alt="<?php echo $room['name'] ?>" class="room-img">
                        <span class="room-label"><?php echo $room['name'] ?></span>
                    </a>
                <?php endwhile; ?>
            <?php endif; ?>
        </div>
    </section>
