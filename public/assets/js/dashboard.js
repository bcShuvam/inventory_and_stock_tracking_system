// Simple Dashboard JavaScript with Clean Search Implementation
document.addEventListener('DOMContentLoaded', function() {
    // Get DOM elements
    const searchInput = document.getElementById('search');
    const toggleFiltersBtn = document.getElementById('toggle-filters');
    const expandableFilters = document.getElementById('expandable-filters');
    const productsGrid = document.getElementById('products-grid');
    const productsCount = document.getElementById('products-count');
    const clearAllFiltersBtn = document.getElementById('clear-all-filters');
    const applyPriceFilterBtn = document.getElementById('apply-price-filter');
    
    // State variables
    let searchTimeout = null;
    let isLoading = false;
    let filtersExpanded = false;
    
    console.log('Dashboard script loaded');
    
    // Toggle filters functionality
    if (toggleFiltersBtn && expandableFilters) {
        toggleFiltersBtn.addEventListener('click', function() {
            filtersExpanded = !filtersExpanded;
            
            if (filtersExpanded) {
                expandableFilters.style.display = 'block';
                this.classList.add('active');
                const toggleText = this.querySelector('.toggle-text');
                if (toggleText) toggleText.textContent = 'Less Filters';
            } else {
                expandableFilters.style.display = 'none';
                this.classList.remove('active');
                const toggleText = this.querySelector('.toggle-text');
                if (toggleText) toggleText.textContent = 'More Filters';
            }
        });
    }
    
    // Simple search functionality
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.trim();
            console.log('Search input:', searchTerm);
            
            // Clear existing timeout
            if (searchTimeout) {
                clearTimeout(searchTimeout);
            }
            
            // Show loading indicator
            const searchLoading = document.getElementById('search-loading');
            if (searchLoading) {
                if (searchTerm.length > 0) {
                    searchLoading.classList.remove('hidden');
                } else {
                    searchLoading.classList.add('hidden');
                }
            }
            
            // Set timeout for search
            searchTimeout = setTimeout(() => {
                if (searchLoading) searchLoading.classList.add('hidden');
                performSearch(searchTerm);
            }, 1000);
        });
    }
    
    // Other filter event listeners
    const filterSelects = ['category_id', 'supplier_id', 'stock_level'];
    filterSelects.forEach(filterId => {
        const element = document.getElementById(filterId);
        if (element) {
            element.addEventListener('change', function() {
                console.log(`Filter ${filterId} changed to:`, this.value);
                performSearch();
            });
        }
    });
    
    // Price filter apply button
    if (applyPriceFilterBtn) {
        applyPriceFilterBtn.addEventListener('click', function() {
            console.log('Apply price filter clicked');
            performSearch();
            
            // Visual feedback
            this.innerHTML = '✅ Applied!';
            setTimeout(() => {
                this.innerHTML = 'Apply';
            }, 2000);
        });
    }
    
    // Clear all filters
    if (clearAllFiltersBtn) {
        clearAllFiltersBtn.addEventListener('click', function() {
            // Clear search
            if (searchInput) searchInput.value = '';
            
            // Clear selects
            filterSelects.forEach(filterId => {
                const element = document.getElementById(filterId);
                if (element) element.value = '';
            });
            
            // Clear price inputs
            const minPrice = document.getElementById('min_price');
            const maxPrice = document.getElementById('max_price');
            if (minPrice) minPrice.value = '';
            if (maxPrice) maxPrice.value = '';
            
            // Reload all products
            performSearch();
            
            // Visual feedback
            this.innerHTML = '✅ Cleared!';
            setTimeout(() => {
                this.innerHTML = 'Clear All';
            }, 1500);
        });
    }
    
    // Main search function
    function performSearch(searchTerm = null) {
        if (isLoading) return;
        
        isLoading = true;
        console.log('Performing search...');
        
        // Show loading
        if (productsGrid) {
            productsGrid.innerHTML = '<div class="loading-products">🔄 Loading products...</div>';
        }
        
        // Get current filter values
        const filters = {};
        
        // Get search term
        if (searchTerm !== null) {
            filters.search = searchTerm;
        } else if (searchInput && searchInput.value.trim()) {
            filters.search = searchInput.value.trim();
        }
        
        // Get other filters
        filterSelects.forEach(filterId => {
            const element = document.getElementById(filterId);
            if (element && element.value) {
                filters[filterId] = element.value;
            }
        });
        
        // Get price filters
        const minPrice = document.getElementById('min_price');
        const maxPrice = document.getElementById('max_price');
        if (minPrice && minPrice.value) filters.min_price = minPrice.value;
        if (maxPrice && maxPrice.value) filters.max_price = maxPrice.value;
        
        console.log('Filters:', filters);
        
        // Build URL
        const params = new URLSearchParams();
        Object.keys(filters).forEach(key => {
            if (filters[key]) {
                params.append(key, filters[key]);
            }
        });
        params.append('page', '1');
        params.append('ajax', '1');
        
        const url = AppConfig.url('dashboard') + '&' + params.toString();
        console.log('Request URL:', url);
        
        // Make request
        fetch(url)
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP ${response.status}: ${response.statusText}`);
            }
            return response.json();
        })
        .then(data => {
            isLoading = false;
            console.log('Response:', data);
            
            if (data.success) {
                displayProducts(data.products);
                updateProductsCount(data.totalProducts);
            } else {
                throw new Error(data.message || 'Unknown error');
            }
        })
        .catch(error => {
            isLoading = false;
            console.error('Search error:', error);
            
            if (productsGrid) {
                productsGrid.innerHTML = `
                    <div class="error-loading-products">
                        <div class="error-icon">⚠️</div>
                        <h3>Error loading products</h3>
                        <p>${error.message}</p>
                        <button onclick="location.reload()" class="btn btn-primary">Refresh Page</button>
                    </div>
                `;
            }
        });
    }
    
    // Display products function
    function displayProducts(products) {
        if (!productsGrid) return;
        
        if (products.length === 0) {
            productsGrid.innerHTML = `
                <div class="no-products-found">
                    <div class="no-products-icon">📦</div>
                    <h3>No products found</h3>
                    <p>Try adjusting your search terms or filters</p>
                </div>
            `;
            return;
        }
        
        productsGrid.innerHTML = '';
        
        products.forEach(product => {
            const productCard = createProductCard(product);
            productsGrid.appendChild(productCard);
        });
    }
    
    // Create product card
    function createProductCard(product) {
        const card = document.createElement('div');
        card.className = `product-card ${product.quantity <= product.minimum_stock ? 'low-stock' : ''}`;
        
        const imageHtml = product.image_url 
            ? `<img src="${AppConfig.baseUrl}/public/uploads/products/${product.image_url}" alt="${product.name}" loading="lazy">`
            : '<div class="no-image">📦 No Image</div>';
        
        const lowStockBadge = product.quantity <= product.minimum_stock 
            ? '<span class="low-stock-badge">⚠️ Low Stock</span>' 
            : '';

        card.innerHTML = `
            <div class="product-image">
                ${imageHtml}
            </div>
            <div class="product-info">
                <h4>${product.name}</h4>
                <p class="product-sku">📋 SKU: ${product.sku}</p>
                <p class="product-supplier">🏢 ${product.supplier_name || 'N/A'}</p>
                <p class="product-category">📂 ${product.category_name || 'N/A'}</p>
                <p class="product-price">${parseFloat(product.price).toFixed(2)}</p>
                <div class="product-stock">
                    <span class="stock-quantity ${product.quantity <= product.minimum_stock ? 'low' : ''}">
                        📊 Stock: ${product.quantity}
                    </span>
                    ${lowStockBadge}
                </div>
                <div class="product-actions">
                    <a href="${AppConfig.url('products/edit&id=' + product.product_id)}" class="btn btn-sm btn-secondary">✏️ Edit</a>
                    <button onclick="deleteProduct(${product.product_id})" class="btn btn-sm btn-danger">🗑️ Delete</button>
                </div>
            </div>
        `;
        
        return card;
    }
    
    // Update products count
    function updateProductsCount(count) {
        if (productsCount) {
            productsCount.textContent = `${count} products found`;
        }
    }
    
    console.log('Dashboard initialized successfully');
});