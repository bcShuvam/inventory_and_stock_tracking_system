<?php $title = 'Products'; ?>
<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="page-container">
    <div class="page-header">
        <h1>📦 Products</h1>
        <a href="<?php echo url('products/create'); ?>" class="btn btn-primary">➕ Add Product</a>
    </div>

    <div class="products-table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Name</th>
                    <th>SKU</th>
                    <th>Supplier</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $product): ?>
                    <tr class="<?php echo $product['quantity'] <= $product['minimum_stock'] ? 'low-stock-row' : ''; ?>">
                        <td>
                            <?php if ($product['image_url']): ?>
                                <img src="<?php echo PUBLIC_URL; ?>/uploads/products/<?php echo htmlspecialchars($product['image_url']); ?>" 
                                     alt="<?php echo htmlspecialchars($product['name']); ?>" class="table-image">
                            <?php else: ?>
                                <div class="no-image-small">No Image</div>
                            <?php endif; ?>
                        </td>
                        <td><?php echo htmlspecialchars($product['name']); ?></td>
                        <td><?php echo htmlspecialchars($product['sku']); ?></td>
                        <td><?php echo htmlspecialchars($product['supplier_name'] ?? 'N/A'); ?></td>
                        <td>Rs. <?php echo number_format($product['price'], 2); ?></td>
                        <td>
                            <span class="stock-badge <?php echo $product['quantity'] <= $product['minimum_stock'] ? 'low' : ''; ?>">
                                <?php echo $product['quantity']; ?>
                            </span>
                        </td>
                        <td class="actions-cell">
                            <a href="<?php echo url('products/edit&id=' . $product['product_id']); ?>" 
                               class="btn btn-sm btn-secondary">Edit</a>
                            <button onclick="deleteProduct(<?php echo $product['product_id']; ?>)" 
                                    class="btn btn-sm btn-danger">Delete</button>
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

<script src="/public/assets/js/products.js"></script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>