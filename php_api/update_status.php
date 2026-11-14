<?php
require 'db.php';

$data = json_decode(file_get_contents("php://input"), true);

if (!empty($data['id']) && !empty($data['status'])) {
    $sql = "UPDATE leaves SET status = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    if ($stmt->execute([$data['status'], $data['id']])) {
        echo json_encode(["status" => "success", "message" => "อัปเดตสถานะเรียบร้อย"]);
    } else {
        echo json_encode(["status" => "error", "message" => "อัปเดตสถานะล้มเหลว"]);
    }
}
?>