<?php $title = 'Edit Product'; ?>
<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="page-container">
    <div class="page-header">
        <h1>✏️ Edit Product</h1>
        <a href="<?php echo url('products'); ?>" class="btn btn-secondary">⬅️ Back to Products</a>
    </div>

    <div class="form-container">
        <form id="product-form" class="form" enctype="multipart/form-data">
            <?php echo CSRF::getTokenField(); ?>
            <input type="hidden" name="id" value="<?php echo $product['product_id']; ?>">
            
            <div class="form-row">
                <div class="form-group">
                    <label for="name">Product Name *</label>
                    <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required>
                    <span class="error-message" id="name-error"></span>
                </div>
                
                <div class="form-group">
                    <label for="sku">SKU *</label>
                    <input type="text" id="sku" name="sku" value="<?php echo htmlspecialchars($product['sku']); ?>" required>
                    <span class="error-message" id="sku-error"></span>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="supplier_id">Supplier *</label>
                    <select id="supplier_id" name="supplier_id" required>
                        <option value="">Select Supplier</option>
                        <?php foreach ($suppliers as $supplier): ?>
                            <option value="<?php echo $supplier['supplier_id']; ?>" 
                                    <?php echo $product['supplier_id'] == $supplier['supplier_id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($supplier['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <span class="error-message" id="supplier_id-error"></span>
                </div>
                
                <div class="form-group">
                    <label for="category_id">Category *</label>
                    <select id="category_id" name="category_id" required>
                        <option value="">Select Category</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?php echo $category['category_id']; ?>" 
                                    <?php echo $product['category_id'] == $category['category_id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($category['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <span class="error-message" id="category_id-error"></span>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="price">Price *</label>
                    <input type="number" id="price" name="price" step="0.01" min="0" 
                           value="<?php echo $product['price']; ?>" required>
                    <span class="error-message" id="price-error"></span>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="quantity">Quantity *</label>
                    <input type="number" id="quantity" name="quantity" min="0" 
                           value="<?php echo $product['quantity']; ?>" required>
                    <span class="error-message" id="quantity-error"></span>
                </div>
                
                <div class="form-group">
                    <label for="low_stock_threshold">Low Stock Threshold</label>
                    <input type="number" id="low_stock_threshold" name="low_stock_threshold" min="0" 
                           value="<?php echo $product['minimum_stock']; ?>">
                    <span class="error-message" id="low_stock_threshold-error"></span>
                </div>
            </div>
            
            <div class="form-group">
                <label for="image">Product Image</label>
                <div class="file-upload">
                    <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png,image/jpeg,image/png">
                    <div class="file-upload-preview" id="image-preview">
                        <?php if ($product['image_url']): ?>
                            <img src="<?php echo PUBLIC_URL; ?>/uploads/products/<?php echo htmlspecialchars($product['image_url']); ?>" 
                                 alt="Current image" class="current-image">
                            <p>Current image (select new file to replace)</p>
                        <?php endif; ?>
                    </div>
                </div>
                <span class="error-message" id="image-error"></span>
                <small class="form-help">Maximum file size: 1MB. Supported formats: JPG, JPEG, PNG only. Will be compressed to ~80KB.</small>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Update Product</button>
                <a href="<?php echo url('products'); ?>" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<script src="<?php echo asset('js/product-form.js'); ?>"></script>
<script>
    // Set form to edit mode
    document.getElementById('product-form').setAttribute('data-mode', 'edit');
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>