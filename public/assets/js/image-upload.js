// Enhanced Image Upload with Drag & Drop
class ImageUpload {
    constructor(inputElement, previewElement, options = {}) {
        this.inputElement = inputElement;
        this.previewElement = previewElement;
        this.options = {
            maxSize: options.maxSize || 1 * 1024 * 1024, // 1MB maximum
            targetSize: options.targetSize || 80 * 1024, // 80KB target after compression
            allowedTypes: options.allowedTypes || ['image/jpeg', 'image/png'], // Only JPG/JPEG and PNG
            allowedExtensions: options.allowedExtensions || ['.jpg', '.jpeg', '.png'], // File extensions
            maxWidth: options.maxWidth || 800,
            maxHeight: options.maxHeight || 600,
            quality: options.quality || 0.9
        };
        
        this.init();
    }

    init() {
        this.setupDragAndDrop();
        this.setupFileInput();
        this.setupPreviewArea();
    }

    setupDragAndDrop() {
        const dropZone = this.previewElement;
        
        // Add drag and drop styling
        dropZone.classList.add('drag-drop-zone');
        
        // Prevent default drag behaviors
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, this.preventDefaults, false);
            document.body.addEventListener(eventName, this.preventDefaults, false);
        });

        // Highlight drop zone when item is dragged over it
        ['dragenter', 'dragover'].forEach(eventName => {
            dropZone.addEventListener(eventName, () => this.highlight(dropZone), false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, () => this.unhighlight(dropZone), false);
        });

        // Handle dropped files
        dropZone.addEventListener('drop', (e) => this.handleDrop(e), false);
        
        // Add click to browse functionality
        dropZone.addEventListener('click', (e) => {
            // Only trigger file input if clicking on the drop zone itself, not on images or buttons
            if (e.target === dropZone || e.target.closest('.upload-placeholder')) {
                this.inputElement.click();
            }
        });
    }
    setupFileInput() {
        this.inputElement.addEventListener('change', (e) => {
            const files = e.target.files;
            if (files.length > 0) {
                const file = files[0];
                
                // Validate file extension first
                const fileName = file.name.toLowerCase();
                const hasValidExtension = this.options.allowedExtensions.some(ext => fileName.endsWith(ext));
                
                if (!hasValidExtension) {
                    App.showAlert('Please select a valid image file. Only JPG, JPEG, and PNG formats are allowed.', 'error');
                    // Clear the input
                    this.inputElement.value = '';
                    return;
                }
                
                // Validate file type
                if (!this.options.allowedTypes.includes(file.type)) {
                    App.showAlert('Please select a valid image file. Only JPG, JPEG, and PNG formats are allowed.', 'error');
                    // Clear the input
                    this.inputElement.value = '';
                    return;
                }
                
                // Validate file size before processing
                if (file.size > this.options.maxSize) {
                    App.showAlert('Image size must be less than 1MB. Please select a smaller image.', 'error');
                    // Clear the input
                    this.inputElement.value = '';
                    return;
                }
                
                this.handleFiles([file]);
            }
        });
    }

    setupPreviewArea() {
        // Add initial styling and content
        if (!this.previewElement.innerHTML.trim()) {
            this.previewElement.innerHTML = `
                <div class="upload-placeholder">
                    <div class="upload-icon">📁</div>
                    <p>Drag & drop an image here or click to browse</p>
                    <small>Max size: 1MB • Formats: JPG, JPEG, PNG • Will be compressed to ~80KB</small>
                </div>
            `;
        }
    }

    preventDefaults(e) {
        e.preventDefault();
        e.stopPropagation();
    }

    highlight(element) {
        element.classList.add('drag-over');
    }

    unhighlight(element) {
        element.classList.remove('drag-over');
    }

    handleDrop(e) {
        const dt = e.dataTransfer;
        const files = dt.files;
        this.handleFiles([...files]);
    }

    async handleFiles(files) {
        if (files.length === 0) return;
        
        const file = files[0];
        
        // Validate file extension first
        const fileName = file.name.toLowerCase();
        const hasValidExtension = this.options.allowedExtensions.some(ext => fileName.endsWith(ext));
        
        if (!hasValidExtension) {
            App.showAlert('Please select a valid image file. Only JPG, JPEG, and PNG formats are allowed.', 'error');
            return;
        }
        
        // Validate file type
        if (!this.options.allowedTypes.includes(file.type)) {
            App.showAlert('Please select a valid image file. Only JPG, JPEG, and PNG formats are allowed.', 'error');
            return;
        }
        
        // Validate file size
        if (file.size > this.options.maxSize) {
            App.showAlert('Image size must be less than 1MB. Please select a smaller image.', 'error');
            return;
        }
        
        try {
            // Show loading state
            this.showLoading();
            
            // Compress the image
            const compressedFile = await this.compressImage(file);
            
            // Update the file input with compressed file
            await this.updateFileInput(compressedFile);
            
            // Show preview
            this.showPreview(compressedFile);
            
        } catch (error) {
            console.error('Error processing image:', error);
            App.showAlert('Error processing image. Please try again.', 'error');
            this.hideLoading();
        }
    }

    async compressImage(file) {
        return new Promise((resolve, reject) => {
            const canvas = document.createElement('canvas');
            const ctx = canvas.getContext('2d');
            const img = new Image();
            
            img.onload = () => {
                // Calculate new dimensions
                const { width, height } = this.calculateDimensions(img.width, img.height);
                
                canvas.width = width;
                canvas.height = height;
                
                // Draw and compress
                ctx.drawImage(img, 0, 0, width, height);
                
                // Try different quality levels to get under target size
                this.compressToTargetSize(canvas, file.type, (compressedBlob) => {
                    if (compressedBlob) {
                        // Create a new File object
                        const compressedFile = new File([compressedBlob], file.name, {
                            type: file.type,
                            lastModified: Date.now()
                        });
                        resolve(compressedFile);
                    } else {
                        reject(new Error('Failed to compress image'));
                    }
                });
            };
            
            img.onerror = () => reject(new Error('Failed to load image'));
            img.src = URL.createObjectURL(file);
        });
    }

    calculateDimensions(originalWidth, originalHeight) {
        const maxWidth = this.options.maxWidth;
        const maxHeight = this.options.maxHeight;
        
        let { width, height } = { width: originalWidth, height: originalHeight };
        
        // Scale down if necessary
        if (width > maxWidth || height > maxHeight) {
            const ratio = Math.min(maxWidth / width, maxHeight / height);
            width = Math.round(width * ratio);
            height = Math.round(height * ratio);
        }
        
        return { width, height };
    }

    compressToTargetSize(canvas, mimeType, callback) {
        let quality = this.options.quality;
        const targetSize = this.options.targetSize;
        let attempts = 0;
        const maxAttempts = 10;
        
        const tryCompress = () => {
            canvas.toBlob((blob) => {
                if (!blob) {
                    callback(null);
                    return;
                }
                
                if (blob.size <= targetSize || quality <= 0.1 || attempts >= maxAttempts) {
                    callback(blob);
                } else {
                    quality -= 0.1;
                    attempts++;
                    tryCompress();
                }
            }, mimeType, quality);
        };
        
        tryCompress();
    }

    async updateFileInput(file) {
        // Create a new FileList-like object
        const dt = new DataTransfer();
        dt.items.add(file);
        this.inputElement.files = dt.files;
        
        // Trigger change event
        const event = new Event('change', { bubbles: true });
        this.inputElement.dispatchEvent(event);
    }

    showPreview(file) {
        const reader = new FileReader();
        reader.onload = (e) => {
            const sizeFormatted = this.formatBytes(file.size);
            this.previewElement.innerHTML = `
                <div class="image-preview-container">
                    <img src="${e.target.result}" alt="Preview" class="preview-image">
                    <div class="image-info">
                        <p><strong>${file.name}</strong></p>
                        <p>Size: ${sizeFormatted}</p>
                        <button type="button" class="remove-image-btn" onclick="this.closest('.file-upload').parentElement.imageUploadInstance.removeImage()">×</button>
                    </div>
                </div>
            `;
            this.hideLoading();
        };
        reader.readAsDataURL(file);
    }

    showLoading() {
        this.previewElement.innerHTML = `
            <div class="upload-loading">
                <div class="spinner"></div>
                <p>Compressing image...</p>
            </div>
        `;
    }

    hideLoading() {
        // Loading will be hidden when preview is shown
    }

    removeImage() {
        this.inputElement.value = '';
        this.setupPreviewArea();
        
        // Trigger change event
        const event = new Event('change', { bubbles: true });
        this.inputElement.dispatchEvent(event);
    }

    formatBytes(bytes, decimals = 2) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const dm = decimals < 0 ? 0 : decimals;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(dm)) + ' ' + sizes[i];
    }
}

// Auto-initialize image uploads when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    const imageUploads = document.querySelectorAll('input[type="file"][accept*="image"]');
    
    imageUploads.forEach(input => {
        const previewId = input.id + '-preview';
        const previewElement = document.getElementById(previewId);
        
        if (previewElement) {
            const imageUpload = new ImageUpload(input, previewElement);
            // Store reference for removal functionality
            input.parentElement.imageUploadInstance = imageUpload;
        }
    });
});