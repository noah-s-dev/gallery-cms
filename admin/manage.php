<?php
require_once '../includes/config.php';
requireLogin();

$message = '';
$messageType = '';

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $message = 'Invalid security token. Please try again.';
        $messageType = 'danger';
    } else {
        $action = $_POST['action'] ?? '';
        $imageId = (int)($_POST['image_id'] ?? 0);
        
        try {
            $pdo = getDBConnection();
            
            if ($action === 'delete' && $imageId > 0) {
                // Get image filename before deletion
                $stmt = $pdo->prepare("SELECT filename FROM images WHERE id = ?");
                $stmt->execute([$imageId]);
                $image = $stmt->fetch();
                
                if ($image) {
                    // Delete from database
                    $stmt = $pdo->prepare("UPDATE images SET is_active = 0 WHERE id = ?");
                    $stmt->execute([$imageId]);
                    
                    // Optionally delete physical file
                    $filePath = UPLOAD_DIR . $image['filename'];
                    if (file_exists($filePath)) {
                        unlink($filePath);
                    }
                    
                    $message = 'Image deleted successfully.';
                    $messageType = 'success';
                } else {
                    $message = 'Image not found.';
                    $messageType = 'danger';
                }
            } elseif ($action === 'update_caption' && $imageId > 0) {
                $caption = sanitizeInput($_POST['caption'] ?? '');
                
                $stmt = $pdo->prepare("UPDATE images SET caption = ? WHERE id = ?");
                $stmt->execute([$caption, $imageId]);
                
                $message = 'Caption updated successfully.';
                $messageType = 'success';
            }
        } catch (PDOException $e) {
            $message = 'Database error: ' . $e->getMessage();
            $messageType = 'danger';
        }
    }
}

// Get images with pagination
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 12;
$offset = ($page - 1) * $perPage;

