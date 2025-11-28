<?php
require_once '../includes/config.php';
requireLogin();

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verify CSRF token
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $message = 'Invalid security token. Please try again.';
        $messageType = 'danger';
    } else {
        $caption = sanitizeInput($_POST['caption'] ?? '');
        
        if (isset($_FILES['images']) && !empty($_FILES['images']['name'][0])) {
            $uploadedCount = 0;
            $errors = [];
            
            // Create upload directory if it doesn't exist
            if (!is_dir(UPLOAD_DIR)) {
                mkdir(UPLOAD_DIR, 0755, true);
            }
            
            foreach ($_FILES['images']['name'] as $key => $originalName) {
                if ($_FILES['images']['error'][$key] === UPLOAD_ERR_OK) {
                    $tmpName = $_FILES['images']['tmp_name'][$key];
                    $fileSize = $_FILES['images']['size'][$key];
                    $mimeType = $_FILES['images']['type'][$key];
                    
                    // Validate file type
                    $finfo = finfo_open(FILEINFO_MIME_TYPE);
                    $actualMimeType = finfo_file($finfo, $tmpName);
                    finfo_close($finfo);
                    
                    if (!in_array($actualMimeType, ALLOWED_TYPES)) {
                        $errors[] = "File '$originalName' has invalid type. Only JPEG, PNG, GIF, and WebP are allowed.";
                        continue;
                    }
                    
                    // Validate file size
                    if ($fileSize > MAX_FILE_SIZE) {
                        $errors[] = "File '$originalName' is too large. Maximum size is " . formatFileSize(MAX_FILE_SIZE) . ".";
                        continue;
                    }
                    
                    // Generate unique filename
                    $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
                    $filename = uniqid() . '_' . time() . '.' . $extension;
                    $uploadPath = UPLOAD_DIR . $filename;
                    
                    if (move_uploaded_file($tmpName, $uploadPath)) {
                        // Get image dimensions
                        $imageInfo = getimagesize($uploadPath);
                        $width = $imageInfo[0] ?? null;
                        $height = $imageInfo[1] ?? null;
                        
                        try {
                            // Save to database
                            $pdo = getDBConnection();
                            $stmt = $pdo->prepare("
                                INSERT INTO images (filename, original_name, caption, file_size, mime_type, width, height, uploaded_by) 
                                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
                            ");
                            $stmt->execute([
                                $filename,
                                $originalName,
                                $caption,
                                $fileSize,
                                $actualMimeType,
                                $width,
                                $height,
                                $_SESSION['admin_id']
                            ]);
                            
                            $uploadedCount++;
                        } catch (PDOException $e) {
                            $errors[] = "Database error for file '$originalName': " . $e->getMessage();
                            unlink($uploadPath); // Remove uploaded file if database insert fails
                        }
                    } else {
                        $errors[] = "Failed to upload file '$originalName'.";
                    }
                } else {
                    $errors[] = "Error uploading file '$originalName': " . $_FILES['images']['error'][$key];
                }
            }
            
            if ($uploadedCount > 0) {
                $message = "$uploadedCount image(s) uploaded successfully!";
                $messageType = 'success';
            }
            
            if (!empty($errors)) {
                $message .= ($message ? '<br>' : '') . implode('<br>', $errors);
                $messageType = $uploadedCount > 0 ? 'warning' : 'danger';
            }
        } else {
            $message = 'Please select at least one image to upload.';
            $messageType = 'danger';
        }
    }
}

