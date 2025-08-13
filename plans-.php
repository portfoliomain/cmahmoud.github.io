<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'db.php';

// Start session before any output
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Now include navbar after headers are handled
require_once __DIR__ . '/navbar.php';

// Fetch all training plans from the database ordered by latest first
$plans = [];
$result = mysqli_query($conn, "SELECT id, plan_name, plan, sections_json FROM ftraining ORDER BY id DESC");
while ($row = mysqli_fetch_assoc($result)) {
    $plans[] = $row;
}

// Display messages
$message = $_SESSION['message'] ?? '';
$error = $_SESSION['error'] ?? '';
unset($_SESSION['message']);
unset($_SESSION['error']);

// Function to get set display value
function getSetDisplay($set) {
    if (!empty($set['value'])) {
        return $set['value'];
    } elseif (!empty($set['from']) && !empty($set['to'])) {
        return $set['from'] . '-' . $set['to'];
    }
    return '';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Training Plans</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-image: url('images/c-mahmoud.jpg');
            background-size: cover;
            background-attachment: fixed;
            background-position: center;
        }
        .training-card {
            margin-bottom: 20px;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            height: 100%;
            border: 1px solid #dee2e6;
            background-color: white;
        }
        .training-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 12px rgba(0,0,0,0.15);
        }
        .training-image-container {
            height: 200px;
            width: 100%;
            background-color: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }
        .training-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .exercise-name {
            font-weight: 600;
            font-size: 1.1rem;
            margin: 15px 0 10px;
            color: #2c3e50;
        }
        .set-info {
            background-color: #f8f9fa;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 10px;
            border: 1px solid #e9ecef;
        }
        .set-label {
            font-weight: 500;
            color: #495057;
        }
        .arabic-label {
            font-size: 0.8rem;
            color: #6c757d;
            display: block;
        }
        .technique-info {
            background-color: #e9ecef;
            padding: 10px;
            border-radius: 5px;
            margin-top: 10px;
            font-size: 0.9rem;
        }
        .show-alternatives-btn {
            position: absolute;
            top: 10px;
            right: 10px;
            z-index: 10;
            padding: 5px 10px;
            font-size: 0.8rem;
            background-color: #0d6efd;
            color: white;
            border: none;
            border-radius: 4px;
        }
        .show-supersets-btn {
            position: absolute;
            top: 45px;
            right: 10px;
            z-index: 10;
            padding: 5px 10px;
            font-size: 0.8rem;
            background-color: #6610f2;
            color: white;
            border: none;
            border-radius: 4px;
        }
        .exercise-container {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-top: 20px;
        }
        .alert-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            width: 300px;
        }
        .plan-actions {
            display: flex;
            gap: 10px;
            margin-top: 20px;
            flex-wrap: wrap;
        }
        .section-title {
            font-size: 1.3rem;
            color: #2c3e50;
            margin: 25px 0 15px;
            padding-bottom: 8px;
            border-bottom: 1px solid #dee2e6;
        }
        .alternative-card {
            display: none;
            border-left: 3px solid #0d6efd;
        }
        .superset-card {
            display: none;
            border-left: 3px solid #6610f2;
        }
        .video-section {
            margin-top: 15px;
        }
        .custom-video-label {
            font-weight: 600;
            margin-bottom: 10px;
            display: block;
        }
        @media (max-width: 1200px) {
            .exercise-container {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        @media (max-width: 768px) {
            .exercise-container {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        /* Floating buttons styles */
        .floating-btn-container {
            position: fixed;
            bottom: 20px;
            right: 20px;
            display: flex;
            flex-direction: column;
            gap: 10px;
            z-index: 1000;
        }
        .back-to-top-btn {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background-color: #0d6efd;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
            border: none;
            transition: all 0.3s ease;
        }
        .back-to-top-btn:hover {
            background-color: #0b5ed7;
            transform: translateY(-3px);
        }
        .plans-menu-btn {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background-color: #6c757d;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
            border: none;
            transition: all 0.3s ease;
        }
        .plans-menu-btn:hover {
            background-color: #5c636a;
            transform: translateY(-3px);
        }
        .plans-menu {
            position: absolute;
            bottom: 70px;
            right: 0;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            padding: 10px;
            width: 200px;
            max-height: 300px;
            overflow-y: auto;
            display: none;
        }
        .plans-menu.show {
            display: block;
        }
        .plan-menu-item {
            padding: 8px 12px;
            cursor: pointer;
            border-radius: 4px;
            transition: background-color 0.2s;
        }
        .plan-menu-item:hover {
            background-color: #f8f9fa;
        }
        .user-select-card {
            transition: all 0.2s ease;
        }
        .user-select-card:hover {
            background-color: #f0f7ff;
            border-color: #0d6efd;
        }
        .user-select-card.active {
            background-color: #e7f5ff;
            border-left: 4px solid #0d6efd;
        }
        .training-image {
            width: 100%;
            height: 100% !important;
            object-fit: contain !important;
        }
        .card-header i {
            transition: transform 0.3s ease;
        }
        .card-header[aria-expanded="true"] i {
            transform: rotate(180deg);
        }
        .card {
            border: none;
            background-color: transparent;
            margin-bottom: 20px;
        }
        .card-header {
            width: 40%;
            border-radius: 8px 8px 0 0 !important;
            cursor: pointer;
            margin-bottom: -1px;
        }
        .card-body {
            background-color: white;
            border-radius: 0 8px 8px 8px;
            border: 1px solid #dee2e6;
            border-left: none;
            padding-left: 20px;
        }
        @media (max-width: 768px) {
            .card-header {
                width: 100%;
            }
            .card-body {
                margin-left: 0;
                border-left: 1px solid #dee2e6;
                border-radius: 0 0 8px 8px;
            }
        }
        .card-header {
            background-color: #4e4e4e !important;
        }
        .toggle-details-btn {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100%;
            padding: 10px;
            background-color: #f8f9fa;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            border-radius: 0 0 10px 10px;
            margin-top: -5px;
        }
        .toggle-details-btn:hover {
            background-color: #e9ecef;
        }
        .toggle-details-btn i {
            transition: transform 0.3s ease;
            font-size: 1.2rem;
            color: #495057;
        }
        .toggle-details-btn[aria-expanded="true"] i {
            transform: rotate(180deg);
        }
        .training-details-collapse {
            margin-top: 10px;
        }
        @media (max-width: 500px) {
            .card-header {
                width: 82%!important;
                opacity:0.8!important;
            }
        }
        .section-title {
            background: #cacaca;
            opacity: 0.8;
            padding: 20px;
            width: 40%;
            color:white;
            font-weight:800
        }
        .day-type {
            background: #cacaca;
            opacity: 0.8;
            padding: 20px;
            width: 40%;
            color:white;
            font-weight:800
        }
        .main-card-body {
            background-color:transparent;
        }
    </style>
</head>
<body>
    <div class="alert-container">
        <?php if ($message): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?= htmlspecialchars($message) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <?= htmlspecialchars($error) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
    </div>
    
    <div class="container py-4">
        <h1 class="mb-4">Training Plans</h1>
        
        <?php foreach ($plans as $plan): 
            $sections = json_decode($plan['sections_json'], true);
            if ($sections === null) {
                continue;
            }
        ?>
            <div class="card mb-5" id="plan-<?= $plan['id'] ?>">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center" 
                     data-bs-toggle="collapse" 
                     data-bs-target="#plan-content-<?= $plan['id'] ?>"
                     style="cursor: pointer; width: 40%; border-radius: 8px 8px 0 0;">
                    <h2 class="mb-0"><?= htmlspecialchars($plan['plan_name']) ?></h2>
                    <i class="fas fa-chevron-down"></i>
                </div>
                
                <div class="card-body collapse main-card-body" id="plan-content-<?= $plan['id'] ?>">
                    <?php if (is_array($sections)): ?>
                        <?php foreach ($sections as $section): 
                            $dayType = $section['day_type'] ?? 'Training Day';
                            $customDay = $section['custom_day'] ?? '';
                            $exercises = $section['exercises'] ?? [];
                            $sectionTitle = !empty($customDay) ? $customDay : ucfirst($dayType);
                        ?>
                            <div class="mb-4">
                                <h3 class="section-title"><?= htmlspecialchars($sectionTitle) ?></h3>
                                <?php if (!empty($customDay) && !empty($dayType) && $dayType !== 'Training Day'): ?>
                                    <h4 class="day-type"><?= htmlspecialchars(ucfirst($dayType)) ?></h4>
                                <?php endif; ?>
                                
                                <?php if (is_array($exercises)): ?>
                                    <div class="exercise-container">
                                        <?php foreach ($exercises as $exIndex => $exercise): 
                                            $hasAlternatives = !empty($exercise['alternatives']) && is_array($exercise['alternatives']);
                                            $hasSupersets = !empty($exercise['supersets']) && is_array($exercise['supersets']);
                                        ?>
                                            <div class="exercise-item">
                                                <div class="card training-card">
                                                    <?php if ($hasAlternatives): ?>
                                                        <button class="btn btn-primary btn-sm show-alternatives-btn" 
                                                                data-plan-id="<?= $plan['id'] ?>" 
                                                                data-exercise-index="<?= $exIndex ?>">
                                                            <i class="fas fa-exchange-alt me-1"></i> Alternatives
                                                        </button>
                                                    <?php endif; ?>
                                                    
                                                    <?php if ($hasSupersets): ?>
                                                        <button class="btn btn-primary btn-sm show-supersets-btn" 
                                                                data-plan-id="<?= $plan['id'] ?>" 
                                                                data-exercise-index="<?= $exIndex ?>"
                                                                style="background-color: #6610f2;">
                                                            <i class="fas fa-link me-1"></i> Supersets
                                                        </button>
                                                    <?php endif; ?>
                                                    
                                                    <div class="card-body">
                                                        <div class="exercise-name"><?= htmlspecialchars($exercise['name'] ?? 'Unnamed Exercise') ?></div>
                                                        
                                                        <div class="training-image-container">
                                                            <?php if (!empty($exercise['image'])): ?>
                                                                <img src="<?= htmlspecialchars($exercise['image']) ?>" 
                                                                     alt="<?= htmlspecialchars($exercise['name'] ?? 'Exercise image') ?>" 
                                                                     class="training-image" 
                                                                     loading="lazy"
                                                                     onerror="this.onerror=null; this.style.display='none'; this.parentElement.innerHTML='<i class=\'fas fa-image fa-3x text-muted\'></i>';">
                                                            <?php else: ?>
                                                                <i class="fas fa-image fa-3x text-muted"></i>
                                                            <?php endif; ?>
                                                        </div>
                                                        
                                                        <button class="toggle-details-btn" type="button" data-bs-toggle="collapse" 
                                                                data-bs-target="#details-<?= $plan['id'] ?>-<?= $exIndex ?>" 
                                                                aria-expanded="false" 
                                                                aria-controls="details-<?= $plan['id'] ?>-<?= $exIndex ?>">
                                                            <i class="fas fa-chevron-down"></i>
                                                        </button>
                                                        
                                                        <div class="collapse training-details-collapse" id="details-<?= $plan['id'] ?>-<?= $exIndex ?>">
                                                            <?php if (!empty($exercise['set1'])): ?>
                                                                <div class="set-info">
                                                                    <div class="set-label">Set 1 <span class="arabic-label">(المجموعة الاولي)</span></div>
                                                                    <div><?= htmlspecialchars(getSetDisplay($exercise['set1'])) ?></div>
                                                                </div>
                                                            <?php endif; ?>
                                                            
                                                            <?php if (!empty($exercise['set2'])): ?>
                                                                <div class="set-info">
                                                                    <div class="set-label">Set 2 <span class="arabic-label">(المجموعة الثانية)</span></div>
                                                                    <div><?= htmlspecialchars(getSetDisplay($exercise['set2'])) ?></div>
                                                                </div>
                                                            <?php endif; ?>
                                                            
                                                            <?php if (!empty($exercise['set3'])): ?>
                                                                <div class="set-info">
                                                                    <div class="set-label">Set 3 <span class="arabic-label">(المجموعة الثالثة)</span></div>
                                                                    <div><?= htmlspecialchars(getSetDisplay($exercise['set3'])) ?></div>
                                                                </div>
                                                            <?php endif; ?>
                                                            
                                                            <?php if (!empty($exercise['set4'])): ?>
                                                                <div class="set-info">
                                                                    <div class="set-label">Set 4 <span class="arabic-label">(المجموعة الرابعة)</span></div>
                                                                    <div><?= htmlspecialchars(getSetDisplay($exercise['set4'])) ?></div>
                                                                </div>
                                                            <?php endif; ?>
                                                            
                                                            <?php if (!empty($exercise['rest'])): ?>
                                                                <div class="set-info">
                                                                    <div class="set-label">Rest <span class="arabic-label">(الراحة بين كل مجموعة)</span></div>
                                                                    <div><?= htmlspecialchars($exercise['rest']) ?> sec</div>
                                                                </div>
                                                            <?php endif; ?>
                                                            
                                                            <?php if (!empty($exercise['technique'])): ?>
                                                                <div class="technique-info">
                                                                    <div class="set-label">Technique <span class="arabic-label">(التكنيك)</span></div>
                                                                    <div><?= htmlspecialchars($exercise['technique']) ?></div>
                                                                </div>
                                                            <?php endif; ?>
                                                            
                                                            <?php if (!empty($exercise['videoLink'])): ?>
                                                                <div class="video-section">
                                                                    <a href="<?= htmlspecialchars($exercise['videoLink']) ?>" target="_blank" class="btn btn-primary w-100 video-btn">
                                                                        <i class="fas fa-video me-2"></i> Show Video
                                                                    </a>
                                                                </div>
                                                            <?php endif; ?>
                                                            
                                                            <?php if (!empty($exercise['uploaded_video'])): ?>
                                                                <div class="video-section">
                                                                    <span class="custom-video-label">Custom Video</span>
                                                                    <video controls style="width: 100%; border-radius: 6px;">
                                                                        <source src="<?= htmlspecialchars($exercise['uploaded_video']) ?>" type="video/mp4">
                                                                        Your browser does not support the video tag.
                                                                    </video>
                                                                </div>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <?php if ($hasAlternatives): ?>
                                                <?php foreach ($exercise['alternatives'] as $altIndex => $alt): ?>
                                                    <div class="exercise-item alternative-card" 
                                                         id="alt-<?= $plan['id'] ?>-<?= $exIndex ?>-<?= $altIndex ?>"
                                                         data-plan-id="<?= $plan['id'] ?>"
                                                         data-exercise-index="<?= $exIndex ?>">
                                                        <div class="card training-card">
                                                            <div class="card-body">
                                                                <div class="exercise-name"><?= htmlspecialchars($alt['name'] ?? 'Alternative Exercise') ?> (Alternative)</div>
                                                                
                                                                <div class="training-image-container">
                                                                    <?php if (!empty($alt['image'])): ?>
                                                                        <img src="<?= htmlspecialchars($alt['image']) ?>" 
                                                                             alt="<?= htmlspecialchars($alt['name'] ?? 'Alternative exercise image') ?>" 
                                                                             class="training-image" 
                                                                             loading="lazy"
                                                                             onerror="this.onerror=null; this.style.display='none'; this.parentElement.innerHTML='<i class=\'fas fa-image fa-3x text-muted\'></i>';">
                                                                    <?php else: ?>
                                                                        <i class="fas fa-image fa-3x text-muted"></i>
                                                                    <?php endif; ?>
                                                                </div>
                                                                
                                                                <button class="toggle-details-btn" type="button" data-bs-toggle="collapse" 
                                                                        data-bs-target="#alt-details-<?= $plan['id'] ?>-<?= $exIndex ?>-<?= $altIndex ?>" 
                                                                        aria-expanded="false" 
                                                                        aria-controls="alt-details-<?= $plan['id'] ?>-<?= $exIndex ?>-<?= $altIndex ?>">
                                                                    <i class="fas fa-chevron-down"></i>
                                                                </button>
                                                                
                                                                <div class="collapse training-details-collapse" id="alt-details-<?= $plan['id'] ?>-<?= $exIndex ?>-<?= $altIndex ?>">
                                                                    <?php if (!empty($alt['set1'])): ?>
                                                                        <div class="set-info">
                                                                            <div class="set-label">Set 1 <span class="arabic-label">(المجموعة الاولي)</span></div>
                                                                            <div><?= htmlspecialchars(getSetDisplay($alt['set1'])) ?></div>
                                                                        </div>
                                                                    <?php endif; ?>
                                                                    
                                                                    <?php if (!empty($alt['set2'])): ?>
                                                                        <div class="set-info">
                                                                            <div class="set-label">Set 2 <span class="arabic-label">(المجموعة الثانية)</span></div>
                                                                            <div><?= htmlspecialchars(getSetDisplay($alt['set2'])) ?></div>
                                                                        </div>
                                                                    <?php endif; ?>
                                                                    
                                                                    <?php if (!empty($alt['set3'])): ?>
                                                                        <div class="set-info">
                                                                            <div class="set-label">Set 3 <span class="arabic-label">(المجموعة الثالثة)</span></div>
                                                                            <div><?= htmlspecialchars(getSetDisplay($alt['set3'])) ?></div>
                                                                        </div>
                                                                    <?php endif; ?>
                                                                    
                                                                    <?php if (!empty($alt['set4'])): ?>
                                                                        <div class="set-info">
                                                                            <div class="set-label">Set 4 <span class="arabic-label">(المجموعة الرابعة)</span></div>
                                                                            <div><?= htmlspecialchars(getSetDisplay($alt['set4'])) ?></div>
                                                                        </div>
                                                                    <?php endif; ?>
                                                                    
                                                                    <?php if (!empty($alt['rest'])): ?>
                                                                        <div class="set-info">
                                                                            <div class="set-label">Rest <span class="arabic-label">(الراحة بين كل مجموعة)</span></div>
                                                                            <div><?= htmlspecialchars($alt['rest']) ?> sec</div>
                                                                        </div>
                                                                    <?php endif; ?>
                                                                    
                                                                    <?php if (!empty($alt['technique'])): ?>
                                                                        <div class="technique-info">
                                                                            <div class="set-label">Technique <span class="arabic-label">(التكنيك)</span></div>
                                                                            <div><?= htmlspecialchars($alt['technique']) ?></div>
                                                                        </div>
                                                                    <?php endif; ?>
                                                                    
                                                                    <?php if (!empty($alt['videoLink'])): ?>
                                                                        <div class="video-section">
                                                                            <a href="<?= htmlspecialchars($alt['videoLink']) ?>" target="_blank" class="btn btn-primary w-100 video-btn">
                                                                                <i class="fas fa-video me-2"></i> Show Video
                                                                            </a>
                                                                        </div>
                                                                    <?php endif; ?>
                                                                    
                                                                    <?php if (!empty($alt['uploaded_video'])): ?>
                                                                        <div class="video-section">
                                                                            <span class="custom-video-label">Custom Video</span>
                                                                            <video controls style="width: 100%; border-radius: 6px;">
                                                                                <source src="<?= htmlspecialchars($alt['uploaded_video']) ?>" type="video/mp4">
                                                                                Your browser does not support the video tag.
                                                                            </video>
                                                                        </div>
                                                                    <?php endif; ?>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                            
                                            <?php if ($hasSupersets): ?>
                                                <?php foreach ($exercise['supersets'] as $supIndex => $sup): ?>
                                                    <div class="exercise-item superset-card" 
                                                         id="sup-<?= $plan['id'] ?>-<?= $exIndex ?>-<?= $supIndex ?>"
                                                         data-plan-id="<?= $plan['id'] ?>"
                                                         data-exercise-index="<?= $exIndex ?>">
                                                        <div class="card training-card">
                                                            <div class="card-body">
                                                                <div class="exercise-name"><?= htmlspecialchars($sup['name'] ?? 'Superset Exercise') ?> (Superset)</div>
                                                                
                                                                <div class="training-image-container">
                                                                    <?php if (!empty($sup['image'])): ?>
                                                                        <img src="<?= htmlspecialchars($sup['image']) ?>" 
                                                                             alt="<?= htmlspecialchars($sup['name'] ?? 'Superset exercise image') ?>" 
                                                                             class="training-image" 
                                                                             loading="lazy"
                                                                             onerror="this.onerror=null; this.style.display='none'; this.parentElement.innerHTML='<i class=\'fas fa-image fa-3x text-muted\'></i>';">
                                                                    <?php else: ?>
                                                                        <i class="fas fa-image fa-3x text-muted"></i>
                                                                    <?php endif; ?>
                                                                </div>
                                                                
                                                                <button class="toggle-details-btn" type="button" data-bs-toggle="collapse" 
                                                                        data-bs-target="#sup-details-<?= $plan['id'] ?>-<?= $exIndex ?>-<?= $supIndex ?>" 
                                                                        aria-expanded="false" 
                                                                        aria-controls="sup-details-<?= $plan['id'] ?>-<?= $exIndex ?>-<?= $supIndex ?>">
                                                                    <i class="fas fa-chevron-down"></i>
                                                                </button>
                                                                
                                                                <div class="collapse training-details-collapse" id="sup-details-<?= $plan['id'] ?>-<?= $exIndex ?>-<?= $supIndex ?>">
                                                                    <?php if (!empty($sup['set1'])): ?>
                                                                        <div class="set-info">
                                                                            <div class="set-label">Set 1 <span class="arabic-label">(المجموعة الاولي)</span></div>
                                                                            <div><?= htmlspecialchars(getSetDisplay($sup['set1'])) ?></div>
                                                                        </div>
                                                                    <?php endif; ?>
                                                                    
                                                                    <?php if (!empty($sup['set2'])): ?>
                                                                        <div class="set-info">
                                                                            <div class="set-label">Set 2 <span class="arabic-label">(المجموعة الثانية)</span></div>
                                                                            <div><?= htmlspecialchars(getSetDisplay($sup['set2'])) ?></div>
                                                                        </div>
                                                                    <?php endif; ?>
                                                                    
                                                                    <?php if (!empty($sup['set3'])): ?>
                                                                        <div class="set-info">
                                                                            <div class="set-label">Set 3 <span class="arabic-label">(المجموعة الثالثة)</span></div>
                                                                            <div><?= htmlspecialchars(getSetDisplay($sup['set3'])) ?></div>
                                                                        </div>
                                                                    <?php endif; ?>
                                                                    
                                                                    <?php if (!empty($sup['set4'])): ?>
                                                                        <div class="set-info">
                                                                            <div class="set-label">Set 4 <span class="arabic-label">(المجموعة الرابعة)</span></div>
                                                                            <div><?= htmlspecialchars(getSetDisplay($sup['set4'])) ?></div>
                                                                        </div>
                                                                    <?php endif; ?>
                                                                    
                                                                    <?php if (!empty($sup['rest'])): ?>
                                                                        <div class="set-info">
                                                                            <div class="set-label">Rest <span class="arabic-label">(الراحة بين كل مجموعة)</span></div>
                                                                            <div><?= htmlspecialchars($sup['rest']) ?> sec</div>
                                                                        </div>
                                                                    <?php endif; ?>
                                                                    
                                                                    <?php if (!empty($sup['technique'])): ?>
                                                                        <div class="technique-info">
                                                                            <div class="set-label">Technique <span class="arabic-label">(التكنيك)</span></div>
                                                                            <div><?= htmlspecialchars($sup['technique']) ?></div>
                                                                        </div>
                                                                    <?php endif; ?>
                                                                    
                                                                    <?php if (!empty($sup['videoLink'])): ?>
                                                                        <div class="video-section">
                                                                            <a href="<?= htmlspecialchars($sup['videoLink']) ?>" target="_blank" class="btn btn-primary w-100 video-btn">
                                                                                <i class="fas fa-video me-2"></i> Show Video
                                                                            </a>
                                                                        </div>
                                                                    <?php endif; ?>
                                                                    
                                                                    <?php if (!empty($sup['uploaded_video'])): ?>
                                                                        <div class="video-section">
                                                                            <span class="custom-video-label">Custom Video</span>
                                                                            <video controls style="width: 100%; border-radius: 6px;">
                                                                                <source src="<?= htmlspecialchars($sup['uploaded_video']) ?>" type="video/mp4">
                                                                                Your browser does not support the video tag.
                                                                            </video>
                                                                        </div>
                                                                    <?php endif; ?>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    
                    <div class="plan-actions">
                        <a href="planedit.php?id=<?= $plan['id'] ?>" class="btn btn-warning">
                            <i class="fas fa-edit me-2"></i> Edit Plan
                        </a>
                        <button class="btn btn-danger delete-plan-btn" data-plan-id="<?= $plan['id'] ?>">
                            <i class="fas fa-trash me-2"></i> Delete Plan
                        </button>
                        <button class="btn btn-info send-plan-btn" data-plan-id="<?= $plan['id'] ?>">
                            <i class="fas fa-paper-plane me-2"></i> Send Plan
                        </button>
                        <button class="btn btn-success save-plan-btn" data-plan-id="<?= $plan['id'] ?>">
                            <i class="fas fa-save me-2"></i> Save Plan
                        </button>
                    </div>
                    
                    <div class="send-plan-section mt-4" id="send-plan-section-<?= $plan['id'] ?>" style="display: none;">
                        <h4 class="mb-3">Select Users to Send Plan</h4>
                        <?php
                        $users = [];
                        $usersResult = mysqli_query($conn, "SELECT id, username, image FROM users WHERE role = 'client' ORDER BY username ASC");
                        while ($user = mysqli_fetch_assoc($usersResult)) {
                            $users[] = $user;
                        }
                        ?>
                        <form method="POST" action="sending_gym_plan.php">
                            <input type="hidden" name="plan_id" value="<?= $plan['id'] ?>">
                            <input type="hidden" name="plan_name" value="<?= htmlspecialchars($plan['plan_name']) ?>">
                            <input type="hidden" name="plan_content" value="<?= htmlspecialchars($plan['plan']) ?>">
                            <input type="hidden" name="sections_json" value="<?= htmlspecialchars($plan['sections_json']) ?>">
                            
                            <div class="row">
                                <?php foreach ($users as $user): ?>
                                    <div class="col-md-3 col-sm-6 mb-3">
                                        <div class="card h-100 user-select-card" data-user-id="<?= $user['id'] ?>">
                                            <label for="user-<?= $user['id'] ?>-plan-<?= $plan['id'] ?>" style="cursor: pointer; height: 100%; margin: 0;">
                                                <div class="card-body d-flex align-items-center">
                                                    <div class="user-avatar me-3">
                                                        <?php if (!empty($user['image'])): ?>
                                                            <img src="<?= htmlspecialchars($user['image']) ?>" 
                                                                 alt="<?= htmlspecialchars($user['username']) ?>" 
                                                                 class="rounded-circle" 
                                                                 width="50" 
                                                                 height="50"
                                                                 loading="lazy"
                                                                 onerror="this.onerror=null; this.style.display='none'; this.parentElement.innerHTML='<i class=\'fas fa-user fa-2x text-muted\'></i>';">
                                                        <?php else: ?>
                                                            <i class="fas fa-user fa-2x text-muted"></i>
                                                        <?php endif; ?>
                                                    </div>
                                                    <div>
                                                        <h5 class="mb-0"><?= htmlspecialchars($user['username']) ?></h5>
                                                        <input type="checkbox" name="selected_users[]" value="<?= $user['id'] ?>" id="user-<?= $user['id'] ?>-plan-<?= $plan['id'] ?>" style="display: none;">
                                                    </div>
                                                </div>
                                            </label>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            
                            <button type="submit" class="btn btn-primary mt-3" name="send_plan">
                                <i class="fas fa-paper-plane me-2"></i> Confirm Send
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Floating buttons container -->
    <div class="floating-btn-container">
        <button class="plans-menu-btn" id="plansMenuBtn">
            <i class="fas fa-list"></i>
        </button>
        <div class="plans-menu" id="plansMenu">
            <?php foreach ($plans as $plan): ?>
                <div class="plan-menu-item" data-plan-id="<?= $plan['id'] ?>">
                    <?= htmlspecialchars($plan['plan_name']) ?>
                </div>
            <?php endforeach; ?>
        </div>
        <button class="back-to-top-btn" id="backToTopBtn">
            <i class="fas fa-arrow-up"></i>
        </button>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirm Deletion</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to delete this plan? This action cannot be undone.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Delete Plan</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize all tooltips
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });

            // Show alternatives buttons where needed
            document.querySelectorAll('.training-card').forEach(card => {
                if (card.querySelector('.show-alternatives-btn')) {
                    card.querySelector('.show-alternatives-btn').style.display = 'block';
                }
                if (card.querySelector('.show-supersets-btn')) {
                    card.querySelector('.show-supersets-btn').style.display = 'block';
                }
            });

            // Toggle send plan section
            document.querySelectorAll('.send-plan-btn').forEach(button => {
                button.addEventListener('click', function() {
                    const planId = this.getAttribute('data-plan-id');
                    const section = document.getElementById(`send-plan-section-${planId}`);
                    section.style.display = section.style.display === 'none' ? 'block' : 'none';
                });
            });

            // Show/hide alternatives functionality
            document.querySelectorAll('.show-alternatives-btn').forEach(button => {
                button.addEventListener('click', function() {
                    const planId = this.getAttribute('data-plan-id');
                    const exerciseIndex = this.getAttribute('data-exercise-index');
                    const alternatives = document.querySelectorAll(`.alternative-card[data-plan-id="${planId}"][data-exercise-index="${exerciseIndex}"]`);
                    
                    if (alternatives.length > 0) {
                        const isShowing = alternatives[0].style.display === 'block';
                        
                        if (isShowing) {
                            // Hide all alternatives
                            alternatives.forEach(alt => {
                                alt.style.display = 'none';
                            });
                            this.innerHTML = '<i class="fas fa-exchange-alt me-1"></i> Alternatives';
                        } else {
                            // Show all alternatives
                            alternatives.forEach(alt => {
                                alt.style.display = 'block';
                            });
                            this.innerHTML = '<i class="fas fa-times me-1"></i> Hide Alternatives';
                        }
                    }
                });
            });

            // Show/hide supersets functionality
            document.querySelectorAll('.show-supersets-btn').forEach(button => {
                button.addEventListener('click', function() {
                    const planId = this.getAttribute('data-plan-id');
                    const exerciseIndex = this.getAttribute('data-exercise-index');
                    const supersets = document.querySelectorAll(`.superset-card[data-plan-id="${planId}"][data-exercise-index="${exerciseIndex}"]`);
                    
                    if (supersets.length > 0) {
                        const isShowing = supersets[0].style.display === 'block';
                        
                        if (isShowing) {
                            // Hide all supersets
                            supersets.forEach(sup => {
                                sup.style.display = 'none';
                            });
                            this.innerHTML = '<i class="fas fa-link me-1"></i> Supersets';
                        } else {
                            // Show all supersets
                            supersets.forEach(sup => {
                                sup.style.display = 'block';
                            });
                            this.innerHTML = '<i class="fas fa-times me-1"></i> Hide Supersets';
                        }
                    }
                });
            });

            // Save plan functionality
            document.querySelectorAll('.save-plan-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const planId = this.getAttribute('data-plan-id');
                    
                    fetch('saved_gym_plans.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                        },
                        body: `plan_id=${planId}`
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            showAlert('Plan saved successfully', 'success');
                        } else {
                            showAlert(data.message || 'Failed to save plan', 'danger');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        showAlert('An error occurred while saving the plan', 'danger');
                    });
                });
            });

            // Delete plan functionality
            let currentPlanToDelete = null;
            const deleteModal = new bootstrap.Modal(document.getElementById('deleteConfirmModal'));
            
            document.querySelectorAll('.delete-plan-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    currentPlanToDelete = this.getAttribute('data-plan-id');
                    deleteModal.show();
                });
            });
            
            document.getElementById('confirmDeleteBtn').addEventListener('click', function() {
                if (currentPlanToDelete) {
                    fetch('delete_gym_plan.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                        },
                        body: `plan_id=${currentPlanToDelete}`
                    })
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Network response was not ok');
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.success) {
                            // Remove the plan from view
                            const planElement = document.getElementById(`plan-${currentPlanToDelete}`);
                            if (planElement) {
                                planElement.remove();
                            }
                            
                            // Remove from plans menu
                            document.querySelectorAll(`.plan-menu-item[data-plan-id="${currentPlanToDelete}"]`).forEach(item => {
                                item.remove();
                            });
                            
                            // Show success message
                            showAlert('Plan deleted successfully', 'success');
                        } else {
                            // Show error message
                            showAlert(data.message || 'Failed to delete plan', 'danger');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        showAlert('An error occurred while deleting the plan', 'danger');
                    })
                    .finally(() => {
                        deleteModal.hide();
                        currentPlanToDelete = null;
                    });
                }
            });
            
            // Helper function to show alerts
            function showAlert(message, type) {
                const alertContainer = document.querySelector('.alert-container');
                const alert = document.createElement('div');
                alert.className = `alert alert-${type} alert-dismissible fade show`;
                alert.innerHTML = `
                    ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                `;
                alertContainer.appendChild(alert);
                
                // Auto remove after 5 seconds
                setTimeout(() => {
                    alert.remove();
                }, 5000);
            }

            // User selection functionality
            document.querySelectorAll('.user-select-card').forEach(card => {
                card.addEventListener('click', function() {
                    const checkbox = this.querySelector('input[type="checkbox"]');
                    checkbox.checked = !checkbox.checked;
                    this.classList.toggle('active', checkbox.checked);
                });
            });

            // Back to top button functionality
            const backToTopBtn = document.getElementById('backToTopBtn');
            backToTopBtn.addEventListener('click', () => {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });

            // Show/hide back to top button based on scroll position
            window.addEventListener('scroll', () => {
                if (window.pageYOffset > 300) {
                    backToTopBtn.style.display = 'flex';
                } else {
                    backToTopBtn.style.display = 'flex'; // Always show it
                }
            });

            // Plans menu functionality
            const plansMenuBtn = document.getElementById('plansMenuBtn');
            const plansMenu = document.getElementById('plansMenu');

            plansMenuBtn.addEventListener('click', () => {
                plansMenu.classList.toggle('show');
            });

            // Close menu when clicking outside
            document.addEventListener('click', (event) => {
                if (!plansMenuBtn.contains(event.target) && !plansMenu.contains(event.target)) {
                    plansMenu.classList.remove('show');
                }
            });

            // Scroll to plan when menu item is clicked
            document.querySelectorAll('.plan-menu-item').forEach(item => {
                item.addEventListener('click', () => {
                    const planId = item.getAttribute('data-plan-id');
                    const planElement = document.getElementById(`plan-${planId}`);
                    if (planElement) {
                        // Close the menu
                        plansMenu.classList.remove('show');
                        
                        // Scroll to the plan
                        planElement.scrollIntoView({
                            behavior: 'smooth'
                        });

                        // Expand the plan if it's collapsed
                        const collapseElement = planElement.querySelector('.collapse');
                        if (collapseElement && !collapseElement.classList.contains('show')) {
                            const collapseInstance = new bootstrap.Collapse(collapseElement, {
                                toggle: true
                            });
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>