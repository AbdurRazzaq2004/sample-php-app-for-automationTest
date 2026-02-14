<?php

/**
 * Simple JSON API for the Todo App
 * Endpoints:
 *   GET    /api.php?action=list[&filter=pending|completed]
 *   GET    /api.php?action=get&id=1
 *   POST   /api.php?action=create   (title, description?, priority?)
 *   POST   /api.php?action=update   (id, title?, description?, priority?, is_completed?)
 *   POST   /api.php?action=toggle   (id)
 *   POST   /api.php?action=delete   (id)
 */

require_once __DIR__ . '/src/Todo.php';

header('Content-Type: application/json');

$todo   = new Todo();
$action = $_GET['action'] ?? $_POST['action'] ?? '';
$method = $_SERVER['REQUEST_METHOD'];

try {
    switch ($action) {
        case 'list':
            $filter = $_GET['filter'] ?? null;
            $data   = $todo->getAll($filter);
            echo json_encode(['success' => true, 'data' => $data]);
            break;

        case 'get':
            $id   = (int)($_GET['id'] ?? 0);
            $item = $todo->getById($id);
            if ($item) {
                echo json_encode(['success' => true, 'data' => $item]);
            } else {
                http_response_code(404);
                echo json_encode(['success' => false, 'error' => 'Todo not found']);
            }
            break;

        case 'create':
            if ($method !== 'POST') {
                http_response_code(405);
                echo json_encode(['success' => false, 'error' => 'Method not allowed']);
                break;
            }
            $title       = trim($_POST['title'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $priority    = $_POST['priority'] ?? 'medium';
            if ($title === '') {
                http_response_code(400);
                echo json_encode(['success' => false, 'error' => 'Title is required']);
                break;
            }
            $item = $todo->create($title, $description, $priority);
            http_response_code(201);
            echo json_encode(['success' => true, 'data' => $item]);
            break;

        case 'update':
            if ($method !== 'POST') {
                http_response_code(405);
                echo json_encode(['success' => false, 'error' => 'Method not allowed']);
                break;
            }
            $id = (int)($_POST['id'] ?? 0);
            if ($id <= 0) {
                http_response_code(400);
                echo json_encode(['success' => false, 'error' => 'Valid ID is required']);
                break;
            }
            $item = $todo->update($id, $_POST);
            if ($item) {
                echo json_encode(['success' => true, 'data' => $item]);
            } else {
                http_response_code(404);
                echo json_encode(['success' => false, 'error' => 'Todo not found']);
            }
            break;

        case 'toggle':
            if ($method !== 'POST') {
                http_response_code(405);
                echo json_encode(['success' => false, 'error' => 'Method not allowed']);
                break;
            }
            $id   = (int)($_POST['id'] ?? 0);
            $item = $todo->toggleComplete($id);
            if ($item) {
                echo json_encode(['success' => true, 'data' => $item]);
            } else {
                http_response_code(404);
                echo json_encode(['success' => false, 'error' => 'Todo not found']);
            }
            break;

        case 'delete':
            if ($method !== 'POST') {
                http_response_code(405);
                echo json_encode(['success' => false, 'error' => 'Method not allowed']);
                break;
            }
            $id      = (int)($_POST['id'] ?? 0);
            $deleted = $todo->delete($id);
            if ($deleted) {
                echo json_encode(['success' => true, 'message' => 'Todo deleted']);
            } else {
                http_response_code(404);
                echo json_encode(['success' => false, 'error' => 'Todo not found']);
            }
            break;

        case 'stats':
            $counts = $todo->getCounts();
            echo json_encode(['success' => true, 'data' => $counts]);
            break;

        default:
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => 'Invalid action']);
            break;
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Server error: ' . $e->getMessage()]);
}
