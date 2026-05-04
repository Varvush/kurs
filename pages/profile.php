<?php
include '../inc/header.php';
include '../inc/db.php';

if(!isset($_SESSION['id'])){
    header('location: login.php');
    exit();
}
$user_id = $_SESSION['id'];

$qsl = "SELECT * FROM clients WHERE id = ? ";
$stmt = $mysqli->prepare($qsl);
$stmt->bind_param('i', $user_id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['save_profile'])){
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $patronymic = trim($_POST['$patronymic'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    $update = "UPDATE clients SET first_name = ?, last_name = ?, patronymic = ?, phone = ? WHERE id = ?";
    $stmt = $mysqli->prepare($update);
    $stmt -> bind_param('ssssi', $first_name, $last_name, $patronymic, $phone, $user_id);
    if($stmt->execute()){
        $row['first_name'] = $first_name;
        $row['last_name'] = $last_name;
        $row['patronymic'] = $patronymic;
        $row['phone'] = $phone;
    }
    $stmt->close();
}

?>

<section class="profile">
    <h2>Мой профиль</h2>

    <div class="profile-info">
        <h4>Личные данные</h4>
        <form method="post" action="" class="profile-form">
            <div class="form-group">
                <label for="firstname">Имя</label>
                <input type="text" id="firstname" name="first_name" value="<?php echo $row['first_name']; ?>">
            </div>

            <div class="form-group">
                <label for="lastname">Фамилия</label>
                <input type="text" id="lastname" name="last_name" value="<?php echo $row['last_name']; ?>">
            </div>

            <div class="form-group">
                <label for="patronymic">Отчество (необязательно)</label>
                <input type="text" id="patronymic" name="patronymic" value="<?php echo $row['patronymic']; ?>">
            </div>

            <div class="form-group">
                <label for="phone">Телефон</label>
                <input type="tel" id="phone" name="phone" value="<?php echo $row['phone'] ; ?>">
            </div>

            <div class="form-group">
                <label for="email">Почта</label>
                <input type="email" id="email" value="<?php echo $row['email']; ?>" disabled class="email">
            </div>

            <button type="submit" name="save_profile" class="profile-save">Сохранить</button>
        </form>

<!--        ИСТОРИЯ ЗАКАЗОВ!!!!!-->

        <a href="../pages/logout.php"  class="logout-link">Выйти</a>
    </div>
</section>

<?php
include '../inc/footer.php';?>