<?php
// Отключение вывода ошибок PHP
// Необходимо, чтобы пользователю не отображались системные сообщения PHP. В
error_reporting(0);
ini_set('display_errors', 0);
header("Content-Type: application/json; charset=utf-8");
// Параметры подключения к базе данных
$host = "localhost";
$user = "root";
$password = "";
$database = "demo_api";
// Подключение к базе данных
// При невозможности подключения возвращается HTTP-код 500 и сообщение об

try {
 $conn = @mysqli_connect($host, $user, $password, $database);
} catch (mysqli_sql_exception $e) {
 http_response_code(500);
 echo json_encode(["error" => "Ошибка подключения к базе
данных"],JSON_UNESCAPED_UNICODE);
 exit;
}
// Проверка HTTP-метода
// REST API поддерживает только GET-запросы.// При использовании любого другого метода возвращается код 400.

if ($_SERVER["REQUEST_METHOD"] != "GET") {
 http_response_code(400);
 echo json_encode(["error" => "Некорректный
запрос"],JSON_UNESCAPED_UNICODE);
 exit;
}
// SQL-запрос
// Получение списка заметок с объединением таблиц notes и users.
//// Поле title_user формируется объединением названия заметки и логина пользователя.
// Дата приводится к формату ДД.ММ.ГГГГ.
$sql = "
SELECT
 notes.id,
 CONCAT(notes.title,' - ',users.login) AS title_user,
 notes.content,
 DATE_FORMAT(notes.created_at,'%d.%m.%Y') AS formatted_date
FROM notes
INNER JOIN users
 ON notes.id_user = users.id
ORDER BY notes.id
";
// Выполнение SQL-запроса
$result = mysqli_query($conn, $sql);
// Преобразование результата запроса в массив PHP
// MYSQLI_ASSOC означает, что ключами массива будут имена столбцов таблицы.
$data = mysqli_fetch_all($result, MYSQLI_ASSOC);
// Формирование успешного ответа REST API
// Возвращается HTTP-код 200 и массив данных // в формате JSON.
http_response_code(200);
// JSON_UNESCAPED_UNICODE – выводит русские символы без Unicode-кодов.
// JSON_PRETTY_PRINT – форматирует JSON с отступами для удобства чтения.
echo json_encode($data,JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
// Закрытие соединения с базой данных
mysqli_close($conn);
?>
