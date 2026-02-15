<?php
class ImageHelper {
    public static function uploadAndCompress($file, $uploadDir, $maxSize = 80000) {
        if (!isset($file['tmp_name']) || empty($file['tmp_name'])) {
            return false;
        }

        // Additional server-side file size validation (1MB = 1048576 bytes)
        if ($file['size'] > 1048576) {
            error_log("Image upload failed: File size " . $file['size'] . " bytes exceeds 1MB limit");
            return false;
        }

        $allowedTypes = ['image/jpeg', 'image/png']; // Only JPG/JPEG and PNG
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        
        if (!in_array($mimeType, $allowedTypes)) {
            error_log("Image upload failed: Invalid mime type " . $mimeType . ". Only JPG, JPEG, and PNG are allowed.");
            return false;
        }

        $extension = self::getExtensionFromMime($mimeType);
        $filename = uniqid() . '.' . $extension;
        $uploadPath = $uploadDir . '/' . $filename;

        // Create directory if it doesn't exist
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        // Create image resource based on mime type
        switch ($mimeType) {
            case 'image/jpeg':
                $image = imagecreatefromjpeg($file['tmp_name']);
                break;
            case 'image/png':
                $image = imagecreatefrompng($file['tmp_name']);
                break;
            default:
                error_log("Image upload failed: Unsupported image type " . $mimeType);
                return false;
        }

        if (!$image) {
            return false;
        }

        // Get original dimensions
        $originalWidth = imagesx($image);
        $originalHeight = imagesy($image);

        // Calculate new dimensions to fit within 800x600 while maintaining aspect ratio
        $maxWidth = 800;
        $maxHeight = 600;
        
        $ratio = min($maxWidth / $originalWidth, $maxHeight / $originalHeight);
        
        if ($ratio < 1) {
            $newWidth = (int)($originalWidth * $ratio);
            $newHeight = (int)($originalHeight * $ratio);
        } else {
            $newWidth = $originalWidth;
            $newHeight = $originalHeight;
        }

        // Create new image with calculated dimensions
        $newImage = imagecreatetruecolor($newWidth, $newHeight);
        
        // Preserve transparency for PNG
        if ($mimeType == 'image/png') {
            imagealphablending($newImage, false);
            imagesavealpha($newImage, true);
            $transparent = imagecolorallocatealpha($newImage, 255, 255, 255, 127);
            imagefilledrectangle($newImage, 0, 0, $newWidth, $newHeight, $transparent);
        }

        // Resample the image
        imagecopyresampled($newImage, $image, 0, 0, 0, 0, $newWidth, $newHeight, $originalWidth, $originalHeight);

        // Compress and save the image
        $quality = 90;
        $attempts = 0;
        $maxAttempts = 10;
        
        do {
            ob_start();
            switch ($mimeType) {
                case 'image/jpeg':
                    imagejpeg($newImage, null, $quality);
                    break;
                case 'image/png':
                    // PNG compression level (0-9, 9 is highest compression)
                    $pngQuality = (int)(9 - ($quality / 10));
                    imagepng($newImage, null, $pngQuality);
                    break;
                default:
                    error_log("Image save failed: Unsupported image type " . $mimeType);
                    return false;
            }
            $imageData = ob_get_contents();
            ob_end_clean();
            
            $currentSize = strlen($imageData);
            
            if ($currentSize <= $maxSize || $quality <= 10 || $attempts >= $maxAttempts) {
                break;
            }
            
            $quality -= 10;
            $attempts++;
        } while (true);

        // Save the compressed image
        if (file_put_contents($uploadPath, $imageData)) {
            // Clean up memory
            imagedestroy($image);
            imagedestroy($newImage);
            
            return $filename;
        }

        // Clean up memory on failure
        imagedestroy($image);
        imagedestroy($newImage);
        
        return false;
    }

    public static function uploadAndCompressFromBase64($base64Data, $uploadDir, $maxSize = 80000) {
        // Extract the image data from base64
        if (preg_match('/^data:image\/(\w+);base64,/', $base64Data, $matches)) {
            $imageType = $matches[1];
            $base64Data = substr($base64Data, strpos($base64Data, ',') + 1);
            $imageData = base64_decode($base64Data);
            
            if ($imageData === false) {
                return false;
            }
            
            // Create a temporary file
            $tempFile = tempnam(sys_get_temp_dir(), 'img_upload_');
            file_put_contents($tempFile, $imageData);
            
            // Create a fake $_FILES array for the existing method
            $fakeFile = [
                'tmp_name' => $tempFile,
                'type' => 'image/' . $imageType,
                'error' => UPLOAD_ERR_OK,
                'size' => strlen($imageData)
            ];
            
            $result = self::uploadAndCompress($fakeFile, $uploadDir, $maxSize);
            
            // Clean up temp file
            unlink($tempFile);
            
            return $result;
        }
        
        return false;
    }

    private static function getExtensionFromMime($mimeType) {
        $extensions = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png'
        ];
        
        return $extensions[$mimeType] ?? 'jpg';
    }

    public static function deleteImage($imagePath) {
        if (file_exists($imagePath)) {
            unlink($imagePath);
        }
    }

    public static function getImageInfo($imagePath) {
        if (!file_exists($imagePath)) {
            return false;
        }
        
        $info = getimagesize($imagePath);
        $fileSize = filesize($imagePath);
        
        return [
            'width' => $info[0],
            'height' => $info[1],
            'mime' => $info['mime'],
            'size' => $fileSize,
            'size_formatted' => self::formatBytes($fileSize)
        ];
    }
    
    private static function formatBytes($size, $precision = 2) {
        $units = ['B', 'KB', 'MB', 'GB'];
        
        for ($i = 0; $size > 1024 && $i < count($units) - 1; $i++) {
            $size /= 1024;
        }
        
        return round($size, $precision) . ' ' . $units[$i];
    }
}
?>