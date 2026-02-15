<?php
require_once __DIR__ . '/../../config/db.php';

class Product {
    private $conn;
    private $table = 'products';

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function create($data) {
        $query = "INSERT INTO " . $this->table . " 
                  (name, sku, supplier_id, category_id, price, quantity, minimum_stock, image_url) 
                  VALUES (:name, :sku, :supplier_id, :category_id, :price, :quantity, :minimum_stock, :image_url)";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':name', $data['name']);
        $stmt->bindParam(':sku', $data['sku']);
        $stmt->bindParam(':supplier_id', $data['supplier_id']);
        $stmt->bindParam(':category_id', $data['category_id']);
        $stmt->bindParam(':price', $data['price']);
        $stmt->bindParam(':quantity', $data['quantity']);
        $stmt->bindParam(':minimum_stock', $data['minimum_stock']);
        $stmt->bindParam(':image_url', $data['image_url']);
        
        return $stmt->execute();
    }

    public function getAll($page = 1, $limit = 20, $filters = []) {
        $offset = ($page - 1) * $limit;
        
        $query = "SELECT p.*, s.name as supplier_name, c.name as category_name 
                  FROM " . $this->table . " p 
                  LEFT JOIN suppliers s ON p.supplier_id = s.supplier_id 
                  LEFT JOIN categories c ON p.category_id = c.category_id 
                  WHERE 1=1";
        
        $params = [];
        
        if (!empty($filters['supplier_id'])) {
            $query .= " AND p.supplier_id = :supplier_id";
            $params[':supplier_id'] = $filters['supplier_id'];
        }
        
        if (!empty($filters['category_id'])) {
            $query .= " AND p.category_id = :category_id";
            $params[':category_id'] = $filters['category_id'];
        }
        
        if (!empty($filters['min_price'])) {
            $query .= " AND p.price >= :min_price";
            $params[':min_price'] = $filters['min_price'];
        }
        
        if (!empty($filters['max_price'])) {
            $query .= " AND p.price <= :max_price";
            $params[':max_price'] = $filters['max_price'];
        }
        
        if (!empty($filters['stock_level'])) {
            if ($filters['stock_level'] === 'low') {
                $query .= " AND p.quantity <= p.minimum_stock AND p.quantity > 0";
            } elseif ($filters['stock_level'] === 'out') {
                $query .= " AND p.quantity = 0";
            } elseif ($filters['stock_level'] === 'in_stock') {
                $query .= " AND p.quantity > p.minimum_stock";
            }
        }
        
        // Simple search implementation - search by name only
        if (!empty($filters['search'])) {
            $query .= " AND p.name LIKE :search";
            $params[':search'] = '%' . $filters['search'] . '%';
        }
        
        $query .= " ORDER BY p.created_at DESC LIMIT :limit OFFSET :offset";
        
        $stmt = $this->conn->prepare($query);
        
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getCount($filters = []) {
        $query = "SELECT COUNT(*) as total FROM " . $this->table . " p WHERE 1=1";
        
        $params = [];
        
        if (!empty($filters['supplier_id'])) {
            $query .= " AND p.supplier_id = :supplier_id";
            $params[':supplier_id'] = $filters['supplier_id'];
        }
        
        if (!empty($filters['category_id'])) {
            $query .= " AND p.category_id = :category_id";
            $params[':category_id'] = $filters['category_id'];
        }
        
        if (!empty($filters['min_price'])) {
            $query .= " AND p.price >= :min_price";
            $params[':min_price'] = $filters['min_price'];
        }
        
        if (!empty($filters['max_price'])) {
            $query .= " AND p.price <= :max_price";
            $params[':max_price'] = $filters['max_price'];
        }
        
        if (!empty($filters['stock_level'])) {
            if ($filters['stock_level'] === 'low') {
                $query .= " AND p.quantity <= p.minimum_stock AND p.quantity > 0";
            } elseif ($filters['stock_level'] === 'out') {
                $query .= " AND p.quantity = 0";
            } elseif ($filters['stock_level'] === 'in_stock') {
                $query .= " AND p.quantity > p.minimum_stock";
            }
        }
        
        // Simple search implementation - search by name only
        if (!empty($filters['search'])) {
            $query .= " AND p.name LIKE :search";
            $params[':search'] = '%' . $filters['search'] . '%';
        }
        
        $stmt = $this->conn->prepare($query);
        
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'];
    }

    public function findById($id) {
        $query = "SELECT p.*, s.name as supplier_name, c.name as category_name 
                  FROM " . $this->table . " p 
                  LEFT JOIN suppliers s ON p.supplier_id = s.supplier_id 
                  LEFT JOIN categories c ON p.category_id = c.category_id 
                  WHERE p.product_id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($id, $data) {
        $query = "UPDATE " . $this->table . " 
                  SET name = :name, sku = :sku, supplier_id = :supplier_id, category_id = :category_id, 
                      price = :price, quantity = :quantity, minimum_stock = :minimum_stock";
        
        if (!empty($data['image_url'])) {
            $query .= ", image_url = :image_url";
        }
        
        $query .= " WHERE product_id = :id";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':name', $data['name']);
        $stmt->bindParam(':sku', $data['sku']);
        $stmt->bindParam(':supplier_id', $data['supplier_id']);
        $stmt->bindParam(':category_id', $data['category_id']);
        $stmt->bindParam(':price', $data['price']);
        $stmt->bindParam(':quantity', $data['quantity']);
        $stmt->bindParam(':minimum_stock', $data['minimum_stock']);
        
        if (!empty($data['image_url'])) {
            $stmt->bindParam(':image_url', $data['image_url']);
        }
        
        return $stmt->execute();
    }

    public function delete($id) {
        $query = "DELETE FROM " . $this->table . " WHERE product_id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    public function getLowStockProducts() {
        $query = "SELECT p.*, s.name as supplier_name, c.name as category_name 
                  FROM " . $this->table . " p 
                  LEFT JOIN suppliers s ON p.supplier_id = s.supplier_id 
                  LEFT JOIN categories c ON p.category_id = c.category_id 
                  WHERE p.quantity <= p.minimum_stock 
                  ORDER BY p.quantity ASC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function skuExists($sku, $excludeId = null) {
        $query = "SELECT product_id FROM " . $this->table . " WHERE sku = :sku";
        
        if ($excludeId) {
            $query .= " AND product_id != :exclude_id";
        }
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':sku', $sku);
        
        if ($excludeId) {
            $stmt->bindParam(':exclude_id', $excludeId);
        }
        
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC) !== false;
    }
}
?>