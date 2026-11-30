<?php 
require_once "../config/db.php";

if($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: request.php");
    exit;
}

$name = trim($_POST['name'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$email = trim($_POST['email'] ?? '');
$comment = trim($_POST['comment'] ?? '');

$service_id = !empty($_POST['service_id'])
    ? (int)$_POST['service_id']
    : null;

if($name === '' || $phone === ''){
    die("Заполните имя и телефон");
}
if(mb_strlen($name) > 100){
    die("Слишком длинное имя");
}
if(mb_strlen($phone) > 30){
    die("Неккоректный телефон");
}
if($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)){
    die("Неккоректный email");
}
if($service_id !== null){
    $check = $conn->prepare(
        "SELECT id from services where id= ? and is_active = 1"
    );

    $check->bind_param("i", $service_id);
    $check->execute();

    if(!$check->get_result()->fetch_assoc()){
        die("Выбранная услуга не найдена");
    }
    $check->close();
}

$sql = "INSERT INTO requests (name, phone, email, comment, service_id) values (?,?,?,?,?)";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "ssssi",
    $name,
    $phone,
    $email,
    $comment,
    $service_id
);

if($stmt->execute()){
    header("Location: request.php?success=1");
    exit;
}else {
    die("Ошибка отправки заявки: " . $stmt->error);
}

?>