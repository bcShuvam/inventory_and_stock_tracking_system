<?php
require_once __DIR__ . '/../../config/db.php';

class Supplier {
    private $conn;
    private $table = 'suppliers';

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function create($data) {
        $query = "INSERT INTO " . $this->table . " 
                  (name, email, phone, address, profile_image) 
                  VALUES (:name, :email, :phone, :address, :profile_image)";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':name', $data['name']);
        $stmt->bindParam(':email', $data['email']);
        $stmt->bindParam(':phone', $data['phone']);
        
        $address = $data['address'] ?? null;
        $profileImage = $data['profile_image'] ?? null;
        $stmt->bindParam(':address', $address);
        $stmt->bindParam(':profile_image', $profileImage);
        
        return $stmt->execute();
    }

    public function getAll($page = 1, $limit = 20) {
        $offset = ($page - 1) * $limit;
        
        $query = "SELECT * FROM " . $this->table . " 
                  ORDER BY created_at DESC 
                  LIMIT :limit OFFSET :offset";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllForSelect() {
        $query = "SELECT supplier_id, name FROM " . $this->table . " ORDER BY name ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getCount() {
        $query = "SELECT COUNT(*) as total FROM " . $this->table;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'];
    }

    public function findById($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE supplier_id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($id, $data) {
        $query = "UPDATE " . $this->table . " 
                  SET name = :name, email = :email, phone = :phone, address = :address";
        
        if (!empty($data['profile_image'])) {
            $query .= ", profile_image = :profile_image";
        }
        
        $query .= " WHERE supplier_id = :id";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':name', $data['name']);
        $stmt->bindParam(':email', $data['email']);
        $stmt->bindParam(':phone', $data['phone']);
        
        $address = $data['address'] ?? null;
        $stmt->bindParam(':address', $address);
        
        if (!empty($data['profile_image'])) {
            $stmt->bindParam(':profile_image', $data['profile_image']);
        }
        
        return $stmt->execute();
    }

    public function delete($id) {
        // Check if supplier has products
        $checkQuery = "SELECT COUNT(*) as count FROM products WHERE supplier_id = :id";
        $checkStmt = $this->conn->prepare($checkQuery);
        $checkStmt->bindParam(':id', $id);
        $checkStmt->execute();
        $result = $checkStmt->fetch(PDO::FETCH_ASSOC);
        
        if ($result['count'] > 0) {
            return false; // Cannot delete supplier with products
        }
        
        $query = "DELETE FROM " . $this->table . " WHERE supplier_id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    public function emailExists($email, $excludeId = null) {
        $query = "SELECT supplier_id FROM " . $this->table . " WHERE email = :email";
        
        if ($excludeId) {
            $query .= " AND supplier_id != :exclude_id";
        }
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $email);
        
        if ($excludeId) {
            $stmt->bindParam(':exclude_id', $excludeId);
        }
        
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC) !== false;
    }
}
?>