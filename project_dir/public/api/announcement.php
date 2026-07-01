<?php
// 清除任何之前的输出缓冲
if (ob_get_level()) ob_end_clean();
ob_start();

// 关闭所有 PHP 错误显示
error_reporting(0);
ini_set('display_errors', '0');

session_start();
header('Content-Type: application/json; charset=utf-8');

try {
    require_once __DIR__ . '/../../src/Utils/DB.php';
    $db = \App\Utils\DB::getInstance()->getConnection();
} catch (Exception $e) {
    ob_end_clean();
    echo json_encode(['success' => false, 'message' => '数据库连接失败']);
    exit;
}

try {
    // Auto-create table if not exists
    $db->exec("CREATE TABLE IF NOT EXISTS announcements (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL DEFAULT '',
        content TEXT NOT NULL,
        type VARCHAR(20) NOT NULL DEFAULT 'both',
        is_enabled TINYINT(1) NOT NULL DEFAULT 1,
        show_on_login TINYINT(1) NOT NULL DEFAULT 1,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    $action = $_GET['action'] ?? 'list';
    $result = null;

    if ($action === 'popup') {
        $stmt = $db->prepare("SELECT * FROM announcements WHERE is_enabled = 1 AND show_on_login = 1 AND (type = 'popup' OR type = 'both') ORDER BY id DESC LIMIT 1");
        $stmt->execute();
        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        $shouldShow = false;
        if ($data && isset($_SESSION['show_login_popup']) && $_SESSION['show_login_popup'] === true) {
            $shouldShow = true;
            $_SESSION['show_login_popup'] = false;
        }

        $result = [
            'success' => true,
            'show_popup' => $shouldShow,
            'data' => $data
        ];
    }
    elseif ($action === 'marquee') {
        $stmt = $db->prepare("SELECT * FROM announcements WHERE is_enabled = 1 AND (type = 'marquee' OR type = 'both') ORDER BY id DESC LIMIT 1");
        $stmt->execute();
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        $result = ['success' => true, 'data' => $data];
    }
    else {
        $stmt = $db->query("SELECT * FROM announcements WHERE is_enabled = 1 ORDER BY id DESC");
        $result = ['success' => true, 'data' => $stmt->fetchAll(PDO::FETCH_ASSOC)];
    }

    ob_end_clean();
    echo json_encode($result);
    exit;

} catch (Exception $e) {
    ob_end_clean();
    echo json_encode(['success' => false, 'message' => '错误: ' . $e->getMessage()]);
    exit;
}
