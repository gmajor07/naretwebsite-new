<?php
require_once '../includes/db.php';

function getUserIP() {
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) return $_SERVER['HTTP_CLIENT_IP'];
    elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) return explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'])[0];
    return $_SERVER['REMOTE_ADDR'];
}

$ip = getUserIP();
$page = $_GET['page'] ?? 'unknown';
$user_agent = $_SERVER['HTTP_USER_AGENT'];
$visit_time = date('Y-m-d H:i:s');

// Optional: Prevent duplicate logs in 1 minute
$stmt = $conn->prepare("SELECT visit_time FROM website_visitors WHERE ip_address = ? ORDER BY visit_time DESC LIMIT 1");
$stmt->bind_param("s", $ip);
$stmt->execute();
$result = $stmt->get_result();
$recent = $result->fetch_assoc();

$allow_log = true;
if ($recent) {
    $last_visit = strtotime($recent['visit_time']);
    if (time() - $last_visit < 60) {
        $allow_log = false;
    }
}

if ($allow_log) {
    $stmt = $conn->prepare("INSERT INTO website_visitors (ip_address, user_agent, page_visited, visit_time) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $ip, $user_agent, $page, $visit_time);
    $stmt->execute();
}
?>
