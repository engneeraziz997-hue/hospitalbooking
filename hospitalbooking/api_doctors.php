<?php
require 'db.php';
header('Content-Type: application/json');

if (isset($_GET['dept_id'])) {
    $stmt = $pdo->prepare("SELECT id, name, bio, image_url FROM doctors WHERE department_id = ?");
    $stmt->execute([$_GET['dept_id']]);
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
} else {
    echo json_encode([]);
}
?>
