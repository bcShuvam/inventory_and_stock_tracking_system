<?php
require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../models/Supplier.php';
require_once __DIR__ . '/../models/Category.php';
require_once __DIR__ . '/../helpers/image.php';

class ProductController {
    private $productModel;
    private $supplierModel;
    private $categoryModel;

    public function __construct() {
        $this->productModel = new Product();
        $this->supplierModel = new Supplier();
        $this->categoryModel = new Category();
    }

    public function index() {
        Auth::requireAuth();
        
        $page = (int)($_GET['page'] ?? 1);
        $products = $this->productModel->getAll($page, 20);
        $totalProducts = $this->productModel->getCount();
        $totalPages = ceil($totalProducts / 20);
        
        require_once __DIR__ . '/../../views/products/index.php';
    }

    public function create() {
        Auth::requireAuth();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->store();
            return;
        }
        
        $suppliers = $this->supplierModel->getAllForSelect();
        $categories = $this->categoryModel->getAllForSelect();
        require_once __DIR__ . '/../../views/products/create.php';
    }

    public function store() {
        header('Content-Type: application/json');
        
        if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
            echo json_encode(['success' => false, 'message' => 'Invalid CSRF token']);
            return;
        }

        $name = trim($_POST['name'] ?? '');
        $sku = trim($_POST['sku'] ?? '');
        $supplierId = (int)($_POST['supplier_id'] ?? 0);
        $categoryId = (int)($_POST['category_id'] ?? 0);
        $price = (float)($_POST['price'] ?? 0);
        $quantity = (int)($_POST['quantity'] ?? 0);
        $lowStockThreshold = (int)($_POST['low_stock_threshold'] ?? 0);

        // Validation
        if (empty($name) || empty($sku) || $supplierId <= 0 || $categoryId <= 0 || $price <= 0) {
            echo json_encode(['success' => false, 'message' => 'All fields are required']);
            return;
        }

        if ($this->productModel->skuExists($sku)) {
            echo json_encode(['success' => false, 'message' => 'SKU already exists']);
            return;
        }

        // Handle image upload
        $imageUrl = null;
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            // Validate file size (1MB = 1048576 bytes)
            if ($_FILES['image']['size'] > 1048576) {
                echo json_encode(['success' => false, 'message' => 'Image size must be less than 1MB. Please select a smaller image.']);
                return;
            }
            
            // Validate file type by extension and MIME type
            $allowedExtensions = ['jpg', 'jpeg', 'png'];
            $allowedMimeTypes = ['image/jpeg', 'image/png'];
            
            $fileExtension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            $fileMimeType = $_FILES['image']['type'];
            
            if (!in_array($fileExtension, $allowedExtensions) || !in_array($fileMimeType, $allowedMimeTypes)) {
                echo json_encode(['success' => false, 'message' => 'Invalid file format. Only JPG, JPEG, and PNG files are allowed.']);
                return;
            }
            
            $uploadDir = __DIR__ . '/../../public/uploads/products';
            $imageUrl = ImageHelper::uploadAndCompress($_FILES['image'], $uploadDir);
            
            if (!$imageUrl) {
                echo json_encode(['success' => false, 'message' => 'Failed to upload image. Please try again.']);
                return;
            }
        }

        $productData = [
            'name' => $name,
            'sku' => $sku,
            'supplier_id' => $supplierId,
            'category_id' => $categoryId,
            'price' => $price,
            'quantity' => $quantity,
            'minimum_stock' => $lowStockThreshold,
            'image_url' => $imageUrl
        ];

        if ($this->productModel->create($productData)) {
            echo json_encode(['success' => true, 'message' => 'Product created successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to create product']);
        }
    }

    public function edit() {
        Auth::requireAuth();
        
        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) {
            header('Location: /public/index.php?route=products');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->update();
            return;
        }

        $product = $this->productModel->findById($id);
        if (!$product) {
            header('Location: /public/index.php?route=products');
            exit;
        }

        $suppliers = $this->supplierModel->getAllForSelect();
        $categories = $this->categoryModel->getAllForSelect();
        require_once __DIR__ . '/../../views/products/edit.php';
    }

    public function update() {
        header('Content-Type: application/json');
        
        if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
            echo json_encode(['success' => false, 'message' => 'Invalid CSRF token']);
            return;
        }

        $id = (int)($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $sku = trim($_POST['sku'] ?? '');
        $supplierId = (int)($_POST['supplier_id'] ?? 0);
        $categoryId = (int)($_POST['category_id'] ?? 0);
        $price = (float)($_POST['price'] ?? 0);
        $quantity = (int)($_POST['quantity'] ?? 0);
        $lowStockThreshold = (int)($_POST['low_stock_threshold'] ?? 0);

        // Debug logging
        error_log("Product Update - ID: $id, Name: '$name', SKU: '$sku', Supplier: $supplierId, Category: $categoryId, Price: $price");

        if ($id <= 0) {
            echo json_encode(['success' => false, 'message' => 'Invalid product ID']);
            return;
        }

        if (empty($name)) {
            echo json_encode(['success' => false, 'message' => 'Product name is required']);
            return;
        }

        if (empty($sku)) {
            echo json_encode(['success' => false, 'message' => 'SKU is required']);
            return;
        }

        if ($supplierId <= 0) {
            echo json_encode(['success' => false, 'message' => 'Please select a supplier']);
            return;
        }

        if ($categoryId <= 0) {
            echo json_encode(['success' => false, 'message' => 'Please select a category']);
            return;
        }

        if ($price <= 0) {
            echo json_encode(['success' => false, 'message' => 'Price must be greater than 0']);
            return;
        }

        if ($this->productModel->skuExists($sku, $id)) {
            echo json_encode(['success' => false, 'message' => 'SKU already exists']);
            return;
        }

        // Get current product for image handling
        $currentProduct = $this->productModel->findById($id);
        if (!$currentProduct) {
            echo json_encode(['success' => false, 'message' => 'Product not found']);
            return;
        }

        $productData = [
            'name' => $name,
            'sku' => $sku,
            'supplier_id' => $supplierId,
            'category_id' => $categoryId,
            'price' => $price,
            'quantity' => $quantity,
            'minimum_stock' => $lowStockThreshold,
            'image_url' => $currentProduct['image_url']
        ];

        // Handle new image upload
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            // Validate file size (1MB = 1048576 bytes)
            if ($_FILES['image']['size'] > 1048576) {
                echo json_encode(['success' => false, 'message' => 'Image size must be less than 1MB. Please select a smaller image.']);
                return;
            }
            
            // Validate file type by extension and MIME type
            $allowedExtensions = ['jpg', 'jpeg', 'png'];
            $allowedMimeTypes = ['image/jpeg', 'image/png'];
            
            $fileExtension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            $fileMimeType = $_FILES['image']['type'];
            
            if (!in_array($fileExtension, $allowedExtensions) || !in_array($fileMimeType, $allowedMimeTypes)) {
                echo json_encode(['success' => false, 'message' => 'Invalid file format. Only JPG, JPEG, and PNG files are allowed.']);
                return;
            }
            
            $uploadDir = __DIR__ . '/../../public/uploads/products';
            $newImage = ImageHelper::uploadAndCompress($_FILES['image'], $uploadDir);
            
            if ($newImage) {
                // Delete old image
                if ($currentProduct['image_url']) {
                    ImageHelper::deleteImage($uploadDir . '/' . $currentProduct['image_url']);
                }
                $productData['image_url'] = $newImage;
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to upload image. Please try again.']);
                return;
            }
        }

        if ($this->productModel->update($id, $productData)) {
            echo json_encode(['success' => true, 'message' => 'Product updated successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to update product']);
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
            echo json_encode(['success' => false, 'message' => 'Invalid product ID']);
            return;
        }

        // Get product for image deletion
        $product = $this->productModel->findById($id);
        if (!$product) {
            echo json_encode(['success' => false, 'message' => 'Product not found']);
            return;
        }

        if ($this->productModel->delete($id)) {
            // Delete image file
            if ($product['image_url']) {
                $uploadDir = __DIR__ . '/../../public/uploads/products';
                ImageHelper::deleteImage($uploadDir . '/' . $product['image_url']);
            }
            
            echo json_encode(['success' => true, 'message' => 'Product deleted successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to delete product']);
        }
    }

    public function search() {
        header('Content-Type: application/json');
        
        $page = (int)($_GET['page'] ?? 1);
        $filters = [
            'supplier_id' => $_GET['supplier_id'] ?? '',
            'min_price' => $_GET['min_price'] ?? '',
            'max_price' => $_GET['max_price'] ?? '',
            'stock_level' => $_GET['stock_level'] ?? '',
            'search' => $_GET['search'] ?? ''
        ];

        $products = $this->productModel->getAll($page, 20, $filters);
        $totalProducts = $this->productModel->getCount($filters);
        $totalPages = ceil($totalProducts / 20);

        echo json_encode([
            'products' => $products,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalProducts' => $totalProducts
        ]);
    }

    public function lowStock() {
        Auth::requireAuth();
        header('Content-Type: application/json');
        
        try {
            $products = $this->productModel->getLowStockProducts();
            echo json_encode([
                'success' => true,
                'products' => $products,
                'count' => count($products)
            ]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'error' => 'Failed to get low stock products',
                'message' => $e->getMessage()
            ]);
        }
    }
}
?>