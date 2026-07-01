<?php
include_once "../../include/common.php";
$user_id = $_GET['user_id'] ?? 0;
$stmt = $db->prepare("SELECT period, bet_content, bet_amount, win_amount, create_time FROM user_bets WHERE user_id = ? ORDER BY create_time DESC LIMIT 100");
$stmt->execute([$user_id]);
$bets = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo json_encode(['status' => 'success', 'data' => $bets]);
?>
