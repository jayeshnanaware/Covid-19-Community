<?php
// Simulate logging in as Jayesh (user id 6)
session_start();
$_SESSION['user_id'] = 6;
$_SESSION['user_role'] = 'user';
$_SESSION['csrf_token'] = 'test_token';
$_SESSION['csrf_token_time'] = time();

// Now test delete logic from api/comments.php
require_once __DIR__ . '/config/database.php';
$pdo = Database::getConnection();

$commentId = 7; // Jayesh's comment
$stmt = $pdo->prepare("DELETE FROM comments WHERE id = :id AND user_id = :uid");
$stmt->execute([':id' => $commentId, ':uid' => 6]);

echo "Deleted rows: " . $stmt->rowCount() . "\n";

