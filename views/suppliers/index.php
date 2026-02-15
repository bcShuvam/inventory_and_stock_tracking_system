<?php $title = 'Suppliers'; ?>
<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="page-container">
    <div class="page-header">
        <h1>🏢 Suppliers</h1>
        <a href="<?php echo url('suppliers/create'); ?>" class="btn btn-primary">➕ Add Supplier</a>
    </div>

    <div class="suppliers-table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($suppliers as $supplier): ?>
                    <tr>
                        <td>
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
                                 alt="<?php echo htmlspecialchars($supplier['name']); ?>" class="table-image">
                        <?php else: ?>
                            <div class="no-image-small">No Image</div>
                        <?php endif; ?>
                        </td>
                        <td><?php echo htmlspecialchars($supplier['name']); ?></td>
                        <td><?php echo htmlspecialchars($supplier['email']); ?></td>
                        <td><?php echo htmlspecialchars($supplier['phone'] ?? 'N/A'); ?></td>
                        <td><?php echo htmlspecialchars($supplier['address'] ?? 'N/A'); ?></td>
                        <td class="actions-cell">
                            <a href="<?php echo url('suppliers/edit&id=' . $supplier['supplier_id']); ?>" 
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

<script src="<?php echo asset('js/suppliers.js'); ?>"></script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>