<?php $title = 'Categories'; ?>
<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="page-container">
    <div class="page-header">
        <h1>📂 Categories</h1>
        <a href="<?php echo url('categories/create'); ?>" class="btn btn-primary">➕ Add Category</a>
    </div>

    <div class="categories-table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($categories as $category): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($category['name']); ?></td>
                        <td><?php echo htmlspecialchars($category['description'] ?? 'No description'); ?></td>
                        <td><?php echo date('M j, Y', strtotime($category['created_at'])); ?></td>
                        <td class="actions-cell">
                            <a href="<?php echo url('categories/edit&id=' . $category['category_id']); ?>" 
                               class="btn btn-sm btn-secondary">Edit</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="pagination-container">
        <div class="pagination">
            <?php if ($page > 1): ?>
                <a href="?page=<?php echo $page - 1; ?>" class="btn btn-sm">Previous</a>
            <?php endif; ?>
            
            <span class="page-info">Page <?php echo $page; ?> of <?php echo $totalPages; ?></span>
            
            <?php if ($page < $totalPages): ?>
                <a href="?page=<?php echo $page + 1; ?>" class="btn btn-sm">Next</a>
            <?php endif; ?>
        </div>
    </div>
</div>

<script src="<?php echo asset('js/categories.js'); ?>"></script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>