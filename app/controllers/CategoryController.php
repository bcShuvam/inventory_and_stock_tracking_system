<?php
require_once __DIR__ . '/../models/Category.php';

class CategoryController {
    private $categoryModel;

    public function __construct() {
        $this->categoryModel = new Category();
    }

    public function index() {
        Auth::requireAuth();
        
        $page = (int)($_GET['page'] ?? 1);
        $categories = $this->categoryModel->getAll($page, 20);
        $totalCategories = $this->categoryModel->getCount();
        $totalPages = ceil($totalCategories / 20);
        
        require_once __DIR__ . '/../../views/categories/index.php';
    }

    public function create() {
        Auth::requireAuth();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->store();
            return;
        }
        
        require_once __DIR__ . '/../../views/categories/create.php';
    }

    public function store() {
        header('Content-Type: application/json');
        
        if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
            echo json_encode(['success' => false, 'message' => 'Invalid CSRF token']);
            return;
        }

        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');

        // Validation
        if (empty($name)) {
            echo json_encode(['success' => false, 'message' => 'Category name is required']);
            return;
        }

        if ($this->categoryModel->nameExists($name)) {
            echo json_encode(['success' => false, 'message' => 'Category name already exists']);
            return;
        }

        $categoryData = [
            'name' => $name,
            'description' => $description
        ];

        if ($this->categoryModel->create($categoryData)) {
            echo json_encode(['success' => true, 'message' => 'Category created successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to create category']);
        }
    }

    public function edit() {
        Auth::requireAuth();
        
        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) {
            header('Location: ' . url('categories'));
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->update();
            return;
        }

        $category = $this->categoryModel->findById($id);
        if (!$category) {
            header('Location: ' . url('categories'));
            exit;
        }

        require_once __DIR__ . '/../../views/categories/edit.php';
    }

    public function update() {
        header('Content-Type: application/json');
        
        if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
            echo json_encode(['success' => false, 'message' => 'Invalid CSRF token']);
            return;
        }

        $id = (int)($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');

        if ($id <= 0 || empty($name)) {
            echo json_encode(['success' => false, 'message' => 'Category name is required']);
            return;
        }

        if ($this->categoryModel->nameExists($name, $id)) {
            echo json_encode(['success' => false, 'message' => 'Category name already exists']);
            return;
        }

        $categoryData = [
            'name' => $name,
            'description' => $description
        ];

        if ($this->categoryModel->update($id, $categoryData)) {
            echo json_encode(['success' => true, 'message' => 'Category updated successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to update category']);
        }
    }

    public function delete() {
        header('Content-Type: application/json');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request method']);
            return;
        }

        if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
            echo json_encode(['success' => false, 'message' => 'Invalid CSRF token']);
            return;
        }

        $id = (int)($_POST['id'] ?? 0);
        if ($id <= 0) {
            echo json_encode(['success' => false, 'message' => 'Invalid category ID']);
            return;
        }

        $result = $this->categoryModel->delete($id);
        
        if ($result === false) {
            echo json_encode(['success' => false, 'message' => 'Cannot delete category with existing products']);
            return;
        }

        if ($result) {
            echo json_encode(['success' => true, 'message' => 'Category deleted successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to delete category']);
        }
    }

    public function getList() {
        header('Content-Type: application/json');
        
        $categories = $this->categoryModel->getAllForSelect();
        echo json_encode(['categories' => $categories]);
    }
}
?>