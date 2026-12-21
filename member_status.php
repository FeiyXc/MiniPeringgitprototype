<?php
// member_status.php - tells the public storefront (index.html) whether a member is logged in.
// No database, no personal data beyond the display name.
require_once __DIR__ . '/security.php';
startSecureSession();
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
$isMember = !empty($_SESSION['user_id']) && ($_SESSION['role'] ?? '') === 'member';
echo json_encode(['member' => $isMember, 'name' => $isMember ? (string)($_SESSION['member_name'] ?? '') : '']);
