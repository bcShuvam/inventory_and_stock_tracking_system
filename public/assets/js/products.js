// Products Page JavaScript
document.addEventListener('DOMContentLoaded', function() {
    // Any additional products page specific functionality can go here
    
    // Example: Auto-refresh products every 30 seconds to show live stock updates
    function refreshProducts() {
        // Only refresh if we're on the products page
        if (window.location.href.includes('products') && !window.location.href.includes('create') && !window.location.href.includes('edit')) {
            // Silently refresh the page to show updated stock levels
            setTimeout(() => {
                window.location.reload();
            }, 30000);
        }
    }
    
    // Start auto-refresh
    refreshProducts();
});