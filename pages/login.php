<?php
session_start();
include '../inc/db.php';

if (isset($_SESSION['id'])) {
    header('Location: /');
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email && $password) {
        $stmt = $mysqli->prepare("SELECT id, email, password FROM clients WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $row = $result->fetch_assoc();

            if (password_verify($password, $row['password'])) {
                $_SESSION['id'] = $row['id'];
                $_SESSION['email'] = $row['email'];

                header('Location: /');
                exit();
            } else {
                $error = 'Неверный пароль';
            }
        } else {
            $error = 'Пользователь с таким email не найден';
        }
        $stmt->close();
    } else {
        $error = 'Заполните все поля';
    }
}

include '../inc/header.php';
?>

<!--ЕСЛИ Я АВТОРИЗОВАЛАСЬ, ТО ПРИ ПЕРЕХОДЕ В ЛИЧНЫЙ ИНФОРМАЦИЯ О ПОЛЬЗОВАТЕЛЕ-->



    <!--ВЫВОД ОШИБКИ СТИЛИ ДОБАВИТЬ-->

<style>
/*Форма авторизации*/
.auth-form {
    max-width: 350px;
    width: 100%;
    margin: 50px auto;        
    padding: 40px 30px;
    border-radius: 15px;
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
    background: linear-gradient(145deg, #ffffff, #f8f9ff);
    text-align: center;
}

.form-title {
    font-size: 20px;
    color: #333;
    margin-bottom: 20px;
}

.form-label {
    display: block;
    font-size: 14px;
    color: #666;
    margin-top: 15px;
    text-align: left; 
}

.form-input {
    width: 100%;
    padding: 10px;
    margin-top: 5px;
    border: 1px solid #ddd;
    border-radius: 5px;
    outline: none;
    text-align: left;   
}
.login-btn,
.register-btn {
    display: block;
    width: 100%;
    padding: 12px;
    margin-top: 15px;
    border: none;
    border-radius: 5px;
    color: #fff;
    font-weight: bold;
    font-size: 16px;
    text-align: center;
    text-decoration: none;
    transition: background-color 0.2s ease-in-out;
    cursor: pointer;
    box-sizing: border-box;
}

.login-btn {
    background-color: #2c3e50;
    border-radius: 10px;
}

.login-btn:hover {
    background-color:white;
    color: #222222;
    border: 1px solid black;
}


.register-btn {
    margin-top: 10px;
    color: #222222;
    border: 1px solid black;
    border-radius: 10px;
}

.register-btn:hover {
    background-color: #2c3e50;
    color: white;
}
</style>
    <form class="auth-form" method="post" action="">
        <h3 class="form-title">Вход в аккаунт</h3>

        <?php if ($error): ?>
            <div class="error-msg"><?php echo $error; ?></div>
        <?php endif; ?>

        <label for="email" class="form-label">Email</label>
        <input type="email" id="email" name="email" class="form-input" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>

        <label for="password" class="form-label">Пароль</label>
        <input type="password" id="password" name="password" class="form-input" required>

        <button type="submit" class="login-btn">Войти</button>

        <a href="../pages/registr.php" class="register-btn">Зарегистрироваться</a>
    </form>
<!---->
<?php //
//if($success){
//    header("Location: index.php");
//}
//?>
<?php
include '../inc/footer.php';?>