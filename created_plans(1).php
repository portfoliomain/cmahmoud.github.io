<?php
$host = "127.0.0.1:3306"; 
$user = "u397573888_nutrition"; 
$pass = "Eldiary@01154365122"; 
$db = "u397573888_nutrition";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$result = $conn->query("SELECT plan_name, plan, sections_json FROM ftraining ORDER BY id DESC");
$plans = [];

while ($row = $result->fetch_assoc()) {
  $sections = json_decode($row['sections_json'], true);
  $plans[] = [
    'plan_name' => $row['plan_name'],
    'plan' => $row['plan'],
    'sections' => $sections
  ];
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Created Plans</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
  <style>
    /* All previous styles remain exactly the same */
    .section-box {
      border: 1px solid #ccc;
      border-radius: 8px;
      padding: 15px;
      margin-bottom: 25px;
      background-color: #f8f9fa;
    }
    .exercise-img {
      width: 100%;
      border-radius: 8px;
      max-height: 200px;
      object-fit: cover;
    }
    .exercise-video {
      width: 100%;
      border-radius: 8px;
      max-height: 200px;
    }
    .plan-title {
      background-color: #0d6efd;
      color: white;
      padding: 15px;
      border-radius: 8px;
      margin-bottom: 20px;
    }
    .day-heading {
      background-color: #dee2e6;
      padding: 10px;
      font-weight: bold;
      border-radius: 5px;
      margin-bottom: 15px;
    }
    .exercise-details {
      background-color: #e9ecef;
      padding: 12px;
      border-radius: 6px;
      margin-top: 12px;
    }
    .detail-item {
      margin-bottom: 6px;
    }
    .plan-name-display {
      font-size: 1.8rem;
      font-weight: bold;
      margin-bottom: 5px;
    }
    .plan-subtitle {
      font-size: 1.2rem;
      opacity: 0.9;
    }
    .alternative-exercise {
      background-color: #e9f7ef;
      border-left: 4px solid #28a745;
      padding: 15px;
      margin-top: 15px;
      border-radius: 8px;
    }
    .alternative-label {
      font-weight: bold;
      color: #28a745;
      margin-bottom: 10px;
    }
    .alternative-details {
      background-color: #d4edda;
      padding: 10px;
      border-radius: 5px;
      margin-top: 10px;
    }
  </style>
</head>
<body class="p-4">

  <h1 class="mb-4 text-center">📋 Created Training Plans</h1>

  <?php if (empty($plans)): ?>
    <div class="alert alert-warning">No training plans found.</div>
  <?php else: ?>
    <?php foreach ($plans as $plan): ?>
      <div class="plan-title">
        <div class="plan-name-display"><?= htmlspecialchars($plan['plan']) ?></div>
        <?php if ($plan['plan_name'] !== $plan['plan']): ?>
          <div class="plan-subtitle"><?= htmlspecialchars($plan['plan_name']) ?></div>
        <?php endif; ?>
      </div>

      <?php foreach ($plan['sections'] as $section): ?>
        <div class="section-box">
          <div class="day-heading">
            Training Day Type: <?= htmlspecialchars(ucfirst($section['day_type'])) ?>
            <?php if (!empty($section['custom_day'])): ?>
              (<?= htmlspecialchars($section['custom_day']) ?>)
            <?php endif; ?>
          </div>
          <div class="row">
            <?php foreach ($section['exercises'] as $exercise): ?>
              <div class="col-md-4 mb-4">
                <div class="card h-100">
                  <?php if (isset($exercise['customImage'])): ?>
                    <img src="<?= htmlspecialchars($exercise['customImage']) ?>" class="exercise-img card-img-top" alt="<?= htmlspecialchars($exercise['name']) ?>">
                  <?php else: ?>
                    <img src="<?= htmlspecialchars($exercise['image']) ?>" class="exercise-img card-img-top" alt="<?= htmlspecialchars($exercise['name']) ?>">
                  <?php endif; ?>
                  
                  <div class="card-body">
                    <h5 class="card-title"><?= htmlspecialchars($exercise['name']) ?></h5>
                    
                    <div class="exercise-details">
                      <div class="detail-item"><strong>Sets:</strong> <?= htmlspecialchars($exercise['sets']) ?></div>
                      <div class="detail-item"><strong>Reps:</strong> <?= htmlspecialchars($exercise['reps']) ?></div>
                      <div class="detail-item"><strong>RPE:</strong> <?= htmlspecialchars($exercise['rpe']) ?></div>
                      <div class="detail-item"><strong>Rest:</strong> <?= htmlspecialchars($exercise['rest']) ?> min</div>
                      <?php if (!empty($exercise['technique'])): ?>
                        <div class="detail-item"><strong>Technique:</strong> <?= htmlspecialchars($exercise['technique']) ?></div>
                      <?php endif; ?>
                    </div>
                    
                    <?php if (isset($exercise['alternative'])): ?>
                      <div class="alternative-exercise">
                        <div class="alternative-label">
                          <i class="fas fa-exchange-alt"></i> Alternative Exercise
                        </div>
                        <h6><?= htmlspecialchars($exercise['alternative']['name']) ?></h6>
                        <?php if (isset($exercise['alternative']['customImage'])): ?>
                          <img src="<?= htmlspecialchars($exercise['alternative']['customImage']) ?>" class="exercise-img mt-2 mb-2" alt="<?= htmlspecialchars($exercise['alternative']['name']) ?>">
                        <?php else: ?>
                          <img src="<?= htmlspecialchars($exercise['alternative']['image']) ?>" class="exercise-img mt-2 mb-2" alt="<?= htmlspecialchars($exercise['alternative']['name']) ?>">
                        <?php endif; ?>
                        
                        <div class="alternative-details">
                          <div class="detail-item"><strong>Sets:</strong> <?= htmlspecialchars($exercise['alternative']['sets']) ?></div>
                          <div class="detail-item"><strong>Reps:</strong> <?= htmlspecialchars($exercise['alternative']['reps']) ?></div>
                          <div class="detail-item"><strong>RPE:</strong> <?= htmlspecialchars($exercise['alternative']['rpe']) ?></div>
                          <div class="detail-item"><strong>Rest:</strong> <?= htmlspecialchars($exercise['alternative']['rest']) ?> min</div>
                          <?php if (!empty($exercise['alternative']['technique'])): ?>
                            <div class="detail-item"><strong>Technique:</strong> <?= htmlspecialchars($exercise['alternative']['technique']) ?></div>
                          <?php endif; ?>
                        </div>
                        
                        <?php if (isset($exercise['alternative']['customVideo'])): ?>
                          <div class="mt-3">
                            <video controls class="exercise-video w-100">
                              <source src="<?= htmlspecialchars($exercise['alternative']['customVideo']) ?>" type="video/mp4">
                              Your browser does not support the video tag.
                            </video>
                          </div>
                        <?php endif; ?>
                      </div>
                    <?php endif; ?>
                    
                    <?php if (isset($exercise['customVideo'])): ?>
                      <div class="mt-3">
                        <video controls class="exercise-video w-100">
                          <source src="<?= htmlspecialchars($exercise['customVideo']) ?>" type="video/mp4">
                          Your browser does not support the video tag.
                        </video>
                      </div>
                    <?php endif; ?>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endforeach; ?>
    <?php endforeach; ?>
  <?php endif; ?>

</body>
</html>