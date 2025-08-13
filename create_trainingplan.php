<?php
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
    .selected-alternative .exercise-details {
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
    .add-alternative-btn {
      cursor: pointer;
      margin-top: 10px;
      padding: 10px;
      border: 1px dashed #ccc;
      border-radius: 8px;
      transition: all 0.3s;
    }
    .add-alternative-btn:hover {
      background-color: #f0f0f0;
    }
    .alternative-section {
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
    .alternative-filter-row {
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
    /* Updated Floating Widget Styles */
 .floating-widget {
  position: fixed;
  left: -250px; /* Start hidden off-screen */
  top: 150px;
  z-index: 1000;
  background: white;
  border-radius: 0 8px 8px 0;
  box-shadow: 0 2px 10px rgba(0,0,0,0.2);
  width: 250px;
  max-height: 70vh;
  overflow-y: auto;
  transition: transform 0.3s ease;
}
.floating-widget.open {
  transform: translateX(250px); /* Slide in */
}
.widget-toggle {
  position: fixed;
  left: 0;
  top: 150px;
  width: 40px;
  height: 40px;
  background: #0d6efd;
  color: white;
  border: none;
  border-radius: 0 8px 8px 0;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 1001;
}
.widget-content {
  padding: 15px;
}
.widget-section {
  margin-bottom: 15px;
}
.widget-section h5 {
  font-size: 16px;
  margin-bottom: 10px;
  color: #333;
  border-bottom: 1px solid #eee;
  padding-bottom: 5px;
}
.widget-item {
  padding: 8px 10px;
  margin-bottom: 5px;
  background: #f8f9fa;
  border-radius: 5px;
  cursor: pointer;
  transition: all 0.2s;
}
.widget-item:hover {
  background: #e9ecef;
}
.widget-item.active {
  background: #d1e7dd;
  font-weight: bold;
}
  </style>
</head>
<body class="p-4">
  <!-- Floating Widget -->
<div class="floating-widget" id="floatingWidget">
  <div class="widget-content">
    <div class="widget-section" id="dayTypeSection">
      <h5>Training Days</h5>
      <div id="dayTypeList"></div>
    </div>
    <div class="widget-section" id="exerciseFilterSection">
      <h5>Exercise Filters</h5>
      <div id="exerciseFilterList"></div>
    </div>
  </div>
</div>
<button class="widget-toggle" id="widgetToggle">
  <i class="fas fa-bars"></i>
</button>
</div>

<style>
    .floating-widget {
  position: fixed;
  left: -250px; /* Start hidden off-screen */
  top: 150px;
  z-index: 1000;
  background: white;
  border-radius: 0 8px 8px 0;
  box-shadow: 0 2px 10px rgba(0,0,0,0.2);
  width: 250px;
  max-height: 70vh;
  overflow-y: auto;
  transition: transform 0.3s ease;
}
.floating-widget.open {
  transform: translateX(250px); /* Slide in */
}
.widget-toggle {
  position: fixed;
  left: 0;
  top: 150px;
  width: 40px;
  height: 40px;
  background: #0d6efd;
  color: white;
  border: none;
  border-radius: 0 8px 8px 0;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 1001;
  transition: left 0.3s ease;
}
.floating-widget.open + .widget-toggle {
  left: 250px; /* Move button with widget */
}
</style>

  <div id="trainingContainer">
    <section id="training" class="border p-4 mb-4 rounded bg-light">
      <div class="row mb-3">
        <div class="col-md-6">
          <label class="form-label">Training Day Type</label>
          <select class="form-select day-type">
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
        <div class="col-md-6">
          <label class="form-label">Custom Day Name (optional)</label>
          <input type="text" class="form-control custom-day" placeholder="e.g. Strength Plan A">
        </div>
      </div>

      <div class="mb-3">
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
        </select>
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

<script>
    function dataURItoBlob(dataURI) {
      try {
        if (typeof dataURI === 'string' && 
            (dataURI.startsWith('images/') || dataURI.startsWith('videos/'))) {
          return dataURI;
        }
        if (dataURI.startsWith('blob:')) {
          return dataURI;
        }
        const splitURI = dataURI.split(',');
        const byteString = atob(splitURI[1]);
        const mimeString = splitURI[0].split(':')[1].split(';')[0];
        const arrayBuffer = new ArrayBuffer(byteString.length);
        const uint8Array = new Uint8Array(arrayBuffer);
        for (let i = 0; i < byteString.length; i++) {
          uint8Array[i] = byteString.charCodeAt(i);
        }
        return new Blob([arrayBuffer], { type: mimeString });
      } catch (e) {
        console.error('Error converting data URI:', e);
        return null;
      }
    }

    const exerciseData = [
       {
  "name": "Bench Press",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Barbell-Bench-Press.gif",
  "category": "chest"
},
{
  "name": "Arm Scissors",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Arm-Scissors.gif",
  "category": "triceps"
},

{
  "name": "Arm Scissors",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Arm-Scissors.gif",
  "category": "triceps"
},
{
  "name": "Arm Scissors",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Arm-Scissors.gif",
  "category": "triceps"
},
{
  "name": "Arm Scissors",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Arm-Scissors.gif",
  "category": "triceps"
},
{
  "name": "Arm Scissors",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Arm-Scissors.gif",
  "category": "triceps"
},
{
  "name": "Arm Scissors",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Arm-Scissors.gif",
  "category": "triceps"
},
{
  "name": "Arm Scissors",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Arm-Scissors.gif",
  "category": "triceps"
},
{
  "name": "Arm Scissors",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Arm-Scissors.gif",
  "category": "triceps"
},
{
  "name": "Arm Scissors",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Arm-Scissors.gif",
  "category": "triceps"
},
{
  "name": "Arm Scissors",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Arm-Scissors.gif",
  "category": "triceps"
},
{
  "name": "Arm Scissors",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Arm-Scissors.gif",
  "category": "triceps"
},
{
  "name": "Arm Scissors",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Arm-Scissors.gif",
  "category": "triceps"
},
{
  "name": "Arm Scissors",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Arm-Scissors.gif",
  "category": "triceps"
}

/* rest of items */

    ];

    const sectionSelections = new Map();
    const allAlternatives = new Map();

    // Floating widget functionality
    document.getElementById('widgetToggle').addEventListener('click', function() {
      document.getElementById('floatingWidget').classList.toggle('open');
    });

    function updateFloatingWidget() {
      const dayTypeList = document.getElementById('dayTypeList');
      const exerciseFilterList = document.getElementById('exerciseFilterList');
      
      dayTypeList.innerHTML = '';
      exerciseFilterList.innerHTML = '';
      
      document.querySelectorAll('#trainingContainer section').forEach(section => {
        const sectionId = section.id;
        const dayType = section.querySelector('.day-type').value;
        const exerciseFilter = section.querySelector('.exercise-filter').value;
        
        if (dayType) {
          const dayTypeItem = document.createElement('div');
          dayTypeItem.className = 'widget-item';
          dayTypeItem.textContent = dayType.charAt(0).toUpperCase() + dayType.slice(1);
          dayTypeItem.addEventListener('click', function() {
            section.scrollIntoView({ behavior: 'smooth', block: 'start' });
            document.querySelectorAll('#dayTypeList .widget-item').forEach(item => {
              item.classList.remove('active');
            });
            this.classList.add('active');
          });
          dayTypeList.appendChild(dayTypeItem);
        }
        
        if (exerciseFilter) {
          const filterItem = document.createElement('div');
          filterItem.className = 'widget-item';
          filterItem.textContent = exerciseFilter.charAt(0).toUpperCase() + exerciseFilter.slice(1);
          filterItem.addEventListener('click', function() {
            section.scrollIntoView({ behavior: 'smooth', block: 'start' });
            document.querySelectorAll('#exerciseFilterList .widget-item').forEach(item => {
              item.classList.remove('active');
            });
            this.classList.add('active');
          });
          exerciseFilterList.appendChild(filterItem);
        }
      });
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

    function createScrollToFilterButton() {
      const scrollButton = document.createElement('button');
      scrollButton.innerHTML = '<i class="fas fa-arrow-up"></i> Filter';
      scrollButton.style.position = 'fixed';
      scrollButton.style.left = '20px';
      scrollButton.style.bottom = '20px';
      scrollButton.style.zIndex = '1000';
      scrollButton.style.padding = '10px 15px';
      scrollButton.style.backgroundColor = '#0d6efd';
      scrollButton.style.color = 'white';
      scrollButton.style.border = 'none';
      scrollButton.style.borderRadius = '5px';
      scrollButton.style.cursor = 'pointer';
      scrollButton.style.boxShadow = '0 2px 5px rgba(0,0,0,0.2)';
      scrollButton.style.display = 'none';
      
      document.body.appendChild(scrollButton);
      
      scrollButton.addEventListener('click', () => {
        const activeFilter = document.querySelector('.exercise-filter');
        if (activeFilter) {
          activeFilter.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
      });
      
      document.addEventListener('click', (e) => {
        if (e.target.closest('.add-alternative-btn')) {
          setTimeout(() => {
            const activeFilter = document.querySelector('.alternative-filter-row');
            scrollButton.style.display = activeFilter ? 'block' : 'none';
          }, 100);
        }
      });
    }

    document.addEventListener('DOMContentLoaded', createScrollToFilterButton);

    function populateAlternativeExercises(container, category, mainCard, sectionId, mainExerciseName) {
      const exerciseList = container.querySelector('.alternative-exercise-list');
      if (!exerciseList) return;
      
      exerciseList.innerHTML = '';
      
      const alternativesKey = `${sectionId}-${mainExerciseName}`;
      const currentAlternatives = allAlternatives.get(alternativesKey) || [];
      
      exerciseData.filter(ex => ex.category === category).forEach((ex) => {
        const col = document.createElement('div');
        col.className = 'col-md-4 mb-3';
        
        const isSelected = currentAlternatives.some(alt => alt.name === ex.name);
        const altData = isSelected ? currentAlternatives.find(alt => alt.name === ex.name) : null;
        
        col.innerHTML = `
          <div class="exercise-card alternative-exercise ${isSelected ? 'selected-alternative' : ''}" 
               data-name="${ex.name}" data-image="${ex.image}" data-category="${ex.category}">
            <h5>${ex.name}</h5>
<img src="placeholder.jpg" data-src="${ex.image}" alt="${ex.name}" class="img-fluid mb-2 lazy-load" loading="lazy" style="min-height: 200px; background: #f0f0f0;">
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
      });

      container.querySelectorAll('.select-alternative-btn').forEach(btn => {
        btn.addEventListener('click', function() {
          const altCard = this.closest('.exercise-card');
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
      });

      updateMainCardAlternativeButton(mainCard, sectionId, mainExerciseName);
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
      if (customImageInput.files.length > 0) {
        altData.customImage = 'images/' + Date.now() + '_' + customImageInput.files[0].name;
      }

      const videoUploadInput = altCard.querySelector('.alt-video-upload-input');
      if (videoUploadInput.files.length > 0) {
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

    function removeAlternative(mainCard, altCard, sectionId, mainExerciseName) {
      const alternativesKey = `${sectionId}-${mainExerciseName}`;
      const altName = altCard.dataset.name;
      
      const currentAlternatives = allAlternatives.get(alternativesKey) || [];
      const updatedAlternatives = currentAlternatives.filter(alt => alt.name !== altName);
      
      allAlternatives.set(alternativesKey, updatedAlternatives);
      updateMainCardAlternativeButton(mainCard, sectionId, mainExerciseName);
    }

    function updateMainCardAlternativeButton(mainCard, sectionId, mainExerciseName) {
      const alternativesKey = `${sectionId}-${mainExerciseName}`;
      const currentAlternatives = allAlternatives.get(alternativesKey) || [];
      
      if (currentAlternatives.length > 0) {
        mainCard.querySelector('.add-alternative-btn').innerHTML = `
          <div class="text-center">
            <label class="form-label">${currentAlternatives.length} Alternative(s) Selected</label><br/>
            <i class="fas fa-check-circle fa-2x text-success"></i>
          </div>
        `;
      } else {
        mainCard.querySelector('.add-alternative-btn').innerHTML = `
          <div class="text-center">
            <label class="form-label">Alternative?</label><br/>
            <i class="fas fa-plus-circle fa-2x text-primary"></i>
          </div>
        `;
      }
    }

    function populateExercises(section, category) {
      const container = section.querySelector('.exercise-list');
      if (!container) return;
      
      const sectionId = section.id;
      
      if (!sectionSelections.has(sectionId)) {
        sectionSelections.set(sectionId, new Map());
      }
      const currentSelections = sectionSelections.get(sectionId);
      
      container.querySelectorAll('.exercise-card.selected').forEach(card => {
        const inputs = card.querySelector('.exercise-details');
        currentSelections.set(card.dataset.name, {
          name: card.dataset.name,
          image: card.dataset.image,
          set1: inputs.querySelector('.set1-input').value,
          set1From: inputs.querySelector('.set1-from-input')?.value || '',
          set1To: inputs.querySelector('.set1-to-input')?.value || '',
          set2: inputs.querySelector('.set2-input').value,
          set2From: inputs.querySelector('.set2-from-input')?.value || '',
          set2To: inputs.querySelector('.set2-to-input')?.value || '',
          set3: inputs.querySelector('.set3-input').value,
          set3From: inputs.querySelector('.set3-from-input')?.value || '',
          set3To: inputs.querySelector('.set3-to-input')?.value || '',
          set4: inputs.querySelector('.set4-input').value,
          set4From: inputs.querySelector('.set4-from-input')?.value || '',
          set4To: inputs.querySelector('.set4-to-input')?.value || '',
          rest: inputs.querySelector('.rest-input').value,
          technique: inputs.querySelector('.technique-input').value,
          videoLink: inputs.querySelector('.video-link-input')?.value || '',
          uploadedVideo: '',
          category: card.dataset.category
        });
      });

      container.innerHTML = '';

      exerciseData.filter(ex => ex.category === category).forEach((ex) => {
        const col = document.createElement('div');
        col.className = 'col-md-4';
        
        const savedSelection = currentSelections.get(ex.name);
        const isSelected = savedSelection && savedSelection.category === category;
        
        col.innerHTML = `
          <div class="exercise-card ${isSelected ? 'selected' : ''}" 
               data-name="${ex.name}" data-image="${ex.image}" data-category="${ex.category}">
            <h5>${ex.name}</h5>
<img src="https://upload.wikimedia.org/wikipedia/commons/c/ca/1x1.png" 
     data-src="${ex.image}" 
     alt="${ex.name}" 
     class="img-fluid mb-2 lazy-img"
     loading="lazy"
     style="width: 100%; height: 200px; object-fit: cover; background: #f5f5f5;">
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
                  image: ex.image,
                  set1: inputs.querySelector('.set1-input').value,
                  set1From: inputs.querySelector('.set1-from-input')?.value || '',
                  set1To: inputs.querySelector('.set1-to-input')?.value || '',
                  set2: inputs.querySelector('.set2-input').value,
                  set2From: inputs.querySelector('.set2-from-input')?.value || '',
                  set2To: inputs.querySelector('.set2-to-input')?.value || '',
                  set3: inputs.querySelector('.set3-input').value,
                  set3From: inputs.querySelector('.set3-from-input')?.value || '',
                  set3To: inputs.querySelector('.set3-to-input')?.value || '',
                  set4: inputs.querySelector('.set4-input').value,
                  set4From: inputs.querySelector('.set4-from-input')?.value || '',
                  set4To: inputs.querySelector('.set4-to-input')?.value || '',
                  rest: inputs.querySelector('.rest-input').value,
                  technique: inputs.querySelector('.technique-input').value,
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
                image: ex.image,
                set1: inputs.querySelector('.set1-input').value,
                set1From: inputs.querySelector('.set1-from-input')?.value || '',
                set1To: inputs.querySelector('.set1-to-input')?.value || '',
                set2: inputs.querySelector('.set2-input').value,
                set2From: inputs.querySelector('.set2-from-input')?.value || '',
                set2To: inputs.querySelector('.set2-to-input')?.value || '',
                set3: inputs.querySelector('.set3-input').value,
                set3From: inputs.querySelector('.set3-from-input')?.value || '',
                set3To: inputs.querySelector('.set3-to-input')?.value || '',
                set4: inputs.querySelector('.set4-input').value,
                set4From: inputs.querySelector('.set4-from-input')?.value || '',
                set4To: inputs.querySelector('.set4-to-input')?.value || '',
                rest: inputs.querySelector('.rest-input').value,
                technique: inputs.querySelector('.technique-input').value,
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

    document.querySelector('.exercise-filter')?.addEventListener('change', function() {
      const section = this.closest('section');
      populateExercises(section, this.value);
      updateFloatingWidget();
    });

    document.querySelector('.day-type')?.addEventListener('change', function() {
      updateFloatingWidget();
    });

    document.getElementById('newDayBtn')?.addEventListener('click', () => {
      const original = document.querySelector('#training');
      const clone = original.cloneNode(true);
      const newId = `training-${Date.now()}`;
      clone.id = newId;
      clone.querySelector('.day-type').value = '';
      clone.querySelector('.exercise-filter').value = '';
      clone.querySelector('.exercise-list').innerHTML = '';
      clone.querySelector('.alternative-filter-row')?.remove();

      sectionSelections.set(newId, new Map());

      clone.querySelector('.exercise-filter').addEventListener('change', function() {
        populateExercises(clone, this.value);
        updateFloatingWidget();
      });

      clone.querySelector('.day-type').addEventListener('change', function() {
        updateFloatingWidget();
      });

      document.getElementById('trainingContainer').appendChild(clone);
      updateFloatingWidget();
    });

    document.getElementById('submitBtn')?.addEventListener('click', async () => {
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
        
        if (selectedExercises.length === 0) {
          return;
        }

        const dayType = sec.querySelector('.day-type')?.value;
        const customDay = sec.querySelector('.custom-day')?.value.trim();
        
        if (!dayType) {
          isValid = false;
          sec.querySelector('.day-type').style.border = '2px solid red';
          return;
        }

        const exercises = [];
        
        for (const ex of selectedExercises) {
          const alternativesKey = `${sectionId}-${ex.name}`;
  // In the submitBtn click event listener, update the exercise object creation:
const exercise = {
    name: ex.name,
    image: ex.image || '',
    set1: {
        value: ex.set1,
        from: ex.set1From,
        to: ex.set1To
    },
    set2: {
        value: ex.set2,
        from: ex.set2From,
        to: ex.set2To
    },
    set3: {
        value: ex.set3,
        from: ex.set3From,
        to: ex.set3To
    },
    set4: {
        value: ex.set4,
        from: ex.set4From,
        to: ex.set4To
    },
    rest: ex.rest,
    technique: ex.technique,
    videoLink: ex.videoLink || '',
    uploaded_video: ex.uploadedVideo || '',
    alternatives: allAlternatives.get(`${sectionId}-${ex.name}`) || []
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

        const response = await fetch('save_training_final.php', {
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

    // Initialize floating widget
    updateFloatingWidget();




    // Turbo image loader
function loadVisibleImages() {
  const images = document.querySelectorAll('.lazy-img');
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        const img = entry.target;
        img.src = img.dataset.src;
        observer.unobserve(img);
      }
    });
  }, {rootMargin: '200px'}); // Load 200px before entering viewport

  images.forEach(img => observer.observe(img));
}

// Load initial visible images
loadVisibleImages();

// Optional: Reload when scrolling (for dynamic content)
window.addEventListener('scroll', () => {
  loadVisibleImages();
}, {passive: true});
  </script>
</body>
</html>