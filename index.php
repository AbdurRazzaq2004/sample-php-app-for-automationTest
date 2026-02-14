<?php

require_once __DIR__ . '/src/Todo.php';

$todo = new Todo();

// Handle form actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    switch ($action) {
        case 'create':
            $title       = trim($_POST['title'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $priority    = $_POST['priority'] ?? 'medium';
            if ($title !== '') {
                $todo->create($title, $description, $priority);
            }
            break;

        case 'toggle':
            $id = (int)($_POST['id'] ?? 0);
            if ($id > 0) {
                $todo->toggleComplete($id);
            }
            break;

        case 'delete':
            $id = (int)($_POST['id'] ?? 0);
            if ($id > 0) {
                $todo->delete($id);
            }
            break;

        case 'update':
            $id = (int)($_POST['id'] ?? 0);
            if ($id > 0) {
                $todo->update($id, [
                    'title'       => trim($_POST['title'] ?? ''),
                    'description' => trim($_POST['description'] ?? ''),
                    'priority'    => $_POST['priority'] ?? 'medium',
                ]);
            }
            break;
    }

    // Post-Redirect-Get pattern
    header('Location: ' . $_SERVER['PHP_SELF'] . (isset($_GET['filter']) ? '?filter=' . $_GET['filter'] : ''));
    exit;
}

// Get filter and data
$filter = $_GET['filter'] ?? null;
$todos  = $todo->getAll($filter);
$counts = $todo->getCounts();
$editId = isset($_GET['edit']) ? (int)$_GET['edit'] : null;
$editTodo = $editId ? $todo->getById($editId) : null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Todo App</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>&#9745; PHP Todo App</h1>
            <p class="subtitle">Manage your tasks efficiently</p>
        </header>

        <!-- Stats Bar -->
        <div class="stats-bar">
            <div class="stat">
                <span class="stat-number"><?= $counts['total'] ?></span>
                <span class="stat-label">Total</span>
            </div>
            <div class="stat">
                <span class="stat-number"><?= $counts['pending'] ?></span>
                <span class="stat-label">Pending</span>
            </div>
            <div class="stat">
                <span class="stat-number"><?= $counts['completed'] ?></span>
                <span class="stat-label">Completed</span>
            </div>
        </div>

        <!-- Add / Edit Form -->
        <div class="form-card">
            <h2><?= $editTodo ? 'Edit Todo' : 'Add New Todo' ?></h2>
            <form method="POST" class="todo-form">
                <input type="hidden" name="action" value="<?= $editTodo ? 'update' : 'create' ?>">
                <?php if ($editTodo): ?>
                    <input type="hidden" name="id" value="<?= $editTodo['id'] ?>">
                <?php endif; ?>

                <div class="form-group">
                    <input 
                        type="text" 
                        name="title" 
                        placeholder="What needs to be done?" 
                        value="<?= htmlspecialchars($editTodo['title'] ?? '') ?>"
                        required 
                        autofocus
                    >
                </div>

                <div class="form-row">
                    <div class="form-group flex-grow">
                        <input 
                            type="text" 
                            name="description" 
                            placeholder="Description (optional)"
                            value="<?= htmlspecialchars($editTodo['description'] ?? '') ?>"
                        >
                    </div>
                    <div class="form-group">
                        <select name="priority">
                            <option value="low"    <?= ($editTodo['priority'] ?? '') === 'low' ? 'selected' : '' ?>>Low</option>
                            <option value="medium" <?= ($editTodo['priority'] ?? 'medium') === 'medium' ? 'selected' : '' ?>>Medium</option>
                            <option value="high"   <?= ($editTodo['priority'] ?? '') === 'high' ? 'selected' : '' ?>>High</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <?= $editTodo ? 'Update' : 'Add Todo' ?>
                    </button>
                </div>

                <?php if ($editTodo): ?>
                    <a href="<?= $_SERVER['PHP_SELF'] ?>" class="btn btn-cancel">Cancel</a>
                <?php endif; ?>
            </form>
        </div>

        <!-- Filters -->
        <div class="filters">
            <a href="?" class="filter-btn <?= !$filter ? 'active' : '' ?>">All</a>
            <a href="?filter=pending" class="filter-btn <?= $filter === 'pending' ? 'active' : '' ?>">Pending</a>
            <a href="?filter=completed" class="filter-btn <?= $filter === 'completed' ? 'active' : '' ?>">Completed</a>
        </div>

        <!-- Todo List -->
        <div class="todo-list">
            <?php if (empty($todos)): ?>
                <div class="empty-state">
                    <p>No todos found. Add one above!</p>
                </div>
            <?php else: ?>
                <?php foreach ($todos as $item): ?>
                    <div class="todo-item <?= $item['is_completed'] ? 'completed' : '' ?> priority-<?= $item['priority'] ?>">
                        <div class="todo-left">
                            <form method="POST" class="toggle-form">
                                <input type="hidden" name="action" value="toggle">
                                <input type="hidden" name="id" value="<?= $item['id'] ?>">
                                <button type="submit" class="checkbox <?= $item['is_completed'] ? 'checked' : '' ?>" title="Toggle complete">
                                    <?= $item['is_completed'] ? '&#10003;' : '' ?>
                                </button>
                            </form>
                            <div class="todo-content">
                                <h3 class="todo-title"><?= htmlspecialchars($item['title']) ?></h3>
                                <?php if (!empty($item['description'])): ?>
                                    <p class="todo-desc"><?= htmlspecialchars($item['description']) ?></p>
                                <?php endif; ?>
                                <div class="todo-meta">
                                    <span class="priority-badge priority-<?= $item['priority'] ?>"><?= ucfirst($item['priority']) ?></span>
                                    <span class="todo-date"><?= date('M d, Y \a\t h:i A', strtotime($item['created_at'])) ?></span>
                                </div>
                            </div>
                        </div>
                        <div class="todo-actions">
                            <a href="?edit=<?= $item['id'] ?><?= $filter ? '&filter=' . $filter : '' ?>" class="btn btn-edit" title="Edit">&#9998;</a>
                            <form method="POST" class="delete-form" onsubmit="return confirm('Delete this todo?')">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= $item['id'] ?>">
                                <button type="submit" class="btn btn-delete" title="Delete">&#128465;</button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <footer>
            <p>PHP Todo App &mdash; Built with PHP &amp; PostgreSQL</p>
        </footer>
    </div>
</body>
</html>
