<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Training Plan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
  <style>
    /* Previous styles remain exactly the same */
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
    .selected .exercise-details {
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
  </style>
</head>
<body class="p-4">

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

  <script>
    const exerciseData = [
      {
        name: 'Bench Press',
        image: 'https://fitnessprogramer.com/wp-content/uploads/2021/02/Barbell-Bench-Press.gif',
        category: 'chest'
      },
      {
        name: 'Incline Dumbbell Press',
        image: 'https://fitnessprogramer.com/wp-content/uploads/2021/02/Incline-Dumbbell-Press.gif',
        category: 'chest'
      },
      {
        name: 'Triceps Pushdown',
        image: 'https://fitnessprogramer.com/wp-content/uploads/2021/02/Triceps-Pushdown.gif',
        category: 'triceps'
      }
    ];

    function showAlternativeSection(btn) {
      const card = btn.closest('.exercise-card');
      const section = card.closest('section');
      let alternativeFilter = section.querySelector('.alternative-filter-row');
      
      if (alternativeFilter) {
        alternativeFilter.remove();
        return;
      }

      alternativeFilter = document.createElement('div');
      alternativeFilter.className = 'alternative-filter-row';
      alternativeFilter.innerHTML = `
        <div class="mb-3">
          <label class="form-label">Alternative Exercise Filter</label>
          <select class="form-select alternative-exercise-filter">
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
        <div class="alternative-exercise-list row"></div>
      `;

      section.appendChild(alternativeFilter);
      const category = card.dataset.category;
      alternativeFilter.querySelector('.alternative-exercise-filter').value = category;
      populateAlternativeExercises(alternativeFilter, category, card);

      alternativeFilter.querySelector('.alternative-exercise-filter').addEventListener('change', function() {
        populateAlternativeExercises(alternativeFilter, this.value, card);
      });
    }

    function populateAlternativeExercises(container, category, mainCard) {
      const exerciseList = container.querySelector('.alternative-exercise-list');
      exerciseList.innerHTML = '';
      
      exerciseData.filter(ex => ex.category === category).forEach((ex) => {
        const col = document.createElement('div');
        col.className = 'col-md-4 mb-3';
        col.innerHTML = `
          <div class="exercise-card alternative-exercise" data-name="${ex.name}" data-image="${ex.image}" data-category="${ex.category}">
            <h5>${ex.name}</h5>
            <img src="${ex.image}" alt="${ex.name}" class="img-fluid mb-2">
            <div class="exercise-details">
              <label class="form-label">SETS</label>
              <input type="number" class="form-control alt-sets-input" min="1" value="">

              <label class="form-label">REPS</label>
              <input type="number" class="form-control alt-reps-input" min="1" value="">

              <label class="form-label">RPE</label>
              <input type="number" class="form-control alt-rpe-input" min="1" max="10" value="">

              <label class="form-label">REST (min)</label>
              <input type="number" class="form-control alt-rest-input" min="0" step="0.5" value="">

              <label class="form-label">TECHNIQUE</label>
              <input type="text" class="form-control alt-technique-input" placeholder="e.g., Drop set">

              <label class="form-label">CUSTOM IMAGE (optional)</label>
              <input type="file" class="form-control alt-custom-image-input" accept="image/*">

              <label class="form-label">CUSTOM VIDEO (optional)</label>
              <input type="file" class="form-control alt-custom-video-input" accept="video/*">
            </div>
            <button class="btn btn-outline-success select-alternative-btn w-100 mt-2">Select as Alternative</button>
          </div>
        `;
        exerciseList.appendChild(col);
      });

      container.querySelectorAll('.select-alternative-btn').forEach(btn => {
        btn.addEventListener('click', function() {
          const altCard = this.closest('.exercise-card');
          const isSelected = altCard.classList.contains('selected-alternative');
          
          if (isSelected) {
            // Deselect alternative
            altCard.classList.remove('selected-alternative');
            this.textContent = 'Select as Alternative';
            mainCard.dataset.alternative = '';
            mainCard.querySelector('.add-alternative-btn').innerHTML = `
              <div class="text-center">
                <label class="form-label">Alternative?</label><br/>
                <i class="fas fa-plus-circle fa-2x text-primary"></i>
              </div>
            `;
          } else {
            // Select alternative
            container.querySelectorAll('.selected-alternative').forEach(c => {
              c.classList.remove('selected-alternative');
              c.querySelector('.select-alternative-btn').textContent = 'Select as Alternative';
            });
            
            altCard.classList.add('selected-alternative');
            this.textContent = 'Selected as Alternative';
            
            // Store all alternative data
            mainCard.dataset.alternative = JSON.stringify({
              name: altCard.dataset.name,
              image: altCard.dataset.image,
              sets: altCard.querySelector('.alt-sets-input').value,
              reps: altCard.querySelector('.alt-reps-input').value,
              rpe: altCard.querySelector('.alt-rpe-input').value,
              rest: altCard.querySelector('.alt-rest-input').value,
              technique: altCard.querySelector('.alt-technique-input').value,
              customImage: altCard.querySelector('.alt-custom-image-input').files.length > 0 ? 
                URL.createObjectURL(altCard.querySelector('.alt-custom-image-input').files[0]) : null,
              customVideo: altCard.querySelector('.alt-custom-video-input').files.length > 0 ? 
                URL.createObjectURL(altCard.querySelector('.alt-custom-video-input').files[0]) : null
            });
            
            // Update main card UI
            mainCard.querySelector('.add-alternative-btn').innerHTML = `
              <div class="text-center">
                <label class="form-label">Alternative Selected</label><br/>
                <i class="fas fa-check-circle fa-2x text-success"></i>
              </div>
            `;
          }
        });
      });
    }

    function populateExercises(section, category) {
      const container = section.querySelector('.exercise-list');
      container.innerHTML = '';
      exerciseData.filter(ex => ex.category === category).forEach((ex) => {
        const col = document.createElement('div');
        col.className = 'col-md-4';
        col.innerHTML = `
          <div class="exercise-card" data-name="${ex.name}" data-image="${ex.image}" data-category="${ex.category}">
            <h5>${ex.name}</h5>
            <img src="${ex.image}" alt="${ex.name}" class="img-fluid mb-2">
            <div class="exercise-details">
              <label class="form-label">SETS</label>
              <input type="number" class="form-control sets-input" min="1" value="3">

              <label class="form-label">REPS</label>
              <input type="number" class="form-control reps-input" min="1" value="10">

              <label class="form-label">RPE</label>
              <input type="number" class="form-control rpe-input" min="1" max="10" value="7">

              <label class="form-label">REST (min)</label>
              <input type="number" class="form-control rest-input" min="0" step="0.5" value="2">

              <label class="form-label">TECHNIQUE</label>
              <input type="text" class="form-control technique-input" placeholder="e.g., Drop set">

              <label class="form-label">CUSTOM IMAGE (optional)</label>
              <input type="file" class="form-control custom-image-input" accept="image/*">

              <label class="form-label">CUSTOM VIDEO (optional)</label>
              <input type="file" class="form-control custom-video-input" accept="video/*">
            </div>
            <button class="btn btn-outline-primary select-btn w-100 mt-2">Select</button>
            
            <div class="add-alternative-btn" onclick="showAlternativeSection(this)">
              <div class="text-center">
                <label class="form-label">Alternative?</label><br/>
                <i class="fas fa-plus-circle fa-2x text-primary"></i>
              </div>
            </div>
          </div>
        `;
        container.appendChild(col);
      });

      section.querySelectorAll('.select-btn').forEach(btn => {
        btn.addEventListener('click', function () {
          const card = this.closest('.exercise-card');
          card.classList.toggle('selected');
          this.textContent = card.classList.contains('selected') ? 'Selected' : 'Select';
        });
      });
    }

    document.querySelector('.exercise-filter').addEventListener('change', function () {
      populateExercises(document.querySelector('#training'), this.value);
    });

    document.getElementById('newDayBtn').addEventListener('click', () => {
      const original = document.querySelector('#training');
      const clone = original.cloneNode(true);
      clone.id = `training-${Date.now()}`;
      clone.querySelector('.day-type').value = '';
      clone.querySelector('.exercise-filter').value = '';
      clone.querySelector('.exercise-list').innerHTML = '';
      clone.querySelector('.alternative-filter-row')?.remove();

      clone.querySelector('.exercise-filter').addEventListener('change', function () {
        populateExercises(clone, this.value);
      });

      document.getElementById('trainingContainer').appendChild(clone);
    });

    document.getElementById('submitBtn').addEventListener('click', async () => {
      const planNameInput = document.querySelector('.plan-name-input');
      if (!planNameInput.value.trim()) {
        alert('Please enter a Plan Name');
        planNameInput.focus();
        return;
      }

      const allSections = document.querySelectorAll('#training, [id^=training-]');
      const sections = [];

      for (const sec of allSections) {
        const customDay = sec.querySelector('.custom-day')?.value.trim();
        const dayType = sec.querySelector('.day-type')?.value;

        const selectedCards = sec.querySelectorAll('.exercise-card.selected');
        const exercises = [];
        
        for (const card of selectedCards) {
          const exercise = {
            name: card.dataset.name,
            image: card.dataset.image,
            sets: card.querySelector('.sets-input').value,
            reps: card.querySelector('.reps-input').value,
            rpe: card.querySelector('.rpe-input').value,
            rest: card.querySelector('.rest-input').value,
            technique: card.querySelector('.technique-input').value
          };
          
          // Handle custom image upload
          const customImageInput = card.querySelector('.custom-image-input');
          if (customImageInput.files.length > 0) {
            const formData = new FormData();
            formData.append('file', customImageInput.files[0]);
            formData.append('type', 'image');
            
            const response = await fetch('upload.php', {
              method: 'POST',
              body: formData
            });
            
            const result = await response.json();
            if (result.success) {
              exercise.customImage = result.filePath;
            }
          }
          
          // Handle custom video upload
          const customVideoInput = card.querySelector('.custom-video-input');
          if (customVideoInput.files.length > 0) {
            const formData = new FormData();
            formData.append('file', customVideoInput.files[0]);
            formData.append('type', 'video');
            
            const response = await fetch('upload.php', {
              method: 'POST',
              body: formData
            });
            
            const result = await response.json();
            if (result.success) {
              exercise.customVideo = result.filePath;
            }
          }
          
          // Add alternative exercise if exists
          if (card.dataset.alternative) {
            const altData = JSON.parse(card.dataset.alternative);
            exercise.alternative = {
              name: altData.name,
              image: altData.image,
              sets: altData.sets,
              reps: altData.reps,
              rpe: altData.rpe,
              rest: altData.rest,
              technique: altData.technique
            };
            
            // Handle alternative custom image
            if (altData.customImage) {
              const formData = new FormData();
              formData.append('file', dataURItoBlob(altData.customImage));
              formData.append('type', 'image');
              
              const response = await fetch('upload.php', {
                method: 'POST',
                body: formData
              });
              
              const result = await response.json();
              if (result.success) {
                exercise.alternative.customImage = result.filePath;
              }
            }
            
            // Handle alternative custom video
            if (altData.customVideo) {
              const formData = new FormData();
              formData.append('file', dataURItoBlob(altData.customVideo));
              formData.append('type', 'video');
              
              const response = await fetch('upload.php', {
                method: 'POST',
                body: formData
              });
              
              const result = await response.json();
              if (result.success) {
                exercise.alternative.customVideo = result.filePath;
              }
            }
          }
          
          exercises.push(exercise);
        }

        if (dayType && exercises.length > 0) {
          sections.push({
            day_type: dayType,
            custom_day: !dayType ? customDay : null,
            exercises: exercises
          });
        }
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

      fetch('save_training.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
      })
      .then(res => res.text())
      .then(data => {
        alert('Plan saved successfully!');
        console.log(data);
      })
      .catch(err => {
        alert('Submission failed.');
        console.error(err);
      });
    });

    function dataURItoBlob(dataURI) {
      // Convert data URL to blob
      const byteString = atob(dataURI.split(',')[1]);
      const mimeString = dataURI.split(',')[0].split(':')[1].split(';')[0];
      const ab = new ArrayBuffer(byteString.length);
      const ia = new Uint8Array(ab);
      for (let i = 0; i < byteString.length; i++) {
        ia[i] = byteString.charCodeAt(i);
      }
      return new Blob([ab], { type: mimeString });
    }
  </script>
</body>
</html>