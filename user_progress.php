<?php
session_start();
require_once 'db.php';
require_once __DIR__ . '/navbar.php';

// Check if admin is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Get all users with their plans
$users = [];
try {
    $stmt = $conn->prepare("
        SELECT 
            u.*, 
            COUNT(up.id) as plan_count,
            MAX(up.sent_at) as last_plan_date
        FROM users u
        LEFT JOIN uplan up ON u.id = up.user_id
        GROUP BY u.id
        ORDER BY u.created_at DESC
    ");
    
    if (!$stmt) {
        throw new Exception('Database prepare error: ' . $conn->error);
    }
    
    if (!$stmt->execute()) {
        throw new Exception('Database execute error: ' . $stmt->error);
    }
    
    $result = $stmt->get_result();
    if (!$result) {
        throw new Exception('Database result error: ' . $stmt->error);
    }
    
    $users = $result->fetch_all(MYSQLI_ASSOC);
} catch (Exception $e) {
    // Log error but continue execution
    error_log('Error fetching users: ' . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Progress Tracking</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #667eea;
            --secondary-color: #764ba2;
            --success-color: #28a745;
            --info-color: #17a2b8;
            --warning-color: #ffc107;
            --danger-color: #dc3545;
            --light-color: #f8f9fa;
            --dark-color: #343a40;
        }
        
        body {
            background-color: #f5f7fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .user-card {
            border: none;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            overflow: hidden;
            background: white;
        }
        
        .user-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
        }
        
        .user-card-header {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 1.5rem;
            position: relative;
        }
        
        .user-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid white;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
        }
        
        .user-card-body {
            padding: 1.5rem;
        }
        
        .user-meta {
            display: flex;
            justify-content: space-between;
            margin-bottom: 1rem;
        }
        
        .user-meta-item {
            text-align: center;
            flex: 1;
        }
        
        .user-meta-label {
            font-size: 0.75rem;
            color: #6c757d;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .user-meta-value {
            font-weight: 600;
            font-size: 1.1rem;
            color: var(--dark-color);
        }
        
        .badge-role {
            font-size: 0.7rem;
            padding: 0.35em 0.65em;
            border-radius: 50px;
            font-weight: 600;
            letter-spacing: 0.5px;
        }
        
        .badge-admin {
            background-color: var(--danger-color);
            color: white;
        }
        
        .badge-client {
            background-color: var(--success-color);
            color: white;
        }
        
        .bmi-section {
            display: none;
            margin-top: 1rem;
            padding: 1rem;
            background-color: #f8f9fa;
            border-radius: 8px;
            border: 1px solid #e9ecef;
        }
        
        .bmi-section.active {
            display: block;
        }
        
        .bmi-form .form-group {
            margin-bottom: 1rem;
        }
        
        .bmi-form label {
            font-weight: 600;
            margin-bottom: 0.5rem;
        }
        
        .bmi-images-container {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 1rem;
        }
        
        .bmi-image-thumbnail {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 6px;
            border: 1px solid #dee2e6;
            cursor: pointer;
        }
        
        .gallery-image {
            width: 100%;
            height: 150px;
            object-fit: cover;
            border-radius: 6px;
            cursor: pointer;
            border: 2px solid transparent;
        }
        
        .gallery-image.selected {
            border-color: var(--primary-color);
        }
        
        @media (max-width: 767.98px) {
            .user-avatar {
                width: 60px;
                height: 60px;
            }
            
            .user-card-header {
                padding: 1rem;
            }
            
            .user-card-body {
                padding: 1rem;
            }
        }
    </style>
