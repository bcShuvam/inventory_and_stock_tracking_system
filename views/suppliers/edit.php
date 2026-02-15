<?php $title = 'Edit Supplier'; ?>
<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="page-container">
    <div class="page-header">
        <h1>✏️ Edit Supplier</h1>
        <a href="<?php echo url('suppliers'); ?>" class="btn btn-secondary">⬅️ Back to Suppliers</a>
    </div>

    <div class="form-container">
        <form id="supplier-form" class="form" enctype="multipart/form-data">
            <?php echo CSRF::getTokenField(); ?>
            <input type="hidden" name="id" value="<?php echo $supplier['supplier_id']; ?>">
            
            <div class="form-row">
                <div class="form-group">
                    <label for="name">Supplier Name *</label>
                    <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($supplier['name']); ?>" required>
                    <span class="error-message" id="name-error"></span>
                </div>
                
                <div class="form-group">
                    <label for="email">Email *</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($supplier['email']); ?>" required>
                    <span class="error-message" id="email-error"></span>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone" maxlength="10" placeholder="1234567890" 
                           value="<?php echo htmlspecialchars($supplier['phone'] ?? ''); ?>">
                    <span class="error-message" id="phone-error"></span>
                </div>
                
                <div class="form-group">
                    <label for="address">Address</label>
                    <input type="text" id="address" name="address" placeholder="Enter supplier address"
                           value="<?php echo htmlspecialchars($supplier['address'] ?? ''); ?>">
                    <span class="error-message" id="address-error"></span>
                </div>
            </div>
            
            <div class="form-group">
                <label for="image">Supplier Image</label>
                <div class="file-upload">
                    <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png,image/jpeg,image/png">
                    <div class="file-upload-preview" id="image-preview">
                        <?php if ($supplier['profile_image']): ?>
                            <?php 
                            // Handle both local and external URLs
                            $imageUrl = $supplier['profile_image'];
                            if (strpos($imageUrl, 'http') === 0) {
                                // External URL (like Cloudinary)
                                $imageSrc = $imageUrl;
                            } else {
                                // Local file
                                $imageSrc = PUBLIC_URL . '/uploads/suppliers/' . $imageUrl;
                            }
                            ?>
                            <img src="<?php echo htmlspecialchars($imageSrc); ?>" 
                                 alt="Current image" class="current-image">
                            <p>Current image (select new file to replace)</p>
                        <?php endif; ?>
                    </div>
                </div>
                <span class="error-message" id="image-error"></span>
                <small class="form-help">Maximum file size: 1MB. Supported formats: JPG, JPEG, PNG only. Will be compressed to ~80KB.</small>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Update Supplier</button>
                <a href="<?php echo url('suppliers'); ?>" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<script src="<?php echo asset('js/supplier-form.js'); ?>"></script>
<script>
    // Set form to edit mode
    document.getElementById('supplier-form').setAttribute('data-mode', 'edit');
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>