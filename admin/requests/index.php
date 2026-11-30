<?php
require_once "../includes/auth.php";
require_once "../../config/database.php";

// Получаем фильтр статуса
$status = $_GET['status'] ?? '';

// Формируем запрос
$sql = "SELECT
            r.id,
            r.name,
            r.phone,
            r.email,
            r.status,
            r.submitted_at,
            s.title AS service_title
        FROM requests r
        LEFT JOIN services s
            ON r.service_id = s.id";

if (in_array($status, ['new', 'in_progress', 'done'], true)) {
    $sql .= " WHERE r.status = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $status);
    $stmt->execute();
    $requests = $stmt->get_result();
} else {
    $sql .= " ORDER BY r.submitted_at DESC";
    $requests = $conn->query($sql);
}

if (!$requests) {
    die("Ошибка загрузки заявок: " . $conn->error);
}
?>
