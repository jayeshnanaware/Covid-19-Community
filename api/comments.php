<?php
/**
 * API Endpoint: Community Comments
 * COVID-19 Information Portal
 * GET  -> Returns all active comments with author info
 * POST -> Adds a new comment (requires authentication + CSRF)
 * POST action=delete -> Deletes a comment (owner or admin)
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/validators.php';
require_once __DIR__ . '/../includes/auth.php';

header('Content-Type: application/json');
header('X-Content-Type-Options: nosniff');

$method = $_SERVER['REQUEST_METHOD'];

// ---- GET: Return all active comments ----
if ($method === 'GET') {
    try {
        $pdo = Database::getConnection();
        $stmt = $pdo->query(
            "SELECT c.id, c.user_id, c.comment_text, c.created_at,
                    u.full_name, u.role
             FROM comments c
             JOIN users u ON c.user_id = u.id
             WHERE c.status = 'active'
             ORDER BY c.created_at DESC"
        );
        $comments = $stmt->fetchAll();

        // Sanitize output for XSS safety
        $safe = array_map(function($c) {
            return [
                'id'           => (int)$c['id'],
                'user_id'      => (int)$c['user_id'],
                'comment_text' => e($c['comment_text']),
                'created_at'   => $c['created_at'],
                'full_name'    => e($c['full_name']),
                'role'         => e($c['role'])
            ];
        }, $comments);

        echo json_encode(['success' => true, 'data' => $safe, 'count' => count($safe)]);
    } catch (Exception $ex) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Failed to load comments.']);
    }
    exit;
}

// ---- POST: Add comment or Delete ----
if ($method === 'POST') {
    // Accept JSON or form POST
    $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
    if (str_contains($contentType, 'application/json')) {
        $input = json_decode(file_get_contents('php://input'), true) ?? [];
    } else {
        $input = $_POST;
    }

    // CSRF check
    $csrfToken = $input['csrf_token'] ?? '';
    if (!verify_csrf_token($csrfToken)) {
        http_response_code(403);
        echo json_encode(['success' => false, 'message' => 'Security token invalid. Refresh and try again.']);
        exit;
    }

    // Auth check
    if (!is_logged_in()) {
        http_response_code(401);
        echo json_encode(['success' => false, 'message' => 'You must be logged in to perform this action.']);
        exit;
    }

    $currentUser = current_user();
    $action = $input['action'] ?? 'add';

    // --- Delete a comment ---
    if ($action === 'delete') {
        $commentId = (int)($input['comment_id'] ?? 0);
        if ($commentId <= 0) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Invalid comment ID.']);
            exit;
        }

        try {
            $pdo = Database::getConnection();
            if ($currentUser['role'] === 'admin') {
                $stmt = $pdo->prepare("DELETE FROM comments WHERE id = :id");
                $stmt->execute([':id' => $commentId]);
            } else {
                $stmt = $pdo->prepare("DELETE FROM comments WHERE id = :id AND user_id = :uid");
                $stmt->execute([':id' => $commentId, ':uid' => $currentUser['id']]);
            }
            echo json_encode(['success' => true, 'message' => 'Comment deleted successfully.']);
        } catch (Exception $ex) {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Failed to delete comment.']);
        }
        exit;
    }

    // --- Add a new comment ---
    $commentText = sanitize_input($input['comment_text'] ?? '');
    [$valid, $error] = Validator::validateComment($commentText);

    if (!$valid) {
        http_response_code(422);
        echo json_encode(['success' => false, 'message' => $error]);
        exit;
    }

    try {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            "INSERT INTO comments (user_id, comment_text, status, created_at)
             VALUES (:uid, :text, 'active', NOW())"
        );
        $stmt->execute([
            ':uid'  => $currentUser['id'],
            ':text' => $commentText
        ]);

        echo json_encode([
            'success'    => true,
            'message'    => 'Comment posted successfully!',
            'comment_id' => (int)$pdo->lastInsertId()
        ]);
    } catch (Exception $ex) {
        error_log('[Comment Post Error] ' . $ex->getMessage());
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Database error. Please try again.']);
    }
    exit;
}

http_response_code(405);
echo json_encode(['success' => false, 'message' => 'Method not allowed.']);
