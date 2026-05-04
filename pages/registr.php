<?php
include '../inc/header.php';
include '../inc/db.php';
//
//$success = false;
//
//if ($_SERVER['REQUEST_METHOD'] === 'POST') {
//    $login = $_POST['login'] ?? '';
//    $password = $_POST['password'] ?? '';
//
//    if (empty($login) || empty($password)) {
//        echo 'Логин и пароль обязательны';
//    } else {
//        $password_hash = password_hash($password, PASSWORD_DEFAULT);
//
//        $stmt = $mysqli->prepare("INSERT INTO clients (login, password) VALUES (?, ?)");
//        $stmt->bind_param("ss", $login, $password_hash);
//
//        if ($stmt->execute()) {
//            $success = true;
//        } else {
//            echo 'Ошибка при регистрации: ' . $mysqli->error;
//        }
//    }
//}

if(isset($_POST['email']) && isset($_POST['password'])) {
    $insert = 'insert into clients (email,  password) values (?, ?)';
    $stmt = $mysqli->prepare($insert);
    $pwd = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $rc = $stmt->bind_param('ss', $_POST['email'],$pwd );
    $stmt->execute();
    header("Location:/");
}
?>


<form method="post" action="registr.php" enctype="multipart/form-data" class='form-registr'>
    <h3>Регистрация</h3>
    <label for="email">Почта:</label>
    <input type="email" name="email" id="email" required>

    <label for="password">Пароль:</label>
    <input type="password" name="password" id="password" required>

    <button type="submit" class="login-btn">Зарегистрироваться</button>
    <a href='../pages/login.php' class="register-btn">Авторизация</a>
</form>

<?php //
//if($success){
//    header("Location: ../pages/login.php");
//} ?>

<?php
include '../inc/footer.php';
?>
