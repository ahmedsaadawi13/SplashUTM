<?php
// FILE: /app/core/Model.php

class Model {
    protected $db;
    protected $table;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    protected function getConnection() {
        return $this->db->getConnection();
    }

    public function findAll($conditions = array(), $limit = null, $offset = null, $orderBy = null) {
        $sql = "SELECT * FROM {$this->table}";
        $params = array();

        if (!empty($conditions)) {
            $whereClauses = array();
            foreach ($conditions as $key => $value) {
                $whereClauses[] = "$key = ?";
                $params[] = $value;
            }
            $sql .= " WHERE " . implode(" AND ", $whereClauses);
        }

        if ($orderBy) {
            $sql .= " ORDER BY {$orderBy}";
        }

        if ($limit) {
            $sql .= " LIMIT " . (int)$limit;
            if ($offset) {
                $sql .= " OFFSET " . (int)$offset;
            }
        }

        return $this->db->fetchAll($sql, $params);
    }

    public function findOne($conditions = array()) {
        $sql = "SELECT * FROM {$this->table}";
        $params = array();

        if (!empty($conditions)) {
            $whereClauses = array();
            foreach ($conditions as $key => $value) {
                $whereClauses[] = "$key = ?";
                $params[] = $value;
            }
            $sql .= " WHERE " . implode(" AND ", $whereClauses);
        }

        $sql .= " LIMIT 1";

        return $this->db->fetchOne($sql, $params);
    }

    public function findById($id) {
        return $this->findOne(array('id' => $id));
    }

    public function count($conditions = array()) {
        $sql = "SELECT COUNT(*) FROM {$this->table}";
        $params = array();

        if (!empty($conditions)) {
            $whereClauses = array();
            foreach ($conditions as $key => $value) {
                $whereClauses[] = "$key = ?";
                $params[] = $value;
            }
            $sql .= " WHERE " . implode(" AND ", $whereClauses);
        }

        return (int)$this->db->fetchColumn($sql, $params);
    }

    public function insert($data) {
        $columns = array_keys($data);
        $placeholders = array_fill(0, count($data), '?');

        $sql = "INSERT INTO {$this->table} (" . implode(", ", $columns) . ") VALUES (" . implode(", ", $placeholders) . ")";

        return $this->db->insert($sql, array_values($data));
    }

    public function update($id, $data) {
        $setClauses = array();
        $params = array();

        foreach ($data as $key => $value) {
            $setClauses[] = "$key = ?";
            $params[] = $value;
        }

        $params[] = $id;

        $sql = "UPDATE {$this->table} SET " . implode(", ", $setClauses) . " WHERE id = ?";

        return $this->db->update($sql, $params);
    }

    public function delete($id) {
        $sql = "DELETE FROM {$this->table} WHERE id = ?";
        return $this->db->delete($sql, array($id));
    }

    public function deleteWhere($conditions) {
        $whereClauses = array();
        $params = array();

        foreach ($conditions as $key => $value) {
            $whereClauses[] = "$key = ?";
            $params[] = $value;
        }

        $sql = "DELETE FROM {$this->table} WHERE " . implode(" AND ", $whereClauses);

        return $this->db->delete($sql, $params);
    }
}
