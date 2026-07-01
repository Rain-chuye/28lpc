<?php
// 清除任何之前的输出缓冲
if (ob_get_level()) {
    while (ob_get_level()) ob_end_clean();
}
ob_start();

// 关闭所有 PHP 错误显示，防止输出破坏JSON
error_reporting(0);
ini_set('display_errors', '0');

session_start();
header('Content-Type: application/json; charset=utf-8');

// Simple auth check
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    ob_end_clean();
    echo json_encode(['success' => false, 'message' => '未登录或权限不足']);
    exit;
}

try {
    require_once __DIR__ . '/../../src/Utils/DB.php';
    $db = \App\Utils\DB::getInstance()->getConnection();
} catch (Exception $e) {
    ob_end_clean();
    echo json_encode(['success' => false, 'message' => '数据库连接失败: ' . $e->getMessage()]);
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

    $method = $_SERVER['REQUEST_METHOD'];
    $result = null;

    if ($method === 'GET') {
        $id = $_GET['id'] ?? null;
        if ($id) {
            $stmt = $db->prepare("SELECT * FROM announcements WHERE id = ?");
            $stmt->execute([$id]);
            $data = $stmt->fetch(PDO::FETCH_ASSOC);
            $result = ['success' => true, 'data' => $data];
        } else {
            $stmt = $db->query("SELECT * FROM announcements ORDER BY id DESC");
            $result = ['success' => true, 'data' => $stmt->fetchAll(PDO::FETCH_ASSOC)];
        }
    }
    elseif ($method === 'POST') {
        $raw = file_get_contents('php://input');
        $data = json_decode($raw, true);
        if (!$data) {
            $result = ['success' => false, 'message' => '数据格式错误'];
        } else {
            $id = isset($data['id']) && $data['id'] ? intval($data['id']) : null;
            $title = trim($data['title'] ?? '');
            $content = trim($data['content'] ?? '');
            $type = in_array($data['type'] ?? '', ['popup', 'marquee', 'both']) ? $data['type'] : 'both';
            $is_enabled = isset($data['is_enabled']) ? intval($data['is_enabled']) : 1;
            $show_on_login = isset($data['show_on_login']) ? intval($data['show_on_login']) : 1;

            if (empty($title) || empty($content)) {
                $result = ['success' => false, 'message' => '标题和内容不能为空'];
            } else {
                if ($id) {
                    $stmt = $db->prepare("UPDATE announcements SET title=?, content=?, type=?, is_enabled=?, show_on_login=? WHERE id=?");
                    $stmt->execute([$title, $content, $type, $is_enabled, $show_on_login, $id]);
                } else {
                    $stmt = $db->prepare("INSERT INTO announcements (title, content, type, is_enabled, show_on_login) VALUES (?, ?, ?, ?, ?)");
                    $stmt->execute([$title, $content, $type, $is_enabled, $show_on_login]);
                }
                $result = ['success' => true, 'message' => '保存成功'];
            }
        }
    }
    elseif ($method === 'DELETE') {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            $result = ['success' => false, 'message' => 'Missing ID'];
        } else {
            $stmt = $db->prepare("DELETE FROM announcements WHERE id = ?");
            $stmt->execute([$id]);
            $result = ['success' => true, 'message' => '删除成功'];
        }
    } else {
        $result = ['success' => false, 'message' => '不支持的请求方法'];
    }

    ob_end_clean();
    echo json_encode($result);
    exit;

} catch (Exception $e) {
    ob_end_clean();
    echo json_encode(['success' => false, 'message' => '错误: ' . $e->getMessage()]);
    exit;
}
