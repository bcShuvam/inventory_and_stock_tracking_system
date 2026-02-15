// JavaScript Configuration
window.AppConfig = {
    // Get base URL dynamically (no hard-coded project folder)
    getBaseUrl: function() {
        var path = window.location.pathname || '';

        if (path.indexOf('/public/index.php') !== -1) {
            return window.location.origin + path.replace('/public/index.php', '');
        }

        if (path.indexOf('/public/') !== -1) {
            return window.location.origin + path.substring(0, path.indexOf('/public/'));
        }

        // If app is deployed at domain root, just use origin
        return window.location.origin;
    },
    
    url: function(route) {
        if (!route) {
            return this.getBaseUrl() + '/public/index.php';
        }
        
        // Handle routes with additional parameters (like edit&id=1)
        if (route.indexOf('&') !== -1) {
            return this.getBaseUrl() + '/public/index.php?route=' + route;
        }
        
        return this.getBaseUrl() + '/public/index.php?route=' + route;
    },
    
    asset: function(path) {
        return this.getBaseUrl() + '/public/assets/' + path;
    }
};

// Initialize base URL
window.AppConfig.baseUrl = window.AppConfig.getBaseUrl();