try {
    $pdo = getDBConnection();
    
    // Count total images
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM images WHERE is_active = 1");
    $totalImages = $stmt->fetch()['total'];
    $totalPages = ceil($totalImages / $perPage);
    
    // Get images for current page
    $stmt = $pdo->prepare("
        SELECT i.*, a.username as uploaded_by_name 
        FROM images i 
        LEFT JOIN admins a ON i.uploaded_by = a.id 
        WHERE i.is_active = 1 
        ORDER BY i.upload_date DESC 
        LIMIT ? OFFSET ?
    ");
    $stmt->execute([$perPage, $offset]);
    $images = $stmt->fetchAll();
    
} catch (PDOException $e) {
    $error = "Database error: " . $e->getMessage();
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
    <title>Manage Images - Gallery CMS</title>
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
        .image-card {
            border: none;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s;
        }
        .image-card:hover {
            transform: translateY(-5px);
        }
        .image-card img {
            height: 200px;
            object-fit: cover;
        }
        .image-actions {
            position: absolute;
            top: 10px;
            right: 10px;
            opacity: 0;
            transition: opacity 0.2s;
        }
        .image-card:hover .image-actions {
            opacity: 1;
        }
        .image-info {
            font-size: 0.85rem;
            color: #666;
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
                        <a class="nav-link" href="upload.php">
                            <i class="fas fa-upload me-2"></i> Upload Images
                        </a>
                        <a class="nav-link active" href="manage.php">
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
                        <h1>Manage Images</h1>
                        <a href="upload.php" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i> Upload New Images
                        </a>
                    </div>
                    
                    <?php if ($message): ?>
                        <div class="alert alert-<?php echo $messageType; ?>" role="alert">
                            <?php echo $message; ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger" role="alert">
                            <?php echo $error; ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (empty($images)): ?>
                        <div class="text-center py-5">
                            <i class="fas fa-images fa-5x text-muted mb-3"></i>
                            <h3 class="text-muted">No Images Found</h3>
                            <p class="text-muted">Start by uploading some images to your gallery.</p>
                            <a href="upload.php" class="btn btn-primary">
                                <i class="fas fa-upload me-2"></i> Upload Images
                            </a>
                        </div>
                    <?php else: ?>
                        <!-- Images Grid -->
                        <div class="row">
                            <?php foreach ($images as $image): ?>
                                <div class="col-md-4 col-lg-3 mb-4">
                                    <div class="card image-card position-relative">
                                        <img src="../uploads/<?php echo sanitizeInput($image['filename']); ?>" 
                                             class="card-img-top" 
                                             alt="<?php echo sanitizeInput($image['original_name']); ?>"
                                             data-bs-toggle="modal" 
                                             data-bs-target="#imageModal<?php echo $image['id']; ?>"
                                             style="cursor: pointer;">
                                        
                                        <div class="image-actions">
                                            <button class="btn btn-sm btn-primary" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#editModal<?php echo $image['id']; ?>">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn btn-sm btn-danger ms-1" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#deleteModal<?php echo $image['id']; ?>">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                        
                                        <div class="card-body">
                                            <h6 class="card-title"><?php echo sanitizeInput($image['original_name']); ?></h6>
                                            <?php if ($image['caption']): ?>
                                                <p class="card-text"><?php echo sanitizeInput($image['caption']); ?></p>
                                            <?php endif; ?>
                                            <div class="image-info">
                                                <small>
                                                    <?php echo formatFileSize($image['file_size']); ?> • 
                                                    <?php echo $image['width']; ?>×<?php echo $image['height']; ?><br>
                                                    Uploaded: <?php echo date('M j, Y', strtotime($image['upload_date'])); ?>
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Image View Modal -->
                                <div class="modal fade" id="imageModal<?php echo $image['id']; ?>" tabindex="-1">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title"><?php echo sanitizeInput($image['original_name']); ?></h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body text-center">
                                                <img src="../uploads/<?php echo sanitizeInput($image['filename']); ?>" 
                                                     class="img-fluid" 
                                                     alt="<?php echo sanitizeInput($image['original_name']); ?>">
                                                <?php if ($image['caption']): ?>
                                                    <p class="mt-3"><?php echo sanitizeInput($image['caption']); ?></p>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Edit Caption Modal -->
                                <div class="modal fade" id="editModal<?php echo $image['id']; ?>" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <form method="POST">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Edit Caption</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                                    <input type="hidden" name="action" value="update_caption">
                                                    <input type="hidden" name="image_id" value="<?php echo $image['id']; ?>">
                                                    
                                                    <div class="mb-3">
                                                        <label for="caption<?php echo $image['id']; ?>" class="form-label">Caption</label>
                                                        <textarea class="form-control" 
                                                                  id="caption<?php echo $image['id']; ?>" 
                                                                  name="caption" 
                                                                  rows="3"><?php echo sanitizeInput($image['caption']); ?></textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                    <button type="submit" class="btn btn-primary">Save Changes</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Delete Confirmation Modal -->
                                <div class="modal fade" id="deleteModal<?php echo $image['id']; ?>" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <form method="POST">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Delete Image</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="image_id" value="<?php echo $image['id']; ?>">
                                                    
                                                    <p>Are you sure you want to delete this image?</p>
                                                    <p><strong><?php echo sanitizeInput($image['original_name']); ?></strong></p>
                                                    <p class="text-danger"><small>This action cannot be undone.</small></p>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                    <button type="submit" class="btn btn-danger">Delete Image</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <!-- Pagination -->
                        <?php if ($totalPages > 1): ?>
                            <nav aria-label="Page navigation">
                                <ul class="pagination justify-content-center">
                                    <?php if ($page > 1): ?>
                                        <li class="page-item">
                                            <a class="page-link" href="?page=<?php echo $page - 1; ?>">Previous</a>
                                        </li>
                                    <?php endif; ?>
                                    
                                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                        <li class="page-item <?php echo $i === $page ? 'active' : ''; ?>">
                                            <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                                        </li>
                                    <?php endfor; ?>
                                    
                                    <?php if ($page < $totalPages): ?>
                                        <li class="page-item">
                                            <a class="page-link" href="?page=<?php echo $page + 1; ?>">Next</a>
                                        </li>
                                    <?php endif; ?>
                                </ul>
                            </nav>
                        <?php endif; ?>
                    <?php endif; ?>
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
</body>
</html>

