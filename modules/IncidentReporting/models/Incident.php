<?php
/**
 * IncidentReporting Module
 * Incident Model
 */

class Incident {
    private $conn;
    private $table = 'incidents';

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function getAll() {
        $query = "SELECT * FROM {$this->table} ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $query = "SELECT * FROM {$this->table} WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function insert($data) {
        $query = "INSERT INTO {$this->table} (title, description, location, severity, status, reported_by, created_at)
                  VALUES (?, ?, ?, ?, ?, ?, NOW())";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([
            $data['title'] ?? null,
            $data['description'] ?? null,
            $data['location'] ?? null,
            $data['severity'] ?? 'medium',
            $data['status'] ?? 'open',
            $data['reported_by'] ?? null
        ]);
    }

    public function update($id, $data) {
        $query = "UPDATE {$this->table} SET title = ?, description = ?, location = ?, severity = ?, status = ?, updated_at = NOW()
                  WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([
            $data['title'] ?? null,
            $data['description'] ?? null,
            $data['location'] ?? null,
            $data['severity'] ?? 'medium',
            $data['status'] ?? 'open',
            $id
        ]);
    }

    public function delete($id) {
        $query = "DELETE FROM {$this->table} WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$id]);
    }
}
