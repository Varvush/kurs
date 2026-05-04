<?php
include '../inc/db.php';

$categories    = $mysqli->query("SELECT id, name FROM categories ORDER BY name")->fetch_all(MYSQLI_ASSOC);
$styles        = $mysqli->query("SELECT id, name FROM styles ORDER BY name")->fetch_all(MYSQLI_ASSOC);
$manufacturers = $mysqli->query("SELECT id, name FROM manufacturers ORDER BY name")->fetch_all(MYSQLI_ASSOC);
$countries     = $mysqli->query("SELECT id, name FROM countries ORDER BY name")->fetch_all(MYSQLI_ASSOC);

$characteristics = $mysqli->query("SELECT id, name FROM characteristics ORDER BY name")->fetch_all(MYSQLI_ASSOC);

$error   = '';
$success = '';
$charSuccess = '';
$newProductId = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_product'])) {
    $name            = trim($_POST['name'] ?? '');
    $price           = filter_var($_POST['price'] ?? '', FILTER_VALIDATE_FLOAT);
    $description     = trim($_POST['description'] ?? '');
    $category_id     = filter_var($_POST['category_id'] ?? '', FILTER_VALIDATE_INT);
    $style_id        = filter_var($_POST['style_id'] ?? '', FILTER_VALIDATE_INT);
    $manufacturer_id = filter_var($_POST['manufacturer_id'] ?? '', FILTER_VALIDATE_INT);
    $country_id      = filter_var($_POST['country_id'] ?? '', FILTER_VALIDATE_INT);

    if ($name === '' || $price === false || $description === '' ||
            !$category_id || !$style_id || !$manufacturer_id || !$country_id) {
        $error = 'Заполните все обязательные поля корректно.';
    }

    $imagePath = null;
    if (!$error && isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = __DIR__ . '/../uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime  = finfo_file($finfo, $_FILES['image']['tmp_name']);
        finfo_close($finfo);

        $allowed = ['image/jpeg', 'image/png', 'image/webp'];
        if (!in_array($mime, $allowed)) {
            $error = 'Разрешены только изображения JPG, PNG или WEBP.';
        } else {
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $fileName = 'prod_' . bin2hex(random_bytes(8)) . '.' . $ext;
            $imagePath = $uploadDir . $fileName;

            if (!move_uploaded_file($_FILES['image']['tmp_name'], $imagePath)) {
                $error = 'Ошибка при сохранении файла на сервере.';
            }
        }
    } elseif (!$error) {
        $error = 'Необходимо загрузить изображение товара.';
    }

    if (!$error) {
        $stmt = $mysqli->prepare("
            INSERT INTO products (name, price, description, image, category_id, style_id, manufacturer_id, country_id) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->bind_param("sdssiiii", $name, $price, $description, $imagePath, $category_id, $style_id, $manufacturer_id, $country_id);
        $stmt->execute();

        $newProductId = $mysqli->insert_id;
        $success = 'Товар "' . htmlspecialchars($name) . '" успешно добавлен!';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_characteristics']) && !empty($_POST['product_id'])) {
    $product_id = (int)$_POST['product_id'];

    if (!empty($_POST['characteristics'])) {
        $stmt = $mysqli->prepare("
            INSERT INTO characteristic_product (product_id, characteristic_id, value) 
            VALUES (?, ?, ?)
        ");

        foreach ($_POST['characteristics'] as $char_id => $value) {
            $value = trim($value);
            if ($value !== '') {
                $stmt->bind_param("iis", $product_id, $char_id, $value);
                $stmt->execute();
            }
        }
        $charSuccess = 'Характеристики сохранены!';
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Добавление товара</title>
    <style>
        body { font-family: system-ui, -apple-system, sans-serif; max-width: 700px; margin: 2rem auto; padding: 0 1rem; line-height: 1.5; }
        form { display: flex; flex-direction: column; gap: 0.75rem; background: #f9f9f9; padding: 1.5rem; border-radius: 8px; margin-bottom: 1.5rem; }
        label { font-weight: 500; display: flex; flex-direction: column; gap: 0.3rem; }
        input, textarea, select { padding: 0.5rem; border: 1px solid #ccc; border-radius: 4px; }
        button { padding: 0.75rem; background: #0055ff; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 1rem; }
        button:hover { background: #0044cc; }
        .msg { padding: 0.75rem; border-radius: 4px; margin-bottom: 1rem; }
        .error { background: #ffe6e6; color: #cc0000; }
        .success { background: #e6ffe6; color: #008000; }
        .char-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 0.5rem 1rem; }
        .char-item { display: flex; align-items: center; gap: 0.5rem; }
        .char-item label { font-weight: 400; margin: 0; white-space: nowrap; }
        .char-item input { flex: 1; }
        @media (max-width: 600px) { .char-grid { grid-template-columns: 1fr; } }
        .hidden { display: none; }
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            <?php if ($newProductId): ?>
            document.getElementById('characteristics-form').classList.remove('hidden');
            document.getElementById('characteristics-form').scrollIntoView({behavior: 'smooth'});
            <?php endif; ?>
        });
    </script>
</head>
<body>
<h2>Добавить новый товар</h2>

<?php if ($error): ?><div class="msg error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<?php if ($success): ?><div class="msg success"><?= htmlspecialchars($success) ?></div><?php endif; ?>

<!-- Форма добавления товара -->
<form method="POST" enctype="multipart/form-data">
    <input type="hidden" name="add_product" value="1">

    <label>Название товара: <input type="text" name="name" required></label>
    <label>Цена: <input type="number" name="price" step="0.01" min="0" required></label>
    <label>Описание: <textarea name="description" rows="4" required></textarea></label>
    <label>Изображение: <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp" required></label>

    <label>Категория:
        <select name="category_id" required>
            <option value="">Выберите</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>Стиль:
        <select name="style_id" required>
            <option value="">Выберите</option>
            <?php foreach ($styles as $style): ?>
                <option value="<?= $style['id'] ?>"><?= htmlspecialchars($style['name']) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>Производитель:
        <select name="manufacturer_id" required>
            <option value="">Выберите</option>
            <?php foreach ($manufacturers as $man): ?>
                <option value="<?= $man['id'] ?>"><?= htmlspecialchars($man['name']) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>Страна:
        <select name="country_id" required>
            <option value="">Выберите</option>
            <?php foreach ($countries as $country): ?>
                <option value="<?= $country['id'] ?>"><?= htmlspecialchars($country['name']) ?></option>
            <?php endforeach; ?>
        </select>
    </label>

    <button type="submit">Добавить товар</button>
</form>

<?php if ($newProductId): ?>
    <div id="characteristics-form" class="hidden">
        <hr>
        <h3>Характеристики для "<?= htmlspecialchars($_POST['name'] ?? 'товара') ?>"</h3>

        <?php if ($charSuccess): ?><div class="msg success"><?= htmlspecialchars($charSuccess) ?></div><?php endif; ?>

        <form method="POST">
            <input type="hidden" name="product_id" value="<?= $newProductId ?>">
            <input type="hidden" name="add_characteristics" value="1">

            <div class="char-grid">
                <?php foreach ($characteristics as $char): ?>
                    <div class="char-item">
                        <label for="char_<?= $char['id'] ?>"><?= htmlspecialchars($char['name']) ?>:</label>
                        <input type="text" name="characteristics[<?= $char['id'] ?>]" id="char_<?= $char['id'] ?>" placeholder="не обязательно">
                    </div>
                <?php endforeach; ?>
            </div>

            <button type="submit" style="margin-top: 1rem;"> Сохранить характеристики</button>
            <a href="?" style="margin-top: 1rem; text-align: center; color: #666;"> Добавить ещё один товар</a>
        </form>
    </div>
<?php endif; ?>

</body>
</html>