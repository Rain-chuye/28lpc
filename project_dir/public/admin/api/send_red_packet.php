<?php
include_once "../../include/common.php";
$room_id = $_POST['room_id'] ?? 0;
$amount = $_POST['amount'] ?? 0;
$count = $_POST['count'] ?? 0;

if ($room_id && $amount > 0 && $count > 0) {
    $stmt = $db->prepare("INSERT INTO red_packets (room_id, total_amount, total_count, left_amount, left_count, create_time) VALUES (?, ?, ?, ?, ?, NOW())");
    $stmt->execute([$room_id, $amount, $count, $amount, $count]);
    $packet_id = $db->lastInsertId();

    // Notify the chat in that room
    $msg = "管理员派发了红包，快来抢！";
    $stmt = $db->prepare("INSERT INTO group_messages (room_id, user_id, message_type, content, create_time) VALUES (?, 0, 'red_packet', ?, NOW())");
    $stmt->execute([$room_id, json_encode(['packet_id' => $packet_id, 'text' => $msg])]);

    echo json_encode(['status' => 'success']);
} else {
    echo json_encode(['status' => 'error', 'message' => '参数错误']);
}
?>