function formatFileSize($bytes) {
    if ($bytes >= 1073741824) {
        return number_format($bytes / 1073741824, 2) . ' GB';
    } elseif ($bytes >= 1048576) {
        return number_format($bytes / 1048576, 2) . ' MB';
    } elseif ($bytes >= 1024) {
        return number_format($bytes / 1024, 2) . ' KB';
    } else {
        return $bytes . ' bytes';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Images - Gallery CMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .sidebar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            color: white;
        }
        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 15px 20px;
            border-radius: 5px;
            margin: 5px 0;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: rgba(255, 255, 255, 0.1);
            color: white;
        }
        .upload-area {
            border: 2px dashed #ddd;
            border-radius: 10px;
            padding: 40px;
            text-align: center;
            background: #f8f9fa;
            transition: all 0.3s ease;
        }
        .upload-area:hover {
            border-color: #667eea;
            background: #f0f2ff;
        }
        .upload-area.dragover {
            border-color: #667eea;
            background: #e8f0fe;
        }
        .preview-container {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 20px;
        }
        .preview-item {
            position: relative;
            width: 100px;
            height: 100px;
        }
        .preview-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 5px;
        }
        .preview-item .remove-btn {
            position: absolute;
            top: -5px;
            right: -5px;
            background: #dc3545;
            color: white;
            border: none;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            font-size: 12px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 sidebar p-0">
                <div class="p-3">
                    <h4 class="text-center mb-4">Gallery CMS</h4>
                    <nav class="nav flex-column">
                        <a class="nav-link" href="dashboard.php">
                            <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                        </a>
                        <a class="nav-link active" href="upload.php">
                            <i class="fas fa-upload me-2"></i> Upload Images
                        </a>
                        <a class="nav-link" href="manage.php">
                            <i class="fas fa-images me-2"></i> Manage Images
                        </a>
                        <a class="nav-link" href="../index.php" target="_blank">
                            <i class="fas fa-eye me-2"></i> View Gallery
                        </a>
                        <a class="nav-link" href="../index.php">
                            <i class="fas fa-home me-2"></i> Back to Website
                        </a>
                        <hr class="my-3">
                        <a class="nav-link" href="logout.php">
                            <i class="fas fa-sign-out-alt me-2"></i> Logout
                        </a>
                    </nav>
                </div>
            </div>
            
            <!-- Main Content -->
            <div class="col-md-9 col-lg-10">
                <div class="p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h1>Upload Images</h1>
                        <a href="dashboard.php" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-2"></i> Back to Dashboard
                        </a>
                    </div>
                    
                    <?php if ($message): ?>
                        <div class="alert alert-<?php echo $messageType; ?>" role="alert">
                            <?php echo $message; ?>
                        </div>
                    <?php endif; ?>
                    
                    <div class="card">
                        <div class="card-body">
                            <form method="POST" enctype="multipart/form-data" id="uploadForm">
                                <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                
                                <div class="mb-3">
                                    <label for="caption" class="form-label">Caption (Optional)</label>
                                    <textarea class="form-control" id="caption" name="caption" rows="3" 
                                              placeholder="Enter a caption for the uploaded images..."></textarea>
                                    <div class="form-text">This caption will be applied to all uploaded images.</div>
                                </div>
                                
                                <div class="upload-area" id="uploadArea">
                                    <i class="fas fa-cloud-upload-alt fa-3x text-muted mb-3"></i>
                                    <h5>Drag & Drop Images Here</h5>
                                    <p class="text-muted">or click to browse files</p>
                                    <input type="file" id="imageInput" name="images[]" multiple accept="image/*" style="display: none;">
                                    <button type="button" class="btn btn-primary" onclick="document.getElementById('imageInput').click();">
                                        <i class="fas fa-folder-open me-2"></i> Browse Files
                                    </button>
                                    <div class="mt-3">
                                        <small class="text-muted">
                                            Supported formats: JPEG, PNG, GIF, WebP<br>
                                            Maximum file size: <?php echo formatFileSize(MAX_FILE_SIZE); ?>
                                        </small>
                                    </div>
                                </div>
                                
                                <div class="preview-container" id="previewContainer"></div>
                                
                                <div class="mt-4">
                                    <button type="submit" class="btn btn-success btn-lg" id="uploadBtn" disabled>
                                        <i class="fas fa-upload me-2"></i> Upload Images
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Footer -->
    <footer class="footer" style="margin-left: 280px; background: var(--gray-900); color: var(--gray-300); padding: 2rem 0 1rem; text-align: center;">
        <div class="container">
            <div class="footer-copyright">
                <div>
                    <span>© 2025 . </span>
                    <span class="text-muted">Developed by </span>
                    <a href="https://rivertheme.com" class="fw-semibold text-decoration-none" target="_blank" rel="noopener" style="color: var(--secondary-color);">RiverTheme</a>
                </div>
            </div>
        </div>
    </footer>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const uploadArea = document.getElementById('uploadArea');
        const imageInput = document.getElementById('imageInput');
        const previewContainer = document.getElementById('previewContainer');
        const uploadBtn = document.getElementById('uploadBtn');
        let selectedFiles = [];
        
        // Drag and drop functionality
        uploadArea.addEventListener('dragover', (e) => {
            e.preventDefault();
            uploadArea.classList.add('dragover');
        });
        
        uploadArea.addEventListener('dragleave', () => {
            uploadArea.classList.remove('dragover');
        });
        
        uploadArea.addEventListener('drop', (e) => {
            e.preventDefault();
            uploadArea.classList.remove('dragover');
            const files = Array.from(e.dataTransfer.files);
            handleFiles(files);
        });
        
        uploadArea.addEventListener('click', () => {
            imageInput.click();
        });
        
        imageInput.addEventListener('change', (e) => {
            const files = Array.from(e.target.files);
            handleFiles(files);
        });
        
        function handleFiles(files) {
            const imageFiles = files.filter(file => file.type.startsWith('image/'));
            selectedFiles = [...selectedFiles, ...imageFiles];
            updatePreview();
            updateUploadButton();
        }
        
        function updatePreview() {
            previewContainer.innerHTML = '';
            selectedFiles.forEach((file, index) => {
                const reader = new FileReader();
                reader.onload = (e) => {
                    const previewItem = document.createElement('div');
                    previewItem.className = 'preview-item';
                    previewItem.innerHTML = `
                        <img src="${e.target.result}" alt="Preview">
                        <button type="button" class="remove-btn" onclick="removeFile(${index})">×</button>
                    `;
                    previewContainer.appendChild(previewItem);
                };
                reader.readAsDataURL(file);
            });
        }
        
        function removeFile(index) {
            selectedFiles.splice(index, 1);
            updatePreview();
            updateUploadButton();
            updateFileInput();
        }
        
        function updateUploadButton() {
            uploadBtn.disabled = selectedFiles.length === 0;
        }
        
        function updateFileInput() {
            const dt = new DataTransfer();
            selectedFiles.forEach(file => dt.items.add(file));
            imageInput.files = dt.files;
        }
        
        // Update file input when files are selected
        document.getElementById('uploadForm').addEventListener('submit', () => {
            updateFileInput();
        });
    </script>
</body>
</html>

