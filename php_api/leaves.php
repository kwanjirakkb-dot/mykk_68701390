<?php
require 'db.php';

$method = $_SERVER['REQUEST_METHOD'];

// 1. ดึงข้อมูลใบลา (GET)
if ($method === 'GET') {
    $role = $_GET['role'] ?? 'user';
    $user_id = $_GET['user_id'] ?? 0;

    if ($role === 'admin') {
        $sql = "SELECT leaves.*, users.fullname, users.username 
                FROM leaves 
                JOIN users ON leaves.user_id = users.id 
                ORDER BY leaves.id DESC";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
    } else {
        $sql = "SELECT leaves.*, users.fullname 
                FROM leaves 
                JOIN users ON leaves.user_id = users.id 
                WHERE leaves.user_id = ? 
                ORDER BY leaves.id DESC";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$user_id]);
    }
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}

// 2. เพิ่มใบลาใหม่ และ แก้ไขใบลา (POST + FormData)
elseif ($method === 'POST') {
    $action = $_POST['action'] ?? 'create';
    $uploadDir = __DIR__ . '/uploads/'; // เก็บใน php_api/uploads/ ตามภาพ

    // สร้างโฟลเดอร์ uploads อัตโนมัติหากยังไม่มี
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    // จัดการอัปโหลดไฟล์ (รูปแบบ: timestamp_ชื่อไฟล์เดิม เช่น 1761201827_m01.jpg)
    $fileName = null;
    if (isset($_FILES['evidence_file']) && $_FILES['evidence_file']['error'] === UPLOAD_ERR_OK) {
        $originalName = basename($_FILES['evidence_file']['name']);
        $fileName = time() . '_' . $originalName;
        move_uploaded_file($_FILES['evidence_file']['tmp_name'], $uploadDir . $fileName);
    }

    // กรณีแก้ไขใบลาเดิม (Update)
    if ($action === 'update') {
        $id = $_POST['id'];
        $leave_type = $_POST['leave_type'];
        $start_date = $_POST['start_date'];
        $end_date = $_POST['end_date'];
        $total_days = $_POST['total_days'];
        $reason = $_POST['reason'];

        if ($fileName) {
            // ลบไฟล์เก่าออกก่อน (ถ้ามี)
            $oldStmt = $conn->prepare("SELECT evidence_file FROM leaves WHERE id = ?");
            $oldStmt->execute([$id]);
            $oldFile = $oldStmt->fetchColumn();
            if ($oldFile && file_exists($uploadDir . $oldFile)) {
                unlink($uploadDir . $oldFile);
            }

            $sql = "UPDATE leaves 
                    SET leave_type = ?, start_date = ?, end_date = ?, total_days = ?, reason = ?, evidence_file = ? 
                    WHERE id = ? AND status = 'รออนุมัติ'";
            $params = [$leave_type, $start_date, $end_date, $total_days, $reason, $fileName, $id];
        } else {
            $sql = "UPDATE leaves 
                    SET leave_type = ?, start_date = ?, end_date = ?, total_days = ?, reason = ? 
                    WHERE id = ? AND status = 'รออนุมัติ'";
            $params = [$leave_type, $start_date, $end_date, $total_days, $reason, $id];
        }

        $stmt = $conn->prepare($sql);
        if ($stmt->execute($params)) {
            echo json_encode(["status" => "success", "message" => "แก้ไขข้อมูลใบลาสำเร็จ"]);
        } else {
            echo json_encode(["status" => "error", "message" => "ไม่สามารถแก้ไขใบลาที่ดำเนินการแล้วได้"]);
        }
    } 
    // กรณีเพิ่มใบลาใหม่ (Create)
    else {
        $sql = "INSERT INTO leaves (user_id, leave_type, start_date, end_date, total_days, reason, evidence_file) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        if ($stmt->execute([
            $_POST['user_id'],
            $_POST['leave_type'],
            $_POST['start_date'],
            $_POST['end_date'],
            $_POST['total_days'],
            $_POST['reason'],
            $fileName
        ])) {
            echo json_encode(["status" => "success", "message" => "ส่งใบลาเรียบร้อยแล้ว"]);
        } else {
            echo json_encode(["status" => "error", "message" => "เกิดข้อผิดพลาดในการบันทึก"]);
        }
    }
}

// 3. ลบใบลา (DELETE)
elseif ($method === 'DELETE') {
    $id = $_GET['id'] ?? 0;
    $uploadDir = __DIR__ . '/uploads/';

    $stmtFile = $conn->prepare("SELECT evidence_file FROM leaves WHERE id = ?");
    $stmtFile->execute([$id]);
    $file = $stmtFile->fetchColumn();
    if ($file && file_exists($uploadDir . $file)) {
        unlink($uploadDir . $file);
    }

    $sql = "DELETE FROM leaves WHERE id = ?";
    $stmt = $conn->prepare($sql);
    if ($stmt->execute([$id])) {
        echo json_encode(["status" => "success", "message" => "ลบใบลาเรียบร้อยแล้ว"]);
    } else {
        echo json_encode(["status" => "error", "message" => "เกิดข้อผิดพลาดในการลบ"]);
    }
}
?>