</head>
<body class="bg-light">
    <div class="container py-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4">
            <h1 class="mb-3 mb-md-0 text-primary">User Progress Tracking</h1>
            <div>
                <a href="plans-.php" class="btn btn-primary">
                    <i class="fas fa-dumbbell me-1"></i> Training Plans
                </a>
            </div>
        </div>
        
        <div class="row g-4">
            <?php if (empty($users)): ?>
                <div class="col-12">
                    <div class="alert alert-info">No users found.</div>
                </div>
            <?php else: ?>
                <?php foreach ($users as $user): 
                    $bmiData = isset($user['user_bmi']) ? json_decode($user['user_bmi'], true) : null;
                ?>
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="user-card h-100">
                            <div class="user-card-header">
                                <div class="d-flex align-items-center">
                                    <img src="<?= htmlspecialchars($user['image'] ?? 'https://ui-avatars.com/api/?name='.urlencode($user['username']).'&background=random') ?>" 
                                         alt="User Avatar" class="user-avatar me-3" 
                                         onerror="this.src='https://ui-avatars.com/api/?name=<?= urlencode($user['username']) ?>&background=random'">
                                    <div>
                                        <h5 class="mb-1 text-white"><?= htmlspecialchars($user['username']) ?></h5>
                                        <span class="badge-role badge-<?= $user['role'] ?>">
                                            <?= ucfirst($user['role']) ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="user-card-body">
                                <div class="user-meta">
                                    <div class="user-meta-item">
                                        <div class="user-meta-label">Joined</div>
                                        <div class="user-meta-value"><?= date('M d, Y', strtotime($user['created_at'])) ?></div>
                                    </div>
                                    <div class="user-meta-item">
                                        <div class="user-meta-label">Plans</div>
                                        <div class="user-meta-value"><?= $user['plan_count'] ?></div>
                                    </div>
                                    <div class="user-meta-item">
                                        <div class="user-meta-label">Last Plan</div>
                                        <div class="user-meta-value">
                                            <?= $user['last_plan_date'] ? date('M d', strtotime($user['last_plan_date'])) : 'None' ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div class="user-meta-label">Email</div>
                                    <div class="text-truncate"><?= htmlspecialchars($user['email']) ?></div>
                                </div>
                                <a href="uplan_details.php?user_id=<?= $user['id'] ?>" 
                                   class="btn btn-outline-primary w-100 mb-2">
                                    <i class="fas fa-chart-line me-1"></i> View Progress
                                </a>
                                <button class="btn btn-outline-secondary w-100 mb-2 toggle-bmi" 
                                        data-user-id="<?= $user['id'] ?>">
                                    <i class="fas fa-weight me-1"></i> BMI
                                </button>
                                
                                <div class="bmi-section" id="bmi-section-<?= $user['id'] ?>">
                                    <form class="bmi-form" data-user-id="<?= $user['id'] ?>">
                                        <div class="form-group">
                                            <label for="weight-<?= $user['id'] ?>">Weight (kg)</label>
                                            <input type="number" class="form-control" id="weight-<?= $user['id'] ?>" 
                                                   name="weight" placeholder="Enter weight" 
                                                   value="<?= $bmiData['weight'] ?? '' ?>" readonly>
                                        </div>
                                        <div class="form-group">
                                            <label for="muscles-<?= $user['id'] ?>">Muscles (%)</label>
                                            <input type="number" class="form-control" id="muscles-<?= $user['id'] ?>" 
                                                   name="muscles" placeholder="Enter muscle percentage" 
                                                   value="<?= $bmiData['muscles'] ?? '' ?>" readonly>
                                        </div>
                                        <div class="form-group">
                                            <label for="fats-<?= $user['id'] ?>">Fats (%)</label>
                                            <input type="number" class="form-control" id="fats-<?= $user['id'] ?>" 
                                                   name="fats" placeholder="Enter fats percentage" 
                                                   value="<?= $bmiData['fats'] ?? '' ?>" readonly>
                                        </div>
                                        
                                        <div class="form-group">
                                            <label>Images</label>
                                            <div class="bmi-images-container" id="bmi-images-<?= $user['id'] ?>">
                                                <?php if (!empty($bmiData['images'])): ?>
                                                    <?php foreach ($bmiData['images'] as $image): ?>
                                                        <img src="<?= htmlspecialchars($image) ?>" class="bmi-image-thumbnail">
                                                    <?php endforeach; ?>
                                                <?php endif; ?>
                                            </div>
                                            <div class="mt-2">
                                                <button type="button" class="btn btn-sm btn-outline-primary upload-images" 
                                                        data-user-id="<?= $user['id'] ?>" disabled>
                                                    <i class="fas fa-upload me-1"></i> Upload Images
                                                </button>
                                                <button type="button" class="btn btn-sm btn-outline-info choose-from-gallery" 
                                                        data-user-id="<?= $user['id'] ?>" disabled>
                                                    <i class="fas fa-images me-1"></i> Choose from Gallery
                                                </button>
                                                <input type="file" id="image-upload-<?= $user['id'] ?>" 
                                                       class="d-none" multiple accept="image/*">
                                            </div>
                                        </div>
                                        
                                        <div class="d-flex justify-content-between mt-3">
                                            <button type="button" class="btn btn-sm btn-outline-warning edit-bmi" 
                                                    data-user-id="<?= $user['id'] ?>">
                                                <i class="fas fa-edit me-1"></i> Edit
                                            </button>
                                            <button type="button" class="btn btn-sm btn-success save-bmi d-none" 
                                                    data-user-id="<?= $user['id'] ?>">
                                                <i class="fas fa-save me-1"></i> Save
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <div class="modal fade" id="galleryModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Select Images</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row" id="galleryImagesContainer"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="confirmGallerySelection">Select</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Toggle BMI section
            document.querySelectorAll('.toggle-bmi').forEach(button => {
                button.addEventListener('click', function() {
                    const userId = this.getAttribute('data-user-id');
                    const bmiSection = document.getElementById(`bmi-section-${userId}`);
                    bmiSection.classList.toggle('active');
                });
            });
            
            // Edit BMI data
            document.querySelectorAll('.edit-bmi').forEach(button => {
                button.addEventListener('click', function() {
                    const userId = this.getAttribute('data-user-id');
                    const form = document.querySelector(`.bmi-form[data-user-id="${userId}"]`);
                    
                    form.querySelectorAll('input').forEach(input => {
                        input.readOnly = false;
                    });
                    
                    form.querySelector('.upload-images').disabled = false;
                    form.querySelector('.choose-from-gallery').disabled = false;
                    
                    form.querySelector('.save-bmi').classList.remove('d-none');
                    this.classList.add('d-none');
                });
            });
            
            // Save BMI data
            document.querySelectorAll('.save-bmi').forEach(button => {
                button.addEventListener('click', async function() {
                    const userId = this.getAttribute('data-user-id');
                    const form = document.querySelector(`.bmi-form[data-user-id="${userId}"]`);
                    const imagesContainer = document.getElementById(`bmi-images-${userId}`);
                    
                    const formData = new FormData();
                    formData.append('save_bmi', '1');
                    formData.append('user_id', userId);
                    formData.append('weight', form.querySelector('input[name="weight"]').value);
                    formData.append('muscles', form.querySelector('input[name="muscles"]').value);
                    formData.append('fats', form.querySelector('input[name="fats"]').value);
                    
                    const images = Array.from(imagesContainer.querySelectorAll('img')).map(img => img.src);
                    formData.append('images', JSON.stringify(images));
                    
                    try {
                        const response = await fetch('bmi_saving.php', {
                            method: 'POST',
                            body: new URLSearchParams(formData),
                            headers: {
                                'Content-Type': 'application/x-www-form-urlencoded',
                            }
                        });
                        
                        if (!response.ok) {
                            throw new Error('Network response was not ok');
                        }
                        
                        const result = await response.json();
                        
                        if (!result.success) {
                            throw new Error(result.error || 'Failed to save data');
                        }
                        
                        alert('BMI data saved successfully!');
                        
                        form.querySelectorAll('input').forEach(input => {
                            input.readOnly = true;
                        });
                        form.querySelector('.upload-images').disabled = true;
                        form.querySelector('.choose-from-gallery').disabled = true;
                        
                        form.querySelector('.edit-bmi').classList.remove('d-none');
                        this.classList.add('d-none');
                    } catch (error) {
                        console.error('Error:', error);
                        alert('Error saving BMI data: ' + error.message);
                    }
                });
            });
            
            // Upload images
            document.querySelectorAll('.upload-images').forEach(button => {
                button.addEventListener('click', function() {
                    const userId = this.getAttribute('data-user-id');
                    const fileInput = document.getElementById(`image-upload-${userId}`);
                    fileInput.click();
                    
                    fileInput.onchange = function(e) {
                        const files = e.target.files;
                        const imagesContainer = document.getElementById(`bmi-images-${userId}`);
                        
                        for (let i = 0; i < files.length; i++) {
                            const file = files[i];
                            const reader = new FileReader();
                            
                            reader.onload = function(event) {
                                const img = document.createElement('img');
                                img.src = event.target.result;
                                img.className = 'bmi-image-thumbnail';
                                imagesContainer.appendChild(img);
                            };
                            
                            reader.readAsDataURL(file);
                        }
                    };
                });
            });
            
            // Gallery implementation
            const galleryModal = new bootstrap.Modal('#galleryModal');
            let currentUserId = null;
            
            document.querySelectorAll('.choose-from-gallery').forEach(button => {
                button.addEventListener('click', function() {
                    currentUserId = this.getAttribute('data-user-id');
                    const container = document.getElementById('galleryImagesContainer');
                    container.innerHTML = '';
                    
                    // Sample images - replace with actual images from your server
                    const sampleImages = [
                        'images/sample1.jpg',
                        'images/sample2.jpg',
                        'images/sample3.jpg'
                    ];
                    
                    sampleImages.forEach(imgSrc => {
                        const col = document.createElement('div');
                        col.className = 'col-md-4 mb-3';
                        
                        const img = document.createElement('img');
                        img.src = imgSrc;
                        img.className = 'img-thumbnail w-100 gallery-image';
                        img.style.height = '150px';
                        img.style.objectFit = 'cover';
                        img.style.cursor = 'pointer';
                        
                        img.addEventListener('click', function() {
                            this.classList.toggle('border-primary');
                            this.classList.toggle('border-3');
                        });
                        
                        col.appendChild(img);
                        container.appendChild(col);
                    });
                    
                    galleryModal.show();
                });
            });
            
            document.getElementById('confirmGallerySelection').addEventListener('click', function() {
                if (!currentUserId) return;
                
                const selected = document.querySelectorAll('#galleryImagesContainer .border-primary');
                const imagesContainer = document.getElementById(`bmi-images-${currentUserId}`);
                
                selected.forEach(img => {
                    const src = img.src;
                    if (!Array.from(imagesContainer.querySelectorAll('img')).some(i => i.src === src)) {
                        const newImg = document.createElement('img');
                        newImg.src = src;
                        newImg.className = 'bmi-image-thumbnail';
                        imagesContainer.appendChild(newImg);
                    }
                });
                
                galleryModal.hide();
                currentUserId = null;
            });
        });
    </script>
</body>
</html>