<?php
require 'db.php';

$data = json_decode(file_get_contents("php://input"), true);

if (!empty($data['username']) && !empty($data['password']) && !empty($data['fullname'])) {
    // เช็กว่า username ซ้ำหรือไม่
    $check = $conn->prepare("SELECT id FROM users WHERE username = ?");
    $check->execute([$data['username']]);
    if ($check->rowCount() > 0) {
        echo json_encode(["status" => "error", "message" => "ชื่อผู้ใช้นี้ถูกใช้งานแล้ว"]);
        exit();
    }

    $role = $data['role'] ?? 'user'; // ค่าเริ่มต้นเป็น user
    $sql = "INSERT INTO users (username, password, fullname, role) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    
    if ($stmt->execute([$data['username'], $data['password'], $data['fullname'], $role])) {
        echo json_encode(["status" => "success", "message" => "เพิ่มผู้ใช้งานสำเร็จ"]);
    } else {
        echo json_encode(["status" => "error", "message" => "เกิดข้อผิดพลาดในการบันทึก"]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "กรุณากรอกข้อมูลให้ครบถ้วน"]);
}
?>