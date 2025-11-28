<?php
require_once '../includes/config.php';
requireLogin();

// Get statistics
try {
    $pdo = getDBConnection();
    
    // Count total images
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM images WHERE is_active = 1");
    $totalImages = $stmt->fetch()['total'];
    
    // Count total file size
    $stmt = $pdo->query("SELECT SUM(file_size) as total_size FROM images WHERE is_active = 1");
    $totalSize = $stmt->fetch()['total_size'] ?? 0;
    
    // Get recent uploads
    $stmt = $pdo->query("SELECT * FROM images WHERE is_active = 1 ORDER BY upload_date DESC LIMIT 5");
    $recentImages = $stmt->fetchAll();
    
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
    <title>Dashboard - Gallery CMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #4f46e5;
            --primary-dark: #3730a3;
            --secondary-color: #06b6d4;
            --accent-color: #f59e0b;
            --success-color: #10b981;
            --danger-color: #ef4444;
            --warning-color: #f59e0b;
            --info-color: #3b82f6;
            --light-color: #f8fafc;
            --dark-color: #1e293b;
            --gray-100: #f1f5f9;
            --gray-200: #e2e8f0;
            --gray-300: #cbd5e1;
            --gray-400: #94a3b8;
            --gray-500: #64748b;
            --gray-600: #475569;
            --gray-700: #334155;
            --gray-800: #1e293b;
            --gray-900: #0f172a;
            
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --secondary-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            --modern-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
            --glass-gradient: linear-gradient(135deg, rgba(255, 255, 255, 0.1) 0%, rgba(255, 255, 255, 0.05) 100%);
            
            --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            --shadow-2xl: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            
            --border-radius: 0.75rem;
            --border-radius-lg: 1rem;
            --border-radius-xl: 1.5rem;
            
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: var(--gray-100);
            color: var(--gray-800);
            line-height: 1.6;
        }
        
        /* Sidebar */
        .sidebar {
            background: var(--modern-gradient);
            min-height: 100vh;
            color: white;
            box-shadow: var(--shadow-xl);
            position: fixed;
            top: 0;
            left: 0;
            width: 280px;
            z-index: 1000;
            overflow-y: auto;
        }
        
        .sidebar-header {
            padding: 2rem 1.5rem 1rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 1rem;
        }
        
        .sidebar-brand {
            font-size: 1.5rem;
            font-weight: 800;
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        
        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.9);
            padding: 1rem 1.5rem;
            border-radius: var(--border-radius);
            margin: 0.25rem 1rem;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-weight: 500;
        }
        
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: rgba(255, 255, 255, 0.15);
            color: white;
            transform: translateX(5px);
        }
        
        .sidebar .nav-link i {
            width: 20px;
            text-align: center;
        }
        
        .sidebar hr {
            border-color: rgba(255, 255, 255, 0.1);
            margin: 1.5rem 1rem;
        }
        
        /* Main Content */
        .main-content {
            margin-left: 280px;
            padding: 2rem;
            min-height: 100vh;
        }
        
        .page-header {
            background: white;
            padding: 2rem;
            border-radius: var(--border-radius-lg);
            box-shadow: var(--shadow-sm);
            margin-bottom: 2rem;
            border: 1px solid var(--gray-200);
        }
        
        .page-title {
            font-size: 2rem;
            font-weight: 700;
            color: var(--gray-800);
            margin: 0;
        }
        
        .page-subtitle {
            color: var(--gray-600);
            margin: 0.5rem 0 0 0;
            font-weight: 500;
        }
        
        /* Stat Cards */
        .stat-card {
            background: white;
            border-radius: var(--border-radius-lg);
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: var(--shadow-md);
            border: 1px solid var(--gray-200);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }
        
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--modern-gradient);
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-xl);
        }
        
        .stat-card .stat-number {
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--primary-color);
            margin-bottom: 0.5rem;
        }
        
        .stat-card .stat-label {
            color: var(--gray-600);
            font-weight: 600;
            font-size: 1rem;
            margin-bottom: 1rem;
        }
        
        .stat-card .stat-icon {
            position: absolute;
            top: 1.5rem;
            right: 1.5rem;
            font-size: 2.5rem;
            opacity: 0.1;
            color: var(--primary-color);
        }
        
        /* Content Cards */
        .content-card {
            background: white;
            border-radius: var(--border-radius-lg);
            box-shadow: var(--shadow-md);
            border: 1px solid var(--gray-200);
            overflow: hidden;
        }
        
        .content-card .card-header {
            background: var(--gray-50);
            border-bottom: 1px solid var(--gray-200);
            padding: 1.5rem 2rem;
        }
        
        .content-card .card-header h5 {
            margin: 0;
            font-weight: 700;
            color: var(--gray-800);
        }
        
        .content-card .card-body {
            padding: 2rem;
        }
        
        /* Recent Images */
        .recent-images {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }
        
        .recent-image-item {
            display: flex;
            align-items: center;
            padding: 1rem;
            background: var(--gray-50);
            border-radius: var(--border-radius);
            transition: var(--transition);
        }
        
        .recent-image-item:hover {
            background: var(--gray-100);
            transform: translateX(5px);
        }
        
        .recent-image-item img {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: var(--border-radius);
            margin-right: 1rem;
            box-shadow: var(--shadow-sm);
        }
        
        .recent-image-info h6 {
            margin: 0 0 0.25rem 0;
            font-weight: 600;
            color: var(--gray-800);
        }
        
        .recent-image-info small {
            color: var(--gray-500);
            font-size: 0.875rem;
        }
        
        .recent-image-info p {
            margin: 0.25rem 0 0 0;
            color: var(--gray-600);
            font-size: 0.9rem;
        }
        
        /* Buttons */
        .btn {
            border-radius: var(--border-radius);
            font-weight: 600;
            padding: 0.75rem 1.5rem;
            transition: var(--transition);
            border: none;
        }
        
        .btn-primary {
            background: var(--primary-gradient);
            color: white;
        }
        
        .btn-primary:hover {
            background: var(--secondary-gradient);
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }
        
        .btn-outline-primary {
            border: 2px solid var(--primary-color);
            color: var(--primary-color);
            background: transparent;
        }
        
        .btn-outline-primary:hover {
            background: var(--primary-color);
            color: white;
            transform: translateY(-2px);
        }
        
        /* Alerts */
        .alert {
            border: none;
            border-radius: var(--border-radius);
            padding: 1rem 1.5rem;
            margin-bottom: 2rem;
            box-shadow: var(--shadow-sm);
        }
        
        .alert-danger {
            background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%);
            color: var(--danger-color);
            border-left: 4px solid var(--danger-color);
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                position: relative;
                min-height: auto;
            }
            
            .main-content {
                margin-left: 0;
                padding: 1rem;
            }
            
            .stat-card {
                padding: 1.5rem;
            }
            
            .stat-card .stat-number {
                font-size: 2rem;
            }
        }
        
        /* Animations */
        .fade-in {
            animation: fadeIn 0.6s ease-in-out;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <a href="dashboard.php" class="sidebar-brand">
                <i class="fas fa-camera"></i>
                Gallery CMS
            </a>
        </div>
        <nav class="nav flex-column">
            <a class="nav-link active" href="dashboard.php">
                <i class="fas fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
            <a class="nav-link" href="upload.php">
                <i class="fas fa-upload"></i>
                <span>Upload Images</span>
            </a>
            <a class="nav-link" href="manage.php">
                <i class="fas fa-images"></i>
                <span>Manage Images</span>
            </a>
            <a class="nav-link" href="../index.php" target="_blank">
                <i class="fas fa-eye"></i>
                <span>View Gallery</span>
            </a>
            <a class="nav-link" href="../index.php">
                <i class="fas fa-home"></i>
                <span>Back to Website</span>
            </a>
            <hr>
            <a class="nav-link" href="logout.php">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
        </nav>
    </div>
    
    <!-- Main Content -->
    <div class="main-content">
        <!-- Page Header -->
        <div class="page-header fade-in">
            <h1 class="page-title">Dashboard</h1>
            <p class="page-subtitle">Welcome back, <?php echo sanitizeInput($_SESSION['admin_username']); ?>!</p>
        </div>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-danger fade-in" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <!-- Statistics Cards -->
        <div class="row fade-in">
            <div class="col-md-6">
                <div class="stat-card">
                    <div class="stat-number"><?php echo $totalImages; ?></div>
                    <div class="stat-label">Total Images</div>
                    <i class="fas fa-images stat-icon"></i>
                </div>
            </div>
            <div class="col-md-6">
                <div class="stat-card">
                    <div class="stat-number"><?php echo formatFileSize($totalSize); ?></div>
                    <div class="stat-label">Total Storage</div>
                    <i class="fas fa-hdd stat-icon"></i>
                </div>
            </div>
        </div>
        
        <!-- Recent Images -->
        <div class="content-card fade-in">
            <div class="card-header">
                <h5>Recent Uploads</h5>
            </div>
            <div class="card-body">
                <?php if (empty($recentImages)): ?>
                    <div class="text-center py-4">
                        <i class="fas fa-images fa-3x text-muted mb-3"></i>
                        <p class="text-muted mb-3">No images uploaded yet.</p>
                        <a href="upload.php" class="btn btn-primary">
                            <i class="fas fa-upload me-2"></i>Upload Your First Image
                        </a>
                    </div>
                <?php else: ?>
                    <div class="recent-images">
                        <?php foreach ($recentImages as $image): ?>
                            <div class="recent-image-item">
                                <img src="../uploads/<?php echo sanitizeInput($image['filename']); ?>" 
                                     alt="<?php echo sanitizeInput($image['original_name']); ?>">
                                <div class="recent-image-info">
                                    <h6><?php echo sanitizeInput($image['original_name']); ?></h6>
                                    <small>
                                        <i class="fas fa-calendar me-1"></i>
                                        <?php echo date('M j, Y g:i A', strtotime($image['upload_date'])); ?>
                                        <span class="mx-2">•</span>
                                        <i class="fas fa-file me-1"></i>
                                        <?php echo formatFileSize($image['file_size']); ?>
                                    </small>
                                    <?php if ($image['caption']): ?>
                                        <p><?php echo sanitizeInput($image['caption']); ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="mt-4 text-center">
                        <a href="manage.php" class="btn btn-outline-primary">
                            <i class="fas fa-images me-2"></i>View All Images
                        </a>
                    </div>
                <?php endif; ?>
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

