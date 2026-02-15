<?php $title = 'Add Category'; ?>
<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="page-container">
    <div class="page-header">
        <h1>Add Category</h1>
        <a href="<?php echo url('categories'); ?>" class="btn btn-secondary">Back to Categories</a>
    </div>

    <div class="form-container">
        <form id="category-form" class="form">
            <?php echo CSRF::getTokenField(); ?>
            
            <div class="form-group">
                <label for="name">Category Name *</label>
                <input type="text" id="name" name="name" required>
                <span class="error-message" id="name-error"></span>
            </div>
            
            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="4" placeholder="Optional description for this category"></textarea>
                <span class="error-message" id="description-error"></span>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Add Category</button>
                <a href="<?php echo url('categories'); ?>" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<script src="<?php echo asset('js/category-form.js'); ?>"></script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>