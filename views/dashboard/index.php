<?php $title = 'Dashboard'; ?>
<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="dashboard">
    <div class="page-header">
        <h1>📊 Dashboard</h1>
        <div class="dashboard-actions">
            <a href="<?php echo url('products/create'); ?>" class="btn btn-primary">➕ Add Product</a>
            <a href="<?php echo url('suppliers/create'); ?>" class="btn btn-secondary">🏢 Add Supplier</a>
        </div>
    </div>

    <!-- Low Stock Alert -->
    <?php if (!empty($lowStockProducts)): ?>
    <div class="alert alert-warning">
        <h3>⚠️ Low Stock Alert</h3>
        <p><?php echo count($lowStockProducts); ?> products are running low on stock:</p>
        <ul>
            <?php foreach (array_slice($lowStockProducts, 0, 5) as $product): ?>
                <li><?php echo htmlspecialchars($product['name']); ?> (<?php echo $product['quantity']; ?> left)</li>
            <?php endforeach; ?>
            <?php if (count($lowStockProducts) > 5): ?>
                <li>... and <?php echo count($lowStockProducts) - 5; ?> more</li>
            <?php endif; ?>
        </ul>
    </div>
    <?php endif; ?>

    <!-- Compact Filters -->
    <div class="filters-section">
        <div class="filters-card compact">
            <!-- Primary Search -->
            <div class="primary-filter">
                <div class="search-container">
                    <input type="text" id="search" name="search" placeholder="🔍 Search products by name..." 
                           value="<?php echo htmlspecialchars($filters['search']); ?>"
                           class="search-input">
                    <div class="search-loading hidden" id="search-loading">
                        <div class="mini-spinner"></div>
                    </div>
                </div>
                <button type="button" id="toggle-filters" class="toggle-filters-btn">
                    <span class="toggle-text">More Filters</span>
                    <span class="toggle-icon">▼</span>
                </button>
            </div>
            
            <!-- Expandable Filters -->
            <div class="expandable-filters" id="expandable-filters" style="display: none;">
                <form id="filter-form" class="filters-form">
                    <div class="filter-row">
                        <div class="filter-group">
                            <label for="category_id">Category</label>
                            <select id="category_id" name="category_id" class="filter-select">
                                <option value="">All Categories</option>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?php echo $category['category_id']; ?>" 
                                            <?php echo $filters['category_id'] == $category['category_id'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($category['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="filter-group">
                            <label for="supplier_id">Supplier</label>
                            <select id="supplier_id" name="supplier_id" class="filter-select">
                                <option value="">All Suppliers</option>
                                <?php foreach ($suppliers as $supplier): ?>
                                    <option value="<?php echo $supplier['supplier_id']; ?>" 
                                            <?php echo $filters['supplier_id'] == $supplier['supplier_id'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($supplier['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="filter-group">
                            <label for="stock_level">Stock Status</label>
                            <select id="stock_level" name="stock_level" class="filter-select">
                                <option value="">All Stock Levels</option>
                                <option value="in_stock" <?php echo $filters['stock_level'] === 'in_stock' ? 'selected' : ''; ?>>In Stock</option>
                                <option value="low" <?php echo $filters['stock_level'] === 'low' ? 'selected' : ''; ?>>Low Stock</option>
                                <option value="out" <?php echo $filters['stock_level'] === 'out' ? 'selected' : ''; ?>>Out of Stock</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="filter-row">
                        <div class="filter-group price-group">
                            <label>Price Range</label>
                            <div class="price-inputs">
                                <input type="number" id="min_price" name="min_price" step="0.01" min="0" 
                                       placeholder="Min" value="<?php echo htmlspecialchars($filters['min_price']); ?>"
                                       class="price-input">
                                <span class="price-separator">to</span>
                                <input type="number" id="max_price" name="max_price" step="0.01" min="0" 
                                       placeholder="Max" value="<?php echo htmlspecialchars($filters['max_price']); ?>"
                                       class="price-input">
                                <button type="button" id="apply-price-filter" class="btn btn-sm btn-primary">Apply</button>
                            </div>
                        </div>
                        
                        <div class="filter-actions">
                            <button type="button" id="clear-all-filters" class="btn btn-sm btn-secondary">Clear All</button>
                        </div>
                    </div>
                </form>
            </div>
            
            <!-- Active Filters Display -->
            <div class="active-filters" id="active-filters" style="display: none;">
                <div class="active-filters-list" id="active-filters-list">
                    <!-- Active filters will be populated here -->
                </div>
            </div>
        </div>
    </div>

    <!-- Products Grid -->
    <div class="products-section">
        <div class="section-header">
            <h3>Products</h3>
            <div class="products-info">
                <span id="products-count"><?php echo $totalProducts; ?> products found</span>
            </div>
        </div>
        
        <div id="products-grid" class="products-grid">
            <?php foreach ($products as $product): ?>
                <div class="product-card <?php echo $product['quantity'] <= $product['minimum_stock'] ? 'low-stock' : ''; ?>">
                    <div class="product-image">
                        <?php if ($product['image_url']): ?>
                            <img src="<?php echo PUBLIC_URL; ?>/uploads/products/<?php echo htmlspecialchars($product['image_url']); ?>" 
                                 alt="<?php echo htmlspecialchars($product['name']); ?>">
                        <?php else: ?>
                            <div class="no-image">No Image</div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="product-info">
                        <h4><?php echo htmlspecialchars($product['name']); ?></h4>
                        <p class="product-sku">SKU: <?php echo htmlspecialchars($product['sku']); ?></p>
                        <p class="product-supplier">Supplier: <?php echo htmlspecialchars($product['supplier_name'] ?? 'N/A'); ?></p>
                        <p class="product-category">Category: <?php echo htmlspecialchars($product['category_name'] ?? 'N/A'); ?></p>
                        <p class="product-price">Rs. <?php echo number_format($product['price'], 2); ?></p>
                        
                        <div class="product-stock">
                            <span class="stock-quantity <?php echo $product['quantity'] <= $product['minimum_stock'] ? 'low' : ''; ?>">
                                Stock: <?php echo $product['quantity']; ?>
                            </span>
                            <?php if ($product['quantity'] <= $product['minimum_stock']): ?>
                                <span class="low-stock-badge">Low Stock</span>
                            <?php endif; ?>
                        </div>
                        
                        <div class="product-actions">
                            <a href="<?php echo url('products/edit&id=' . $product['product_id']); ?>" 
                               class="btn btn-sm btn-secondary">Edit</a>
                            <button onclick="deleteProduct(<?php echo $product['product_id']; ?>)" 
                                    class="btn btn-sm btn-danger">Delete</button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <!-- Pagination -->
        <div class="pagination-container">
            <div id="pagination" class="pagination">
                <?php if ($page > 1): ?>
                    <button onclick="loadPage(<?php echo $page - 1; ?>)" class="btn btn-sm">Previous</button>
                <?php endif; ?>
                
                <span class="page-info">Page <?php echo $page; ?> of <?php echo $totalPages; ?></span>
                
                <?php if ($page < $totalPages): ?>
                    <button onclick="loadPage(<?php echo $page + 1; ?>)" class="btn btn-sm">Next</button>
                <?php endif; ?>
            </div>
            
            <button id="load-more" class="btn btn-secondary" style="display: none;">Load More</button>
        </div>
    </div>
</div>

<script src="<?php echo PUBLIC_URL; ?>/assets/js/dashboard.js"></script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>