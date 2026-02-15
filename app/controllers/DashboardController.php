<?php
require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../models/Supplier.php';
require_once __DIR__ . '/../models/Category.php';

class DashboardController {
    private $productModel;
    private $supplierModel;
    private $categoryModel;

    public function __construct() {
        try {
            $this->productModel = new Product();
            $this->supplierModel = new Supplier();
            $this->categoryModel = new Category();
        } catch (Exception $e) {
            error_log('DashboardController constructor error: ' . $e->getMessage());
            throw $e;
        }
    }

    public function index() {
        // Ensure session is started
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        Auth::requireAuth();
        
        // Get filters from request
        $page = (int)($_GET['page'] ?? 1);
        $filters = [
            'supplier_id' => $_GET['supplier_id'] ?? '',
            'category_id' => $_GET['category_id'] ?? '',
            'min_price' => $_GET['min_price'] ?? '',
            'max_price' => $_GET['max_price'] ?? '',
            'stock_level' => $_GET['stock_level'] ?? '',
            'search' => $_GET['search'] ?? ''
        ];

        // If AJAX request, return JSON
        if (isset($_GET['ajax'])) {
            header('Content-Type: application/json');
            
            try {
                $products = $this->productModel->getAll($page, 20, $filters);
                $totalProducts = $this->productModel->getCount($filters);
                $totalPages = ceil($totalProducts / 20);
                
                // Ensure products have all required fields
                foreach ($products as &$product) {
                    $product['product_id'] = $product['product_id'] ?? 0;
                    $product['supplier_name'] = $product['supplier_name'] ?? 'N/A';
                    $product['category_name'] = $product['category_name'] ?? 'N/A';
                    $product['image_url'] = $product['image_url'] ?? '';
                    $product['minimum_stock'] = $product['minimum_stock'] ?? 0;
                    $product['price'] = number_format((float)$product['price'], 2, '.', '');
                    $product['quantity'] = (int)$product['quantity'];
                    $product['minimum_stock'] = (int)$product['minimum_stock'];
                }
                
                echo json_encode([
                    'success' => true,
                    'products' => $products,
                    'currentPage' => $page,
                    'totalPages' => $totalPages,
                    'totalProducts' => $totalProducts
                ]);
            } catch (Exception $e) {
                http_response_code(500);
                echo json_encode([
                    'success' => false,
                    'error' => 'Failed to load products',
                    'message' => $e->getMessage()
                ]);
            }
            return;
        }

        // Get initial data for page load
        $products = $this->productModel->getAll($page, 20, $filters);
        $totalProducts = $this->productModel->getCount($filters);
        $totalPages = ceil($totalProducts / 20);
        $suppliers = $this->supplierModel->getAllForSelect();
        $categories = $this->categoryModel->getAllForSelect();
        $lowStockProducts = $this->productModel->getLowStockProducts();

        require_once __DIR__ . '/../../views/dashboard/index.php';
    }

    public function lowStock() {
        Auth::requireAuth();
        header('Content-Type: application/json');
        
        try {
            $lowStockProducts = $this->productModel->getLowStockProducts();
            echo json_encode([
                'success' => true,
                'products' => $lowStockProducts,
                'count' => count($lowStockProducts)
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