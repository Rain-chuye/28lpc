<?php
require_once __DIR__ . '/../check_auth.php';
require_once __DIR__ . '/../../src/Utils/DB.php';
header('Content-Type: application/json');

$db = \App\Utils\DB::getInstance()->getConnection();

try {
    $action = $_GET['action'] ?? 'update';

    if ($action === 'update') {
        $data = json_decode(file_get_contents('php://input'), true);
        if (!$data) throw new Exception("Invalid payload");

        $settings = [
            'announcement' => $data['announcement'] ?? '',
            'agent_link_prefix' => $data['agent_link_prefix'] ?? '',
            'custom_draw_interval' => $data['custom_draw_interval'] ?? '300',
            'chat_mute_all' => $data['chat_mute_all'] ?? '0',
            'bot_auto_reply_enabled' => $data['bot_auto_reply_enabled'] ?? '1',
            'login_announcement' => $data['login_announcement'] ?? '',
            'login_popup_enabled' => $data['login_popup_enabled'] ?? '1'
        ];

        foreach ($settings as $key => $value) {
            $stmt = $db->prepare("INSERT INTO system_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)");
            $stmt->execute([$key, $value]);
        }

        echo json_encode(['success' => true, 'message' => 'Settings updated successfully']);
    }
    elseif ($action === 'clear_chat') {
        $db->exec("TRUNCATE TABLE group_messages");
        $db->exec("TRUNCATE TABLE chat_messages");
        echo json_encode(['success' => true, 'message' => 'Chat history cleared']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
