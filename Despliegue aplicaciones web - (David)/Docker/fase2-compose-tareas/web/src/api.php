<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';

header('Content-Type: application/json; charset=utf-8');

function json_input(): array {
    $raw = file_get_contents('php://input');
    if ($raw === false || trim($raw) === '') {
        return [];
    }
    $data = json_decode($raw, true);
    return is_array($data) ? $data : [];
}

function respond(int $status, array $payload): void {
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    $pdo = db();

    $action = $_GET['action'] ?? 'list';

    if ($action === 'health') {
        $pdo->query('SELECT 1');
        respond(200, ['ok' => true, 'message' => 'DB connection OK']);
    }

    if ($action === 'list') {
        $stmt = $pdo->query('SELECT id, title, is_done, created_at FROM tasks ORDER BY id DESC');
        respond(200, ['ok' => true, 'tasks' => $stmt->fetchAll()]);
    }

    if ($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $data = json_input();
        $title = trim((string)($data['title'] ?? ''));
        if ($title === '' || mb_strlen($title) > 200) {
            respond(400, ['ok' => false, 'error' => 'Título inválido']);
        }

        $stmt = $pdo->prepare('INSERT INTO tasks (title, is_done) VALUES (:title, 0)');
        $stmt->execute([':title' => $title]);

        respond(201, ['ok' => true, 'id' => (int)$pdo->lastInsertId()]);
    }

    if ($action === 'toggle' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $data = json_input();
        $id = (int)($data['id'] ?? 0);
        if ($id <= 0) {
            respond(400, ['ok' => false, 'error' => 'ID inválido']);
        }

        $stmt = $pdo->prepare('UPDATE tasks SET is_done = 1 - is_done WHERE id = :id');
        $stmt->execute([':id' => $id]);

        respond(200, ['ok' => true]);
    }

    if ($action === 'delete' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $data = json_input();
        $id = (int)($data['id'] ?? 0);
        if ($id <= 0) {
            respond(400, ['ok' => false, 'error' => 'ID inválido']);
        }

        $stmt = $pdo->prepare('DELETE FROM tasks WHERE id = :id');
        $stmt->execute([':id' => $id]);

        respond(200, ['ok' => true]);
    }

    respond(404, ['ok' => false, 'error' => 'Acción no encontrada']);
} catch (Throwable $e) {
    respond(500, [
        'ok' => false,
        'error' => 'Error interno',
        'detail' => $e->getMessage()
    ]);
}
