<?php $title = 'Edit Category'; ?>
<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="page-container">
    <div class="page-header">
        <h1>Edit Category</h1>
        <a href="<?php echo url('categories'); ?>" class="btn btn-secondary">Back to Categories</a>
    </div>

    <div class="form-container">
        <form id="category-form" class="form">
            <?php echo CSRF::getTokenField(); ?>
            <input type="hidden" name="id" value="<?php echo $category['category_id']; ?>">
            
            <div class="form-group">
                <label for="name">Category Name *</label>
                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($category['name']); ?>" required>
                <span class="error-message" id="name-error"></span>
            </div>
            
            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="4" placeholder="Optional description for this category"><?php echo htmlspecialchars($category['description'] ?? ''); ?></textarea>
                <span class="error-message" id="description-error"></span>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Update Category</button>
                <a href="<?php echo url('categories'); ?>" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<script src="<?php echo asset('js/category-form.js'); ?>"></script>
<script>
    // Set form to edit mode
    document.getElementById('category-form').setAttribute('data-mode', 'edit');
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>