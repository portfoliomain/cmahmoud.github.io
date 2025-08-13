<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/navbar.php';

?>

<br> <br>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Training Plan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <style>
    .scroll-to-filter-btn {
      position: fixed;
      left: 20px;
      bottom: 20px;
      z-index: 1000;
      padding: 10px 15px;
      background-color: #0d6efd;
      color: white;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      box-shadow: 0 2px 5px rgba(0,0,0,0.2);
      display: none;
      transition: all 0.3s ease;
    }
    .scroll-to-filter-btn:hover {
      background-color: #0b5ed7;
      transform: translateY(-2px);
    }
    .exercise-card {
      border: 1px solid #ccc;
      border-radius: 10px;
      padding: 15px;
      margin-bottom: 10px;
      transition: background-color 0.3s;
    }
    .exercise-card.selected {
      background-color: #d1e7dd;
    }
    .exercise-details {
      display: none;
      margin-top: 10px;
      padding: 10px;
      background-color: #f8f9fa;
      border-radius: 5px;
    }
    .selected .exercise-details,
    .selected-alternative .exercise-details,
    .selected-superset .exercise-details {
      display: block;
    }
    .submit-area {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-top: 20px;
      gap: 15px;
    }
    .plan-name-group {
      flex-grow: 1;
    }
    .button-group {
      display: flex;
      gap: 10px;
    }
    .add-alternative-btn,
    .add-superset-btn {
      cursor: pointer;
      margin-top: 10px;
      padding: 10px;
      border: 1px dashed #ccc;
      border-radius: 8px;
      transition: all 0.3s;
    }
    .add-alternative-btn:hover,
    .add-superset-btn:hover {
      background-color: #f0f0f0;
    }
    .alternative-section,
    .superset-section {
      display: none;
      width: 100%;
      margin-top: 15px;
      padding: 15px;
      background-color: #f0f8ff;
      border-radius: 8px;
      border: 1px solid #d1e7ff;
    }
    .alternative-exercise {
      background-color: #e9f7ef;
      border-left: 4px solid #28a745;
    }
    .superset-exercise {
      background-color: #e7e9fd;
      border-left: 4px solid #1a3a69;
    }
    .alternative-filter-row,
    .superset-filter-row {
      width: 100%;
      margin-top: 15px;
      padding: 15px;
      background-color: #f0f8ff;
      border-radius: 8px;
      border: 1px solid #d1e7ff;
    }
    .selected-alternative {
      background-color: #d4edda;
    }
    .selected-superset {
      background-color: #d4d7f5;
    }
    .floating-widget {
      position: fixed;
      right: 20px;
      bottom: 20px;
      z-index: 1000;
      background: white;
      border-radius: 10px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.2);
      width: 250px;
      max-height: 400px;
      overflow-y: auto;
      display: none;
    }
    .floating-widget-header {
      padding: 10px;
      background: #0d6efd;
      color: white;
      border-top-left-radius: 10px;
      border-top-right-radius: 10px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .floating-widget-body {
      padding: 10px;
    }
    .widget-toggle-btn {
      position: fixed;
      right: 20px;
      bottom: 20px;
      z-index: 1001;
      width: 50px;
      height: 50px;
      border-radius: 50%;
      background: #0d6efd;
      color: white;
      border: none;
      box-shadow: 0 2px 10px rgba(0,0,0,0.2);
      cursor: pointer;
    }
    .widget-section-item {
      padding: 8px;
      margin: 5px 0;
      border-bottom: 1px solid #eee;
      cursor: pointer;
    }
    .widget-section-item:hover {
      background: #f0f0f0;
    }
    .widget-day-type {
      font-weight: bold;
      color: #0d6efd;
    }
    .widget-exercise-filter {
      font-style: italic;
      color: #6c757d;
    }
    .search-container {
      display: flex;
      gap: 10px;
      margin-bottom: 15px;
    }
    .search-container .form-control {
      flex-grow: 1;
    }
    .search-container .btn {
      min-width: 100px;
    }
    .training-image {
      width: 100%;
      height: 100% !important;
      object-fit: contain !important;
    }
    .exercise-filter {
      position: static !important;
    }
    .exercise-filter + .dropdown-menu {
      inset: auto auto !important;
      top: 100% !important;
      bottom: auto !important;
      transform: none !important;
    }
  </style>
</head>
<body class="p-4">
  <div id="trainingContainer">
    <section id="training" class="border p-4 mb-4 rounded bg-light">
      <div class="row mb-3">
        <div class="col-md-6">
          <label class="form-label">Training Day Type (optional)</label>
          <select class="form-select day-type">
            <option value="" selected>Select training day type (optional)</option>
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
        <div class="col-md-6">
          <label class="form-label">Custom Day Name (optional)</label>
          <input type="text" class="form-control custom-day" placeholder="e.g. Strength Plan A">
        </div>
      </div>

      <div class="search-container">
        <div class="form-group" style="flex-grow: 1;">
          <label class="form-label">Search Exercises</label>
          <div class="input-group">
            <input type="text" class="form-control exercise-search" placeholder="Search by name or details...">
            <button class="btn btn-primary search-btn">Search</button>
            <button class="btn btn-outline-secondary clear-search-btn">Clear</button>
          </div>
        </div>
        <div class="form-group" style="flex-grow: 1;">
          <label class="form-label">Exercise Filter</label>
          <select class="form-select exercise-filter">
            <option value="" selected>Select exercise type</option>
            <option value="chest">Chest</option>
            <option value="abs">Abs</option>
            <option value="triceps">Triceps</option>
            <option value="back">Back</option>
            <option value="biceps">Biceps</option>
            <option value="calf">calf</option>
            <option value="calisthenics">calisthenics</option>
            <option value="cardio">cardio</option>
            <option value="erector">erector</option>
            <option value="forearm">forearm</option>
            <option value="forearm">full-body</option>
            <option value="hip">hip</option>
            <option value="leg">leg</option>
            <option value="neck">neck</option>
            <option value="shoulders">shoulders</option>
            <option value="trapezius">trapezius</option>
            <option value="triceps">triceps</option>
            <option value="yoga">yoga</option>
            <!-- 
           <option value="bodyweight">body weight</option>
           -->
       <option value="warmup">Warm Up</option>

          </select>
        </div>
      </div>

      <div class="exercise-list row"></div>
    </section>
  </div>

  <div class="submit-area">
    <div class="plan-name-group">
      <label class="form-label">Plan Name</label>
      <input type="text" class="form-control plan-name-input" placeholder="Enter plan name" required>
    </div>
    <div class="button-group">
      <button id="newDayBtn" class="btn btn-secondary">New Day</button>
      <button id="submitBtn" class="btn btn-success">Submit Plan</button>
    </div>
  </div>

  <button class="scroll-to-filter-btn">
    <i class="fas fa-arrow-down"></i> Scroll to Filter
  </button>

  <button class="widget-toggle-btn" id="widgetToggleBtn">
    <i class="fas fa-list"></i>
  </button>

  <div class="floating-widget" id="floatingWidget">
    <div class="floating-widget-header">
      <span>Navigation</span>
      <button id="closeWidgetBtn" style="background: none; border: none; color: white;"><i class="fas fa-times"></i></button>
    </div>
    <div class="floating-widget-body" id="widgetContent">
      <!-- Content will be populated dynamically -->
    </div>
  </div>
  
<script>
    const sectionSelections = new Map();
    const allAlternatives = new Map();
    const allSupersets = new Map();
    let currentSearchTerm = '';
    let currentFilterCategory = '';

    async function fetchExercises(category, searchTerm = '') {
      try {
        let url = `get_gymexercises.php`;
        const params = new URLSearchParams();
        
        if (category) params.append('category', category);
        if (searchTerm) params.append('search', searchTerm);
        
        if (params.toString()) url += `?${params.toString()}`;
        
        const response = await fetch(url);
        if (!response.ok) throw new Error(`Failed to fetch exercises. Status: ${response.status}`);
        return await response.json();
      } catch (error) {
        console.error('Error fetching exercises:', error);
        return [];
      }
    }

    function showAlternativeSection(btn) {
      const card = btn.closest('.exercise-card');
      const section = card.closest('section');
      const sectionId = section.id;
      const exerciseName = card.dataset.name;
      
      let alternativeFilter = section.querySelector('.alternative-filter-row');
      if (alternativeFilter) {
        alternativeFilter.remove();
        document.querySelector('.scroll-to-filter-btn').style.display = 'none';
        return;
      }

      alternativeFilter = document.createElement('div');
      alternativeFilter.className = 'alternative-filter-row';
      alternativeFilter.innerHTML = `
        <div class="mb-3">
          <label class="form-label">Alternative Exercise Filter</label>
          <select class="form-select alternative-exercise-filter">
            <option value="" selected>Select exercise type</option>
            <option value="chest">Chest</option>
            <option value="abs">Abs</option>
            <option value="triceps">Triceps</option>
            <option value="back">Back</option>
            <option value="biceps">Biceps</option>
            <option value="calf">Calf</option>
            <option value="calisthenics">Calisthenics</option>
            <option value="cardio">Cardio</option>
            <option value="erector">Erector</option>
            <option value="forearm">Forearm</option>
            <option value="full-body">Full Body</option>
            <option value="hip">Hip</option>
            <option value="leg">Leg</option>
            <option value="neck">Neck</option>
            <option value="shoulders">Shoulders</option>
            <option value="trapezius">Trapezius</option>
            <option value="triceps">Triceps</option>
            <option value="yoga">Yoga</option>
          </select>
        </div>
        <div class="alternative-exercise-list row"></div>
      `;

      section.appendChild(alternativeFilter);
      const category = card.dataset.category;
      alternativeFilter.querySelector('.alternative-exercise-filter').value = category;
      populateAlternativeExercises(alternativeFilter, category, card, sectionId, exerciseName);
      alternativeFilter.scrollIntoView({ behavior: 'smooth', block: 'start' });

      alternativeFilter.querySelector('.alternative-exercise-filter').addEventListener('change', function() {
        populateAlternativeExercises(alternativeFilter, this.value, card, sectionId, exerciseName);
      });
    }

    function showSupersetSection(btn) {
      const card = btn.closest('.exercise-card');
      const section = card.closest('section');
      const sectionId = section.id;
      const exerciseName = card.dataset.name;
      
      let supersetFilter = section.querySelector('.superset-filter-row');
      if (supersetFilter) {
        supersetFilter.remove();
        document.querySelector('.scroll-to-filter-btn').style.display = 'none';
        return;
      }

      supersetFilter = document.createElement('div');
      supersetFilter.className = 'superset-filter-row';
      supersetFilter.innerHTML = `
        <div class="mb-3">
          <label class="form-label">Superset Exercise Filter</label>
          <select class="form-select superset-exercise-filter">
            <option value="" selected>Select exercise type</option>
            <option value="chest">Chest</option>
            <option value="abs">Abs</option>
            <option value="triceps">Triceps</option>
            <option value="back">Back</option>
            <option value="biceps">Biceps</option>
            <option value="calf">Calf</option>
            <option value="calisthenics">Calisthenics</option>
            <option value="cardio">Cardio</option>
            <option value="erector">Erector</option>
            <option value="forearm">Forearm</option>
            <option value="full-body">Full Body</option>
            <option value="hip">Hip</option>
            <option value="leg">Leg</option>
            <option value="neck">Neck</option>
            <option value="shoulders">Shoulders</option>
            <option value="trapezius">Trapezius</option>
            <option value="triceps">Triceps</option>
            <option value="yoga">Yoga</option>
          </select>
        </div>
        <div class="superset-exercise-list row"></div>
      `;

      section.appendChild(supersetFilter);
      const category = card.dataset.category;
      supersetFilter.querySelector('.superset-exercise-filter').value = category;
      populateSupersetExercises(supersetFilter, category, card, sectionId, exerciseName);
      supersetFilter.scrollIntoView({ behavior: 'smooth', block: 'start' });

      supersetFilter.querySelector('.superset-exercise-filter').addEventListener('change', function() {
        populateSupersetExercises(supersetFilter, this.value, card, sectionId, exerciseName);
      });
    }

    async function populateAlternativeExercises(container, category, mainCard, sectionId, mainExerciseName) {
      const exerciseList = container.querySelector('.alternative-exercise-list');
      if (!exerciseList) return;
      
      exerciseList.innerHTML = '';
      
      const alternativesKey = `${sectionId}-${mainExerciseName}`;
      const currentAlternatives = allAlternatives.get(alternativesKey) || [];
      const exercises = await fetchExercises(category);
      
      exercises.forEach((ex) => {
        const col = document.createElement('div');
        col.className = 'col-md-4 mb-3';
        const isSelected = currentAlternatives.some(alt => alt.name === ex.name);
        const altData = isSelected ? currentAlternatives.find(alt => alt.name === ex.name) : null;
        
        const imageUrl = ex.image && ex.image.startsWith('http') ? ex.image : 
                        ex.image ? `https://fitnessprogramer.com/wp-content/uploads/${ex.image}` : 
                        'https://via.placeholder.com/150';
        
        col.innerHTML = `
          <div class="exercise-card alternative-exercise ${isSelected ? 'selected-alternative' : ''}" 
               data-name="${ex.name}" data-image="${imageUrl}" data-category="${ex.category}">
            <h5>${ex.name}</h5>
            <img src="${imageUrl}" alt="${ex.name}" class="img-fluid mb-2">
            <div class="exercise-details">
              <div class="mb-2">
                <label class="form-label">SET 1 ( المجموعة الاولي) </label>
                <input type="number" class="form-control alt-set1-input" min="1" value="${altData?.set1 || ''}">
                <div class="row mt-1">
                  <div class="col">
                    <label class="form-label small"> from ( من ) </label>
                    <input type="number" class="form-control alt-set1-from-input" min="1" value="${altData?.set1From || ''}">
                  </div>
                  <div class="col">
                    <label class="form-label small">to ( الي)</label>
                    <input type="number" class="form-control alt-set1-to-input" min="1" value="${altData?.set1To || ''}">
                  </div>
                </div>
              </div>
              <div class="mb-2">
                <label class="form-label">SET 2 ( المجموعة الثانية) </label>
                <input type="number" class="form-control alt-set2-input" min="1" value="${altData?.set2 || ''}">
                <div class="row mt-1">
                  <div class="col">
                    <label class="form-label small"> from ( من ) </label>
                    <input type="number" class="form-control alt-set2-from-input" min="1" value="${altData?.set2From || ''}">
                  </div>
                  <div class="col">
                    <label class="form-label small">to ( الي)</label>
                    <input type="number" class="form-control alt-set2-to-input" min="1" value="${altData?.set2To || ''}">
                  </div>
                </div>
              </div>
              <div class="mb-2">
                <label class="form-label">SET 3 ( المجموعة الثالثة) </label>
                <input type="number" class="form-control alt-set3-input" min="1" value="${altData?.set3 || ''}">
                <div class="row mt-1">
                  <div class="col">
                    <label class="form-label small"> from ( من ) </label>
                    <input type="number" class="form-control alt-set3-from-input" min="1" value="${altData?.set3From || ''}">
                  </div>
                  <div class="col">
                    <label class="form-label small">to ( الي)</label>
                    <input type="number" class="form-control alt-set3-to-input" min="1" value="${altData?.set3To || ''}">
                  </div>
                </div>
              </div>
              <div class="mb-2">
                <label class="form-label">SET 4 ( المجموعة الرابعة) </label>
                <input type="number" class="form-control alt-set4-input" min="1" value="${altData?.set4 || ''}">
                <div class="row mt-1">
                  <div class="col">
                    <label class="form-label small"> from ( من ) </label>
                    <input type="number" class="form-control alt-set4-from-input" min="1" value="${altData?.set4From || ''}">
                  </div>
                  <div class="col">
                    <label class="form-label small">to ( الي)</label>
                    <input type="number" class="form-control alt-set4-to-input" min="1" value="${altData?.set4To || ''}">
                  </div>
                </div>
              </div>
              <div class="mb-2">
                <label class="form-label">REST (الراحة بين كل مجموعة) </label>
                <input type="number" class="form-control alt-rest-input" min="0" step="0.5" value="${altData?.rest || ''}">
              </div>
              <div class="mb-2">
                <label class="form-label">TECHNIQUE (التكنيك)</label>
                <input type="text" class="form-control alt-technique-input" placeholder="e.g., Drop set" value="${altData?.technique || ''}">
              </div>
              <div class="mb-2">
                <label class="form-label">CUSTOM IMAGE (optional) (صورة مخصصة)</label>
                <input type="file" class="form-control alt-custom-image-input" accept="image/*">
              </div>
              <div class="mb-2">
                <label class="form-label">CUSTOM VIDEO (optional) (فيديو مخصص)</label>
                <div class="mb-2">
                  <label class="form-label small">Video Link (رابط الفيديو)</label>
                  <input type="text" class="form-control alt-video-link-input" placeholder="Enter video URL" value="${altData?.videoLink || ''}">
                </div>
                <div class="mb-2">
                  <label class="form-label small">Upload Video (رفع فيديو)</label>
                  <input type="file" class="form-control alt-video-upload-input" accept="video/*">
                </div>
              </div>
            </div>
            <button class="btn ${isSelected ? 'btn-success' : 'btn-outline-success'} select-alternative-btn w-100 mt-2">
              ${isSelected ? 'Selected as Alternative' : 'Select as Alternative'}
            </button>
          </div>
        `;
        exerciseList.appendChild(col);

        const altCard = col.querySelector('.exercise-card');
        if (!altCard) return;
        
        const inputs = [
          'alt-set1-input', 'alt-set2-input', 'alt-set3-input', 'alt-set4-input',
          'alt-set1-from-input', 'alt-set1-to-input', 'alt-set2-from-input', 'alt-set2-to-input',
          'alt-set3-from-input', 'alt-set3-to-input', 'alt-set4-from-input', 'alt-set4-to-input',
          'alt-rest-input', 'alt-technique-input', 'alt-custom-image-input',
          'alt-video-link-input', 'alt-video-upload-input'
        ];
        
        inputs.forEach(cls => {
          const input = altCard.querySelector(`.${cls}`);
          if (input) {
            input.addEventListener('change', function() {
              if (altCard.classList.contains('selected-alternative')) {
                updateAlternativeData(mainCard, altCard, sectionId, mainExerciseName);
              }
            });
          }
        });

        const selectBtn = altCard.querySelector('.select-alternative-btn');
        if (selectBtn) {
          selectBtn.addEventListener('click', function() {
            const isSelected = altCard.classList.toggle('selected-alternative');
            
            if (isSelected) {
              this.classList.remove('btn-outline-success');
              this.classList.add('btn-success');
              this.textContent = 'Selected as Alternative';
              updateAlternativeData(mainCard, altCard, sectionId, mainExerciseName);
            } else {
              this.classList.remove('btn-success');
              this.classList.add('btn-outline-success');
              this.textContent = 'Select as Alternative';
              removeAlternative(mainCard, altCard, sectionId, mainExerciseName);
            }
          });
        }
      });

      updateMainCardAlternativeButton(mainCard, sectionId, mainExerciseName);
    }

    async function populateSupersetExercises(container, category, mainCard, sectionId, mainExerciseName) {
      const exerciseList = container.querySelector('.superset-exercise-list');
      if (!exerciseList) return;
      
      exerciseList.innerHTML = '';
      
      const supersetsKey = `${sectionId}-${mainExerciseName}`;
      const currentSupersets = allSupersets.get(supersetsKey) || [];
      const exercises = await fetchExercises(category);
      
      exercises.forEach((ex) => {
        const col = document.createElement('div');
        col.className = 'col-md-4 mb-3';
        const isSelected = currentSupersets.some(sup => sup.name === ex.name);
        const supData = isSelected ? currentSupersets.find(sup => sup.name === ex.name) : null;
        
        const imageUrl = ex.image && ex.image.startsWith('http') ? ex.image : 
                        ex.image ? `https://fitnessprogramer.com/wp-content/uploads/${ex.image}` : 
                        'https://via.placeholder.com/150';
        
        col.innerHTML = `
          <div class="exercise-card superset-exercise ${isSelected ? 'selected-superset' : ''}" 
               data-name="${ex.name}" data-image="${imageUrl}" data-category="${ex.category}">
            <h5>${ex.name}</h5>
            <img src="${imageUrl}" alt="${ex.name}" class="img-fluid mb-2">
            <div class="exercise-details">
              <div class="mb-2">
                <label class="form-label">SET 1 ( المجموعة الاولي) </label>
                <input type="number" class="form-control sup-set1-input" min="1" value="${supData?.set1 || ''}">
                <div class="row mt-1">
                  <div class="col">
                    <label class="form-label small"> from ( من ) </label>
                    <input type="number" class="form-control sup-set1-from-input" min="1" value="${supData?.set1From || ''}">
                  </div>
                  <div class="col">
                    <label class="form-label small">to ( الي)</label>
                    <input type="number" class="form-control sup-set1-to-input" min="1" value="${supData?.set1To || ''}">
                  </div>
                </div>
              </div>
              <div class="mb-2">
                <label class="form-label">SET 2 ( المجموعة الثانية) </label>
                <input type="number" class="form-control sup-set2-input" min="1" value="${supData?.set2 || ''}">
                <div class="row mt-1">
                  <div class="col">
                    <label class="form-label small"> from ( من ) </label>
                    <input type="number" class="form-control sup-set2-from-input" min="1" value="${supData?.set2From || ''}">
                  </div>
                  <div class="col">
                    <label class="form-label small">to ( الي)</label>
                    <input type="number" class="form-control sup-set2-to-input" min="1" value="${supData?.set2To || ''}">
                  </div>
                </div>
              </div>
              <div class="mb-2">
                <label class="form-label">SET 3 ( المجموعة الثالثة) </label>
                <input type="number" class="form-control sup-set3-input" min="1" value="${supData?.set3 || ''}">
                <div class="row mt-1">
                  <div class="col">
                    <label class="form-label small"> from ( من ) </label>
                    <input type="number" class="form-control sup-set3-from-input" min="1" value="${supData?.set3From || ''}">
                  </div>
                  <div class="col">
                    <label class="form-label small">to ( الي)</label>
                    <input type="number" class="form-control sup-set3-to-input" min="1" value="${supData?.set3To || ''}">
                  </div>
                </div>
              </div>
              <div class="mb-2">
                <label class="form-label">SET 4 ( المجموعة الرابعة) </label>
                <input type="number" class="form-control sup-set4-input" min="1" value="${supData?.set4 || ''}">
                <div class="row mt-1">
                  <div class="col">
                    <label class="form-label small"> from ( من ) </label>
                    <input type="number" class="form-control sup-set4-from-input" min="1" value="${supData?.set4From || ''}">
                  </div>
                  <div class="col">
                    <label class="form-label small">to ( الي)</label>
                    <input type="number" class="form-control sup-set4-to-input" min="1" value="${supData?.set4To || ''}">
                  </div>
                </div>
              </div>
              <div class="mb-2">
                <label class="form-label">REST (الراحة بين كل مجموعة) </label>
                <input type="number" class="form-control sup-rest-input" min="0" step="0.5" value="${supData?.rest || ''}">
              </div>
              <div class="mb-2">
                <label class="form-label">TECHNIQUE (التكنيك)</label>
                <input type="text" class="form-control sup-technique-input" placeholder="e.g., Drop set" value="${supData?.technique || ''}">
              </div>
              <div class="mb-2">
                <label class="form-label">CUSTOM IMAGE (optional) (صورة مخصصة)</label>
                <input type="file" class="form-control sup-custom-image-input" accept="image/*">
              </div>
              <div class="mb-2">
                <label class="form-label">CUSTOM VIDEO (optional) (فيديو مخصص)</label>
                <div class="mb-2">
                  <label class="form-label small">Video Link (رابط الفيديو)</label>
                  <input type="text" class="form-control sup-video-link-input" placeholder="Enter video URL" value="${supData?.videoLink || ''}">
                </div>
                <div class="mb-2">
                  <label class="form-label small">Upload Video (رفع فيديو)</label>
                  <input type="file" class="form-control sup-video-upload-input" accept="video/*">
                </div>
              </div>
            </div>
            <button class="btn ${isSelected ? 'btn-primary' : 'btn-outline-primary'} select-superset-btn w-100 mt-2">
              ${isSelected ? 'Selected as Superset' : 'Select as Superset'}
            </button>
          </div>
        `;
        exerciseList.appendChild(col);

        const supCard = col.querySelector('.exercise-card');
        if (!supCard) return;
        
        const inputs = [
          'sup-set1-input', 'sup-set2-input', 'sup-set3-input', 'sup-set4-input',
          'sup-set1-from-input', 'sup-set1-to-input', 'sup-set2-from-input', 'sup-set2-to-input',
          'sup-set3-from-input', 'sup-set3-to-input', 'sup-set4-from-input', 'sup-set4-to-input',
          'sup-rest-input', 'sup-technique-input', 'sup-custom-image-input',
          'sup-video-link-input', 'sup-video-upload-input'
        ];
        
        inputs.forEach(cls => {
          const input = supCard.querySelector(`.${cls}`);
          if (input) {
            input.addEventListener('change', function() {
              if (supCard.classList.contains('selected-superset')) {
                updateSupersetData(mainCard, supCard, sectionId, mainExerciseName);
              }
            });
          }
        });

        const selectBtn = supCard.querySelector('.select-superset-btn');
        if (selectBtn) {
          selectBtn.addEventListener('click', function() {
            const isSelected = supCard.classList.toggle('selected-superset');
            
            if (isSelected) {
              this.classList.remove('btn-outline-primary');
              this.classList.add('btn-primary');
              this.textContent = 'Selected as Superset';
              updateSupersetData(mainCard, supCard, sectionId, mainExerciseName);
            } else {
              this.classList.remove('btn-primary');
              this.classList.add('btn-outline-primary');
              this.textContent = 'Select as Superset';
              removeSuperset(mainCard, supCard, sectionId, mainExerciseName);
            }
          });
        }
      });

      updateMainCardSupersetButton(mainCard, sectionId, mainExerciseName);
    }

    function updateAlternativeData(mainCard, altCard, sectionId, mainExerciseName) {
      const alternativesKey = `${sectionId}-${mainExerciseName}`;
      const altData = {
        name: altCard.dataset.name,
        image: altCard.dataset.image,
        set1: altCard.querySelector('.alt-set1-input').value,
        set1From: altCard.querySelector('.alt-set1-from-input').value,
        set1To: altCard.querySelector('.alt-set1-to-input').value,
        set2: altCard.querySelector('.alt-set2-input').value,
        set2From: altCard.querySelector('.alt-set2-from-input').value,
        set2To: altCard.querySelector('.alt-set2-to-input').value,
        set3: altCard.querySelector('.alt-set3-input').value,
        set3From: altCard.querySelector('.alt-set3-from-input').value,
        set3To: altCard.querySelector('.alt-set3-to-input').value,
        set4: altCard.querySelector('.alt-set4-input').value,
        set4From: altCard.querySelector('.alt-set4-from-input').value,
        set4To: altCard.querySelector('.alt-set4-to-input').value,
        rest: altCard.querySelector('.alt-rest-input').value,
        technique: altCard.querySelector('.alt-technique-input').value,
        videoLink: altCard.querySelector('.alt-video-link-input').value,
        uploadedVideo: ''
      };

      const customImageInput = altCard.querySelector('.alt-custom-image-input');
      if (customImageInput?.files?.length > 0) {
        altData.customImage = URL.createObjectURL(customImageInput.files[0]);
      }

      const videoUploadInput = altCard.querySelector('.alt-video-upload-input');
      if (videoUploadInput?.files?.length > 0) {
        const videoFile = videoUploadInput.files[0];
        const videoPath = 'videos/' + Date.now() + '_' + videoFile.name;
        altData.uploadedVideo = videoPath;
      }

      const currentAlternatives = allAlternatives.get(alternativesKey) || [];
      const existingIndex = currentAlternatives.findIndex(alt => alt.name === altData.name);
      
      if (existingIndex >= 0) {
        currentAlternatives[existingIndex] = altData;
      } else {
        currentAlternatives.push(altData);
      }
      
      allAlternatives.set(alternativesKey, currentAlternatives);
      updateMainCardAlternativeButton(mainCard, sectionId, mainExerciseName);
    }

    function updateSupersetData(mainCard, supCard, sectionId, mainExerciseName) {
      const supersetsKey = `${sectionId}-${mainExerciseName}`;
      const supData = {
        name: supCard.dataset.name,
        image: supCard.dataset.image,
        set1: supCard.querySelector('.sup-set1-input').value,
        set1From: supCard.querySelector('.sup-set1-from-input').value,
        set1To: supCard.querySelector('.sup-set1-to-input').value,
        set2: supCard.querySelector('.sup-set2-input').value,
        set2From: supCard.querySelector('.sup-set2-from-input').value,
        set2To: supCard.querySelector('.sup-set2-to-input').value,
        set3: supCard.querySelector('.sup-set3-input').value,
        set3From: supCard.querySelector('.sup-set3-from-input').value,
        set3To: supCard.querySelector('.sup-set3-to-input').value,
        set4: supCard.querySelector('.sup-set4-input').value,
        set4From: supCard.querySelector('.sup-set4-from-input').value,
        set4To: supCard.querySelector('.sup-set4-to-input').value,
        rest: supCard.querySelector('.sup-rest-input').value,
        technique: supCard.querySelector('.sup-technique-input').value,
        videoLink: supCard.querySelector('.sup-video-link-input').value,
        uploadedVideo: ''
      };

      const customImageInput = supCard.querySelector('.sup-custom-image-input');
      if (customImageInput?.files?.length > 0) {
        supData.customImage = URL.createObjectURL(customImageInput.files[0]);
      }

      const videoUploadInput = supCard.querySelector('.sup-video-upload-input');
      if (videoUploadInput?.files?.length > 0) {
        const videoFile = videoUploadInput.files[0];
        const videoPath = 'videos/' + Date.now() + '_' + videoFile.name;
        supData.uploadedVideo = videoPath;
      }

      const currentSupersets = allSupersets.get(supersetsKey) || [];
      const existingIndex = currentSupersets.findIndex(sup => sup.name === supData.name);
      
      if (existingIndex >= 0) {
        currentSupersets[existingIndex] = supData;
      } else {
        currentSupersets.push(supData);
      }
      
      allSupersets.set(supersetsKey, currentSupersets);
      updateMainCardSupersetButton(mainCard, sectionId, mainExerciseName);
    }

    function removeAlternative(mainCard, altCard, sectionId, mainExerciseName) {
      const alternativesKey = `${sectionId}-${mainExerciseName}`;
      const altName = altCard.dataset.name;
      
      const currentAlternatives = allAlternatives.get(alternativesKey) || [];
      const updatedAlternatives = currentAlternatives.filter(alt => alt.name !== altName);
      
      allAlternatives.set(alternativesKey, updatedAlternatives);
      updateMainCardAlternativeButton(mainCard, sectionId, mainExerciseName);
    }

    function removeSuperset(mainCard, supCard, sectionId, mainExerciseName) {
      const supersetsKey = `${sectionId}-${mainExerciseName}`;
      const supName = supCard.dataset.name;
      
      const currentSupersets = allSupersets.get(supersetsKey) || [];
      const updatedSupersets = currentSupersets.filter(sup => sup.name !== supName);
      
      allSupersets.set(supersetsKey, updatedSupersets);
      updateMainCardSupersetButton(mainCard, sectionId, mainExerciseName);
    }

    function updateMainCardAlternativeButton(mainCard, sectionId, mainExerciseName) {
      const alternativesKey = `${sectionId}-${mainExerciseName}`;
      const currentAlternatives = allAlternatives.get(alternativesKey) || [];
      const btn = mainCard.querySelector('.add-alternative-btn');
      
      if (!btn) return;
      
      if (currentAlternatives.length > 0) {
        btn.innerHTML = `
          <div class="text-center">
            <label class="form-label">${currentAlternatives.length} Alternative(s) Selected</label><br/>
            <i class="fas fa-check-circle fa-2x text-success"></i>
          </div>
        `;
      } else {
        btn.innerHTML = `
          <div class="text-center">
            <label class="form-label">Alternative?</label><br/>
            <i class="fas fa-plus-circle fa-2x text-primary"></i>
          </div>
        `;
      }
    }

    function updateMainCardSupersetButton(mainCard, sectionId, mainExerciseName) {
      const supersetsKey = `${sectionId}-${mainExerciseName}`;
      const currentSupersets = allSupersets.get(supersetsKey) || [];
      const btn = mainCard.querySelector('.add-superset-btn');
      
      if (!btn) return;
      
      if (currentSupersets.length > 0) {
        btn.innerHTML = `
          <div class="text-center">
            <label class="form-label">${currentSupersets.length} Superset(s) Selected</label><br/>
            <i class="fas fa-check-circle fa-2x text-primary"></i>
          </div>
        `;
      } else {
        btn.innerHTML = `
          <div class="text-center">
            <label class="form-label">Superset?</label><br/>
            <i class="fas fa-plus-circle fa-2x text-primary"></i>
          </div>
        `;
      }
    }

    async function populateExercises(section, category, searchTerm = '') {
      const container = section.querySelector('.exercise-list');
      if (!container) return;
      
      const sectionId = section.id;
      
      if (!sectionSelections.has(sectionId)) {
        sectionSelections.set(sectionId, new Map());
      }
      const currentSelections = sectionSelections.get(sectionId);
      
      container.querySelectorAll('.exercise-card.selected').forEach(card => {
        const inputs = card.querySelector('.exercise-details');
        if (inputs) {
          currentSelections.set(card.dataset.name, {
            name: card.dataset.name,
            image: card.dataset.image,
            set1: inputs.querySelector('.set1-input')?.value || '',
            set1From: inputs.querySelector('.set1-from-input')?.value || '',
            set1To: inputs.querySelector('.set1-to-input')?.value || '',
            set2: inputs.querySelector('.set2-input')?.value || '',
            set2From: inputs.querySelector('.set2-from-input')?.value || '',
            set2To: inputs.querySelector('.set2-to-input')?.value || '',
            set3: inputs.querySelector('.set3-input')?.value || '',
            set3From: inputs.querySelector('.set3-from-input')?.value || '',
            set3To: inputs.querySelector('.set3-to-input')?.value || '',
            set4: inputs.querySelector('.set4-input')?.value || '',
            set4From: inputs.querySelector('.set4-from-input')?.value || '',
            set4To: inputs.querySelector('.set4-to-input')?.value || '',
            rest: inputs.querySelector('.rest-input')?.value || '',
            technique: inputs.querySelector('.technique-input')?.value || '',
            videoLink: inputs.querySelector('.video-link-input')?.value || '',
            uploadedVideo: '',
            category: card.dataset.category
          });
        }
      });

      container.innerHTML = '';

      const exercises = await fetchExercises(category, searchTerm);
      
      exercises.forEach((ex) => {
        const col = document.createElement('div');
        col.className = 'col-md-4';
        const savedSelection = currentSelections.get(ex.name);
        const isSelected = savedSelection && savedSelection.category === ex.category;
        
        const imageUrl = ex.image && ex.image.startsWith('http') ? ex.image : 
                        ex.image ? `https://fitnessprogramer.com/wp-content/uploads/${ex.image}` : 
                        'https://via.placeholder.com/150';
        
        col.innerHTML = `
          <div class="exercise-card ${isSelected ? 'selected' : ''}" 
               data-name="${ex.name}" data-image="${imageUrl}" data-category="${ex.category}">
            <h5>${ex.name}</h5>
            <img src="${imageUrl}" alt="${ex.name}" class="img-fluid mb-2">
            <div class="exercise-details">
              <div class="mb-2">
                <label class="form-label">SET 1 ( المجموعة الاولي) </label>
                <input type="number" class="form-control set1-input" min="1" value="${isSelected ? savedSelection.set1 : ''}">
                <div class="row mt-1">
                  <div class="col">
                    <label class="form-label small"> from ( من ) </label>
                    <input type="number" class="form-control set1-from-input" min="1" value="${isSelected ? savedSelection.set1From : ''}">
                  </div>
                  <div class="col">
                    <label class="form-label small">to ( الي)</label>
                    <input type="number" class="form-control set1-to-input" min="1" value="${isSelected ? savedSelection.set1To : ''}">
                  </div>
                </div>
              </div>
              <div class="mb-2">
                <label class="form-label">SET 2 ( المجموعة الثانية) </label>
                <input type="number" class="form-control set2-input" min="1" value="${isSelected ? savedSelection.set2 : ''}">
                <div class="row mt-1">
                  <div class="col">
                    <label class="form-label small"> from ( من ) </label>
                    <input type="number" class="form-control set2-from-input" min="1" value="${isSelected ? savedSelection.set2From : ''}">
                  </div>
                  <div class="col">
                    <label class="form-label small">to ( الي)</label>
                    <input type="number" class="form-control set2-to-input" min="1" value="${isSelected ? savedSelection.set2To : ''}">
                  </div>
                </div>
              </div>
              <div class="mb-2">
                <label class="form-label">SET 3 ( المجموعة الثالثة) </label>
                <input type="number" class="form-control set3-input" min="1" value="${isSelected ? savedSelection.set3 : ''}">
                <div class="row mt-1">
                  <div class="col">
                    <label class="form-label small"> from ( من ) </label>
                    <input type="number" class="form-control set3-from-input" min="1" value="${isSelected ? savedSelection.set3From : ''}">
                  </div>
                  <div class="col">
                    <label class="form-label small">to ( الي)</label>
                    <input type="number" class="form-control set3-to-input" min="1" value="${isSelected ? savedSelection.set3To : ''}">
                  </div>
                </div>
              </div>
              <div class="mb-2">
                <label class="form-label">SET 4 ( المجموعة الرابعة) </label>
                <input type="number" class="form-control set4-input" min="1" value="${isSelected ? savedSelection.set4 : ''}">
                <div class="row mt-1">
                  <div class="col">
                    <label class="form-label small"> from ( من ) </label>
                    <input type="number" class="form-control set4-from-input" min="1" value="${isSelected ? savedSelection.set4From : ''}">
                  </div>
                  <div class="col">
                    <label class="form-label small">to ( الي)</label>
                    <input type="number" class="form-control set4-to-input" min="1" value="${isSelected ? savedSelection.set4To : ''}">
                  </div>
                </div>
              </div>
              <div class="mb-2">
                <label class="form-label">REST (الراحة بين كل مجموعة) </label>
                <input type="number" class="form-control rest-input" min="0" step="0.5" value="${isSelected ? savedSelection.rest : ''}">
              </div>
              <div class="mb-2">
                <label class="form-label">TECHNIQUE (التكنيك)</label>
                <input type="text" class="form-control technique-input" placeholder="e.g., Drop set" value="${isSelected ? savedSelection.technique : ''}">
              </div>
              <div class="mb-2">
                <label class="form-label">CUSTOM IMAGE (optional) (صورة مخصصة)</label>
                <input type="file" class="form-control custom-image-input" accept="image/*">
              </div>
              <div class="mb-2">
                <label class="form-label">CUSTOM VIDEO (optional) (فيديو مخصص)</label>
                <div class="mb-2">
                  <label class="form-label small">Video Link (رابط الفيديو)</label>
                  <input type="text" class="form-control video-link-input" placeholder="Enter video URL" value="${isSelected ? savedSelection.videoLink : ''}">
                </div>
                <div class="mb-2">
                  <label class="form-label small">Upload Video (رفع فيديو)</label>
                  <input type="file" class="form-control video-upload-input" accept="video/*">
                </div>
              </div>
            </div>
            <button class="btn ${isSelected ? 'btn-primary' : 'btn-outline-primary'} select-btn w-100 mt-2">
              ${isSelected ? 'Selected' : 'Select'}
            </button>
            <div class="add-alternative-btn" onclick="showAlternativeSection(this)">
              ${allAlternatives.get(`${sectionId}-${ex.name}`)?.length > 0 ? `
                <div class="text-center">
                  <label class="form-label">${allAlternatives.get(`${sectionId}-${ex.name}`).length} Alternative(s) Selected</label><br/>
                  <i class="fas fa-check-circle fa-2x text-success"></i>
                </div>
              ` : `
                <div class="text-center">
                  <label class="form-label">Alternative?</label><br/>
                  <i class="fas fa-plus-circle fa-2x text-primary"></i>
                </div>
              `}
            </div>
            <div class="add-superset-btn" onclick="showSupersetSection(this)">
              ${allSupersets.get(`${sectionId}-${ex.name}`)?.length > 0 ? `
                <div class="text-center">
                  <label class="form-label">${allSupersets.get(`${sectionId}-${ex.name}`).length} Superset(s) Selected</label><br/>
                  <i class="fas fa-check-circle fa-2x text-primary"></i>
                </div>
              ` : `
                <div class="text-center">
                  <label class="form-label">Superset?</label><br/>
                  <i class="fas fa-plus-circle fa-2x text-primary"></i>
                </div>
              `}
            </div>
          </div>
        `;
        container.appendChild(col);

        const card = col.querySelector('.exercise-card');
        if (!card) return;
        
        const inputs = [
          'set1-input', 'set2-input', 'set3-input', 'set4-input',
          'set1-from-input', 'set1-to-input', 'set2-from-input', 'set2-to-input',
          'set3-from-input', 'set3-to-input', 'set4-from-input', 'set4-to-input',
          'rest-input', 'technique-input', 'custom-image-input',
          'video-link-input', 'video-upload-input'
        ];
        
        inputs.forEach(cls => {
          const input = card.querySelector(`.${cls}`);
          if (input) {
            input.addEventListener('change', function() {
              if (card.classList.contains('selected')) {
                const inputs = card.querySelector('.exercise-details');
                currentSelections.set(ex.name, {
                  name: ex.name,
                  image: card.dataset.image,
                  set1: inputs.querySelector('.set1-input')?.value || '',
                  set1From: inputs.querySelector('.set1-from-input')?.value || '',
                  set1To: inputs.querySelector('.set1-to-input')?.value || '',
                  set2: inputs.querySelector('.set2-input')?.value || '',
                  set2From: inputs.querySelector('.set2-from-input')?.value || '',
                  set2To: inputs.querySelector('.set2-to-input')?.value || '',
                  set3: inputs.querySelector('.set3-input')?.value || '',
                  set3From: inputs.querySelector('.set3-from-input')?.value || '',
                  set3To: inputs.querySelector('.set3-to-input')?.value || '',
                  set4: inputs.querySelector('.set4-input')?.value || '',
                  set4From: inputs.querySelector('.set4-from-input')?.value || '',
                  set4To: inputs.querySelector('.set4-to-input')?.value || '',
                  rest: inputs.querySelector('.rest-input')?.value || '',
                  technique: inputs.querySelector('.technique-input')?.value || '',
                  videoLink: inputs.querySelector('.video-link-input')?.value || '',
                  uploadedVideo: '',
                  category: ex.category
                });
              }
            });
          }
        });

        const selectBtn = card.querySelector('.select-btn');
        if (selectBtn) {
          selectBtn.addEventListener('click', function() {
            const isSelected = card.classList.toggle('selected');
            this.textContent = isSelected ? 'Selected' : 'Select';
            this.classList.toggle('btn-primary');
            this.classList.toggle('btn-outline-primary');
            
            if (isSelected) {
              const inputs = card.querySelector('.exercise-details');
              currentSelections.set(ex.name, {
                name: ex.name,
                image: card.dataset.image,
                set1: inputs.querySelector('.set1-input')?.value || '',
                set1From: inputs.querySelector('.set1-from-input')?.value || '',
                set1To: inputs.querySelector('.set1-to-input')?.value || '',
                set2: inputs.querySelector('.set2-input')?.value || '',
                set2From: inputs.querySelector('.set2-from-input')?.value || '',
                set2To: inputs.querySelector('.set2-to-input')?.value || '',
                set3: inputs.querySelector('.set3-input')?.value || '',
                set3From: inputs.querySelector('.set3-from-input')?.value || '',
                set3To: inputs.querySelector('.set3-to-input')?.value || '',
                set4: inputs.querySelector('.set4-input')?.value || '',
                set4From: inputs.querySelector('.set4-from-input')?.value || '',
                set4To: inputs.querySelector('.set4-to-input')?.value || '',
                rest: inputs.querySelector('.rest-input')?.value || '',
                technique: inputs.querySelector('.technique-input')?.value || '',
                videoLink: inputs.querySelector('.video-link-input')?.value || '',
                uploadedVideo: '',
                category: ex.category
              });
            } else {
              currentSelections.delete(ex.name);
            }
          });
        }
      });
    }

    function updateFloatingWidget() {
      const widgetContent = document.getElementById('widgetContent');
      if (!widgetContent) return;
      
      widgetContent.innerHTML = '';
      
      const sections = document.querySelectorAll('#training, [id^=training-]');
      
      sections.forEach((section, index) => {
        const dayType = section.querySelector('.day-type')?.value || 'Not selected';
        const exerciseFilter = section.querySelector('.exercise-filter')?.value || 'Not selected';
        
        const sectionItem = document.createElement('div');
        sectionItem.className = 'widget-section-item';
        sectionItem.innerHTML = `
          <div class="widget-day-type">Day ${index + 1}: ${dayType}</div>
          <div class="widget-exercise-filter">Filter: ${exerciseFilter}</div>
        `;
        
        sectionItem.addEventListener('click', () => {
          section.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
        
        widgetContent.appendChild(sectionItem);
      });
    }

    function initializeSearch() {
      const searchBtn = document.querySelector('.search-btn');
      const clearSearchBtn = document.querySelector('.clear-search-btn');
      const searchInput = document.querySelector('.exercise-search');
      const exerciseFilter = document.querySelector('.exercise-filter');
      const trainingSection = document.querySelector('#training');

      if (!searchBtn || !clearSearchBtn || !searchInput || !exerciseFilter || !trainingSection) {
        console.error('One or more search elements not found');
        return;
      }

      searchBtn.addEventListener('click', function() {
        const searchTerm = searchInput.value.trim();
        currentSearchTerm = searchTerm;
        populateExercises(trainingSection, currentFilterCategory, searchTerm);
      });

      clearSearchBtn.addEventListener('click', function() {
        searchInput.value = '';
        currentSearchTerm = '';
        exerciseFilter.value = '';
        currentFilterCategory = '';
        trainingSection.querySelector('.exercise-list').innerHTML = '';
      });

      searchInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') searchBtn.click();
      });

      exerciseFilter.addEventListener('change', function() {
        if (this.value === "") {
          trainingSection.querySelector('.exercise-list').innerHTML = '';
          currentFilterCategory = '';
          currentSearchTerm = '';
        } else {
          currentFilterCategory = this.value;
          populateExercises(trainingSection, this.value, currentSearchTerm);
        }
        updateFloatingWidget();
      });
    }

    document.addEventListener('DOMContentLoaded', function() {
      initializeSearch();
      updateFloatingWidget();
      
      document.querySelectorAll('.day-type').forEach(el => {
        el.addEventListener('change', updateFloatingWidget);
      });

      const widgetToggleBtn = document.getElementById('widgetToggleBtn');
      const closeWidgetBtn = document.getElementById('closeWidgetBtn');
      const floatingWidget = document.getElementById('floatingWidget');

      if (widgetToggleBtn && floatingWidget) {
        widgetToggleBtn.addEventListener('click', () => {
          floatingWidget.style.display = floatingWidget.style.display === 'block' ? 'none' : 'block';
        });
      }

      if (closeWidgetBtn && floatingWidget) {
        closeWidgetBtn.addEventListener('click', () => {
          floatingWidget.style.display = 'none';
        });
      }

      const newDayBtn = document.getElementById('newDayBtn');
      if (newDayBtn) {
        newDayBtn.addEventListener('click', () => {
          const original = document.querySelector('#training');
          const clone = original.cloneNode(true);
          const newId = `training-${Date.now()}`;
          clone.id = newId;
          clone.querySelector('.day-type').value = '';
          clone.querySelector('.exercise-filter').value = '';
          clone.querySelector('.exercise-search').value = '';
          clone.querySelector('.exercise-list').innerHTML = '';
          clone.querySelector('.alternative-filter-row')?.remove();
          clone.querySelector('.superset-filter-row')?.remove();

          sectionSelections.set(newId, new Map());

          clone.querySelector('.exercise-filter').addEventListener('change', function() {
            currentFilterCategory = this.value;
            currentSearchTerm = '';
            populateExercises(clone, this.value);
            updateFloatingWidget();
          });

          const cloneSearchBtn = clone.querySelector('.search-btn');
          const cloneClearBtn = clone.querySelector('.clear-search-btn');
          const cloneSearchInput = clone.querySelector('.exercise-search');
          const cloneExerciseFilter = clone.querySelector('.exercise-filter');

          if (cloneSearchBtn && cloneClearBtn && cloneSearchInput && cloneExerciseFilter) {
            cloneSearchBtn.addEventListener('click', function() {
              const searchTerm = cloneSearchInput.value.trim();
              currentSearchTerm = searchTerm;
              if (searchTerm) {
                cloneExerciseFilter.value = '';
                currentFilterCategory = '';
                populateExercises(clone, '', searchTerm);
              }
            });

            cloneClearBtn.addEventListener('click', function() {
              cloneSearchInput.value = '';
              cloneExerciseFilter.value = '';
              currentSearchTerm = '';
              currentFilterCategory = '';
              clone.querySelector('.exercise-list').innerHTML = '';
            });

            cloneSearchInput.addEventListener('keypress', function(e) {
              if (e.key === 'Enter') cloneSearchBtn.click();
            });

            cloneExerciseFilter.addEventListener('change', function() {
              currentFilterCategory = this.value;
              populateExercises(clone, this.value, currentSearchTerm);
              updateFloatingWidget();
            });
          }
          clone.querySelector('.day-type').addEventListener('change', updateFloatingWidget);
          document.getElementById('trainingContainer').appendChild(clone);
          updateFloatingWidget();
        });
      }

      const submitBtn = document.getElementById('submitBtn');
      if (submitBtn) {
        submitBtn.addEventListener('click', async () => {
          const planNameInput = document.querySelector('.plan-name-input');
          if (!planNameInput?.value.trim()) {
            alert('Please enter a Plan Name');
            planNameInput?.focus();
            return;
          }

          const allSections = document.querySelectorAll('#training, [id^=training-]');
          const sections = [];

          let isValid = true;
          allSections.forEach(sec => {
            const sectionId = sec.id;
            const currentSelections = sectionSelections.get(sectionId) || new Map();
            const selectedExercises = Array.from(currentSelections.values());
            
            if (selectedExercises.length === 0) return;

            const dayType = sec.querySelector('.day-type')?.value;
            const customDay = sec.querySelector('.custom-day')?.value.trim();
            
            const exercises = [];
            
            for (const ex of selectedExercises) {
              const alternativesKey = `${sectionId}-${ex.name}`;
              const supersetsKey = `${sectionId}-${ex.name}`;
              const card = Array.from(sec.querySelectorAll('.exercise-card')).find(
                card => card.dataset.name === ex.name
              );
              const exercise = {
                name: ex.name,
                image: ex.image,
                set1: { value: ex.set1, from: ex.set1From, to: ex.set1To },
                set2: { value: ex.set2, from: ex.set2From, to: ex.set2To },
                set3: { value: ex.set3, from: ex.set3From, to: ex.set3To },
                set4: { value: ex.set4, from: ex.set4From, to: ex.set4To },
                rest: ex.rest,
                technique: ex.technique,
                videoLink: ex.videoLink || '',
                uploaded_video: ex.uploadedVideo || '',
                alternatives: allAlternatives.get(alternativesKey) || [],
                supersets: allSupersets.get(supersetsKey) || []
              };
              
              exercises.push(exercise);
            }

            sections.push({
              day_type: dayType,
              custom_day: customDay || null,
              exercises: exercises
            });
          });

          if (!isValid) {
            alert('Please select a Training Day Type for all sections with exercises');
            return;
          }

          if (sections.length === 0) {
            alert('Please select exercises and choose Training Day Type in at least one section.');
            return;
          }

          const payload = {
            plan_name: planNameInput.value.trim(),
            plan: planNameInput.value.trim(),
            sections: sections
          };

          try {
            const formData = new FormData();
            formData.append('data', JSON.stringify(payload));

            document.querySelectorAll('input[type="file"][accept="video/*"]').forEach(input => {
              if (input.files.length > 0) {
                formData.append('video_uploads[]', input.files[0]);
              }
            });

            const response = await fetch('save_training.php', {
              method: 'POST',
              body: formData
            });

            const data = await response.json();
            if (data.success) {
              alert(data.message);
              if (data.redirect) {
                window.location.href = data.redirect;
              }
            } else {
              throw new Error(data.message);
            }
          } catch (err) {
            alert('Error: ' + err.message);
            console.error('Error:', err);
          }
        });
      }
    });
  </script>
  
  <button class="scroll-to-bottom-btn" id="scrollToBottomBtn">
    <i class="fas fa-arrow-down"></i>
  </button>

  <style> 
    .scroll-to-bottom-btn {
      position: fixed;
      right: 20px;
      bottom: 80px;
      z-index: 1000;
      width: 50px;
      height: 50px;
      border-radius: 50%;
      background: #0d6efd;
      color: white;
      border: none;
      box-shadow: 0 2px 10px rgba(0,0,0,0.2);
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: all 0.3s ease;
    }

    .scroll-to-bottom-btn:hover {
      background: #0b5ed7;
      transform: translateY(-2px);
    }
  </style>

  <script> 
    document.addEventListener('DOMContentLoaded', function() {
      const scrollToBottomBtn = document.getElementById('scrollToBottomBtn');
      if (scrollToBottomBtn) {
        scrollToBottomBtn.addEventListener('click', () => {
          window.scrollTo({
            top: document.body.scrollHeight,
            behavior: 'smooth'
          });
        });

        window.addEventListener('scroll', () => {
          if ((window.innerHeight + window.scrollY) >= document.body.offsetHeight - 100) {
            scrollToBottomBtn.style.display = 'none';
          } else {
            scrollToBottomBtn.style.display = 'flex';
          }
        });

        if ((window.innerHeight + window.scrollY) >= document.body.offsetHeight - 100) {
          scrollToBottomBtn.style.display = 'none';
        } else {
          scrollToBottomBtn.style.display = 'flex';
        }
      }
    });
  </script>

  <style>
    /* theme colors */
    body{background: #161616;}
    
    section#training{    background: linear-gradient(rgba(26, 62, 114, 0.9), rgba(26, 62, 114, 0.9)) !important; color:white ; border: none !important;}
    
    .exercise-card{background-color: white; color:#1a3a69}
    
    .exercise-card button.btn.btn-outline-primary.select-btn.w-100.mt-2{background-color: #1a3a69; color:white;}
  
  .add-alternative-btn{
    background-color: #1a3a69;
    color: white;
    margin-top: 25px;
    margin-bottom: 20px;
}

.fa-plus-circle:before {color:white;}


   .add-alternative-btn:hover{
    background-color: #1a3a69;
    color: white;
    margin-top: 25px;
    margin-bottom: 20px;
}
  .add-superset-btn{   background-color: #1a3a69;
    color: white;
    margin-top: 25px;
    margin-bottom: 20px;}
    
      .add-superset-btn:hover{   background-color: #1a3a69;
    color: white;
    margin-top: 25px;
    margin-bottom: 20px;}
    
    
    .exercise-card h5{
      text-align: center;
    margin-bottom: 20px;
    font-weight: 700;
    font-size: 1.6rem;
    margin-top: 13px;}
    
    .submit-area{color:white;}
    
    
    button.btn.select-btn.w-100.mt-2.btn-primary{background-color:#1a3a69;}
    
    button#newDayBtn{background-color:#1a3a69}
    
    .superset-filter-row{color:#1a3a69}
    
  </style>
</body>
</html>