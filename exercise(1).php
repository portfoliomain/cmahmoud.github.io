<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Create Gym Plan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"/>
  <style>
    .training-item {
      border: 1px solid #ddd;
      border-radius: 8px;
      padding: 15px;
      margin-bottom: 20px;
      transition: all 0.3s ease;
      height: 100%;
      position: relative;
    }
    .training-item.selected {
      background-color: #e8f5e9;
      border-color: #81c784;
    }
    .training-img {
      width: 100%;
      height: 150px;
      object-fit: cover;
      border-radius: 5px;
      margin-bottom: 10px;
    }
    .add-alternative-btn {
      display: flex;
      justify-content: center;
      margin-top: 15px;
      cursor: pointer;
    }
    .alternative-section-wrapper {
      display: none;
      width: 100%;
      padding: 30px 20px;
      background-color: #f0f8ff;
      border: 2px solid #007bff;
      border-radius: 8px;
      margin-top: 40px;
    }
    .section-divider {
      margin-top: 40px;
      margin-bottom: 20px;
      border-bottom: 2px solid #007bff;
      padding-bottom: 10px;
    }
    .alternative-entry {
      margin-top: 15px;
      padding: 10px;
      border: 1px dashed #ccc;
      border-radius: 6px;
      background-color: #f9f9f9;
    }
    .alternative-entry img {
      max-height: 80px;
      max-width: 80px;
      margin-right: 15px;
    }
    .alt-btns .btn {
      margin-left: 10px;
    }
    .plan-footer {
      margin-top: 40px;
      padding: 20px;
      background-color: #f8f9fa;
      border-radius: 8px;
    }
    .custom-item-form {
      border: 1px solid #28a745;
      border-radius: 8px;
      padding: 15px;
      margin-top: 15px;
      background-color: #f0fff4;
    }
    .custom-item-form h5 {
      color: #28a745;
      margin-bottom: 15px;
    }
    .floating-custom-btn {
      position: fixed;
      left: 20px;
      top: 50%;
      transform: translateY(-50%);
      z-index: 1000;
      cursor: pointer;
      background-color: #28a745;
      color: white;
      border-radius: 50%;
      width: 60px;
      height: 60px;
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 4px 8px rgba(0,0,0,0.2);
    }
    .custom-items-container {
      margin-top: 20px;
    }
  </style>
