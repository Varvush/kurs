<?php
include 'db.php';
$stmt = $mysqli->query("
SELECT id, name
FROM katalog
WHERE name IN ('Гостиная', 'Спальня', 'Кухня', 'Детская', 'Кабинет', 'Прихожая')
");

$categories = [];
if($stmt){
    while($row = $stmt->fetch_assoc()){
        $categories[] = $row;
    }
}

?>
<footer class="footer">
        <div class="footer-wrapper">
            <div class="footer-content">
                <div class="footer-section">
                    <div class="logo">ПРОСТРАНСТВО</div>
                    <p>Мебель премиум-класса для вашего дома</p>
                </div>
                <div class="footer-section">
                    <h4>Каталог</h4>
                    <ul>
                        <?php if (!empty($categories)): ?>
                            <?php foreach ($categories as $cat): ?>
                                <li><a href="../pages/categories.php?id=<?php echo $cat['id']; ?>">
                                        <?php echo htmlspecialchars($cat['name']); ?>
                                    </a></li>
                            <?php endforeach; ?>
                        <?php else: ?>
                        <?php endif; ?>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Информация</h4>
                    <ul>
                        <li><a href="#">Доставка</a></li>
                        <li><a href="#">Оплата</a></li>
                        <li><a href="#">Гарантия</a></li>
                        <li><a href="#">Контакты</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Контакты</h4>
                    <p>+7 (999) 123-45-67</p>
                    <p>info@mebel.ru</p>
                    <div class="social-icons">
                        <a href="#"><i class="fab fa-telegram"></i></a>
                        <a href="#"><i class="fab fa-vk"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2026 Мебельный магазин.</p>
            </div>
        </div>
    </footer>
</body>
</html>