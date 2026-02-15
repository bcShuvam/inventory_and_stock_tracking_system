// Suppliers Page JavaScript
document.addEventListener('DOMContentLoaded', function() {
    // Any additional suppliers page specific functionality can go here
    
    // Example: Search functionality for suppliers table
    const searchInput = document.getElementById('supplier-search');
    if (searchInput) {
        searchInput.addEventListener('input', App.debounce(function() {
            const searchTerm = this.value.toLowerCase();
            const tableRows = document.querySelectorAll('.data-table tbody tr');
            
            tableRows.forEach(row => {
                const name = row.cells[1].textContent.toLowerCase();
                const email = row.cells[2].textContent.toLowerCase();
                const phone = row.cells[3].textContent.toLowerCase();
                
                if (name.includes(searchTerm) || email.includes(searchTerm) || phone.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }, 300));
    }
});