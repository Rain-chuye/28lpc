<?php
session_start();
require_once __DIR__ . '/../../src/Utils/DB.php';
header('Content-Type: application/json');

$shouldShow = false;
$popupContent = '';

if (isset($_SESSION['user_id']) && isset($_SESSION['show_login_popup']) && $_SESSION['show_login_popup'] === true) {
    try {
        $db = \App\Utils\DB::getInstance()->getConnection();
        $stmt = $db->query("SELECT setting_value FROM system_settings WHERE setting_key = 'login_popup_enabled'");
        $enabled = $stmt->fetchColumn();

        if ($enabled === '1') {
            $stmt = $db->query("SELECT setting_value FROM system_settings WHERE setting_key = 'login_announcement'");
            $popupContent = $stmt->fetchColumn() ?: '欢迎来到东爷国际！';
            $shouldShow = true;
        }

        // Clear the flag so it won't show again until next login
        $_SESSION['show_login_popup'] = false;
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        die;
    }
}

echo json_encode([
    'success' => true,
    'show_popup' => $shouldShow,
    'content' => $popupContent
]);