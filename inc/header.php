<?php
include 'db.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$categ = $mysqli->query("SELECT id, name FROM categories");
$categories = [];
if ($categ) {
    while ($row = $categ->fetch_assoc()) {
        $categories[] = $row;
    }
}

$katalog = $mysqli->query("SELECT id, name FROM katalog");
$kat_categ = [];
if ($katalog) {
    while ($row = $katalog->fetch_assoc()) {
        $kat_categ[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Главная страница</title>
    <link rel="stylesheet" href="../assets/style/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@200;300&display=swap" rel="stylesheet">
</head>
<body>
<header class="page-header">
    <div class="container">
        <nav class="header-nav">
            <ul>
                <li class="nav-item has-dropdown">
                    <a href="../pages/katalog.php" class="nav-link">Каталог</a>

                    <?php if (!empty($categories)): ?>
                        <ul class="dropdown-menu">
                            <?php foreach ($categories as $category): ?>
                                <li>
                                    <a href="../pages/categories.php?id=<?php echo $category['id']; ?>">
                                        <?php echo $category['name']; ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </li>
                <li><a href="#">Коллекции</a></li>
                <li><a href="#">О нас</a></li>
                <li><a href="#">Контакты</a></li>
            </ul>
        </nav>

        <div class="logo">
            <a href="/">ПРОСТРАНСТВО</a>
        </div>

        <div class="header-actions">
            <div class="action-icons">
                <a href="#"><img src="../assets/image/love.svg" alt="Избранное"></a>

                <a href="../pages/cart.php" class="cart-wrapper">
                    <img src="../assets/image/cart.svg" alt="Корзина">
                </a>

                <?php if (isset($_SESSION['id'])): ?>
                    <a href="../pages/profile.php">
                        <img src="../assets/image/avatar.svg" alt="Профиль">
                    </a>
                <?php else: ?>
                    <a href="../pages/login.php">
                        <img src="../assets/image/avatar.svg" alt="Войти">
                    </a>
                <?php endif; ?>
            </div>

<!--            <div class="divider"></div>-->

<!--            <div class="menu-btn">-->
<!--                <span>Меню</span>-->
<!--                <div class="hamburger">-->
<!--                    <span></span>-->
<!--                    <span></span>-->
<!--                    <span></span>-->
<!--                </div>-->
<!--            </div>-->
        </div>
    </div>
</header>