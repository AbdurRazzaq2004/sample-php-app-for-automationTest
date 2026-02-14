<?php

require_once __DIR__ . '/Database.php';

/**
 * Todo Model
 * Handles all CRUD operations for todos
 */
class Todo
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Get all todos, optionally filtered
     */
    public function getAll(?string $filter = null): array
    {
        $sql = 'SELECT * FROM todos';

        if ($filter === 'completed') {
            $sql .= ' WHERE is_completed = TRUE';
        } elseif ($filter === 'pending') {
            $sql .= ' WHERE is_completed = FALSE';
        }

        $sql .= ' ORDER BY created_at DESC';

        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    /**
     * Get a single todo by ID
     */
    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM todos WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    /**
     * Create a new todo
     */
    public function create(string $title, string $description = '', string $priority = 'medium'): array
    {
        $stmt = $this->db->prepare(
            'INSERT INTO todos (title, description, priority) VALUES (:title, :description, :priority) RETURNING *'
        );
        $stmt->execute([
            'title'       => $title,
            'description' => $description,
            'priority'    => $priority,
        ]);
        return $stmt->fetch();
    }

    /**
     * Update a todo
     */
    public function update(int $id, array $data): ?array
    {
        $fields = [];
        $params = ['id' => $id];

        if (isset($data['title'])) {
            $fields[] = 'title = :title';
            $params['title'] = $data['title'];
        }
        if (isset($data['description'])) {
            $fields[] = 'description = :description';
            $params['description'] = $data['description'];
        }
        if (isset($data['priority'])) {
            $fields[] = 'priority = :priority';
            $params['priority'] = $data['priority'];
        }
        if (isset($data['is_completed'])) {
            $fields[] = 'is_completed = :is_completed';
            $params['is_completed'] = $data['is_completed'] ? 'true' : 'false';
        }

        if (empty($fields)) {
            return $this->getById($id);
        }

        $sql = 'UPDATE todos SET ' . implode(', ', $fields) . ' WHERE id = :id RETURNING *';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    /**
     * Toggle the completion status of a todo
     */
    public function toggleComplete(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'UPDATE todos SET is_completed = NOT is_completed WHERE id = :id RETURNING *'
        );
        $stmt->execute(['id' => $id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    /**
     * Delete a todo
     */
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM todos WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->rowCount() > 0;
    }

    /**
     * Get counts for stats
     */
    public function getCounts(): array
    {
        $stmt = $this->db->query(
            "SELECT
                COUNT(*) AS total,
                COUNT(*) FILTER (WHERE is_completed = TRUE) AS completed,
                COUNT(*) FILTER (WHERE is_completed = FALSE) AS pending
            FROM todos"
        );
        return $stmt->fetch();
    }
}
