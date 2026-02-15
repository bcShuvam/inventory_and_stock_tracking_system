<?php
require_once __DIR__ . '/../models/Supplier.php';
require_once __DIR__ . '/../helpers/image.php';

class SupplierController {
    private $supplierModel;

    public function __construct() {
        $this->supplierModel = new Supplier();
    }

    public function index() {
        Auth::requireAuth();
        
        $page = (int)($_GET['page'] ?? 1);
        $suppliers = $this->supplierModel->getAll($page, 20);
        $totalSuppliers = $this->supplierModel->getCount();
        $totalPages = ceil($totalSuppliers / 20);
        
        require_once __DIR__ . '/../../views/suppliers/index.php';
    }

    public function create() {
        Auth::requireAuth();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->store();
            return;
        }
        
        require_once __DIR__ . '/../../views/suppliers/create.php';
    }

    public function store() {
        header('Content-Type: application/json');
        
        if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
            echo json_encode(['success' => false, 'message' => 'Invalid CSRF token']);
            return;
        }

        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $address = trim($_POST['address'] ?? '');

        // Validation
        if (empty($name) || empty($email)) {
            echo json_encode(['success' => false, 'message' => 'Name and email are required']);
            return;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo json_encode(['success' => false, 'message' => 'Invalid email format']);
            return;
        }

        // Validate phone number (max 10 digits)
        if (!empty($phone) && (!ctype_digit($phone) || strlen($phone) > 10)) {
            echo json_encode(['success' => false, 'message' => 'Phone number must be numeric and maximum 10 digits']);
            return;
        }

        if ($this->supplierModel->emailExists($email)) {
            echo json_encode(['success' => false, 'message' => 'Email already exists']);
            return;
        }

        // Handle image upload
        $profileImage = null;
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
            
            $uploadDir = __DIR__ . '/../../public/uploads/suppliers';
            $profileImage = ImageHelper::uploadAndCompress($_FILES['image'], $uploadDir);
            
            if (!$profileImage) {
                echo json_encode(['success' => false, 'message' => 'Failed to upload image. Please try again.']);
                return;
            }
        }

        $supplierData = [
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'address' => $address,
            'profile_image' => $profileImage
        ];

        if ($this->supplierModel->create($supplierData)) {
            echo json_encode(['success' => true, 'message' => 'Supplier created successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to create supplier']);
        }
    }

    public function edit() {
        Auth::requireAuth();
        
        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) {
            header('Location: /public/index.php?route=suppliers');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->update();
            return;
        }

        $supplier = $this->supplierModel->findById($id);
        if (!$supplier) {
            header('Location: /public/index.php?route=suppliers');
            exit;
        }

        require_once __DIR__ . '/../../views/suppliers/edit.php';
    }

    public function update() {
        header('Content-Type: application/json');
        
        if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
            echo json_encode(['success' => false, 'message' => 'Invalid CSRF token']);
            return;
        }

        $id = (int)($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $address = trim($_POST['address'] ?? '');

        // Debug logging
        error_log("Supplier Update - ID: $id, Name: '$name', Email: '$email', Phone: '$phone', Address: '$address'");

        if ($id <= 0) {
            echo json_encode(['success' => false, 'message' => 'Invalid supplier ID']);
            return;
        }

        if (empty($name)) {
            echo json_encode(['success' => false, 'message' => 'Supplier name is required']);
            return;
        }

        if (empty($email)) {
            echo json_encode(['success' => false, 'message' => 'Email is required']);
            return;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo json_encode(['success' => false, 'message' => 'Invalid email format']);
            return;
        }

        // Validate phone number (max 10 digits)
        if (!empty($phone) && (!ctype_digit($phone) || strlen($phone) > 10)) {
            echo json_encode(['success' => false, 'message' => 'Phone number must be numeric and maximum 10 digits']);
            return;
        }

        if ($this->supplierModel->emailExists($email, $id)) {
            echo json_encode(['success' => false, 'message' => 'Email already exists']);
            return;
        }

        // Get current supplier for image handling
        $currentSupplier = $this->supplierModel->findById($id);
        if (!$currentSupplier) {
            echo json_encode(['success' => false, 'message' => 'Supplier not found']);
            return;
        }

        $supplierData = [
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'address' => $address,
            'profile_image' => $currentSupplier['profile_image']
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
            
            $uploadDir = __DIR__ . '/../../public/uploads/suppliers';
            $newImage = ImageHelper::uploadAndCompress($_FILES['image'], $uploadDir);
            
            if ($newImage) {
                // Delete old image
                if ($currentSupplier['profile_image'] && strpos($currentSupplier['profile_image'], 'http') !== 0) {
                    // Only delete if it's a local file, not external URL
                    ImageHelper::deleteImage($uploadDir . '/' . $currentSupplier['profile_image']);
                }
                $supplierData['profile_image'] = $newImage;
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to upload image. Please try again.']);
                return;
            }
        }

        if ($this->supplierModel->update($id, $supplierData)) {
            echo json_encode(['success' => true, 'message' => 'Supplier updated successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to update supplier']);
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
            echo json_encode(['success' => false, 'message' => 'Invalid supplier ID']);
            return;
        }

        // Get supplier for image deletion
        $supplier = $this->supplierModel->findById($id);
        if (!$supplier) {
            echo json_encode(['success' => false, 'message' => 'Supplier not found']);
            return;
        }

        $result = $this->supplierModel->delete($id);
        
        if ($result === false) {
            echo json_encode(['success' => false, 'message' => 'Cannot delete supplier with existing products']);
            return;
        }

        if ($result) {
            // Delete image file
            if ($supplier['profile_image']) {
                $uploadDir = __DIR__ . '/../../public/uploads/suppliers';
                ImageHelper::deleteImage($uploadDir . '/' . $supplier['profile_image']);
            }
            
            echo json_encode(['success' => true, 'message' => 'Supplier deleted successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to delete supplier']);
        }
    }

    public function getList() {
        header('Content-Type: application/json');
        
        $suppliers = $this->supplierModel->getAllForSelect();
        echo json_encode(['suppliers' => $suppliers]);
    }
}
?>