</head>
<body>
  <!-- Floating Custom Button -->
  <div class="floating-custom-btn" onclick="showCustomItemForm()">
    <i class="fas fa-plus fa-2x"></i>
  </div>

  <div class="container mt-4">
    <h1 class="text-center mb-4">Create Gym Plan</h1>

    <!-- Training Day Selection -->
    <div class="row mb-4">
      <div class="col-md-6">
        <div class="card">
          <div class="card-header"><h5>Training Day Type</h5></div>
          <div class="card-body">
            <select class="form-select" id="trainingDayType">
              <option value="" selected disabled>Select training day type</option>
              <option value="upper">Upper Body</option>
              <option value="lower">Lower Body</option>
              <option value="chest">Chest</option>
              <option value="triceps">Triceps</option>
              <option value="back">Back</option>
              <option value="biceps">Biceps</option>
              <option value="shoulders">Shoulders</option>
              <option value="push">Push</option>
              <option value="pull">Pull</option>
              <option value="legs">Legs</option>
              <option value="abs">Abs</option>
              <option value="cardio">Cardio</option>
            </select>
          </div>
        </div>
      </div>
      <div class="col-md-6">
        <div class="card">
          <div class="card-header"><h5>Custom Day Name</h5></div>
          <div class="card-body">
            <label for="customDayName" class="form-label">Another day?</label>
            <input type="text" class="form-control" id="customDayName" placeholder="Enter custom day name" />
          </div>
        </div>
      </div>
    </div>

    <!-- Exercise Filter -->
    <div class="row mb-4">
      <div class="col-12">
        <div class="card">
          <div class="card-header"><h5>Exercise Filter</h5></div>
          <div class="card-body">
            <select class="form-select" id="exerciseFilter">
              <option value="" selected disabled>Select exercise type</option>
              <option value="chest">Chest</option>
              <option value="triceps">Triceps</option>
              <option value="back">Back</option>
              <option value="biceps">Biceps</option>
              <option value="shoulders">Shoulders</option>
              <option value="legs">Legs</option>
              <option value="abs">Abs</option>
            </select>
          </div>
        </div>
      </div>
    </div>

    <!-- Exercises Section -->
    <div id="exercisesSection" style="display: none;">
      <div class="section-divider"><h4>Select Exercises</h4></div>
      <div class="row" id="exercisesContainer"></div>
    </div>

    <!-- Custom Items Container -->
    <div id="customItemsContainer" class="custom-items-container"></div>

    <!-- Alternative Section -->
    <div class="alternative-section-wrapper" id="alternativeSectionWrapper">
      <div class="section-divider"><h4>Alternative Exercises</h4></div>

      <div class="mb-3">
        <label for="alternativeExerciseFilter" class="form-label">Filter by Type</label>
        <select class="form-select" id="alternativeExerciseFilter">
          <option value="" selected disabled>Select type</option>
          <option value="chest">Chest</option>
          <option value="triceps">Triceps</option>
          <option value="back">Back</option>
          <option value="biceps">Biceps</option>
          <option value="shoulders">Shoulders</option>
          <option value="legs">Legs</option>
          <option value="abs">Abs</option>
        </select>
      </div>

      <div class="row" id="alternativeExercisesContainer"></div>
    </div>

    <!-- Plan Footer -->
    <div class="plan-footer">
      <div class="row align-items-center">
        <div class="col-md-6">
          <div class="form-group">
            <label for="planName" class="form-label">Plan Name:</label>
            <input type="text" class="form-control" id="planName" placeholder="Enter plan name" required>
          </div>
        </div>
        <div class="col-md-6 text-end">
          <button class="btn btn-primary btn-lg" id="createPlanBtn">Create Plan</button>
        </div>
      </div>
    </div>

    <!-- Templates -->
    <template id="exerciseTemplate">
      <div class="col-lg-4 col-md-6 mb-4">
        <div class="training-item">
          <img src="" class="training-img" alt="Exercise" />
          <h5 class="exercise-name"></h5>
          <button class="btn btn-primary btn-sm mb-3 video-btn">Video</button>

          <div class="mb-3">
            <label class="form-label">Exercise Video URL</label>
            <input type="text" class="form-control video-url-input" placeholder="Enter video URL">
          </div>
          
          <div class="mb-3">
            <label class="form-label">Or Upload Video File (max 50MB)</label>
            <input type="file" class="form-control video-file-input" accept="video/*">
          </div>

          <div class="row">
            <div class="col-6">
              <label class="form-label">SETS</label>
              <input type="number" class="form-control sets-input" min="1" value="3">
            </div>
            <div class="col-6">
              <label class="form-label">REPS</label>
              <input type="number" class="form-control reps-input" min="1" value="10">
            </div>
          </div>

          <div class="row mt-2">
            <div class="col-6">
              <label class="form-label">RPE</label>
              <input type="number" class="form-control rpe-input" min="1" max="10" value="7">
            </div>
            <div class="col-6">
              <label class="form-label">REST (min)</label>
              <input type="number" class="form-control rest-input" min="0" step="0.5" value="2">
            </div>
          </div>

          <div class="mt-2">
            <label class="form-label">TECHNIQUE</label>
            <input type="text" class="form-control technique-input" placeholder="e.g., Drop set">
          </div>

          <div class="add-alternative-btn" onclick="showAlternativeSection(this)">
            <div class="text-center">
              <label class="form-label">Alternative?</label><br/>
              <i class="fas fa-plus-circle fa-2x text-primary"></i>
            </div>
          </div>

          <button class="btn btn-success w-100 mt-2 select-btn" onclick="toggleSelectExercise(this)">Select</button>

          <div class="alternative-items mt-3"></div>
        </div>
      </div>
    </template>

    <template id="alternativeExerciseTemplate">
      <div class="col-lg-4 col-md-6 mb-4">
        <div class="training-item">
          <img src="" class="training-img" alt="Exercise"/>
          <h5 class="exercise-name"></h5>
          <button class="btn btn-primary btn-sm mb-3 video-btn">Video</button>

          <div class="mb-3">
            <label class="form-label">Exercise Video URL</label>
            <input type="text" class="form-control video-url-input" placeholder="Enter video URL">
          </div>
          
          <div class="mb-3">
            <label class="form-label">Or Upload Video File (max 50MB)</label>
            <input type="file" class="form-control video-file-input" accept="video/*">
          </div>

          <div class="row">
            <div class="col-6">
              <label class="form-label">SETS</label>
              <input type="number" class="form-control sets-input" min="1" value="3">
            </div>
            <div class="col-6">
              <label class="form-label">REPS</label>
              <input type="number" class="form-control reps-input" min="1" value="10">
            </div>
          </div>

          <div class="row mt-2">
            <div class="col-6">
              <label class="form-label">RPE</label>
              <input type="number" class="form-control rpe-input" min="1" max="10" value="7">
            </div>
            <div class="col-6">
              <label class="form-label">REST (min)</label>
              <input type="number" class="form-control rest-input" min="0" step="0.5" value="2">
            </div>
          </div>

          <div class="mt-2">
            <label class="form-label">TECHNIQUE</label>
            <input type="text" class="form-control technique-input" placeholder="e.g., Drop set">
          </div>

          <button class="btn btn-success w-100 mt-2 select-btn">Select Alternative</button>
        </div>
      </div>
    </template>

    <template id="customItemTemplate">
      <div class="col-lg-4 col-md-6 mb-4">
        <div class="training-item">
          <div class="custom-item-form">
            <h5>Custom Training Item</h5>
            
            <div class="mb-3">
              <label class="form-label">Exercise Category</label>
              <select class="form-control custom-category-input">
                <option value="" selected disabled>Select category</option>
                <option value="chest">Chest</option>
                <option value="triceps">Triceps</option>
                <option value="back">Back</option>
                <option value="biceps">Biceps</option>
                <option value="shoulders">Shoulders</option>
                <option value="legs">Legs</option>
                <option value="abs">Abs</option>
                <option value="cardio">Cardio</option>
                <option value="other">Other</option>
              </select>
            </div>
            
            <div class="mb-3">
              <label class="form-label">Exercise Image</label>
              <input type="file" class="form-control custom-image-input" accept="image/*,.gif">
            </div>
            
            <div class="mb-3">
              <label class="form-label">Exercise Name</label>
              <input type="text" class="form-control custom-name-input" placeholder="Enter exercise name">
            </div>

            <div class="mb-3">
              <label class="form-label">Exercise Video URL</label>
              <input type="text" class="form-control custom-video-url-input" placeholder="Enter video URL">
            </div>
            
            <div class="mb-3">
              <label class="form-label">Or Upload Video File (max 50MB)</label>
              <input type="file" class="form-control custom-video-file-input" accept="video/*">
            </div>
            
            <div class="row">
              <div class="col-6">
                <label class="form-label">SETS</label>
                <input type="number" class="form-control custom-sets-input" min="1" value="3">
              </div>
              <div class="col-6">
                <label class="form-label">REPS</label>
                <input type="number" class="form-control custom-reps-input" min="1" value="10">
              </div>
            </div>
            
            <div class="row mt-2">
              <div class="col-6">
                <label class="form-label">RPE</label>
                <input type="number" class="form-control custom-rpe-input" min="1" max="10" value="7">
              </div>
              <div class="col-6">
                <label class="form-label">REST (min)</label>
                <input type="number" class="form-control custom-rest-input" min="0" step="0.5" value="2">
              </div>
            </div>
            
            <div class="mt-2">
              <label class="form-label">TECHNIQUE</label>
              <input type="text" class="form-control custom-technique-input" placeholder="e.g., Drop set">
            </div>
            
            <div class="d-flex gap-2 mt-3">
              <div class="add-alternative-btn" onclick="showAlternativeSection(this)">
                <div class="text-center">
                  <label class="form-label">Alternative?</label><br/>
                  <i class="fas fa-plus-circle fa-2x text-primary"></i>
                </div>
              </div>
            </div>
            
            <button class="btn btn-success w-100 mt-2 custom-select-btn" onclick="toggleSelectExercise(this)">Select</button>
            
            <div class="alternative-items mt-3"></div>
          </div>
        </div>
      </div>
    </template>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const exerciseData = {
      chest: [
        { name: "Dumbbell Bench Press", video: "https://cdnl.iconscout.com/lottie/premium/thumb/man-doing-dumbbell-bench-press-exercise-for-chest-animation-download-in-lottie-json-gif-static-svg-file-formats--workout-men-gym-exercises-pack-fitness-animations-8798356.mp4?f=webm" },
        { name: "Incline Dumbbell Bench Press", video: "videos/Incline-Dumbbell-Bench-Press.mp4" },
        { name: "Dumbbell Pullover", video: "videos/Dumbbell-Pullover.mp4" },
        { name: "Weighted Dips", video: "videos/weighted-dips.mp4" },
        { name: "Incline Bench Press", video: "videos/Incline-Bench-Press.mp4" },
        { name: "Barbell Bench Press", video: "videos/Barbell-Bench-Press.mp4" },
        { name: "Standing Cable Fly", video: "videos/Standing-Cable-Fly.mp4" },
        { name: "Hammer Strength Bench Press", video: "videos/Hammer-Strength-Bench-Press.mp4" },
        { name: "Cable Iron Cross", video: "videos/Cable-Iron-Cross.mp4" },
        { name: "Decline Bench Press", video: "videos/Decline-Bench-Press.mp4" },
        { name: "Smith Machine Incline Bench Press", video: "videos/Smith-Machine-Incline-Bench-Press.mp4" },
        { name: "Weighted Chest Dip", video: "videos/Weighted-Chest-Dip.mp4" },
        { name: "Cable Chest Press", video: "videos/Standing-High-to-Low-Cable-Fly.mp4" },
        { name: "Single Arm Dumbbell Bench Press", video: "videos/Single-Arm-Dumbbell-Bench-Press.mp4" },
        { name: "Dumbbell Squeeze Press", video: "videos/Dumbbell-Squeeze-Press.mp4" },
        { name: "Chest Press Machine", video: "videos/Chest-Press-Machine.mp4" },
        { name: "Flat Bench Cable Flys", video: "videos/Flat-Bench-Cable-Flys.mp4" },
        { name: "One-Arm Chest Press standing", video: "videos/One-Arm-Chest-Press.mp4" },
        { name: "Barbell Bench Press Bar", video: "videos/Barbell-Bench-Press-Bar.mp4" },
        { name: "Cable Bent Over Crossover", video: "videos/Cable-Bent-Over-Crossover.mp4" },
        { name: "Cable Lying Reverse Fly", video: "videos/Cable-Lying-Reverse-Fly.mp4" }
      ],
      triceps: [
        { name: "Straight Bar Tricep Extension", video: "videos/Straight-Bar-Tricep.mp4" },
        { name: "Lying Dumbbell Extension", video: "videos/Lying-Dumbbell-Extension.mp4" },
        { name: "Seated Dumbbell Tricep Extension", video: "videos/Seated-Dumbbell-Tricep.mp4" },
        { name: "Rope Tricep Extension", video: "videos/Rope-Tricep-Extension.mp4" },
        { name: "EZ Bar Skullcrusher", video: "videos/EZBar-Skullcrusher.mp4" },
        { name: "Dumbbell Floor Press", video: "videos/Dumbbell-Floor-Press.mp4" },
        { name: "Tricep Dip", video: "videos/Tricep-Dip.mp4" },
        { name: "Bent Over Dumbbell Tricep Kickback", video: "videos/BentOver-Dumbbell-Tricep-Kickback.mp4" },
        { name: "Lying Barbell Tricep Extension (Skull Crusher)", video: "videos/Lying-Barbell-Tricep-Extension.mp4" },
        { name: "Two Arm Standing Dumbbell Extension", video: "videos/TwoArm-Standing-Dumbbell.mp4" },
        { name: "French Press", video: "" },
        { name: "Close Grip Bench Press", video: "videos/Close-Grip-Bench-Press.mp4" },
        { name: "Dumbbell Tricep Kickback", video: "videos/Dumbbell-Tricep-Kickback.mp4" },
        { name: "Weighted Tricep Dips", video: "videos/Weighted-Tricep-Dips.mp4" },
        { name: "One-Arm Standing Dumbbell Extension", video: "videos/OneArm-Standing-Dumbbell.mp4" },
        { name: "One-Arm Seated Dumbbell Extension", video: "videos/One-Arm-Seated-Dumbbell.mp4" },
        { name: "Standing Overhead EZ Bar Tricep Extension", video: "videos/Standing-Overhead.mp4" },
        { name: "Reverse Grip Cable Tricep Extension", video: "videos/Reverse-Grip-Cable.mp4" },
        { name: "Standing Low Pulley Overhead Tricep Extension(Rope Extension)", video: "videos/Standing-Low-Pulley-Overhead.mp4" },
        { name: "High Pulley Overhead Tricep Extension (rope extension)", video: "videos/High-Pulley-Overhead-Tricep.mp4" },
        { name: "One-Arm Cable Tricep Extension", video: "videos/One-Arm-Cable-Tricep.mp4" }
      ],
      back: [
        { name: "Deadlifts", video: "https://example.com/video5.mp4" },
        { name: "Pull Ups", video: "https://example.com/video6.mp4" }
      ],
      biceps: [
        { name: "Barbell Curl", video: "https://example.com/video7.mp4" },
        { name: "Hammer Curl", video: "https://example.com/video8.mp4" }
      ],
      shoulders: [
        { name: "Overhead Press", video: "https://example.com/video9.mp4" },
        { name: "Lateral Raises", video: "https://example.com/video10.mp4" }
      ],
      legs: [
        { name: "Squats", video: "https://example.com/video11.mp4" },
        { name: "Leg Press", video: "https://example.com/video12.mp4" }
      ],
      abs: [
        { name: "Plank", video: "https://example.com/video13.mp4" },
        { name: "Russian Twists", video: "https://example.com/video14.mp4" }
      ]
    };

    let currentOriginalItem = null;
    let editingAlternative = null;
    let isEditingMode = false;
    let currentExerciseType = null;
    const MAX_VIDEO_SIZE = 50 * 1024 * 1024; // 50MB

    // Store selected exercises with their complete data
    let selectedExercises = [];

    document.getElementById('exerciseFilter').addEventListener('change', function () {
      const type = this.value;
      currentExerciseType = type;
      loadExercises(type);
      document.getElementById('exercisesSection').style.display = 'block';
    });

    document.getElementById('alternativeExerciseFilter').addEventListener('change', function () {
      const type = this.value;
      currentExerciseType = type;
      loadAlternatives(type);
      document.getElementById('alternativeSectionWrapper').style.display = 'block';
    });

    function loadExercises(type) {
      const container = document.getElementById('exercisesContainer');
      container.innerHTML = '';
      exerciseData[type]?.forEach(ex => {
        const col = document.getElementById('exerciseTemplate').content.cloneNode(true);
        col.querySelector('.exercise-name').textContent = ex.name;
        
        // Replace image with video
        const imgElement = col.querySelector('.training-img');
        imgElement.replaceWith(createVideoElement(ex.video));
        
        // Remove the video button
        const videoBtn = col.querySelector('.video-btn');
        if (videoBtn) {
          videoBtn.remove();
        }
        
        const videoUrlInput = col.querySelector('.video-url-input');
        if (videoUrlInput) {
          videoUrlInput.value = '';
        }
        
        // Check if this exercise is selected
        const isSelected = selectedExercises.some(se => se.name === ex.name && se.category === type);
        if (isSelected) {
          col.querySelector('.training-item').classList.add('selected');
          col.querySelector('.select-btn').textContent = 'Selected';
        }
        
        // Add click handler that stores all exercise data
        const selectBtn = col.querySelector('.select-btn');
        selectBtn.onclick = function() {
          toggleSelectExercise(this, ex, type);
        };
        
        container.appendChild(col);
      });
    }

    function createVideoElement(videoSrc) {
      const videoContainer = document.createElement('div');
      videoContainer.className = 'video-container';
      videoContainer.innerHTML = `
        <video class="training-video" autoplay muted loop playsinline>
          <source src="${videoSrc}" type="video/mp4">
          Your browser does not support the video tag.
        </video>
      `;
      return videoContainer;
    }

    function toggleSelectExercise(btn, exercise = {}, category = '') {
      const item = btn.closest('.training-item');
      const exerciseName = exercise?.name || item.querySelector('.exercise-name')?.textContent || 
                          item.querySelector('.custom-name-input')?.value || 'Unnamed Exercise';
      
      // Get all exercise data from the form
      const sets = item.querySelector('.sets-input')?.value || 
                 item.querySelector('.custom-sets-input')?.value || 0;
      const reps = item.querySelector('.reps-input')?.value || 
                 item.querySelector('.custom-reps-input')?.value || 0;
      const rpe = item.querySelector('.rpe-input')?.value || 
                 item.querySelector('.custom-rpe-input')?.value || 0;
      const rest = item.querySelector('.rest-input')?.value || 
                 item.querySelector('.custom-rest-input')?.value || "";
      const technique = item.querySelector('.technique-input')?.value || 
                      item.querySelector('.custom-technique-input')?.value || "";
      const videoUrl = item.querySelector('.video-url-input')?.value || 
                     item.querySelector('.custom-video-url-input')?.value || "";
      const videoFile = item.querySelector('.video-file-input')?.files[0] || 
                       item.querySelector('.custom-video-file-input')?.files[0];
      
      const exerciseData = {
        name: exerciseName,
        category: category || item.querySelector('.custom-category-input')?.value || "",
        video: exercise.video || videoUrl,
        sets: sets,
        reps: reps,
        rpe: rpe,
        rest: rest,
        technique: technique,
        videoUrl: videoUrl,
        videoFile: videoFile,
        alternatives: [],
        is_custom: item.classList.contains('custom-item-form')
      };

      if (item.classList.contains('selected')) {
        item.classList.remove('selected');
        btn.textContent = 'Select';
        // Remove from selectedExercises
        selectedExercises = selectedExercises.filter(ex => !(ex.name === exerciseName && ex.category === category));
      } else {
        item.classList.add('selected');
        btn.textContent = 'Selected';
        // Add to selectedExercises or update existing
        const existingIndex = selectedExercises.findIndex(ex => ex.name === exerciseName && ex.category === category);
        if (existingIndex >= 0) {
          selectedExercises[existingIndex] = exerciseData;
        } else {
          selectedExercises.push(exerciseData);
        }
      }
    }

    function showAlternativeSection(button) {
      currentOriginalItem = button.closest('.training-item');
      document.getElementById('alternativeSectionWrapper').style.display = 'block';
      document.getElementById('alternativeSectionWrapper').scrollIntoView({ behavior: 'smooth' });
    }

    function showCustomItemForm() {
      const container = document.getElementById('customItemsContainer');
      const customForm = document.getElementById('customItemTemplate').content.cloneNode(true);
      container.appendChild(customForm);
      container.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    function loadAlternatives(type, specificExercise = null) {
      const container = document.getElementById('alternativeExercisesContainer');
      container.innerHTML = '';
      
      if (specificExercise) {
        const template = document.getElementById('alternativeExerciseTemplate').content.cloneNode(true);
        const renderedCol = template.querySelector('.col-lg-4').cloneNode(true);

        renderedCol.querySelector('.exercise-name').textContent = specificExercise.name;
        renderedCol.querySelector('.training-img').replaceWith(createVideoElement(specificExercise.video));
        
        const videoBtn = renderedCol.querySelector('.video-btn');
        if (videoBtn) {
          videoBtn.remove();
        }

        const selectBtn = renderedCol.querySelector('.select-btn');
        if (selectBtn) {
          selectBtn.onclick = function () {
            updateAlternativeItem(specificExercise, renderedCol);
          };
        }

        container.appendChild(renderedCol);
      } else {
        exerciseData[type]?.forEach(ex => {
          const template = document.getElementById('alternativeExerciseTemplate').content.cloneNode(true);
          const renderedCol = template.querySelector('.col-lg-4').cloneNode(true);

          renderedCol.querySelector('.exercise-name').textContent = ex.name;
          renderedCol.querySelector('.training-img').replaceWith(createVideoElement(ex.video));
          
          const videoBtn = renderedCol.querySelector('.video-btn');
          if (videoBtn) {
            videoBtn.remove();
          }

          const selectBtn = renderedCol.querySelector('.select-btn');
          if (selectBtn) {
            selectBtn.onclick = function () {
              addAlternativeItem(ex, renderedCol);
            };
          }

          container.appendChild(renderedCol);
        });
      }
    }

    function addAlternativeItem(ex, cardElement) {
      if (!currentOriginalItem) return;

      const sets = cardElement.querySelector('.sets-input')?.value || "0";
      const reps = cardElement.querySelector('.reps-input')?.value || "0";
      const rpe = cardElement.querySelector('.rpe-input')?.value || "0";
      const rest = cardElement.querySelector('.rest-input')?.value || "";
      const technique = cardElement.querySelector('.technique-input')?.value || "";
      const videoUrl = cardElement.querySelector('.video-url-input')?.value || "";
      const videoFile = cardElement.querySelector('.video-file-input')?.files[0];

      let videoPath = videoUrl || ex.video || '';
      if (videoFile) {
          if (videoFile.size > MAX_VIDEO_SIZE) {
              alert('Video file is too large. Maximum size is 50MB.');
              return;
          }
          videoPath = 'pending-upload';
      }

      const wrapper = document.createElement('div');
      wrapper.className = 'alternative-entry d-flex align-items-center justify-content-between';
      wrapper.dataset.exerciseName = ex.name;
      wrapper.dataset.video = videoPath;
      wrapper.dataset.sets = sets;
      wrapper.dataset.reps = reps;
      wrapper.dataset.rpe = rpe;
      wrapper.dataset.rest = rest;
      wrapper.dataset.technique = technique;
      
      const info = document.createElement('div');
      info.className = 'd-flex align-items-center';
      info.innerHTML = `
          <div class="video-container me-2" style="width:80px;height:80px;">
            <video autoplay muted loop playsinline style="width:100%;height:100%;object-fit:cover;">
              <source src="${ex.video}" type="video/mp4">
            </video>
          </div>
          <div>
              <strong>${ex.name}</strong><br>
              <small>Sets: ${sets}, Reps: ${reps}, RPE: ${rpe}</small><br>
              <small>Rest: ${rest}, Technique: ${technique}</small>
          </div>
      `;

      const buttons = document.createElement('div');
      buttons.className = 'alt-btns';
      buttons.innerHTML = `
          <button class="btn btn-sm btn-warning" onclick="editAlternative(this)">Edit</button>
          <button class="btn btn-sm btn-danger" onclick="deleteAlternative(this)">Delete</button>
      `;

      wrapper.appendChild(info);
      wrapper.appendChild(buttons);
      currentOriginalItem.querySelector('.alternative-items').appendChild(wrapper);
      
      if (videoFile) {
          wrapper._videoFile = videoFile;
      }
      
      // Find the parent exercise in selectedExercises and add this alternative
      const parentExerciseName = currentOriginalItem.querySelector('.exercise-name').textContent;
      const parentExercise = selectedExercises.find(ex => ex.name === parentExerciseName);
      if (parentExercise) {
        parentExercise.alternatives.push({
          name: ex.name,
          video: videoPath,
          sets: sets,
          reps: reps,
          rpe: rpe,
          rest: rest,
          technique: technique,
          videoFile: videoFile || null,
          is_alternative: 1
        });
      }
      
      window.scrollTo({ top: currentOriginalItem.offsetTop - 50, behavior: 'smooth' });
    }

    function showVideoPreview(button) {
      const wrapper = button.closest('.alternative-entry');
      const videoUrl = wrapper.dataset.video;
      const hasVideoFile = wrapper.dataset.videoFile === 'pending-upload';
      
      if (hasVideoFile && wrapper._videoFile) {
        showVideo(URL.createObjectURL(wrapper._videoFile));
      } else if (videoUrl) {
        showVideo(videoUrl);
      }
    }

    function updateAlternativeItem(ex, cardElement) {
      if (!editingAlternative) return;

      const sets = cardElement.querySelector('.sets-input')?.value || "0";
      const reps = cardElement.querySelector('.reps-input')?.value || "0";
      const rpe = cardElement.querySelector('.rpe-input')?.value || "0";
      const rest = cardElement.querySelector('.rest-input')?.value || "";
      const technique = cardElement.querySelector('.technique-input')?.value || "";
      const videoUrl = cardElement.querySelector('.video-url-input')?.value || "";
      const videoFile = cardElement.querySelector('.video-file-input')?.files[0];

      editingAlternative.dataset.exerciseName = ex.name;
      editingAlternative.dataset.video = videoUrl || '';
      editingAlternative.dataset.videoFile = videoFile ? 'pending-upload' : '';
      editingAlternative.dataset.sets = sets;
      editingAlternative.dataset.reps = reps;
      editingAlternative.dataset.rpe = rpe;
      editingAlternative.dataset.rest = rest;
      editingAlternative.dataset.technique = technique;

      const infoDiv = editingAlternative.querySelector('div:first-child');
      const buttonsDiv = editingAlternative.querySelector('.alt-btns');
      
      infoDiv.innerHTML = `
        <div class="video-container me-2" style="width:80px;height:80px;">
          <video autoplay muted loop playsinline style="width:100%;height:100%;object-fit:cover;">
            <source src="${ex.video}" type="video/mp4">
          </video>
        </div>
        <div>
          <strong>${ex.name}</strong><br>
          <small>Sets: ${sets}, Reps: ${reps}, RPE: ${rpe}</small><br>
          <small>Rest: ${rest}, Technique: ${technique}</small>
        </div>
      `;

      buttonsDiv.innerHTML = `
        <button class="btn btn-sm btn-warning" onclick="editAlternative(this)">Edit</button>
        <button class="btn btn-sm btn-danger" onclick="deleteAlternative(this)">Delete</button>
      `;

      if (videoFile) {
        editingAlternative._videoFile = videoFile;
      } else {
        delete editingAlternative._videoFile;
      }

      // Update the alternative in selectedExercises
      const parentExerciseName = currentOriginalItem.querySelector('.exercise-name').textContent;
      const parentExercise = selectedExercises.find(ex => ex.name === parentExerciseName);
      if (parentExercise) {
        const altIndex = parentExercise.alternatives.findIndex(alt => 
          alt.name === editingAlternative.dataset.originalName);
        
        if (altIndex >= 0) {
          parentExercise.alternatives[altIndex] = {
            name: ex.name,
            video: videoUrl || '',
            sets: sets,
            reps: reps,
            rpe: rpe,
            rest: rest,
            technique: technique,
            videoFile: videoFile || null,
            is_alternative: 1
          };
        }
      }

      editingAlternative = null;
      isEditingMode = false;
      document.getElementById('alternativeSectionWrapper').style.display = 'none';
    }

    function deleteAlternative(btn) {
      const alternativeEntry = btn.closest('.alternative-entry');
      const exerciseName = alternativeEntry.dataset.exerciseName;
      
      // Remove from selectedExercises
      const parentExerciseName = currentOriginalItem.querySelector('.exercise-name').textContent;
      const parentExercise = selectedExercises.find(ex => ex.name === parentExerciseName);
      if (parentExercise) {
        parentExercise.alternatives = parentExercise.alternatives.filter(
          alt => alt.name !== exerciseName
        );
      }
      
      alternativeEntry.remove();
    }

    function editAlternative(btn) {
      const alternativeEntry = btn.closest('.alternative-entry');
      editingAlternative = alternativeEntry;
      editingAlternative.dataset.originalName = alternativeEntry.dataset.exerciseName;
      isEditingMode = true;
      
      const exerciseName = alternativeEntry.dataset.exerciseName;
      const sets = alternativeEntry.dataset.sets;
      const reps = alternativeEntry.dataset.reps;
      const rpe = alternativeEntry.dataset.rpe;
      const rest = alternativeEntry.dataset.rest;
      const technique = alternativeEntry.dataset.technique;
      const video = alternativeEntry.dataset.video;

      let exercise = null;
      for (const exercises of Object.values(exerciseData)) {
        const found = exercises.find(ex => ex.name === exerciseName);
        if (found) {
          exercise = found;
          break;
        }
      }

      if (exercise) {
        document.getElementById('alternativeExerciseFilter').value = currentExerciseType;
        loadAlternatives(currentExerciseType, exercise);
        document.getElementById('alternativeSectionWrapper').style.display = 'block';

        setTimeout(() => {
          const altItem = document.querySelector('#alternativeExercisesContainer .training-item');
          if (altItem) {
            altItem.scrollIntoView({ behavior: 'smooth', block: 'center' });
            altItem.style.border = '3px solid #f39c12';
            setTimeout(() => {
              altItem.style.border = '';
            }, 2000);
            const setsInput = altItem.querySelector('.sets-input');
            const repsInput = altItem.querySelector('.reps-input');
            const rpeInput = altItem.querySelector('.rpe-input');
            const restInput = altItem.querySelector('.rest-input');
            const techniqueInput = altItem.querySelector('.technique-input');
            const videoUrlInput = altItem.querySelector('.video-url-input');
            
            if (setsInput) setsInput.value = sets;
            if (repsInput) repsInput.value = reps;
            if (rpeInput) rpeInput.value = rpe;
            if (restInput) restInput.value = rest;
            if (techniqueInput) techniqueInput.value = technique;
            if (videoUrlInput) videoUrlInput.value = video || '';
          }
        }, 200);
      }
    }

    function showVideo(videoSource) {
      if (!videoSource) {
        alert('No video available for this exercise');
        return;
      }

      const videoModal = document.createElement('div');
      videoModal.className = 'modal fade';
      videoModal.id = 'videoModal';
      videoModal.tabIndex = '-1';
      videoModal.innerHTML = `
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">Exercise Video</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <div class="ratio ratio-16x9">
                <video controls>
                  <source src="${videoSource}" type="video/mp4">
                  Your browser does not support the video tag.
                </video>
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
          </div>
        </div>
      `;

      document.body.appendChild(videoModal);
      const modal = new bootstrap.Modal(videoModal);
      modal.show();

      videoModal.addEventListener('hidden.bs.modal', function () {
        document.body.removeChild(videoModal);
        if (videoSource.startsWith('blob:')) {
          URL.revokeObjectURL(videoSource);
        }
      });
    }

    async function uploadFile(file, type) {
      if (file.size > MAX_VIDEO_SIZE && type === 'video') {
        alert('Video file is too large. Maximum size is 50MB.');
        return null;
      }

      const formData = new FormData();
      formData.append('file', file);
      formData.append('type', type);
      
      try {
        const response = await fetch('upload_file.php', {
          method: 'POST',
          body: formData
        });
        const result = await response.json();
        if (result.status === 'success') {
          return result.path;
        } else {
          alert(result.message);
          return null;
        }
      } catch (error) {
        console.error('Error uploading file:', error);
        return null;
      }
    }

    document.getElementById('createPlanBtn').addEventListener('click', async () => {
      const planName = document.getElementById('planName').value.trim();
      const trainingDay = document.getElementById('trainingDayType').value || document.getElementById('customDayName').value.trim();

      if (!planName || !trainingDay) {
        alert('Please enter plan name and training day.');
        return;
      }

      const plan = [];

      // Process regular selected exercises
      for (const ex of selectedExercises) {
        const exerciseData = {
          name: ex.name,
          video: ex.videoUrl || ex.video,
          category: ex.category,
          sets: ex.sets,
          reps: ex.reps,
          rpe: ex.rpe,
          rest: ex.rest,
          technique: ex.technique,
          alternatives: [],
          is_custom: ex.is_custom,
          is_alternative: 0 // Main exercise
        };

        // Handle alternatives if any
        for (const alt of ex.alternatives) {
          exerciseData.alternatives.push({
            name: alt.name,
            video: alt.video,
            sets: alt.sets,
            reps: alt.reps,
            rpe: alt.rpe,
            rest: alt.rest,
            technique: alt.technique,
            is_alternative: 1 // Alternative exercise
          });
        }

        plan.push(exerciseData);
      }

      // Process custom items (both main and alternatives)
      const customItems = document.querySelectorAll('.custom-item-form');
      for (const customForm of customItems) {
        const isAlternative = customForm.closest('.training-item').dataset.isAlternative === 'true';
        const parentItemId = customForm.closest('.training-item').dataset.parentItemId;
        
        const category = customForm.querySelector('.custom-category-input').value;
        const name = customForm.querySelector('.custom-name-input').value;
        const imageInput = customForm.querySelector('.custom-image-input');
        const videoUrlInput = customForm.querySelector('.custom-video-url-input');
        const videoFileInput = customForm.querySelector('.custom-video-file-input');
        
        let imagePath = 'https://i.imgur.com/XJQZzL0.jpg';
        if (imageInput.files.length > 0) {
          const uploadedPath = await uploadFile(imageInput.files[0], 'image');
          if (uploadedPath) {
            imagePath = uploadedPath;
          }
        }
        
        let videoPath = videoUrlInput?.value || '';
        if (videoFileInput?.files.length > 0) {
          const uploadedPath = await uploadFile(videoFileInput.files[0], 'video');
          if (uploadedPath) {
            videoPath = uploadedPath;
          }
        }
        
        const sets = customForm.querySelector('.custom-sets-input').value;
        const reps = customForm.querySelector('.custom-reps-input').value;
        const rpe = customForm.querySelector('.custom-rpe-input').value;
        const rest = customForm.querySelector('.custom-rest-input').value;
        const technique = customForm.querySelector('.custom-technique-input').value;

        const alternatives = [];
        customForm.querySelectorAll('.alternative-entry').forEach(alt => {
          alternatives.push({
            name: alt.dataset.exerciseName,
            video: alt.dataset.video,
            sets: alt.dataset.sets,
            reps: alt.dataset.reps,
            rpe: alt.dataset.rpe,
            rest: alt.dataset.rest,
            technique: alt.dataset.technique,
            videoFile: alt._videoFile || null,
            is_alternative: 1
          });
        });

        const customExercise = {
          name,
          video: videoPath,
          image: imagePath,
          category,
          sets,
          reps,
          rpe,
          rest,
          technique,
          alternatives,
          is_custom: true,
          is_alternative: isAlternative ? 1 : 0
        };

        if (isAlternative) {
          // Find the parent exercise and add this as an alternative
          const parentExercise = plan.find(ex => ex.name === parentItemId);
          if (parentExercise) {
            parentExercise.alternatives.push(customExercise);
          }
        } else {
          plan.push(customExercise);
        }
      }

      if (plan.length === 0) {
        alert("No exercises selected!");
        return;
      }

      // First upload all pending video files in alternatives
      for (const exercise of plan) {
        for (const alt of exercise.alternatives) {
          if (alt.videoFile) {
            const uploadedPath = await uploadFile(alt.videoFile, 'video');
            if (uploadedPath) {
              alt.video = uploadedPath;
            } else {
              alt.video = '';
            }
            delete alt.videoFile;
          }
        }
      }

      fetch('save_new_plan.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          plan_name: planName,
          day: trainingDay,
          exercises: plan
        })
      })
      .then(res => res.json())
      .then(response => {
        if (response.status === 'success') {
          alert('✅ Plan saved successfully!');
          window.location.href = 'new_plans.php';
        } else {
          alert('❌ Save failed: ' + response.message);
          console.error('Server Error:', response);
        }
      })
      .catch(err => {
        console.error('❌ Network Error:', err);
        alert('Network error saving plan');
      });
    });
  </script>
  <style>
    .training-video {
      width: 100%;
      height: 100%;
      object-fit: cover;
      border-radius: 5px;
      background-color: #f5f5f5;
      border: 1px solid #eee;
      max-width: 80%;
      margin: auto;
      display: table;
    }
    
    .video-container {
      position: relative;
      overflow: hidden;
    }
    
    .training-item {
      border: 1px solid #ddd;
      border-radius: 8px;
      padding: 15px;
      margin-bottom: 20px;
      transition: all 0.3s ease;
      height: 100%;
      position: relative;
    }
    
    .training-item.selected {
      background-color: #e8f5e9;
      border-color: #81c784;
    }
  </style>
</body>
</html>