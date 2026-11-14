<?php
require 'db.php';

$method = $_SERVER['REQUEST_METHOD'];

// 1. ดึงข้อมูลใบลา (GET)
if ($method === 'GET') {
    $role = $_GET['role'] ?? 'user';
    $user_id = $_GET['user_id'] ?? 0;

    if ($role === 'admin') {
        $sql = "SELECT leaves.*, users.fullname FROM leaves JOIN users ON leaves.user_id = users.id ORDER BY leaves.id DESC";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
    } else {
        $sql = "SELECT leaves.*, users.fullname FROM leaves JOIN users ON leaves.user_id = users.id WHERE leaves.user_id = ? ORDER BY leaves.id DESC";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$user_id]);
    }
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}

// 2. เพิ่มใบลาใหม่ (POST)
elseif ($method === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);
    $sql = "INSERT INTO leaves (user_id, leave_type, start_date, end_date, reason) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    if ($stmt->execute([$data['user_id'], $data['leave_type'], $data['start_date'], $data['end_date'], $data['reason']])) {
        echo json_encode(["status" => "success", "message" => "บันทึกใบลาสำเร็จ"]);
    } else {
        echo json_encode(["status" => "error", "message" => "เกิดข้อผิดพลาดในการบันทึก"]);
    }
}

// 3. แก้ไขใบลา (PUT) - แก้ไขได้เฉพาะตอนสถานะยังเป็น 'รออนุมัติ'
elseif ($method === 'PUT') {
    $data = json_decode(file_get_contents("php://input"), true);
    $sql = "UPDATE leaves SET leave_type = ?, start_date = ?, end_date = ?, reason = ? WHERE id = ? AND status = 'รออนุมัติ'";
    $stmt = $conn->prepare($sql);
    if ($stmt->execute([$data['leave_type'], $data['start_date'], $data['end_date'], $data['reason'], $data['id']])) {
        echo json_encode(["status" => "success", "message" => "แก้ไขใบลาสำเร็จ"]);
    } else {
        echo json_encode(["status" => "error", "message" => "ไม่สามารถแก้ไขใบลาที่อนุมัติแล้วได้"]);
    }
}

// 4. ลบใบลา (DELETE)
elseif ($method === 'DELETE') {
    $id = $_GET['id'] ?? 0;
    $sql = "DELETE FROM leaves WHERE id = ?";
    $stmt = $conn->prepare($sql);
    if ($stmt->execute([$id])) {
        echo json_encode(["status" => "success", "message" => "ลบใบลาสำเร็จ"]);
    } else {
        echo json_encode(["status" => "error", "message" => "เกิดข้อผิดพลาดในการลบ"]);
    }
}
?>