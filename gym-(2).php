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

  <!-- Floating scroll button -->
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
  "category": "chest"
},
{
  "name": "Incline Chest Fly Machine",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/06/Incline-Chest-Fly-Machine.gif",
  "category": "chest"
},
{
  "name": "Pec Deck Fly",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Pec-Deck-Fly.gif",
  "category": "chest"
},
{
  "name": "Dumbbell Pullover",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Dumbbell-Pullover.gif",
  "category": "chest"
},
{
  "name": "Low Cable Crossover",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Low-Cable-Crossover.gif",
  "category": "chest"
},
{
  "name": "High Cable Crossover",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/High-Cable-Crossover.gif",
  "category": "chest"
},
{
  "name": "Cable Upper Chest Crossovers",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/10/Cable-Upper-Chest-Crossovers.gif",
  "category": "chest"
},
{
  "name": "Incline Barbell Bench Press",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Incline-Barbell-Bench-Press.gif",
  "category": "chest"
},
{
  "name": "Dumbbell Fly",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Dumbbell-Fly.gif",
  "category": "chest"
},
{
  "name": "Dumbbell Bench Press",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Dumbbell-Press-1.gif",
  "category": "chest"
},
{
  "name": "Cable Crossover",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Cable-Crossover.gif",
  "category": "chest"
},
{
  "name": "One-Arm Cable Chest Press",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/12/One-Arm-Cable-Chest-Press.gif",
  "category": "chest"
},
{
  "name": "Single-Arm Cable Crossover",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/10/Single-Arm-Cable-Crossover.gif",
  "category": "chest"
},
{
  "name": "Incline Dumbbell Fly",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Incline-dumbbell-Fly.gif",
  "category": "chest"
},
{
  "name": "Incline Dumbbell Press",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Incline-Dumbbell-Press.gif",
  "category": "chest"
},
{
  "name": "Reverse Grip Incline Dumbbell Press",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/09/Reverse-Grip-Incline-Dumbbell-Press.gif",
  "category": "chest"
},
{
  "name": "Machine Fly",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/10301301-Lever-Pec-Deck-Fly_Chest_720.gif",
  "category": "chest"
},
{
  "name": "Decline Dumbbell Press",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Decline-Dumbbell-Press.gif",
  "category": "chest"
},
{
  "name": "Lever Incline Chest Press",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Lever-Incline-Chest-Press.gif",
  "category": "chest"
},
{
  "name": "Chest Dips",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Chest-Dips.gif",
  "category": "chest"
},
{
  "name": "Assisted Chest Dip",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Assisted-Chest-Dip.gif",
  "category": "chest"
},
{
  "name": "Lying Cable Fly",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Lying-Cable-Fly.gif",
  "category": "chest"
},
{
  "name": "Drop Push-Up",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Drop-Push-Up.gif",
  "category": "chest"
},
{
  "name": "Inner Chest Press Machine",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Inner-Chest-Press-Machine.gif",
  "category": "chest"
},
{
  "name": "Decline Dumbbell Fly",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Decline-Dumbbell-Fly.gif",
  "category": "chest"
},
{
  "name": "Incline Dumbbell Hammer Press",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Incline-Dumbbel-Hammer-Press.gif",
  "category": "chest"
},
{
  "name": "Dumbbell Upward Fly",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/10/Dumbbell-Upward-Fly.gif",
  "category": "chest"
},
{
  "name": "Narrow Grip Wall Push-Up",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Narrow-Grip-Wall-Push-Up.gif",
  "category": "chest"
},
{
  "name": "Shoulder Stretch Behind The Back",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/04/Shoulder-Stretch-Behind-Back.gif",
  "category": "chest"
},
{
  "name": "Decline Chest Press Machine",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/08/Decline-Chest-Press-Machine.gif",
  "category": "chest"
},
{
  "name": "Lying Chest Press Machine",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/08/Lying-Chest-Press-Machine.gif",
  "category": "chest"
},
{
  "name": "Wall Push-up",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/04/Wall-Push-ups.gif",
  "category": "chest"
},
{
  "name": "Smith Machine Hex Press",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/09/Smith-Machine-Hex-Press.gif",
  "category": "chest"
},
{
  "name": "Close-grip Incline Dumbbell Press",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/09/Close-grip-Incline-Dumbbell-Press.gif",
  "category": "chest"
},
{
  "name": "Kneeling Push-up",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/01/Kneeling-Push-up.gif",
  "category": "chest"
},
{
  "name": "Decline Cable Fly",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Decline-Cable-Fly.gif",
  "category": "chest"
},
{
  "name": "Smith Machine Bench Press",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Smith-Machine-Bench-Press.gif",
  "category": "chest"
},
{
  "name": "Smith Machine Incline Bench Press",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Smith-Machine-Incline-Bench-Press.gif",
  "category": "chest"
},
{
  "name": "Parallel Bar Dips",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/04/parallel-bar-dip.gif",
  "category": "chest"
},
{
  "name": "Back and Pec Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Back-Pec-Stretch.gif",
  "category": "chest"
},
{
  "name": "Lever Incline Hammer Chest Press",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/09/Lever-Incline-Hammer-Chest-Press.gif",
  "category": "chest"
},
{
  "name": "Lever Crossovers",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/09/Lever-Crossovers.gif",
  "category": "chest"
},
{
  "name": "Reverse Grip Dumbbell Bench Press",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Reverse-Grip-Dumbbell-Bench-Press.gif",
  "category": "chest"
},
{
  "name": "Lever Chest Press",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Lever-Chest-Press.gif",
  "category": "chest"
},
{
  "name": "Incline Push-up",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Incline-Push-Up.gif",
  "category": "chest"
},
{
  "name": "Svend Press",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Svend-Press.gif",
  "category": "chest"
},
{
  "name": "Reverse Push-up",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/09/Reverse-Push-up.gif",
  "category": "chest"
},
{
  "name": "Alternate Dumbbell Bench Press",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/09/Alternate-Dumbbell-Bench-Press.gif",
  "category": "chest"
},
{
  "name": "Close-Grip Dumbbell Press",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/10/Close-Grip-Dumbbell-Press.gif",
  "category": "chest"
},
{
  "name": "Clap Push-Up",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Clap-Push-Up.gif",
  "category": "chest"
},
{
  "name": "Above Head Chest Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Above-Head-Chest-Stretch.gif",
  "category": "chest"
},
{
  "name": "Dynamic Chest Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Dynamic-Chest-Stretch.gif",
  "category": "chest"
},
{
  "name": "Single Dumbbell Close-grip Press",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/10/Single-Dumbbell-Close-grip-Press.gif",
  "category": "chest"
},
{
  "name": "Kneeling Diamond Push-Up",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/04/Knee-Push-Up.gif",
  "category": "chest"
},
{
  "name": "Dips Between Chairs",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/04/Dips-Between-Chairs.gif",
  "category": "chest"
},
{
  "name": "Push-up With Push-up Bars",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/10/Push-up-With-Push-up-Bars.gif",
  "category": "chest"
},
{
  "name": "Smith Machine Decline Bench Press",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Smith-Machine-Decline-Bench-Press.gif",
  "category": "chest"
},
{
  "name": "One Arm Decline Cable Fly",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/One-Arm-Decline-Cable-Fly.gif",
  "category": "chest"
},
{
  "name": "Korean Dips",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/01/Korean-Dips.gif",
  "category": "chest"
},
{
  "name": "Straight Bar Dip",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/01/Straight-Bar-Dip.gif",
  "category": "chest"
},
{
  "name": "Dumbbell One Arm Reverse Grip Press",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/01/Dumbbell-One-Arm-Reverse-Grip-Press.gif",
  "category": "chest"
},
{
  "name": "Lever One-Arm Chest Press",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/08/Lever-One-Arm-Chest-Press.gif",
  "category": "chest"
},
{
  "name": "Standing One Arm Chest Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/08/Standing-one-arm-chest-stretch.gif",
  "category": "chest"
},
{
  "name": "Single-Arm Medicine Ball Push-Up",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/08/Push-Up-Medicine-Ball.gif",
  "category": "chest"
},
{
  "name": "Stability Ball Decline Push-Up",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/08/stability-ball-decline-push-ups.gif",
  "category": "chest"
},
{
  "name": "Dumbbell Pullover On Stability Ball",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/08/Dumbbell-Pullover-On-Stability-Ball.gif",
  "category": "chest"
},
{
  "name": "Stability Ball Push-Up",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/08/stability-ball-push-up.gif",
  "category": "chest"
},
{
  "name": "Dumbbell Decline One-Arm Hammer Press",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/09/Dumbbell-Decline-One-Arm-Hammer-Press.gif",
  "category": "chest"
},
{
  "name": "Pike Push-up",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Pike-Push-up.gif",
  "category": "chest"
},
{
  "name": "Weighted Push-up",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/04/Weighted-Push-up.gif",
  "category": "chest"
},
{
  "name": "Push-Up Plus",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Push-Up-Plus.gif",
  "category": "chest"
},
{
  "name": "Single-Arm Push-up",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/09/Single-Arm-Push-up.gif",
  "category": "chest"
},
{
  "name": "One-Arm Kettlebell Chest Press",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/10/One-Arm-Kettlebell-Chest-Press-on-the-Bench.gif",
  "category": "chest"
},
{
  "name": "Kettlebell Chest Press on the Floor",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/10/Kettlebell-Chest-Press-on-the-Floor.gif",
  "category": "chest"
},
{
  "name": "Wide Grip Bench Press",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/07/Wide-Grip-Barbell-Bench-Press.gif",
  "category": "chest"
},
{
  "name": "Decline Barbell Bench Press",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/03/Decline-Barbell-Bench-Press.gif",
  "category": "chest"
},
{
  "name": "One Arm Push Ups With Support",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/01/One-Arm-Push-Ups-With-Support.gif",
  "category": "chest"
},
{
  "name": "Band Standing Chest Press",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/01/Band-Standing-Chest-Press.gif",
  "category": "chest"
},
{
  "name": "Seated Chest Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Seated-Chest-Stretch.gif",
  "category": "chest"
},
{
  "name": "Foam Roller Chest Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Foam-Roller-Chest-Stretch.gif",
  "category": "chest"
},
{
  "name": "Foam Roller Front Shoulder and Chest",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Roll-Front-Shoulder-and-Chest-Lying-on-Floor.gif",
  "category": "chest"
},
{
  "name": "Assisted Reverse Stretch (Chest And Shoulder)",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Reverse-Shoulder-Stretch.gif",
  "category": "chest"
},
{
  "name": "Lying Upper Body Rotation",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Lying-Upper-Body-Rotation.gif",
  "category": "chest"
},
{
  "name": "Lever Decline Chest Press",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/01/Lever-Decline-Chest-Press.gif",
  "category": "chest"
},
{
  "name": "Fish Pose",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Fish-Pose-Matsyasana.gif",
  "category": "chest"
},
{
  "name": "Barbell One Arm Floor Press",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Barbell-One-Arm-Floor-Press.gif",
  "category": "chest"
},
{
  "name": "Incline Chest Press Machine",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Incline-Chest-Press-Machine.gif",
  "category": "chest"
},
{
  "name": "İncline Cable Fly",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Incline-Cable-Fly.gif",
  "category": "chest"
},
{
  "name": "Reverse Chest Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/11/Reverse-Chest-Stretch.gif",
  "category": "chest"
},
{
  "name": "Kneeling Landmine Press",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/12/Kneeling-Landmine-Press.gif",
  "category": "chest"
},
{
  "name": "Pike Push-Up Between Chairs",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/12/Pike-Push-Up-Between-Chairs.gif",
  "category": "chest"
},
{
  "name": "Back Slaps Wrap Around Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/12/Back-Slaps-Wrap-Around-Stretch.gif",
  "category": "chest"
},
{
  "name": "Reaction Ball Throw",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/08/Reaction-Ball-Throw-Agility-Ball-Drill-.gif",
  "category": "chest"
},
{
  "name": "Seated Cable Chest Press",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Seated-Cable-Chest-Press.gif",
  "category": "chest"
},
{
  "name": "Seated Cable Close Grip Chest Press",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Seated-Cable-Close-Grip-Chest-Press.gif",
  "category": "chest"
},
{
  "name": "Cable Half Kneeling Pallof Press",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Cable-Half-Kneeling-Pallof-Press.gif",
  "category": "chest"
},
{
  "name": "Chest and Front of Shoulder Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Chest-and-Front-of-Shoulder-Stretch.gif",
  "category": "chest"
},
{
  "name": "Forearm Push-up",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Forearm-Push-up.gif",
  "category": "chest"
},
{
  "name": "Banded Shoulder Adduction",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/06/Banded-Shoulder-Adduction.gif",
  "category": "chest"
},
{
  "name": "Band Alternate Incline Chest Press",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Band-Alternate-Incline-Chest-Press-.gif",
  "category": "chest"
},
{
  "name": "Incline Close-Grip Bench Press",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/04/Incline-Close-Grip-Bench-Press.gif",
  "category": "chest"
},
{
  "name": "Close Grip Bench Press",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Close-Grip-Bench-Press.gif",
  "category": "chest"
},
{
  "name": "Diamond Push-up",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Diamond-Push-up.gif",
  "category": "chest"
},
{
  "name": "Push-Up",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Push-Up.gif",
  "category": "chest"
},
{
  "name": "Hammer Press",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Hammer-Press.gif",
  "category": "chest"
},
{
  "name": "Chest Press Machine",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Chest-Press-Machine.gif",
  "category": "chest"
},
{
  "name": "Corner Wall Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/07/Corner-Wall-Stretch.gif",
  "category": "chest"
},
{
  "name": "Barbell Floor Press",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/07/Barbell-Floor-Press.gif",
  "category": "chest"
},
{
  "name": "Landmine Floor Chest Fly",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/10/Landmine-Floor-Chest-Fly.gif",
  "category": "chest"
},
{
  "name": "Decline Hammer Press",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/01/Decline-hammer-press.gif",
  "category": "chest"
},
{
  "name": "Close-Grip Reverse Bench Press",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Barbell-Reverse-Close-grip-Bench-Press.gif",
  "category": "chest"
},
{
  "name": "Wide-Grip Reverse Bench Press",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/10/Wide-Grip-Reverse-Bench-Press.gif",
  "category": "chest"
},
{
  "name": "Close Grip Knee Push-up",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/07/Close-Grip-Knee-Push-up.gif",
  "category": "chest"
},
{
  "name": "Push-up With Rotation",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/01/push-up-with-rotation.gif",
  "category": "chest"
},
{
  "name": "Supine Medicine Ball Chest Throw",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/06/Supine-Medicine-Ball-Chest-Throw-exercise.gif",
  "category": "chest"
},
{
  "name": "Reverse Dips",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/04/Reverse-Dips.gif",
  "category": "chest"
},
{
  "name": "Trx Chest Press",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/12/Trx-Chest-Press.gif",
  "category": "chest"
},
{
  "name": "Dumbbell Straight Arm Pullover (knees at 90 degrees)",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/11/Dumbbell-Straight-Arm-Pullover-knees-at-90-degrees.gif",
  "category": "chest"
},
{
  "name": "Trx Chest Fly",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/12/Trx-Chest-Flyes.gif",
  "category": "chest"
},
{
  "name": "Doorway Pec and Shoulder Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/01/Doorway-chest-and-sshoulder-stretch.gif",
  "category": "chest"
},
{
  "name": "Kettlebell Renegade Row",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/07/Kettlebell-Renegade-Row.gif",
  "category": "chest"
},
{
  "name": "Push-Up to Renegade Row",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/07/Push-Up-to-Renegade-Row.gif",
  "category": "chest"
},
{
  "name": "Modified Hindu Push-up",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/07/Modified-Hindu-Push-up.gif",
  "category": "chest"
},
{
  "name": "Knuckle Push-Up",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/07/Knuckle-Push-Up.gif",
  "category": "chest"
},
{
  "name": "Full Planche Push-Up",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/07/Planche-Push-Up.gif",
  "category": "chest"
},
{
  "name": "Finger Push-up",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/07/Finger-Push-up.gif",
  "category": "chest"
},
{
  "name": "Chest Tap Push-up",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/07/Chest-Tap-Push-up.gif",
  "category": "chest"
},
{
  "name": "Kettlebell Deep Push-Up",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/07/Kettlebell-Deep-Push-Up.gif",
  "category": "chest"
},
{
  "name": "Archer Push-Up",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/07/Archer-Push-Up.gif",
  "category": "chest"
},
{
  "name": "One Leg Push-Up",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/07/One-Leg-Push-Up.gif",
  "category": "chest"
},
{
  "name": "Bosu Ball Push-Up",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/07/Bosu-Ball-Push-Up.gif",
  "category": "chest"
},
{
  "name": "Resistance Band Alternating Chest Fly",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/09/Resistance-Band-Alternating-Chest-Fly.gif",
  "category": "chest"
},
{
  "name": "Dumbbell Reverse Grip 30 Degrees Incline Bench Press",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/07/Dumbbell-Reverse-Grip-30-Degrees-Incline-Bench-Press.gif",
  "category": "chest"
},
{
  "name": "Incline Landmine Press",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/07/Incline-Landmine-Press.gif",
  "category": "chest"
},
{
  "name": "Ring Dips",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/07/Ring-Dips.gif",
  "category": "chest"
},
{
  "name": "Cobra Push-up",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/08/Cobra-Push-up.gif",
  "category": "chest"
},
{
  "name": "Shoulder Tap Push-up",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/08/Shoulder-Tap-Push-up.gif",
  "category": "chest"
},
{
  "name": "Single Arm Raise Push-up",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/08/Single-Arm-Raise-Push-up.gif",
  "category": "chest"
},
{
  "name": "Suspended Push-Up",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/08/Suspended-Push-Up.gif",
  "category": "chest"
},
{
  "name": "Close-grip Dumbbell Push-Up",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/08/Close-grip-Dumbbell-Push-Up.gif",
  "category": "chest"
},
{
  "name": "Medicine Ball Push-Up",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/08/Medicine-Ball-Push-Up.gif",
  "category": "chest"
},
{
  "name": "Single-Arm Push-Up on a Medicine Ball",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/08/Single-Arm-Push-Up-on-Medicine-Ball.gif",
  "category": "chest"
},
{
  "name": "Weighted Vest Push-up",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/08/Weighted-Vest-Push-up.gif",
  "category": "chest"
},
{
  "name": "Medicine Ball Overhead Throw",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/09/Medicine-Ball-Overhead-Throw.gif",
  "category": "chest"
},
{
  "name": "Standing Medicine Ball Chest Pass",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/08/Standing-Medicine-Ball-Chest-Pass.gif",
  "category": "chest"
},
{
  "name": "One Arm Medicine Ball Slam",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2024/06/One-Arm-Medicine-Ball-Slam.gif",
  "category": "chest"
},
{
  "name": "Standing incline chest press With Resistance Band",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/05/Standing-incline-chest-press.gif",
  "category": "chest"
},
{
  "name": "Middle Chest fly With Resistance Band",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/05/Middle-fly.gif",
  "category": "chest"
},
{
  "name": "Kneeling Incline Press | Gymstick",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/05/Kneeling-Incline-Press-Gymstick.gif",
  "category": "chest"
},
{
  "name": "Low Chest Fly With Resistance Band",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/05/Low-fly.gif",
  "category": "chest"
},
{
  "name": "High Chest Fly With Resistance Band",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/05/High-Chest-Fly-With-Resistance-Band.gif",
  "category": "chest"
},
{
  "name": "Decline Push-up",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2015/07/Decline-Push-Up.gif",
  "category": "chest"
},


{
  "name": "Lean Planche",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2025/04/lean-planche-360x360.png",
  "category": "abs"
},
{
  "name": "Full Planche",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2025/04/Full-Planche.gif",
  "category": "abs"
},
{
  "name": "Side Plank Hip Adduction",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2025/03/Side-Plank-Hip-Adduction-Copenhagen-adduction.gif",
  "category": "abs"
},
{
  "name": "Medicine Ball Rotational Throw",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/12/Medicine-Ball-Rotational-Throw.gif",
  "category": "abs"
},
{
  "name": "Dragon Flag",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/07/Leg-Raise-Dragon-Flag.gif",
  "category": "abs"
},
{
  "name": "Ab Coaster Machine",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/07/Ab-Coaster-Machine.gif",
  "category": "abs"
},
{
  "name": "Cross Crunch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/07/Cross-Crunch.gif",
  "category": "abs"
},
{
  "name": "Standing Cable Crunch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/09/Standing-Cable-Crunch.gif",
  "category": "abs"
},
{
  "name": "Seated Bench Leg Pull-in",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Seated-Bench-Leg-Pull-in.gif",
  "category": "abs"
},
{
  "name": "Cross Body Mountain Climber",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/07/Cross-Body-Mountain-Climber.gif",
  "category": "abs"
},
{
  "name": "Alternate Leg Raises",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/08/Alternate-Leg-Raises.gif",
  "category": "abs"
},
{
  "name": "Crunches",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2015/11/Crunch.gif",
  "category": "abs"
},
{
  "name": "Mountain Climber",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Mountain-climber.gif",
  "category": "abs"
},
{
  "name": "Bicycle Crunch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Bicycle-Crunch.gif",
  "category": "abs"
},
{
  "name": "Lying Scissor Kick",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Lying-Scissor-Kick.gif",
  "category": "abs"
},
{
  "name": "Leg Raise",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Lying-Leg-Raise.gif",
  "category": "abs"
},
{
  "name": "Oblique Floor Crunches",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Oblique-Floor-Crunches.gif",
  "category": "abs"
},
{
  "name": "T-Cross Sit-up",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/T-Cross-Sit-up.gif",
  "category": "abs"
},
{
  "name": "Dead Bug",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Dead-Bug.gif",
  "category": "abs"
},
{
  "name": "Decline Sit-up",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Decline-Sit-up.gif",
  "category": "abs"
},
{
  "name": "Reverse Crunch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Reverse-Crunch-1.gif",
  "category": "abs"
},
{
  "name": "Kneeling Cable Crunch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Kneeling-Cable-Crunch.gif",
  "category": "abs"
},
{
  "name": "Heel Touch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Heel-Touch.gif",
  "category": "abs"
},
{
  "name": "Standing Rotation",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Standing-Rotation.gif",
  "category": "abs"
},
{
  "name": "Standing Toe Touch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Standing-Toe-Touch.gif",
  "category": "abs"
},
{
  "name": "Crunch With Leg Raise",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Crunch-With-Leg-Raise.gif",
  "category": "abs"
},
{
  "name": "Alternate Lying Floor Leg Raise",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Alternate-Lying-Floor-Leg-Raise.gif",
  "category": "abs"
},
{
  "name": "Weighted Crunch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Weighted-Crunch.gif",
  "category": "abs"
},
{
  "name": "Seated Side Crunch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Seated-Side-Crunches.gif",
  "category": "abs"
},
{
  "name": "Incline Leg Hip Raise",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Incline-Leg-Hip-Raise.gif",
  "category": "abs"
},
{
  "name": "Bodyweight Windmill",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Bodyweight-Windmill.gif",
  "category": "abs"
},
{
  "name": "Front to Side Plank",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Front-to-Side-Plank.gif",
  "category": "abs"
},
{
  "name": "Tuck Crunch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Tuck-Crunch.gif",
  "category": "abs"
},
{
  "name": "Dumbbell Side Bend",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Dumbbell-Side-Bend.gif",
  "category": "abs"
},
{
  "name": "Double Leg Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Double-Leg-Stretch.gif",
  "category": "abs"
},
{
  "name": "Spider Plank",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Spider-Plank.gif",
  "category": "abs"
},
{
  "name": "Captains Chair Leg Raise",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Captains-Chair-Leg-Raise.gif",
  "category": "abs"
},
{
  "name": "Bench Side Bend",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Bench-Side-Bend.gif",
  "category": "abs"
},
{
  "name": "Crab Twist Toe Touch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Crab-Twist-Toe-Touch.gif",
  "category": "abs"
},
{
  "name": "Quarter Sit-up",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Quarter-Sit-up.gif",
  "category": "abs"
},
{
  "name": "Weighted Sit-ups",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/weightedsitups.gif",
  "category": "abs"
},
{
  "name": "Lying Knee Raise",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Lying-Knee-Raise.gif",
  "category": "abs"
},
{
  "name": "Floor Crunch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Floor-Crunch.gif",
  "category": "abs"
},
{
  "name": "Reverse Plank",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Reverse-plank.gif",
  "category": "abs"
},
{
  "name": "Stability Ball Knee Tuck",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Stability-Ball-Knee-Tuck.gif",
  "category": "abs"
},
{
  "name": "Hanging Knee Raises",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Hanging-Knee-Raises.gif",
  "category": "abs"
},
{
  "name": "Hanging Side Knee Raises",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/10/Hanging-Side-Knee-Raises.gif",
  "category": "abs"
},
{
  "name": "Hanging Windshield Wiper",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/01/Hanging-Windshield-Wiper.gif",
  "category": "abs"
},
{
  "name": "Toes to Bar",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/01/Toes-to-Bar.gif",
  "category": "abs"
},
{
  "name": "Weighted Hanging Knee Raises",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/10/weighted-hanging-knee-raises.gif",
  "category": "abs"
},
{
  "name": "Teaser Pilates",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/08/Teaser-Pilates.gif",
  "category": "abs"
},
{
  "name": "Seated Oblique Twist",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Seated-Oblique-Twist.gif",
  "category": "abs"
},
{
  "name": "Side Bridge",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Side-Bridge.gif",
  "category": "abs"
},
{
  "name": "Plank With Arm And Leg Lift",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/04/Plank-with-Arm-and-Leg-Lift.gif",
  "category": "abs"
},
{
  "name": "Weighted Front Plank",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/04/Weighted-Front-Plank.gif",
  "category": "abs"
},
{
  "name": "Cable Side Bend",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/09/Cable-Side-Bend.gif",
  "category": "abs"
},
{
  "name": "Barbell Side Bend",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/09/Barbell-Side-Bend.gif",
  "category": "abs"
},
{
  "name": "Seated Barbell Twist",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/09/Barbell-Seated-Twist.gif",
  "category": "abs"
},
{
  "name": "Bent Over Twist",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/09/Bent-Over-Twist.gif",
  "category": "abs"
},
{
  "name": "Dumbbell V-up",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/10/Dumbbell-V-up.gif",
  "category": "abs"
},
{
  "name": "Lever Lying Crunch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/09/Lever-Lying-Crunch.gif",
  "category": "abs"
},
{
  "name": "Twisting Hyperextension",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/08/Twisting-Hyperextension.gif",
  "category": "abs"
},
{
  "name": "Ab Roller Crunch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/12/Ab-Roller-Crunch.gif",
  "category": "abs"
},
{
  "name": "Standing Cable High-To-Low Twist",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Standing-Cable-High-To-Low-Twist.gif",
  "category": "abs"
},
{
  "name": "Standing Cable Low-To-High Twist",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/04/Standing-Cable-low-to-high-Twist.gif",
  "category": "abs"
},
{
  "name": "Standing Cable Twist",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/standing-cable-twist.gif",
  "category": "abs"
},
{
  "name": "L-Sit",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/09/L-Sit.gif",
  "category": "abs"
},
{
  "name": "High Knee Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/11/High-Knee-Squat.gif",
  "category": "abs"
},
{
  "name": "Kettlebell Windmill",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/09/Kettlebell-Windmill.gif",
  "category": "abs"
},
{
  "name": "Kettlebell Swings",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/09/Kettlebell-Swings.gif",
  "category": "abs"
},
{
  "name": "Full Crunch Machine",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/07/Full-Crunch-Machine.gif",
  "category": "abs"
},
{
  "name": "Front Plank with Arm Lift",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Front-Plank-with-Arm-Lift.gif",
  "category": "abs"
},
{
  "name": "Bhujangasana | Cobra Abdominal Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/abdominal-stretch.gif",
  "category": "abs"
},
{
  "name": "Ab Straps Leg Raise",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/07/Ab-Straps-Leg-Raise.gif",
  "category": "abs"
},
{
  "name": "Boat Pose",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/01/Boat-Pose-Stretch.gif",
  "category": "abs"
},
{
  "name": "Seated Twist Machine",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/10/Lever-Seated-Twist.gif",
  "category": "abs"
},
{
  "name": "Inchworm",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/01/Inchworm.gif",
  "category": "abs"
},
{
  "name": "Front Plank With Arm And Leg Lift",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/08/Front-Plank-With-Arm-And-Leg-Lift.gif",
  "category": "abs"
},
{
  "name": "Weighted Lying Twist",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/08/weighted-lying-twist.gif",
  "category": "abs"
},
{
  "name": "Swiss Ball Rollout",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/08/swiss-ball-rollout.gif",
  "category": "abs"
},
{
  "name": "Weighted Side Bend On Stability Ball",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/08/Weighted-Side-Bend-on-stability-ball.gif",
  "category": "abs"
},
{
  "name": "Stability Ball V-Up",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/08/V-Up-Down-with-Stability-ball.gif",
  "category": "abs"
},
{
  "name": "Exercise Ball Frog Crunch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/08/Exercise-Ball-Frog-Crunch.gif",
  "category": "abs"
},
{
  "name": "Cable Seated Cross Arm Twist",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/04/Cable-Seated-Cross-Arm-Twist.gif",
  "category": "abs"
},
{
  "name": "Burpees",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/burpees.gif",
  "category": "abs"
},
{
  "name": "Standing Twist Machine",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/09/Standing-Twist-Machine.gif",
  "category": "abs"
},
{
  "name": "Seated Crunch Machine",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/09/Seated-Crunch-Machine.gif",
  "category": "abs"
},
{
  "name": "Barbell Rollout",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/08/Barbell-Rollout.gif",
  "category": "abs"
},
{
  "name": "Landmine Twist",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Landmine-Twist.gif",
  "category": "abs"
},
{
  "name": "Frog Crunch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/frog-crunch.gif",
  "category": "abs"
},
{
  "name": "Ab Wheel Rollout",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Ab-Wheel-Rollout.gif",
  "category": "abs"
},
{
  "name": "Lying Upper Body Rotation",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Lying-Upper-Body-Rotation.gif",
  "category": "abs"
},
{
  "name": "Bicycle Twisting Crunch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/01/Bicycle-Twisting-Crunch.gif",
  "category": "abs"
},
{
  "name": "Fish Pose",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Fish-Pose-Matsyasana.gif",
  "category": "abs"
},
{
  "name": "Hands In Air Dead Bug",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Dead-Bug.gif",
  "category": "abs"
},
{
  "name": "4 Point Tummy Vacuum Exercise",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/4-Point-Tummy-Vacuum-Exercise.gif",
  "category": "abs"
},
{
  "name": "Seated Flutter Kick",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Seated-Flutter-Kick.gif",
  "category": "abs"
},
{
  "name": "Seated Cable Twist",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Seated-Cable-Twist.gif",
  "category": "abs"
},
{
  "name": "Bodyweight Kneeling Sissy Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/02/Bodyweight-Kneeling-Sissy-Squat.gif",
  "category": "abs"
},
{
  "name": "Bow Pose",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Bow-Yoga-Pose.gif",
  "category": "abs"
},
{
  "name": "Kneeling T-spine Rotation",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/08/Kneeling-T-spine-Rotation.gif",
  "category": "abs"
},
{
  "name": "Standing Barbell Rollout",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/04/Standing-Barbell-Rollout.gif",
  "category": "abs"
},
{
  "name": "Side Plank Oblique Crunch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/11/Side-Plank-Oblique-Crunch.gif",
  "category": "abs"
},
{
  "name": "Medicine Ball-Sit-up Throw",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/01/Medicine-Ball-Sit-up-Throw.gif",
  "category": "abs"
},
{
  "name": "Side Bent",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/12/Side-Bent.gif",
  "category": "abs"
},
{
  "name": "Leg Scissors",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/12/Leg-Scissors.gif",
  "category": "abs"
},
{
  "name": "Abdominal Bracing",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/08/Abdominal-bracing-exercise-386x386.png",
  "category": "abs"
},
{
  "name": "Lying Toe Touches",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/12/Lying-Toe-Touches.gif",
  "category": "abs"
},
{
  "name": "Dumbbell Floor Wipers",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/06/Dumbbell-Floor-Wipers.gif",
  "category": "abs"
},
{
  "name": "Side Bridge Hip Abduction",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Side-Bridge-Hip-Abduction.gif",
  "category": "abs"
},
{
  "name": "Cable Half Kneeling Pallof Press",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Cable-Half-Kneeling-Pallof-Press.gif",
  "category": "abs"
},
{
  "name": "Snap Jumps",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/SNAP-JUMPS.gif",
  "category": "abs"
},
{
  "name": "Side Plank Leg Raises",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Side-Plank-Leg-Raises.gif",
  "category": "abs"
},
{
  "name": "Reverse Plank Kicks",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Reverse-Plank-Kicks.gif",
  "category": "abs"
},
{
  "name": "Hindu Push-ups",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Pike-to-Cobra.gif",
  "category": "abs"
},
{
  "name": "Bear Crawl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Bear-Crawl.gif",
  "category": "abs"
},
{
  "name": "High Knee Skips",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/High-Knee-Skips_Cardio.gif",
  "category": "abs"
},
{
  "name": "Double Crunches",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Double-Crunches.gif",
  "category": "abs"
},
{
  "name": "Toe Reaches",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Toe-Reaches.gif",
  "category": "abs"
},
{
  "name": "Sit-ups",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Sit-ups.gif",
  "category": "abs"
},
{
  "name": "Side Plank",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Side-Plank-1-360x360.png",
  "category": "abs"
},
{
  "name": "Plank Leg Lift",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Plank-Leg-Lift.gif",
  "category": "abs"
},
{
  "name": "Plank Knee to Elbow",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/PLANK-KNEE-TO-ELBOW.gif",
  "category": "abs"
},
{
  "name": "Russian Twist",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Russian-Twist.gif",
  "category": "abs"
},
{
  "name": "Plank",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/plank.gif",
  "category": "abs"
},
{
  "name": "Leg Pull-in Knee-ups",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Leg-Pull-In-Knee-ups.gif",
  "category": "abs"
},
{
  "name": "Glute Bridge",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Glute-Bridge-.gif",
  "category": "abs"
},
{
  "name": "Hollow Hold",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/HollowHold-360x360.png",
  "category": "abs"
},
{
  "name": "Long Arm Crunch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Long-Arm-Crunch.gif",
  "category": "abs"
},
{
  "name": "Half Wipers",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Half-Wipers.gif",
  "category": "abs"
},
{
  "name": "Jackknife Sit-ups (V-Up)",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Jackknife-Sit-ups.gif",
  "category": "abs"
},
{
  "name": "Flutter Kick",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Flutter-Kicks.gif",
  "category": "abs"
},
{
  "name": "Standing side bend",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/09/standing-side-bend.gif",
  "category": "abs"
},
{
  "name": "Suspended Ab Fall-out",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/08/Suspended-Ab-Fall-out.gif",
  "category": "abs"
},
{
  "name": "TRX Mountain Climber",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/08/TRX-Mountain-Climber.gif",
  "category": "abs"
},
{
  "name": "Side Plank Knee to Elbow",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/10/Side-Plank-Knee-to-Elbow-.gif",
  "category": "abs"
},
{
  "name": "Bodyweight Skull Crushers",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Bodyweight-Skull-Crushers.gif",
  "category": "abs"
},
{
  "name": "Straddle Planche",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Straddle-Planche.gif",
  "category": "abs"
},
{
  "name": "Half Cross Crunch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/07/Half-Cross-Crunch.gif",
  "category": "abs"
},
{
  "name": "Cable Seated Twist on Floor",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/07/Cable-Seated-Twist-on-Floor.gif",
  "category": "abs"
},
{
  "name": "Butterfly Sit-up",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/07/Butterfly-Sit-up.gif",
  "category": "abs"
},
{
  "name": "Push-up With Rotation",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/01/push-up-with-rotation.gif",
  "category": "abs"
},
{
  "name": "Side Plank Rotation",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/01/Side-Plank-Rotation.gif",
  "category": "abs"
},
{
  "name": "Prone Abdominal Hollowing",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/08/Prone-Abdominal-Hollowing-360x360.png",
  "category": "abs"
},
{
  "name": "Hell Slide",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/08/Hell-Slide.gif",
  "category": "abs"
},
{
  "name": "Half Frog Pose",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/12/Half-Frog-Pose-ardha-bhekasana.gif",
  "category": "abs"
},
{
  "name": "Medicine Ball Crunch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/07/Medicine-Ball-Crunch.gif",
  "category": "abs"
},
{
  "name": "Kettlebell Figure 8",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/09/Kettlebell-Figure-8.gif",
  "category": "abs"
},
{
  "name": "Ball Russian Twist throw with partner",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/09/Ball-Russian-Twist-throw-with-partner.gif",
  "category": "abs"
},
{
  "name": "Seated Ab Crunch Machine",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/10/Seated-Ab-Crunch-Machine.gif",
  "category": "abs"
},
{
  "name": "Dumbbell Windmill",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/07/Dumbbell-Windmill.gif",
  "category": "abs"
},
{
  "name": "One Arm Medicine Ball Slam",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2024/06/One-Arm-Medicine-Ball-Slam.gif",
  "category": "abs"
},
{
  "name": "Side Lying Feet Raise",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/06/Side-Lying-Feet-Raise.gif",
  "category": "abs"
},
{
  "name": "Dhanurasana | Rocking Bow Pose",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/05/Dhanurasana-Rocking-Bow-Pose.gif",
  "category": "abs"
},
{
  "name": "Seated Twist With Resistance Band",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/05/Seated-twist.gif",
  "category": "abs"
},
{
  "name": "Twist With Resistance Band",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/05/Twist.gif",
  "category": "abs"
},
{
  "name": "Twist down up With Resistance Band",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/05/Twist-down-up.gif",
  "category": "abs"
},
{
  "name": "Standing Side Bend | Gymstick",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/05/Standing-Side-Bend.gif",
  "category": "abs"
},
{
  "name": "Banded Lying leg and hip raise",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/05/Lying-leg-and-hip-raise.gif",
  "category": "abs"
},
{
  "name": "Banded Jack knife sit-up",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/05/Jack-knife-sit-up.gif",
  "category": "abs"
},
{
  "name": "Down to Up Twist |Gymstick",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/05/Down-to-Up-Twist-Gymstick.gif",
  "category": "abs"
},
{
  "name": "Bicycle Crunch | Gymstick",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/05/Bicycle-Crunch-Gymstick.gif",
  "category": "abs"
},
{
  "name": "Plank Jacks / Extended Leg",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2015/06/Plank-Jacks-Extended-Leg.gif",
  "category": "abs"
},


{
  "name": "Rowing Machine",
  "image": "Back / Wing, Cardio, Full Body",
  "category": "back"
},
{
  "name": "Lever Front Pulldown",
  "image": "Back / Wing",
  "category": "back"
},
{
  "name": "Pull-Up",
  "image": "Back / Wing, Calisthenic",
  "category": "back"
},
{
  "name": "Cable Rear Pulldown",
  "image": "Back / Wing",
  "category": "back"
},
{
  "name": "Lat Pulldown",
  "image": "Back / Wing",
  "category": "back"
},
{
  "name": "Seated Cable Row",
  "image": "Back / Wing",
  "category": "back"
},
{
  "name": "Barbell Bent Over Row",
  "image": "Back / Wing, Erector Spinae, Full Body",
  "category": "back"
},
{
  "name": "Cable Straight Arm Pulldown",
  "image": "Back / Wing",
  "category": "back"
},
{
  "name": "Legless Rope Climb",
  "image": "Back / Wing, Calisthenic, Full Body",
  "category": "back"
},
{
  "name": "Lever T-Bar Row",
  "image": "Back / Wing",
  "category": "back"
},
{
  "name": "Dumbbell Row",
  "image": "Back / Wing",
  "category": "back"
},
{
  "name": "Bent Over Dumbbell Row",
  "image": "Back / Wing, Erector Spinae, Full Body",
  "category": "back"
},
{
  "name": "Dumbbell Bent Over Reverse Grip Row",
  "image": "Back / Wing",
  "category": "back"
},
{
  "name": "Reverse Lat-Pulldown",
  "image": "Back / Wing",
  "category": "back"
},
{
  "name": "Muscle-Up",
  "image": "Back / Wing, Calisthenic, Full Body",
  "category": "back"
},
{
  "name": "Seated Row Machine",
  "image": "Back / Wing",
  "category": "back"
},
{
  "name": "One Arm Cable Row",
  "image": "Back / Wing",
  "category": "back"
},
{
  "name": "Reverse Grip Barbell Row",
  "image": "Back / Wing",
  "category": "back"
},
{
  "name": "Deadlift",
  "image": "Back / Wing, Erector Spinae, Hip, Leg",
  "category": "back"
},
{
  "name": "Romanian Deadlift",
  "image": "Back / Wing, Erector Spinae, Hip, Leg",
  "category": "back"
},
{
  "name": "Upper Back Stretch",
  "image": "Back / Wing",
  "category": "back"
},
{
  "name": "Kneeling High Pulley Row",
  "image": "Back / Wing, Trapezius",
  "category": "back"
},
{
  "name": "Sumo Deadlift",
  "image": "Back / Wing, Erector Spinae, Hip, Leg",
  "category": "back"
},
{
  "name": "Half Kneeling Lat Pulldown",
  "image": "Back / Wing",
  "category": "back"
},
{
  "name": "Dumbbell Straight Leg Deadlift",
  "image": "Back / Wing, Erector Spinae, Leg",
  "category": "back"
},
{
  "name": "Across Chest Shoulder Stretch",
  "image": "Back / Wing, Shoulders",
  "category": "back"
},
{
  "name": "Standing Reach Up Back rotation Stretch",
  "image": "Back / Wing, Shoulders",
  "category": "back"
},
{
  "name": "Shoulder Stretch Behind The Back",
  "image": "Back / Wing, Chest, Shoulders, Triceps",
  "category": "back"
},
{
  "name": "Smith Machine Bent Over Row",
  "image": "Back / Wing",
  "category": "back"
},
{
  "name": "Incline Reverse Grip Dumbbell Row",
  "image": "Back / Wing",
  "category": "back"
},
{
  "name": "Barbell Pullover",
  "image": "Back / Wing",
  "category": "back"
},
{
  "name": "Cable Pullover",
  "image": "Back / Wing",
  "category": "back"
},
{
  "name": "Weighted Pull-up",
  "image": "Back / Wing",
  "category": "back"
},
{
  "name": "Reverse grip Pull-up",
  "image": "Back / Wing",
  "category": "back"
},
{
  "name": "Close Grip Chin Up",
  "image": "Back / Wing, Calisthenic",
  "category": "back"
},
{
  "name": "Assisted Pull-up",
  "image": "Back / Wing",
  "category": "back"
},
{
  "name": "Table Inverted Row",
  "image": "Back / Wing",
  "category": "back"
},
{
  "name": "Cable One Arm Lat Pulldown",
  "image": "Back / Wing",
  "category": "back"
},
{
  "name": "Reverse Grip Machine Row",
  "image": "Back / Wing",
  "category": "back"
},
{
  "name": "Close Grip Cable Row",
  "image": "Back / Wing",
  "category": "back"
},
{
  "name": "Rope Straight Arm Pulldown",
  "image": "Back / Wing",
  "category": "back"
},
{
  "name": "V-bar Lat Pulldown",
  "image": "Back / Wing",
  "category": "back"
},
{
  "name": "One-Arm Barbell Row",
  "image": "Back / Wing",
  "category": "back"
},
{
  "name": "T-Bar Row",
  "image": "Back / Wing, Erector Spinae",
  "category": "back"
},
{
  "name": "Incline Cable Row",
  "image": "Back / Wing",
  "category": "back"
},
{
  "name": "Cable Bent Over Row",
  "image": "Back / Wing",
  "category": "back"
},
{
  "name": "Standing Side Bend Stretch",
  "image": "Back / Wing",
  "category": "back"
},
{
  "name": "Back and Pec Stretch",
  "image": "Back / Wing, Chest",
  "category": "back"
},
{
  "name": "Double Cable Neutral Grip Lat Pulldown On Floor",
  "image": "Back / Wing",
  "category": "back"
},
{
  "name": "Incline Barbell Row",
  "image": "Back / Wing",
  "category": "back"
},
{
  "name": "Kneeling Single Arm High Pulley Row",
  "image": "Back / Wing",
  "category": "back"
},
{
  "name": "Upside Down Pull-up",
  "image": "Back / Wing, Calisthenic",
  "category": "back"
},
{
  "name": "Swimming",
  "image": "Back / Wing, Erector Spinae, Hip, Trapezius",
  "category": "back"
},
{
  "name": "Brachialis Pull-up",
  "image": "Back / Wing, Biceps",
  "category": "back"
},
{
  "name": "Close Grip Lat-Pulldown",
  "image": "Back / Wing",
  "category": "back"
},
{
  "name": "Seated Cable Rope Row",
  "image": "Back / Wing, Erector Spinae",
  "category": "back"
},
{
  "name": "Cable Seated Pullover",
  "image": "Back / Wing",
  "category": "back"
},
{
  "name": "Scapular Protraction and Retraction",
  "image": "Back / Wing, Shoulders, Trapezius",
  "category": "back"
},
{
  "name": "Ring Inverted Row",
  "image": "Back / Wing, Calisthenic",
  "category": "back"
},
{
  "name": "Inverted Row",
  "image": "Back / Wing",
  "category": "back"
},
{
  "name": "Lever Cable Rear Pulldown",
  "image": "Back / Wing",
  "category": "back"
},
{
  "name": "Shotgun Row",
  "image": "Back / Wing",
  "category": "back"
},
{
  "name": "Elbow Reverse Push-Up",
  "image": "Back / Wing, Trapezius",
  "category": "back"
},
{
  "name": "Weighted One Arm Pull-up",
  "image": "Back / Wing",
  "category": "back"
},
{
  "name": "Cable Crossover Lat Pulldown",
  "image": "Back / Wing",
  "category": "back"
},
{
  "name": "One Arm Landmine Row",
  "image": "Back / Wing, Shoulders",
  "category": "back"
},
{
  "name": "Lever Reverse T-Bar Row",
  "image": "Back / Wing",
  "category": "back"
},
{
  "name": "Kettlebell Bent Over Row",
  "image": "Back / Wing",
  "category": "back"
},
{
  "name": "Full Range Of Motion Lat Pulldown",
  "image": "Back / Wing, Shoulders",
  "category": "back"
},
{
  "name": "Chin-Up",
  "image": "Back / Wing, Biceps",
  "category": "back"
},
{
  "name": "Seated Toe Touches",
  "image": "Back / Wing, Erector Spinae, Leg",
  "category": "back"
},
{
  "name": "L-Sit Pull-Up",
  "image": "Back / Wing, Calisthenic, Full Body",
  "category": "back"
},
{
  "name": "Back Lever",
  "image": "Back / Wing, Calisthenic, Full Body, Shoulders",
  "category": "back"
},
{
  "name": "Swing 360",
  "image": "Back / Wing, Calisthenic",
  "category": "back"
},
{
  "name": "Front Lever Pull-up",
  "image": "Back / Wing, Calisthenic, Full Body",
  "category": "back"
},
{
  "name": "Towel Shoulder Stretch",
  "image": "Back / Wing, Shoulders, Triceps",
  "category": "back"
},
{
  "name": "Foam Roller Back Stretch",
  "image": "Back / Wing, Erector Spinae",
  "category": "back"
},
{
  "name": "Foam Roller Rhomboids",
  "image": "Back / Wing, Trapezius",
  "category": "back"
},
{
  "name": "Foam Roller Upper Back",
  "image": "Back / Wing, Trapezius",
  "category": "back"
},
{
  "name": "Foam Roller Lat Stretch",
  "image": "Back / Wing",
  "category": "back"
},
{
  "name": "Lying Upper Body Rotation",
  "image": "Abs, Back / Wing, Chest, Erector Spinae, Shoulders",
  "category": "back"
},
{
  "name": "Lever Pullover",
  "image": "Back / Wing",
  "category": "back"
},
{
  "name": "One Arm Chin-Up",
  "image": "Back / Wing, Biceps",
  "category": "back"
},
{
  "name": "Scapula Pull-up",
  "image": "Back / Wing, Trapezius",
  "category": "back"
},
{
  "name": "Archer Pull-up",
  "image": "Back / Wing, Calisthenic, Full Body",
  "category": "back"
},
{
  "name": "Jumping Pull-up",
  "image": "Back / Wing",
  "category": "back"
},
{
  "name": "Commando Pull-up",
  "image": "Back / Wing",
  "category": "back"
},
{
  "name": "Behind The Neck Pull-up",
  "image": "Back / Wing",
  "category": "back"
},
{
  "name": "Cable One-Arm Pulldown",
  "image": "Back / Wing",
  "category": "back"
},
{
  "name": "Barbell Decline Bent Arm Pullover",
  "image": "Back / Wing",
  "category": "back"
},
{
  "name": "Dead Hang",
  "image": "Back / Wing",
  "category": "back"
},
{
  "name": "Isometric Pull-Up",
  "image": "Back / Wing",
  "category": "back"
},
{
  "name": "Wide Grip Barbell Bent Over Row Plus",
  "image": "Back / Wing, Trapezius",
  "category": "back"
},
{
  "name": "Wide Grip Alternate Barbell Bent Over Row Plus",
  "image": "Back / Wing, Trapezius",
  "category": "back"
},
{
  "name": "Wall Slides",
  "image": "Back / Wing, Shoulders",
  "category": "back"
},
{
  "name": "Kneeling T-spine Rotation",
  "image": "Abs, Back / Wing, Erector Spinae, Shoulders",
  "category": "back"
},
{
  "name": "Climbing Monkey Bars",
  "image": "Back / Wing, Full Body",
  "category": "back"
},
{
  "name": "Supine Spinal Twist",
  "image": "Back / Wing, Erector Spinae, Yoga",
  "category": "back"
},
{
  "name": "Back Slaps Wrap Around Stretch",
  "image": "Back / Wing, Chest, Shoulders",
  "category": "back"
},
{
  "name": "Bodyweight Row in Doorway",
  "image": "Back / Wing",
  "category": "back"
},
{
  "name": "Lever High Row",
  "image": "Back / Wing, Shoulders",
  "category": "back"
},
{
  "name": "Incline Dumbbell Hammer Row",
  "image": "Back / Wing",
  "category": "back"
},
{
  "name": "Plate Loaded Seated Row",
  "image": "Back / Wing",
  "category": "back"
},
{
  "name": "Chin Up Around the Bar",
  "image": "Back / Wing, Biceps",
  "category": "back"
},
{
  "name": "EZ-Bar Bent Arm Pullover",
  "image": "Back / Wing, Triceps",
  "category": "back"
},
{
  "name": "Banded Shoulder Extension",
  "image": "Back / Wing, Shoulders",
  "category": "back"
},
{
  "name": "Banded Shoulder Adduction",
  "image": "Back / Wing, Chest",
  "category": "back"
},
{
  "name": "Landmine T-Bar Row",
  "image": "Back / Wing, Erector Spinae",
  "category": "back"
},
{
  "name": "Cable Twisting Standing High Row",
  "image": "Back / Wing",
  "category": "back"
},
{
  "name": "Single Arm Twisting Seated Cable Row",
  "image": "Back / Wing",
  "category": "back"
},
{
  "name": "Band Alternating Lat Pulldown",
  "image": "Back / Wing",
  "category": "back"
},
{
  "name": "Band Alternating Low Row with Twist",
  "image": "Back / Wing",
  "category": "back"
},
{
  "name": "Band Seated Row",
  "image": "Back / Wing",
  "category": "back"
},
{
  "name": "Barbell Pendlay Row",
  "image": "Back / Wing, Erector Spinae",
  "category": "back"
},
{
  "name": "Standing side bend",
  "image": "Abs, Back / Wing",
  "category": "back"
},
{
  "name": "Neutral Grip Pull-up",
  "image": "Back / Wing",
  "category": "back"
},
{
  "name": "Medicine ball Overhead Slam",
  "image": "Back / Wing, Full Body, Shoulders",
  "category": "back"
},
{
  "name": "Dumbbell Seal Row",
  "image": "Back / Wing",
  "category": "back"
},
{
  "name": "Kettlebell Renegade Row",
  "image": "Back / Wing, Chest, Full Body",
  "category": "back"
},
{
  "name": "Push-Up to Renegade Row",
  "image": "Back / Wing, Chest, Full Body",
  "category": "back"
},
{
  "name": "Dumbbell Renegade Row",
  "image": "Back / Wing, Full Body",
  "category": "back"
},
{
  "name": "Band Assisted Pull-up",
  "image": "Back / Wing",
  "category": "back"
},
{
  "name": "Standing Banded Row",
  "image": "Back / Wing",
  "category": "back"
},
{
  "name": "Kneeling Pulldown With Resistance Band",
  "image": "Back / Wing",
  "category": "back"
},
{
  "name": "Bent Over Row | Gymstick",
  "image": "Back / Wing, Shoulders",
  "category": "back"
},
{
  "name": "Battle Rope",
  "image": "Back / Wing, Cardio, Full Body, Shoulders",
  "category": "back"
},


{
  "name": "Seated Zottman Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/10/Seated-Zottman-Curl.gif",
  "category": "biceps"
},
{
  "name": "Standing Barbell Concentration Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/10/Standing-Barbell-Concentration-Curl.gif",
  "category": "biceps"
},
{
  "name": "Waiter Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/09/waiter-curl.gif",
  "category": "biceps"
},
{
  "name": "Double Arm Dumbbell Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/04/Double-Arm-Dumbbell-Curl.gif",
  "category": "biceps"
},
{
  "name": "Dumbbell Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Dumbbell-Curl.gif",
  "category": "biceps"
},
{
  "name": "Barbell Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Barbell-Curl.gif",
  "category": "biceps"
},
{
  "name": "Concentration Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Concentration-Curl.gif",
  "category": "biceps"
},
{
  "name": "Dumbbell Preacher Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Dumbbell-Preacher-Curl.gif",
  "category": "biceps"
},
{
  "name": "EZ Bar Preacher Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Z-Bar-Preacher-Curl.gif",
  "category": "biceps"
},
{
  "name": "Hammer Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Hammer-Curl.gif",
  "category": "biceps"
},
{
  "name": "Seated Incline Dumbbell Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Seated-Incline-Dumbbell-Curl.gif",
  "category": "biceps"
},
{
  "name": "Lever Preacher Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/04/Lever-Preacher-Curl.gif",
  "category": "biceps"
},
{
  "name": "High Cable Single Arm Bicep Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/04/High-Cable-Single-Arm-Bicep-Curl.gif",
  "category": "biceps"
},
{
  "name": "One Arm Cable Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/One-Arm-Cable-Curl.gif",
  "category": "biceps"
},
{
  "name": "Lying Cable Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/04/lying-cable-curl.gif",
  "category": "biceps"
},
{
  "name": "Zottman Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/04/zottman-curl.gif",
  "category": "biceps"
},
{
  "name": "Dumbbell Reverse Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/04/dumbbell-reverse-curl.gif",
  "category": "biceps"
},
{
  "name": "Seated Close-Grip Concentration Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/04/Seated-close-grip-concentration-curl.gif",
  "category": "biceps"
},
{
  "name": "Biceps Leg Concentration Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/04/Biceps-Leg-Concentration-Curl.gif",
  "category": "biceps"
},
{
  "name": "Prone Incline Barbell Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/04/Prone-Incline-Biceps-Curl.gif",
  "category": "biceps"
},
{
  "name": "Overhead Cable Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/04/overhead-cable-curl.gif",
  "category": "biceps"
},
{
  "name": "Seated Hammer Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/04/Seated-Hammer-Curl.gif",
  "category": "biceps"
},
{
  "name": "Seated Biceps Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/04/seated-biceps-curl.gif",
  "category": "biceps"
},
{
  "name": "Single Arm Cable Preacher Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/04/cable-preacher-curls.gif",
  "category": "biceps"
},
{
  "name": "Cable Concentration Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/04/Cable-Concentration-Curl.gif",
  "category": "biceps"
},
{
  "name": "Reverse Grip EZ-Bar Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/08/Reverse-Grip-EZ-Bar-Curl.gif",
  "category": "biceps"
},
{
  "name": "Dumbbell Scott Hammer Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/08/Dumbbell-Scott-Hammer-Curl.gif",
  "category": "biceps"
},
{
  "name": "Lying High Bench Barbell Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/04/Lying-High-Bench-Barbell-Curl.gif",
  "category": "biceps"
},
{
  "name": "Cable Rope Hammer Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/rope-bicep-curls.gif",
  "category": "biceps"
},
{
  "name": "Biceps Curl Machine",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/09/Bicep-Curl-Machine.gif",
  "category": "biceps"
},
{
  "name": "Dumbbell High Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/09/Dumbbell-High-Curl.gif",
  "category": "biceps"
},
{
  "name": "Brachialis Pull-up",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/04/Brachialis-Pull-up.gif",
  "category": "biceps"
},
{
  "name": "Close Grip Z-Bar Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Close-Grip-Z-Bar-Curl.gif",
  "category": "biceps"
},
{
  "name": "Dumbbell Scott Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/dumbbell-scot-curl.gif",
  "category": "biceps"
},
{
  "name": "Barbell Curl On Arm Blaster",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/08/Barbell-Curl-On-Arm-Blaster.gif",
  "category": "biceps"
},
{
  "name": "Arm Blaster Hammer Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/08/Arm-Blaster-Hammer-Curl.gif",
  "category": "biceps"
},
{
  "name": "Dumbbell Curl On Arm Blaster",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/08/Dumbbell-Curl-On-Arm-Blaster.gif",
  "category": "biceps"
},
{
  "name": "Standing One Arm Chest Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/08/Standing-one-arm-chest-stretch.gif",
  "category": "biceps"
},
{
  "name": "One Arm Biceps Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/04/One-Arm-Biceps-Curl-1.gif",
  "category": "biceps"
},
{
  "name": "Chin-Up",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/03/Chin-Up.gif",
  "category": "biceps"
},
{
  "name": "Lever Biceps Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Lever-Biceps-Curl.gif",
  "category": "biceps"
},
{
  "name": "Cable Incline Biceps Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/12/Cable-Incline-Biceps-Curl.gif",
  "category": "biceps"
},
{
  "name": "One Arm Chin-Up",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/01/One-Arm-Chin-Up.gif",
  "category": "biceps"
},
{
  "name": "Dumbbell Preacher Hammer (Scott) Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Dumbbell-Preacher-Hammer-Curl.gif",
  "category": "biceps"
},
{
  "name": "One Arm Prone Dumbbell Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/One-Arm-Prone-Dumbbell-Curl.gif",
  "category": "biceps"
},
{
  "name": "Dumbbell Alternate Preacher Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Dumbbell-Alternate-Preacher-Curl.gif",
  "category": "biceps"
},
{
  "name": "Two Dumbbell Preacher Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Two-dumbbell-preacher-curl.gif",
  "category": "biceps"
},
{
  "name": "Flexor Incline Dumbbell Curls",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Flexor-Incline-Dumbbell-Curls.gif",
  "category": "biceps"
},
{
  "name": "Barbell Alternate Biceps Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Barbell-Alternate-Biceps-Curl.gif",
  "category": "biceps"
},
{
  "name": "Cable Kneeling Biceps Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/12/Cable-Kneeling-Biceps-Curl.gif",
  "category": "biceps"
},
{
  "name": "Cable Two Arm Curl on Incline Bench",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Cable-Two-Arm-Curl-on-Incline-Bench.gif",
  "category": "biceps"
},
{
  "name": "Chin Up Around the Bar",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Chin-Up-Around-the-Bar.gif",
  "category": "biceps"
},
{
  "name": "Elbow Flexion",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/06/elbow-flexion.gif",
  "category": "biceps"
},
{
  "name": "Cable Pulldown Biceps Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Cable-Pulldown-Bicep-Curl.gif",
  "category": "biceps"
},
{
  "name": "Band Biceps Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Band-Biceps-Curl.gif",
  "category": "biceps"
},
{
  "name": "Single Dumbbell Spider Hammer Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Single-Dumbbell-Spider-Hammer-Curl.gif",
  "category": "biceps"
},
{
  "name": "Cable Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/cable-curl.gif",
  "category": "biceps"
},
{
  "name": "Z-Bar Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Z-Bar-Curl.gif",
  "category": "biceps"
},
{
  "name": "Hammer Curl with Resistance Band",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/07/Hammer-Curl-with-Resistance-Band.gif",
  "category": "biceps"
},
{
  "name": "Cable Reverse Grip EZ-bar Biceps Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Cable-Reverse-Grip-EZ-bar-Biceps-Curl.gif",
  "category": "biceps"
},
{
  "name": "Standing Reverse Shoulder Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/04/Standing-Reverse-Shoulder-Stretch.gif",
  "category": "biceps"
},
{
  "name": "Barbell Drag Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/12/Barbell-Drag-Curl.gif",
  "category": "biceps"
},
{
  "name": "Close Grip Barbell Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/07/close-grip-barbell-curl.gif",
  "category": "biceps"
},
{
  "name": "One Arm Cable Bicep Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/06/One-Arm-Cable-Bicep-Curl.gif",
  "category": "biceps"
},
{
  "name": "Single Arm Reverse Grip Cable Bicep Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/06/Single-Arm-Reverse-Grip-Cable-Bicep-Curl.gif",
  "category": "biceps"
},
{
  "name": "Water Bottle Hammer Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/06/Water-Bottle-Hammer-Curl.gif",
  "category": "biceps"
},
{
  "name": "Seated Alternating Dumbbell Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/06/Seated-dumbbell-alternating-curl.gif",
  "category": "biceps"
},
{
  "name": "Seated Bicep Curl With Resistance Band",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/06/Seated-Bicep-Curl-With-Resistance-Band.gif",
  "category": "biceps"
},
{
  "name": "One-Arm Biceps Curl With Resistance Band",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/05/One-Arm-Biceps-Curl.gif",
  "category": "biceps"
},



{
  "name": "Standing Calf Raise",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Standing-Calf-Raise.gif",
  "category": "calf"
},
{
  "name": "Calf Raise",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Dumbbell-Calf-Raise.gif",
  "category": "calf"
},
{
  "name": "Calf Raise with Resistance Band",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/05/Calf-Raise-with-Resistance-Band.gif",
  "category": "calf"
},
{
  "name": "Barbell Seated Calf Raise",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/09/Barbell-Seated-Calf-Raise.gif",
  "category": "calf"
},
{
  "name": "Leg Press Calf Raise",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Leg-Press-Calf-Raise.gif",
  "category": "calf"
},
{
  "name": "Hack Squat Calf Raise",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Hack-Squat-Calf-Raise.gif",
  "category": "calf"
},
{
  "name": "Lever Seated Calf Raise",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Lever-Seated-Calf-Raise.gif",
  "category": "calf"
},
{
  "name": "Single Leg Calf Raise",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Single-Leg-Calf-Raises.gif",
  "category": "calf"
},
{
  "name": "Hack Machine One-Leg Calf Raise",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/09/Hack-Machine-One-Leg-Calf-Raise.gif",
  "category": "calf"
},
{
  "name": "Donkey Calf Raise",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/09/Donkey-Calf-Raise.gif",
  "category": "calf"
},
{
  "name": "Lever Donkey Calf Raise",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/09/Lever-Donkey-Calf-Raise.gif",
  "category": "calf"
},
{
  "name": "Bench Press Machine Standing Calf Raise",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/09/Bench-Press-Machine-Standing-Calf-Raise.gif",
  "category": "calf"
},
{
  "name": "Standing Cross Leg Hamstring Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Standing-Cross-Leg-Hamstring-Stretch.gif",
  "category": "calf"
},
{
  "name": "Standing Barbell Calf Raise",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/04/Standing-Barbell-Calf-Raise.gif",
  "category": "calf"
},
{
  "name": "Weighted Donkey Calf Raise",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/04/Weighted-Donkey-Calf-Raise.gif",
  "category": "calf"
},
{
  "name": "Squat Hold Calf Raise",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/12/Squat-Hold-Calf-Raise.gif",
  "category": "calf"
},
{
  "name": "Standing Hamstring Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Standing-Hamstring-Stretch.gif",
  "category": "calf"
},
{
  "name": "Weighted Seated Calf Raise",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/10/Weighted-Seated-Calf-Raise.gif",
  "category": "calf"
},
{
  "name": "Foam Roller Calves",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Foam-Roller-Calves.gif",
  "category": "calf"
},
{
  "name": "Band Foot External Rotation",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Resistance-Band-Foot-External-Rotation.gif",
  "category": "calf"
},
{
  "name": "Toe Extensor Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/08/Toe-Extensor-Stretch.gif",
  "category": "calf"
},
{
  "name": "Standing Dorsiflexion",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Standing-Dorsiflexion.gif",
  "category": "calf"
},
{
  "name": "Standing Wall Calf Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Standing-Wall-Calf-Stretch.gif",
  "category": "calf"
},
{
  "name": "Standing Toe Up Achilles Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Standing-Toe-Up-Achilles-Stretch.gif",
  "category": "calf"
},
{
  "name": "Standing Toe Flexor Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Standing-Toe-Flexor-Stretch.gif",
  "category": "calf"
},
{
  "name": "Standing Gastrocnemius Calf Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Standing-Gastrocnemius-Calf-Stretch.gif",
  "category": "calf"
},
{
  "name": "Single Heel Drop Calf Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Single-Heel-Drop-Calf-Stretch.gif",
  "category": "calf"
},
{
  "name": "Seated Straight Leg Calf Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Seated-Straight-Leg-Calf-Stretch.gif",
  "category": "calf"
},
{
  "name": "Lunging Straight Leg Calf Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Lunging-Straight-Leg-Calf-Stretch.gif",
  "category": "calf"
},
{
  "name": "Posterior Tibialis Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Posterior-Tibialis-Stretch.gif",
  "category": "calf"
},
{
  "name": "Foot and Ankles Stretches",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Foot-and-Ankles-Stretches.gif",
  "category": "calf"
},
{
  "name": "Foot and Ankle Rotation",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Feet-and-Ankle-Rotation.gif",
  "category": "calf"
},
{
  "name": "Calves Stretch Static Position",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Calves-Stretch-Static-Position.gif",
  "category": "calf"
},
{
  "name": "Single Leg Calves Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Single-Leg-Calves-Stretch.gif",
  "category": "calf"
},
{
  "name": "Calf Stretch With Rope",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Calf-Stretch-with-Rope.gif",
  "category": "calf"
},
{
  "name": "Crouching Heel Back Calf Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Crouching-Heel-Back-Calf-Stretch.gif",
  "category": "calf"
},
{
  "name": "Seated Calf Press on Leg Press Machine",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Seated-Calf-Press-on-Leg-Press-Machine.gif",
  "category": "calf"
},
{
  "name": "Single Calf Raise on Leg Press Machine",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Single-Calf-Raise-on-Leg-Press-Machine.gif",
  "category": "calf"
},
{
  "name": "Inner Thigh Side Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/INNER-THIGH-SIDE-STRETCH.gif",
  "category": "calf"
},
{
  "name": "Single Leg Donkey Calf Raise",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/10/Single-Leg-Donkey-Calf-Raise.gif",
  "category": "calf"
},


{
  "name": "Lean Planche",
  "image": "Abs, Calisthenic, Full Body",
  "category": "calisthenics"
},
{
  "name": "Full Planche",
  "image": "Abs, Calisthenic, Full Body",
  "category": "calisthenics"
},
{
  "name": "Frog Stand",
  "image": "Calisthenic",
  "category": "calisthenics"
},
{
  "name": "Wall Walk",
  "image": "Calisthenic, Full Body",
  "category": "calisthenics"
},
{
  "name": "Dragon Flag",
  "image": "Abs, Calisthenic",
  "category": "calisthenics"
},
{
  "name": "Human Flag",
  "image": "Calisthenic, Full Body",
  "category": "calisthenics"
},
{
  "name": "Pull-Up",
  "image": "Back / Wing, Calisthenic",
  "category": "calisthenics"
},
{
  "name": "Legless Rope Climb",
  "image": "Back / Wing, Calisthenic, Full Body",
  "category": "calisthenics"
},
{
  "name": "Muscle-Up",
  "image": "Back / Wing, Calisthenic, Full Body",
  "category": "calisthenics"
},
{
  "name": "Captains Chair Leg Raise",
  "image": "Abs, Calisthenic",
  "category": "calisthenics"
},
{
  "name": "Close Grip Chin Up",
  "image": "Back / Wing, Calisthenic",
  "category": "calisthenics"
},
{
  "name": "Hanging Knee Raises",
  "image": "Abs, Calisthenic",
  "category": "calisthenics"
},
{
  "name": "Hanging Side Knee Raises",
  "image": "Abs, Calisthenic",
  "category": "calisthenics"
},
{
  "name": "Hanging Windshield Wiper",
  "image": "Abs, Calisthenic",
  "category": "calisthenics"
},
{
  "name": "Toes to Bar",
  "image": "Abs, Calisthenic",
  "category": "calisthenics"
},
{
  "name": "Parallel Bar Dips",
  "image": "Calisthenic, Chest, Triceps",
  "category": "calisthenics"
},
{
  "name": "Handstand Push-Up",
  "image": "Calisthenic, Shoulders",
  "category": "calisthenics"
},
{
  "name": "Reverse Push-up",
  "image": "Calisthenic, Chest, Triceps",
  "category": "calisthenics"
},
{
  "name": "Cross Arm Push-up",
  "image": "Calisthenic, Triceps",
  "category": "calisthenics"
},
{
  "name": "Upside Down Pull-up",
  "image": "Back / Wing, Calisthenic",
  "category": "calisthenics"
},
{
  "name": "L-Sit",
  "image": "Abs, Calisthenic",
  "category": "calisthenics"
},
{
  "name": "Clap Push-Up",
  "image": "Calisthenic, Chest",
  "category": "calisthenics"
},
{
  "name": "Ab Straps Leg Raise",
  "image": "Abs, Calisthenic",
  "category": "calisthenics"
},
{
  "name": "Dips Between Chairs",
  "image": "Calisthenic, Chest, Triceps",
  "category": "calisthenics"
},
{
  "name": "Ring Inverted Row",
  "image": "Back / Wing, Calisthenic",
  "category": "calisthenics"
},
{
  "name": "Impossible Dips",
  "image": "Calisthenic, Full Body, Triceps",
  "category": "calisthenics"
},
{
  "name": "Korean Dips",
  "image": "Calisthenic, Chest, Full Body, Triceps",
  "category": "calisthenics"
},
{
  "name": "Straight Bar Dip",
  "image": "Calisthenic, Chest, Full Body, Triceps",
  "category": "calisthenics"
},
{
  "name": "Bench Pike Push-up",
  "image": "Calisthenic, Shoulders",
  "category": "calisthenics"
},
{
  "name": "Pike Push-up",
  "image": "Calisthenic, Chest, Shoulders",
  "category": "calisthenics"
},
{
  "name": "L-Sit Pull-Up",
  "image": "Back / Wing, Calisthenic, Full Body",
  "category": "calisthenics"
},
{
  "name": "Back Lever",
  "image": "Back / Wing, Calisthenic, Full Body, Shoulders",
  "category": "calisthenics"
},
{
  "name": "Swing 360",
  "image": "Back / Wing, Calisthenic",
  "category": "calisthenics"
},
{
  "name": "Front Lever Pull-up",
  "image": "Back / Wing, Calisthenic, Full Body",
  "category": "calisthenics"
},
{
  "name": "Single-Arm Push-up",
  "image": "Calisthenic, Chest, Triceps",
  "category": "calisthenics"
},
{
  "name": "Wall-Supported Handstand Push-Ups",
  "image": "Calisthenic, Shoulders, Triceps",
  "category": "calisthenics"
},
{
  "name": "Archer Pull-up",
  "image": "Back / Wing, Calisthenic, Full Body",
  "category": "calisthenics"
},
{
  "name": "Handstand Walk",
  "image": "Calisthenic, Full Body",
  "category": "calisthenics"
},
{
  "name": "Handstand",
  "image": "Calisthenic, Full Body",
  "category": "calisthenics"
},
{
  "name": "Forearm Push-up",
  "image": "Calisthenic, Chest, Triceps",
  "category": "calisthenics"
},
{
  "name": "Handstand Push-ups Between Benches",
  "image": "Calisthenic, Shoulders, Triceps",
  "category": "calisthenics"
},
{
  "name": "Kipping Handstand Push-up",
  "image": "Calisthenic, Full Body, Shoulders, Triceps",
  "category": "calisthenics"
},
{
  "name": "Hindu Push-ups",
  "image": "Abs, Calisthenic, Erector Spinae, Shoulders",
  "category": "calisthenics"
},
{
  "name": "Diamond Push-up",
  "image": "Calisthenic, Chest, Triceps",
  "category": "calisthenics"
},
{
  "name": "Push-Up",
  "image": "Calisthenic, Chest",
  "category": "calisthenics"
},
{
  "name": "Suspended Ab Fall-out",
  "image": "Abs, Calisthenic",
  "category": "calisthenics"
},
{
  "name": "Bodyweight Skull Crushers",
  "image": "Abs, Calisthenic, Full Body, Triceps",
  "category": "calisthenics"
},
{
  "name": "Straddle Planche",
  "image": "Abs, Calisthenic, Full Body",
  "category": "calisthenics"
},
{
  "name": "Full Planche Push-Up",
  "image": "Calisthenic, Chest, Full Body, Triceps",
  "category": "calisthenics"
},
{
  "name": "Finger Push-up",
  "image": "Calisthenic, Chest",
  "category": "calisthenics"
},
{
  "name": "Chest Tap Push-up",
  "image": "Calisthenic, Chest",
  "category": "calisthenics"
},
{
  "name": "Archer Push-Up",
  "image": "Calisthenic, Chest, Full Body, Triceps",
  "category": "calisthenics"
},
{
  "name": "Ring Dips",
  "image": "Calisthenic, Chest, Full Body, Triceps",
  "category": "calisthenics"
},
{
  "name": "Single Arm Raise Push-up",
  "image": "Calisthenic, Chest, Triceps",
  "category": "calisthenics"
},
      

{
  "name": "5 Dot Drills",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/12/5-Dot-drills-agility-exercise.gif",
  "category": "cardio"
},
{
  "name": "Navy Seal Burpee",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/10/Navy-Seal-Burpee.gif",
  "category": "cardio"
},
{
  "name": "Depth Jump to Hurdle Hop",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/09/Depth-Jump-to-Hurdle-Hop.gif",
  "category": "cardio"
},
{
  "name": "Power Lunge",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/09/power-lunge.gif",
  "category": "cardio"
},
{
  "name": "Shadow Boxing",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/09/shadow-boxing-workout.gif",
  "category": "cardio"
},
{
  "name": "Riding Outdoor Bicycle",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Riding-Outdoor-Bicycle.gif",
  "category": "cardio"
},
{
  "name": "Walking",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/09/Walking.gif",
  "category": "cardio"
},
{
  "name": "Briskly Walking",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/09/Briskly-Walking.gif",
  "category": "cardio"
},
{
  "name": "Running",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/07/Run.gif",
  "category": "cardio"
},
{
  "name": "Sprint",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/06/sprint.gif",
  "category": "cardio"
},
{
  "name": "Walk Wave Machine",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/10/Walk-Wave-Machine.gif",
  "category": "cardio"
},
{
  "name": "Jump Rope",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Jump-Rope.gif",
  "category": "cardio"
},
{
  "name": "Bike",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Bike.gif",
  "category": "cardio"
},
{
  "name": "Treadmill",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Treadmill-.gif",
  "category": "cardio"
},
{
  "name": "Incline Treadmill",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Incline-Treadmill.gif",
  "category": "cardio"
},
{
  "name": "Rowing Machine",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Rowing-Machine.gif",
  "category": "cardio"
},
{
  "name": "Manual Treadmill",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Assault-Air-Runner.gif",
  "category": "cardio"
},
{
  "name": "Elliptical Machine",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/10/Elliptical-Machine.gif",
  "category": "cardio"
},
{
  "name": "Stair Climber Machine",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/10/Walking-on-Stepmill.gif",
  "category": "cardio"
},
{
  "name": "Elbow To Knee Twists",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/09/Elbow-To-Knee-Twists.gif",
  "category": "cardio"
},
{
  "name": "Push-up Toe Touch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Push-up-Toe-Touch.gif",
  "category": "cardio"
},
{
  "name": "Mountain Climber",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Mountain-climber.gif",
  "category": "cardio"
},
{
  "name": "Bicycle Crunch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Bicycle-Crunch.gif",
  "category": "cardio"
},
{
  "name": "T-Cross Sit-up",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/T-Cross-Sit-up.gif",
  "category": "cardio"
},
{
  "name": "Power Skips",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/09/Power-Skips.gif",
  "category": "cardio"
},
{
  "name": "Plyo Jacks",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/09/Plyo-Jacks.gif",
  "category": "cardio"
},
{
  "name": "Split Jacks",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/09/Split-Jacks.gif",
  "category": "cardio"
},
{
  "name": "Butt Kicks",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/10/Butt-Kicks.gif",
  "category": "cardio"
},
{
  "name": "Fast Feet Run",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/09/Fast-Feet-Run.gif",
  "category": "cardio"
},
{
  "name": "Wheel Run",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/09/Wheel-Run.gif",
  "category": "cardio"
},
{
  "name": "Zig Zag Hops Plyometric",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Zig-Zag-Hops-Plyometric.gif",
  "category": "cardio"
},
{
  "name": "Bodyweight Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/bodyweight-squat-full-version.gif",
  "category": "cardio"
},
{
  "name": "Lateral Speed Step",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Lateral-Speed-Step.gif",
  "category": "cardio"
},
{
  "name": "Curtsy Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Curtsey-Squat.gif",
  "category": "cardio"
},
{
  "name": "Split Jump Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Split-Squat.gif",
  "category": "cardio"
},
{
  "name": "Backward Jump",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Backward-Jumping.gif",
  "category": "cardio"
},
{
  "name": "Jumping jack",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Jumping-jack.gif",
  "category": "cardio"
},
{
  "name": "Single Leg Broad Jump",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Single-Leg-Broad-Jump.gif",
  "category": "cardio"
},
{
  "name": "Spider Plank",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Spider-Plank.gif",
  "category": "cardio"
},
{
  "name": "Run in Place",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/09/Run-in-Place-exercise.gif",
  "category": "cardio"
},
{
  "name": "Jump Squats",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Jump-Squat.gif",
  "category": "cardio"
},
{
  "name": "Short Stride Run",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/09/Short-Stride-Run.gif",
  "category": "cardio"
},
{
  "name": "Lateral Step-up",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/04/Lateral-Step-up.gif",
  "category": "cardio"
},
{
  "name": "Step Up + Opposite Elbow to Knee Twist",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/04/Step-Up-Opposite-Elbow-to-Knee-Twist.gif",
  "category": "cardio"
},
{
  "name": "Band Assisted Sprinter Run",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/10/Band-Assisted-Sprinter-Run.gif",
  "category": "cardio"
},
{
  "name": "Backward Running",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/08/Backwards-Running.gif",
  "category": "cardio"
},
{
  "name": "Side Shuttle",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/09/Side-Shuttle.gif",
  "category": "cardio"
},
{
  "name": "Tuck Jump",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/09/Tuck-Jump.gif",
  "category": "cardio"
},
{
  "name": "High Knee Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/11/High-Knee-Squat.gif",
  "category": "cardio"
},
{
  "name": "Boxer Shuffle Cardio",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Boxer-Shuffle-Cardio.gif",
  "category": "cardio"
},
{
  "name": "Jab Boxing",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/10/Jab-Boxing.gif",
  "category": "cardio"
},
{
  "name": "Punches",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/09/Punches.gif",
  "category": "cardio"
},
{
  "name": "Right Uppercut",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/08/Right-Uppercut-Boxing.gif",
  "category": "cardio"
},
{
  "name": "Right Cross",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/08/Right-Cross-Boxing.gif",
  "category": "cardio"
},
{
  "name": "Hook Kick",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Hook-Kick-Kickboxing-with-boxing-bag.gif",
  "category": "cardio"
},
{
  "name": "Boxing Right Cross",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Boxing-Right-Cross-with-boxing-bag.gif",
  "category": "cardio"
},
{
  "name": "Walking High Knee Lunges",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/09/Walking-High-Knee-Lunges.gif",
  "category": "cardio"
},
{
  "name": "High Knees Lift Run",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/09/Run-in-Place.gif",
  "category": "cardio"
},
{
  "name": "Jack Burpees",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/10/Jack-Burpees.gif",
  "category": "cardio"
},
{
  "name": "Astride Jumps",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Astride-Jumps.gif",
  "category": "cardio"
},
{
  "name": "Long Jump",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/03/Long-Jump-Plyometrics.gif",
  "category": "cardio"
},
{
  "name": "Front Plank With Arm And Leg Lift",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/08/Front-Plank-With-Arm-And-Leg-Lift.gif",
  "category": "cardio"
},
{
  "name": "Kettlebell Clean and Jerk",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Kettlebell-Clean-and-Jerk.gif",
  "category": "cardio"
},
{
  "name": "Dumbbell Burpees",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Dumbbell-Burpees.gif",
  "category": "cardio"
},
{
  "name": "Ski Step",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/04/Ski-Step.gif",
  "category": "cardio"
},
{
  "name": "Dumbbell Split Jump",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/04/Dumbbell-Split-Jump.gif",
  "category": "cardio"
},
{
  "name": "Dumbbell Jump Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/04/Dumbbell-Jump-Squat.gif",
  "category": "cardio"
},
{
  "name": "Burpees",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/burpees.gif",
  "category": "cardio"
},
{
  "name": "Vibration Plate",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/06/Vibrate-Plate-Standing.gif",
  "category": "cardio"
},
{
  "name": "High Knees Against Wall",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/09/High-Knees-against-wall.gif",
  "category": "cardio"
},
{
  "name": "Vertical Mountain Climber",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/07/Vertical-Mountain-Climber.gif",
  "category": "cardio"
},
{
  "name": "Single Leg Hip Thrust Jump",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Single-Leg-Hip-Thrust-Jump.gif",
  "category": "cardio"
},
{
  "name": "Cross Body Push-up",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Cross-Body-Push-up_Plyometric.gif",
  "category": "cardio"
},
{
  "name": "Box Jump to Pistol Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/02/Box-Jump-to-Pistol-Squat.gif",
  "category": "cardio"
},
{
  "name": "Box Jump 2 to 1",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/02/Box-Jump-2-to-1.gif",
  "category": "cardio"
},
{
  "name": "Box Jump 1 to 2",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/02/Box-Jump-1-to-2.gif",
  "category": "cardio"
},
{
  "name": "Single Leg Box Jump",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/02/Single-Leg-Box-Jump.gif",
  "category": "cardio"
},
{
  "name": "Stationary Bike Run",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Stationary-Bike-Run.gif",
  "category": "cardio"
},
{
  "name": "Hands Bike",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Hands-Bike.gif",
  "category": "cardio"
},
{
  "name": "Squat Tuck Jump",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Squat-Tuck-Jump.gif",
  "category": "cardio"
},
{
  "name": "1-2 Stick Drill",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/04/1-2-Stick-Drill-Plyometrics.gif",
  "category": "cardio"
},
{
  "name": "Step Up with Knee Raises",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Step-up.gif",
  "category": "cardio"
},
{
  "name": "Snap Jumps",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/SNAP-JUMPS.gif",
  "category": "cardio"
},
{
  "name": "Bear Crawl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Bear-Crawl.gif",
  "category": "cardio"
},
{
  "name": "High Knee Run",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/08/High-Knee-Run.gif",
  "category": "cardio"
},
{
  "name": "High Knee Skips",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/High-Knee-Skips_Cardio.gif",
  "category": "cardio"
},
{
  "name": "Skater",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Skater.gif",
  "category": "cardio"
},
{
  "name": "Assault AirBike",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/06/Assault-AirBike.gif",
  "category": "cardio"
},
{
  "name": "Recumbent Exercise Bike",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/06/Recumbent-Exercise-Bike.gif",
  "category": "cardio"
},
{
  "name": "The Box Jump",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2015/07/The-Box-Jump.gif",
  "category": "cardio"
},
{
  "name": "Battle Rope",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2015/07/Battle-Rope.gif",
  "category": "cardio"
},
      

{
  "name": "Dumbbell Good Morning",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/10/Dumbbell-Good-Morning.gif",
  "category": "erector"
},
{
  "name": "Dumbbell Deadlift",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/09/dumbbell-deadlifts.gif",
  "category": "erector"
},
{
  "name": "Dumbbell Sumo Deadlift",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/09/dumbbell-sumo-deadlift.gif",
  "category": "erector"
},
{
  "name": "Seated Back Extension",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/seated-back-extension.gif",
  "category": "erector"
},
{
  "name": "Barbell Bent Over Row",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Barbell-Bent-Over-Row.gif",
  "category": "erector"
},
{
  "name": "Bent Over Dumbbell Row",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Bent-Over-Dumbbell-Row.gif",
  "category": "erector"
},
{
  "name": "Deadlift",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Barbell-Deadlift.gif",
  "category": "erector"
},
{
  "name": "Romanian Deadlift",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Barbell-Romanian-Deadlift.gif",
  "category": "erector"
},
{
  "name": "Sphinx Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Sphinx-Stretch.gif",
  "category": "erector"
},
{
  "name": "Good Morning",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Barbell-Good-Morning.gif",
  "category": "erector"
},
{
  "name": "Weighted Back Extension",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Weighted-Back-Extension.gif",
  "category": "erector"
},
{
  "name": "Dumbbell Romanian Deadlift",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Dumbbell-Romanian-Deadlift.gif",
  "category": "erector"
},
{
  "name": "Sumo Deadlift",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/04/Barbell-Sumo-Deadlift.gif",
  "category": "erector"
},
{
  "name": "Dumbbell Straight Leg Deadlift",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/04/Dumbbell-Straight-Leg-Deadlift.gif",
  "category": "erector"
},
{
  "name": "Seated Hamstring Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Seated-Hamstring-Stretch.gif",
  "category": "erector"
},
{
  "name": "Kettlebell Single Leg Deadlift",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Kettlebell-Single-Leg-Deadlift.gif",
  "category": "erector"
},
{
  "name": "Hyperextension",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/hyperextension.gif",
  "category": "erector"
},
{
  "name": "Floor Hyperextension",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/04/Floor-Hyperextension-1.gif",
  "category": "erector"
},
{
  "name": "Flat Bench Hyperextension",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/04/Flat-Bench-Hyperextension.gif",
  "category": "erector"
},
{
  "name": "Reverse Hyperextension Machine",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Reverse-Hyperextension-Machine.gif",
  "category": "erector"
},
{
  "name": "T-Bar Row",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/04/t-bar-rows.gif",
  "category": "erector"
},
{
  "name": "Smith Machine Good Morning",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Smith-Machine-Good-Morning.gif",
  "category": "erector"
},
{
  "name": "Cable Pull Through",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Cable-Pull-Through.gif",
  "category": "erector"
},
{
  "name": "Twisting Hyperextension",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/08/Twisting-Hyperextension.gif",
  "category": "erector"
},
{
  "name": "Swimming",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Swimming.gif",
  "category": "erector"
},
{
  "name": "Frog Reverse Hyperextension",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/09/Reverse-Hyperextensions.gif",
  "category": "erector"
},
{
  "name": "Bird Dog",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/07/Bird-Dog.gif",
  "category": "erector"
},
{
  "name": "Seated Cable Rope Row",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Seated-Cable-Rope-Row.gif",
  "category": "erector"
},
{
  "name": "Kettlebell Deadlift",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/kettlebell-deadlift.gif",
  "category": "erector"
},
{
  "name": "Standing Toe Touches",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/04/Standing-Toe-Touches.gif",
  "category": "erector"
},
{
  "name": "Seated Toe Touches",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Seated-Toe-Touches.gif",
  "category": "erector"
},
{
  "name": "Foam Roller Back Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Roll-Upper-Back.gif",
  "category": "erector"
},
{
  "name": "Lying Upper Body Rotation",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Lying-Upper-Body-Rotation.gif",
  "category": "erector"
},
{
  "name": "Stiff Leg Deadlift",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/01/Stiff-Leg-Deadlift.gif",
  "category": "erector"
},
{
  "name": "Kneeling Back Rotation",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Kneeling-Back-Rotation-Stretch.gif",
  "category": "erector"
},
{
  "name": "Bow Pose",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Bow-Yoga-Pose.gif",
  "category": "erector"
},
{
  "name": "Cat Cow Pose",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/cat-cow.gif",
  "category": "erector"
},
{
  "name": "Kneeling T-spine Rotation",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/08/Kneeling-T-spine-Rotation.gif",
  "category": "erector"
},
{
  "name": "Supine Spinal Twist",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/12/Supine-Spinal-Twist.gif",
  "category": "erector"
},
{
  "name": "Landmine T-Bar Row",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/04/t-bar-rows.gif",
  "category": "erector"
},
{
  "name": "Barbell Pendlay Row",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/07/Barbell-Pendlay-Row.gif",
  "category": "erector"
},
{
  "name": "Superman",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Superman-exercise.gif",
  "category": "erector"
},
{
  "name": "Hindu Push-ups",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Pike-to-Cobra.gif",
  "category": "erector"
},
{
  "name": "Arm Leg Raises",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/arm-leg-raise.gif",
  "category": "erector"
},
{
  "name": "Dumbbell Pull Through",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/10/Dumbbell-Pull-Through.gif",
  "category": "erector"
},
{
  "name": "Glute Ham Raise",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/07/Glute-Ham-Raise.gif",
  "category": "erector"
},
{
  "name": "Push-up With Rotation",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/01/push-up-with-rotation.gif",
  "category": "erector"
},
{
  "name": "Side Plank Rotation",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/01/Side-Plank-Rotation.gif",
  "category": "erector"
},
{
  "name": "Kettlebell Figure 8",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/09/Kettlebell-Figure-8.gif",
  "category": "erector"
},
{
  "name": "Barbell Single Leg Deadlift",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/09/Barbell-Single-Leg-Deadlift.gif",
  "category": "erector"
},
{
  "name": "Dumbbell Single Leg Deadlift",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/09/Dumbbell-Single-Leg-Deadlift.gif",
  "category": "erector"
},
{
  "name": "Good Morning With Resistance Band",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/07/Good-Morning-With-Resistance-Band.gif",
  "category": "erector"
},
{
  "name": "Rolling Like a Ball",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/07/Rolling-Like-a-Ball-crab.gif",
  "category": "erector"
},
{
  "name": "Dhanurasana | Rocking Bow Pose",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/05/Dhanurasana-Rocking-Bow-Pose.gif",
  "category": "erector"
},
{
  "name": "Swing | Gymstick",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/05/Swing-Gymstick.gif",
  "category": "erector"
},
{
  "name": "Single Leg Reverse Hyperextension | Gymstick",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/05/Single-Leg-Reverse-Hyperextension.gif",
  "category": "erector"
},

{
  "name": "Seated Zottman Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/10/Seated-Zottman-Curl.gif",
  "category": "forearm"
},
{
  "name": "Wrist Roller",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/08/wrist-roller.gif",
  "category": "forearm"
},
{
  "name": "Dumbbell Seated Neutral Wrist Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Dumbbell-Seated-Neutral-Wrist-Curl.gif",
  "category": "forearm"
},
{
  "name": "Dumbbell Wrist Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Dumbbell-Wrist-Curl.gif",
  "category": "forearm"
},
{
  "name": "Barbell Reverse Wrist Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Barbell-Reverse-Wrist-Curl.gif",
  "category": "forearm"
},
{
  "name": "Wrist Circles Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Wrist-Circles-Stretch.gif",
  "category": "forearm"
},
{
  "name": "Barbell Reverse Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Barbell-Reverse-Curl.gif",
  "category": "forearm"
},
{
  "name": "Cable One-Arm Wrist Curl On Floor",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/09/Cable-One-Arm-Wrist-Curl-On-Floor.gif",
  "category": "forearm"
},
{
  "name": "Hand Gripper",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/01/Hand-Gripper.gif",
  "category": "forearm"
},
{
  "name": "Dumbbell Reverse Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/04/dumbbell-reverse-curl.gif",
  "category": "forearm"
},
{
  "name": "Seated Hammer Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/04/Seated-Hammer-Curl.gif",
  "category": "forearm"
},
{
  "name": "Reverse Grip EZ-Bar Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/08/Reverse-Grip-EZ-Bar-Curl.gif",
  "category": "forearm"
},
{
  "name": "Dumbbell Scott Hammer Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/08/Dumbbell-Scott-Hammer-Curl.gif",
  "category": "forearm"
},
{
  "name": "Behind The Back Barbell Wrist Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Behind-The-Back-Barbell-Wrist-Curl.gif",
  "category": "forearm"
},
{
  "name": "Standing One Arm Chest Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/08/Standing-one-arm-chest-stretch.gif",
  "category": "forearm"
},
{
  "name": "Wrist Ulnar Deviator And Extensor Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/03/Wrist-Ulnar-Deviator-And-Extensor-Stretch.gif",
  "category": "forearm"
},
{
  "name": "Reverse Wrist Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/03/reverse-Wrist-Stretch.gif",
  "category": "forearm"
},
{
  "name": "Wrist Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/03/Wrist-Stretch.gif",
  "category": "forearm"
},
{
  "name": "Dumbbell Preacher Hammer (Scott) Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Dumbbell-Preacher-Hammer-Curl.gif",
  "category": "forearm"
},
{
  "name": "Weighted Neutral Wrist Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Weighted-Wrist-Curl.gif",
  "category": "forearm"
},
{
  "name": "Single Dumbbell Spider Hammer Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Single-Dumbbell-Spider-Hammer-Curl.gif",
  "category": "forearm"
},
{
  "name": "Reverse Wrist Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Reverse-Wrist-Curl.gif",
  "category": "forearm"
},
{
  "name": "Wrist Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/barbell-Wrist-Curl.gif",
  "category": "forearm"
},
{
  "name": "Hammer Curl with Resistance Band",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/07/Hammer-Curl-with-Resistance-Band.gif",
  "category": "forearm"
},
{
  "name": "Cable Reverse Grip EZ-bar Biceps Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Cable-Reverse-Grip-EZ-bar-Biceps-Curl.gif",
  "category": "forearm"
},
{
  "name": "Barbell Finger Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/09/Barbell-Finger-Curl.gif",
  "category": "forearm"
},
{
  "name": "Dumbbell Finger Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/09/Dumbbell-Finger-Curl.gif",
  "category": "forearm"
},
{
  "name": "Single Arm Reverse Grip Cable Bicep Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/06/Single-Arm-Reverse-Grip-Cable-Bicep-Curl.gif",
  "category": "forearm"
},
{
  "name": "Barbell Reverse Wrist Curl Over a Bench",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/06/Barbell-Reverse-Wrist-Curl-Over-a-Bench.gif",
  "category": "forearm"
},
{
  "name": "Water Bottle Hammer Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/06/Water-Bottle-Hammer-Curl.gif",
  "category": "forearm"
},



{
  "name": "Lean Planche",
  "image": "Abs, Calisthenic, Full Body",
  "category": "fullbody"
},
{
  "name": "Full Planche",
  "image": "Abs, Calisthenic, Full Body",
  "category": "fullbody"
},
{
  "name": "Side Plank Hip Adduction",
  "image": "Abs, Full Body, Hip",
  "category": "fullbody"
},
{
  "name": "Navy Seal Burpee",
  "image": "Cardio, Full Body",
  "category": "fullbody"
},
{
  "name": "Dumbbell Walking Lunge",
  "image": "Full Body, Hip, Leg",
  "category": "fullbody"
},
{
  "name": "Dumbbell Push Press",
  "image": "Full Body, Shoulders",
  "category": "fullbody"
},
{
  "name": "Dumbbell Deadlift",
  "image": "Erector Spinae, Full Body, Hip, Leg",
  "category": "fullbody"
},
{
  "name": "Dumbbell Sumo Deadlift",
  "image": "Erector Spinae, Full Body, Hip, Leg",
  "category": "fullbody"
},
{
  "name": "Backward Medicine Ball Throw",
  "image": "Full Body",
  "category": "fullbody"
},
{
  "name": "Zercher Carry",
  "image": "Full Body",
  "category": "fullbody"
},
{
  "name": "Wall Walk",
  "image": "Calisthenic, Full Body",
  "category": "fullbody"
},
{
  "name": "Kettlebell Hang Clean",
  "image": "Full Body",
  "category": "fullbody"
},
{
  "name": "Dumbbell Power Clean",
  "image": "Full Body",
  "category": "fullbody"
},
{
  "name": "Dumbbell Devil Press",
  "image": "Full Body",
  "category": "fullbody"
},
{
  "name": "Overhead Squat",
  "image": "Full Body",
  "category": "fullbody"
},
{
  "name": "Ski Ergometer",
  "image": "Full Body",
  "category": "fullbody"
},
{
  "name": "Human Flag",
  "image": "Calisthenic, Full Body",
  "category": "fullbody"
},
{
  "name": "Farmer's Walk",
  "image": "Full Body",
  "category": "fullbody"
},
{
  "name": "Log Lift",
  "image": "Full Body",
  "category": "fullbody"
},
{
  "name": "Tire Sledge Hammer",
  "image": "Full Body",
  "category": "fullbody"
},
{
  "name": "Tire Flip",
  "image": "Full Body",
  "category": "fullbody"
},
{
  "name": "Barbell Snatch",
  "image": "Full Body",
  "category": "fullbody"
},
{
  "name": "Power Snatch",
  "image": "Full Body",
  "category": "fullbody"
},
{
  "name": "Muscle Snatch",
  "image": "Full Body",
  "category": "fullbody"
},
{
  "name": "Heaving Snatch Balance",
  "image": "Full Body",
  "category": "fullbody"
},
{
  "name": "Barbell Hang Clean",
  "image": "Full Body",
  "category": "fullbody"
},
{
  "name": "Rowing Machine",
  "image": "Back / Wing, Cardio, Full Body",
  "category": "fullbody"
},
{
  "name": "Barbell Bent Over Row",
  "image": "Back / Wing, Erector Spinae, Full Body",
  "category": "fullbody"
},
{
  "name": "Legless Rope Climb",
  "image": "Back / Wing, Calisthenic, Full Body",
  "category": "fullbody"
},
{
  "name": "Push-up Toe Touch",
  "image": "Cardio, Full Body",
  "category": "fullbody"
},
{
  "name": "Bent Over Dumbbell Row",
  "image": "Back / Wing, Erector Spinae, Full Body",
  "category": "fullbody"
},
{
  "name": "Muscle-Up",
  "image": "Back / Wing, Calisthenic, Full Body",
  "category": "fullbody"
},
{
  "name": "Push Press",
  "image": "Full Body, Shoulders",
  "category": "fullbody"
},
{
  "name": "Landmine Squat to Press",
  "image": "Full Body, Hip, Leg, Shoulders",
  "category": "fullbody"
},
{
  "name": "Barbell Clean and Press",
  "image": "Full Body, Leg, Shoulders",
  "category": "fullbody"
},
{
  "name": "Power Clean",
  "image": "Full Body",
  "category": "fullbody"
},
{
  "name": "Turkish Get-up",
  "image": "Full Body",
  "category": "fullbody"
},
{
  "name": "Kettlebell Swings",
  "image": "Abs, Full Body, Hip, Leg, Shoulders",
  "category": "fullbody"
},
{
  "name": "One Arm Kettlebell Snatch",
  "image": "Full Body, Hip, Leg, Shoulders",
  "category": "fullbody"
},
{
  "name": "Impossible Dips",
  "image": "Calisthenic, Full Body, Triceps",
  "category": "fullbody"
},
{
  "name": "Korean Dips",
  "image": "Calisthenic, Chest, Full Body, Triceps",
  "category": "fullbody"
},
{
  "name": "Straight Bar Dip",
  "image": "Calisthenic, Chest, Full Body, Triceps",
  "category": "fullbody"
},
{
  "name": "Kettlebell Clean and Jerk",
  "image": "Cardio, Full Body, Hip, Leg, Shoulders",
  "category": "fullbody"
},
{
  "name": "Dumbbell Burpees",
  "image": "Cardio, Full Body",
  "category": "fullbody"
},
{
  "name": "Dumbbell Jump Squat",
  "image": "Cardio, Full Body, Hip, Leg",
  "category": "fullbody"
},
{
  "name": "Burpees",
  "image": "Abs, Cardio, Full Body, Hip, Leg",
  "category": "fullbody"
},
{
  "name": "L-Sit Pull-Up",
  "image": "Back / Wing, Calisthenic, Full Body",
  "category": "fullbody"
},
{
  "name": "Back Lever",
  "image": "Back / Wing, Calisthenic, Full Body, Shoulders",
  "category": "fullbody"
},
{
  "name": "Front Lever Pull-up",
  "image": "Back / Wing, Calisthenic, Full Body",
  "category": "fullbody"
},
{
  "name": "One Arm Dumbbell Snatch",
  "image": "Full Body, Hip, Leg, Shoulders",
  "category": "fullbody"
},
{
  "name": "Archer Pull-up",
  "image": "Back / Wing, Calisthenic, Full Body",
  "category": "fullbody"
},
{
  "name": "Cross Body Push-up",
  "image": "Cardio, Full Body",
  "category": "fullbody"
},
{
  "name": "Trap Bar Jump Squat",
  "image": "Full Body, Hip, Leg",
  "category": "fullbody"
},
{
  "name": "Medicine Ball-Sit-up Throw",
  "image": "Abs, Full Body",
  "category": "fullbody"
},
{
  "name": "Barbell Jump Squat",
  "image": "Full Body, Hip, Leg",
  "category": "fullbody"
},
{
  "name": "Handstand Walk",
  "image": "Calisthenic, Full Body",
  "category": "fullbody"
},
{
  "name": "Handstand",
  "image": "Calisthenic, Full Body",
  "category": "fullbody"
},
{
  "name": "Kettlebell Clean and Press",
  "image": "Full Body, Hip, Leg, Shoulders",
  "category": "fullbody"
},
{
  "name": "Climbing Monkey Bars",
  "image": "Back / Wing, Full Body",
  "category": "fullbody"
},
{
  "name": "Kipping Handstand Push-up",
  "image": "Calisthenic, Full Body, Shoulders, Triceps",
  "category": "fullbody"
},
{
  "name": "Snap Jumps",
  "image": "Abs, Cardio, Full Body, Hip, Leg",
  "category": "fullbody"
},
{
  "name": "Barbell Thruster",
  "image": "Full Body, Leg, Shoulders",
  "category": "fullbody"
},
{
  "name": "Bodyweight Skull Crushers",
  "image": "Abs, Calisthenic, Full Body, Triceps",
  "category": "fullbody"
},
{
  "name": "Straddle Planche",
  "image": "Abs, Calisthenic, Full Body",
  "category": "fullbody"
},
{
  "name": "One Arm Kettlebell Swing",
  "image": "Full Body, Hip, Shoulders",
  "category": "fullbody"
},
{
  "name": "Medicine ball Overhead Slam",
  "image": "Back / Wing, Full Body, Shoulders",
  "category": "fullbody"
},
{
  "name": "Wall Ball",
  "image": "Full Body, Hip, Leg, Shoulders",
  "category": "fullbody"
},
{
  "name": "Kettlebell Renegade Row",
  "image": "Back / Wing, Chest, Full Body",
  "category": "fullbody"
},
{
  "name": "Push-Up to Renegade Row",
  "image": "Back / Wing, Chest, Full Body",
  "category": "fullbody"
},
{
  "name": "Modified Hindu Push-up",
  "image": "Chest, Full Body",
  "category": "fullbody"
},
{
  "name": "Full Planche Push-Up",
  "image": "Calisthenic, Chest, Full Body, Triceps",
  "category": "fullbody"
},
{
  "name": "Archer Push-Up",
  "image": "Calisthenic, Chest, Full Body, Triceps",
  "category": "fullbody"
},
{
  "name": "Kettlebell Figure 8",
  "image": "Abs, Erector Spinae, Full Body, Hip, Leg",
  "category": "fullbody"
},
{
  "name": "Dumbbell Renegade Row",
  "image": "Back / Wing, Full Body",
  "category": "fullbody"
},
{
  "name": "Dumbbell Iron Cross",
  "image": "Full Body, Hip, Leg, Shoulders",
  "category": "fullbody"
},
{
  "name": "Ring Dips",
  "image": "Calisthenic, Chest, Full Body, Triceps",
  "category": "fullbody"
},
{
  "name": "One Arm Medicine Ball Slam",
  "image": "Abs, Chest, Full Body, Shoulders",
  "category": "fullbody"
},
{
  "name": "Battle Rope",
  "image": "Back / Wing, Cardio, Full Body, Shoulders",
  "category": "fullbody"
},


{
  "name": "Barbell Hip Thrusts",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Barbell-Hip-Thrust.gif",
  "category": "hip"
},
{
  "name": "Bodyweight Plie Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2025/04/Bodyweight-Plie-Squat.gif",
  "category": "hip"
},
{
  "name": "Side Plank Hip Adduction",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2025/03/Side-Plank-Hip-Adduction-Copenhagen-adduction.gif",
  "category": "hip"
},
{
  "name": "Single-Leg Dumbbell Hip Thrust",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2025/03/Single-Leg-Dumbbell-Hip-Thrust.gif",
  "category": "hip"
},
{
  "name": "Smith Machine Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2024/10/smith-machine-squat.gif",
  "category": "hip"
},
{
  "name": "Dumbbell Cossack Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2024/09/dumbbell-cossack-squat.gif",
  "category": "hip"
},
{
  "name": "Dumbbell Goblet Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/01/Dumbbell-Goblet-Squat.gif",
  "category": "hip"
},
{
  "name": "Curtsy Lunge",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/09/curtsy-lunge.gif",
  "category": "hip"
},
{
  "name": "5 Dot Drills",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/12/5-Dot-drills-agility-exercise.gif",
  "category": "hip"
},
{
  "name": "High Knee Lunge on Bosu Ball",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/09/High-Knee-Lunge-on-Bosu-Ball.gif",
  "category": "hip"
},
{
  "name": "Standing Leg Circles",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/10/Standing-Leg-Circles.gif",
  "category": "hip"
},
{
  "name": "Static Lunge",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/10/Static-Lunge.gif",
  "category": "hip"
},
{
  "name": "Dumbbell Walking Lunge",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/09/dumbbell-lunges.gif",
  "category": "hip"
},
{
  "name": "Dumbbell Good Morning",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/10/Dumbbell-Good-Morning.gif",
  "category": "hip"
},
{
  "name": "Dumbbell Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/09/Dumbbell-Squat.gif",
  "category": "hip"
},
{
  "name": "Depth Jump to Hurdle Hop",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/09/Depth-Jump-to-Hurdle-Hop.gif",
  "category": "hip"
},
{
  "name": "Power Lunge",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/09/power-lunge.gif",
  "category": "hip"
},
{
  "name": "Dumbbell Deadlift",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/09/dumbbell-deadlifts.gif",
  "category": "hip"
},
{
  "name": "Dumbbell Sumo Deadlift",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/09/dumbbell-sumo-deadlift.gif",
  "category": "hip"
},
{
  "name": "Bodyweight Lunge",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/07/bodyweight-lunges.gif",
  "category": "hip"
},
{
  "name": "Bulgarian Split Squat Jump",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/03/Bulgarian-Jump-Squat.gif",
  "category": "hip"
},
{
  "name": "Barbell Glute Bridge Two Legs on Bench",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/03/Barbell-Glute-Bridge-Two-Legs-on-Bench.gif",
  "category": "hip"
},
{
  "name": "Smith Machine Reverse Kickback",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Smith-Machine-Reverse-Kickback.gif",
  "category": "hip"
},
{
  "name": "Barbell Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/BARBELL-SQUAT.gif",
  "category": "hip"
},
{
  "name": "Plie Dumbbell Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/01/Sumo-Plie-Dumbbell-Squat.gif",
  "category": "hip"
},
{
  "name": "Deadlift",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Barbell-Deadlift.gif",
  "category": "hip"
},
{
  "name": "Romanian Deadlift",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Barbell-Romanian-Deadlift.gif",
  "category": "hip"
},
{
  "name": "Barbell Hack Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Barbell-Hack-Squat.gif",
  "category": "hip"
},
{
  "name": "Barbell Sumo Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Barbell-sumo-squat.gif",
  "category": "hip"
},
{
  "name": "Lever Standing Rear Kick",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/09/Lever-Standing-Rear-Kick.gif",
  "category": "hip"
},
{
  "name": "Good Morning",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Barbell-Good-Morning.gif",
  "category": "hip"
},
{
  "name": "Dumbbell Romanian Deadlift",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Dumbbell-Romanian-Deadlift.gif",
  "category": "hip"
},
{
  "name": "Sumo Deadlift",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/04/Barbell-Sumo-Deadlift.gif",
  "category": "hip"
},
{
  "name": "Dumbbell Lunge",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Dumbbell-Lunge.gif",
  "category": "hip"
},
{
  "name": "Lever Side Hip Abduction",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/04/Lever-Side-Hip-Abduction.gif",
  "category": "hip"
},
{
  "name": "Bodyweight Sumo Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/BODYWEIGHT-SUMO-SQUAT.gif",
  "category": "hip"
},
{
  "name": "Lever Side Hip Adduction",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Lever-Side-Hip-Adduction.gif",
  "category": "hip"
},
{
  "name": "Dumbbell Rear Lunge",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Dumbbell-Rear-Lunge.gif",
  "category": "hip"
},
{
  "name": "Barbell Lateral Lunge",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Barbell-Lateral-Lunge.gif",
  "category": "hip"
},
{
  "name": "Standing Hip Abduction",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Standing-Hip-Abduction-1.gif",
  "category": "hip"
},
{
  "name": "Cable Hip Adduction",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Cable-Hips-Adduction.gif",
  "category": "hip"
},
{
  "name": "Bodyweight Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/bodyweight-squat-full-version.gif",
  "category": "hip"
},
{
  "name": "Side Lying Clam",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Side-Lying-Clam.gif",
  "category": "hip"
},
{
  "name": "Kettlebell Single Leg Deadlift",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Kettlebell-Single-Leg-Deadlift.gif",
  "category": "hip"
},
{
  "name": "Reverse Lunge Knee Lift",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Reverse-Lunge-Knee.gif",
  "category": "hip"
},
{
  "name": "Curtsy Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Curtsey-Squat.gif",
  "category": "hip"
},
{
  "name": "Cable Goblet Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Cable-Squat.gif",
  "category": "hip"
},
{
  "name": "Cable Donkey Kickback",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Cable-Donkey-Kickback.gif",
  "category": "hip"
},
{
  "name": "Bridge Hip Abduction",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Bridge-Hip-Abduction.gif",
  "category": "hip"
},
{
  "name": "Thigh fly (Adductor Magnus Stretch)",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Adductor-Magnus-Stretch.gif",
  "category": "hip"
},
{
  "name": "Split Jump Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Split-Squat.gif",
  "category": "hip"
},
{
  "name": "Cossack Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Cossack-Squat.gif",
  "category": "hip"
},
{
  "name": "Glute Kickback Machine",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Glute-Kickback-Machine.gif",
  "category": "hip"
},
{
  "name": "Standing Cross Leg Hamstring Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Standing-Cross-Leg-Hamstring-Stretch.gif",
  "category": "hip"
},
{
  "name": "Jump Squats",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Jump-Squat.gif",
  "category": "hip"
},
{
  "name": "Reverse Plank",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Reverse-plank.gif",
  "category": "hip"
},
{
  "name": "Landmine Squat to Press",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/04/Landmine-Press.gif",
  "category": "hip"
},
{
  "name": "Standing Hip Extension",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Standing-Hip-Extension.gif",
  "category": "hip"
},
{
  "name": "Bench Glute Flutter Kicks",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/12/Bench-Glute-Flutter-Kicks.gif",
  "category": "hip"
},
{
  "name": "Dumbbell Lateral Step Up",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Dumbbell-Lateral-Step-Up.gif",
  "category": "hip"
},
{
  "name": "Barbell Step-Up",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Barbell-Step-Up.gif",
  "category": "hip"
},
{
  "name": "Lying Glute Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/08/Lying-glute-stretch.gif",
  "category": "hip"
},
{
  "name": "Reverse Hyperextension Machine",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Reverse-Hyperextension-Machine.gif",
  "category": "hip"
},
{
  "name": "Bodyweight Hip Thrust",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/04/bodyweight-hip-thrust.gif",
  "category": "hip"
},
{
  "name": "Plank With Arm And Leg Lift",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/04/Plank-with-Arm-and-Leg-Lift.gif",
  "category": "hip"
},
{
  "name": "Single Leg Bridge",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Single-Leg-Bridge.gif",
  "category": "hip"
},
{
  "name": "Smith Machine Good Morning",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Smith-Machine-Good-Morning.gif",
  "category": "hip"
},
{
  "name": "Cable Pull Through",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Cable-Pull-Through.gif",
  "category": "hip"
},
{
  "name": "Wall Sit",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Wall-Sit-238x360.png",
  "category": "hip"
},
{
  "name": "High Knee Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/11/High-Knee-Squat.gif",
  "category": "hip"
},
{
  "name": "Swimming",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Swimming.gif",
  "category": "hip"
},
{
  "name": "Frog Reverse Hyperextension",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/09/Reverse-Hyperextensions.gif",
  "category": "hip"
},
{
  "name": "Kettlebell Split Snatch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/09/Kettlebell-Split-Snatch.gif",
  "category": "hip"
},
{
  "name": "Kettlebell Swings",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/09/Kettlebell-Swings.gif",
  "category": "hip"
},
{
  "name": "Bodyweight Single Leg Deadlift",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Bodyweight-Single-Leg-Deadlift.gif",
  "category": "hip"
},
{
  "name": "Bodyweight Box Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/07/Bodyweight-Box-Squat.gif",
  "category": "hip"
},
{
  "name": "Step Up Single Leg Balance with Bicep Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Step-Up-Single-Leg-Balance-with-Bicep-Curl.gif",
  "category": "hip"
},
{
  "name": "Bird Dog",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/07/Bird-Dog.gif",
  "category": "hip"
},
{
  "name": "Dumbbell Step-Up",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/12/Dumbeel-Step-Up.gif",
  "category": "hip"
},
{
  "name": "Belt Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/01/belt-squat.gif",
  "category": "hip"
},
{
  "name": "Reverse Lunge",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/08/bodyweight-reverse-lunge.gif",
  "category": "hip"
},
{
  "name": "Dumbbell Glute Bridge",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/01/Dumbbell-Glute-Bridge.gif",
  "category": "hip"
},
{
  "name": "One Arm Kettlebell Snatch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/03/One-Arm-Kettlebell-Snatch-exercise.gif",
  "category": "hip"
},
{
  "name": "Front Plank With Arm And Leg Lift",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/08/Front-Plank-With-Arm-And-Leg-Lift.gif",
  "category": "hip"
},
{
  "name": "Resistance Band Reverse Hyperextension",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/08/Resistance-Band-Reverse-Hyperextension.gif",
  "category": "hip"
},
{
  "name": "Resistance Band Toe Touch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/08/Resistance-Band-Toe-Touch.gif",
  "category": "hip"
},
{
  "name": "Kneeling Hip Flexor Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/08/Kneeling-Hip-Flexor-Stretch.gif",
  "category": "hip"
},
{
  "name": "Exercise Ball Wall Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/08/Exercise-Ball-Wall-Squat.gif",
  "category": "hip"
},
{
  "name": "Kettlebell Clean and Jerk",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Kettlebell-Clean-and-Jerk.gif",
  "category": "hip"
},
{
  "name": "Kettlebell Goblet Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/kettlebell-goblet-squat.gif",
  "category": "hip"
},
{
  "name": "Kettlebell Deadlift",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/kettlebell-deadlift.gif",
  "category": "hip"
},
{
  "name": "Band Lying Hip External Rotation",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/04/Band-Lying-Hip-External-Rotation.gif",
  "category": "hip"
},
{
  "name": "Dumbbell Split Jump",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/04/Dumbbell-Split-Jump.gif",
  "category": "hip"
},
{
  "name": "Banded Step-up",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/04/Banded-Step-up.gif",
  "category": "hip"
},
{
  "name": "Dumbbell Jump Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/04/Dumbbell-Jump-Squat.gif",
  "category": "hip"
},
{
  "name": "Burpees",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/burpees.gif",
  "category": "hip"
},
{
  "name": "Reverse Hack Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/10/Reverse-Hack-Squat.gif",
  "category": "hip"
},
{
  "name": "Duck Walk",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/09/Duck-Walk.gif",
  "category": "hip"
},
{
  "name": "Zercher Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Zercher-Squat.gif",
  "category": "hip"
},
{
  "name": "Ab Wheel Rollout",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Ab-Wheel-Rollout.gif",
  "category": "hip"
},
{
  "name": "Standing Hamstring Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Standing-Hamstring-Stretch.gif",
  "category": "hip"
},
{
  "name": "Kettlebell Thruster",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Kettlebell-Thruster.gif",
  "category": "hip"
},
{
  "name": "One Arm Dumbbell Snatch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/One-Arm-Dumbbell-Snatch.gif",
  "category": "hip"
},
{
  "name": "Landmine Lunge",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/10/Landmine-Lunge.gif",
  "category": "hip"
},
{
  "name": "Smith Machine Lunge",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/07/Smith-Machine-Lunge.gif",
  "category": "hip"
},
{
  "name": "Towel Leg Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Towel-Leg-Curl.gif",
  "category": "hip"
},
{
  "name": "Single Leg Hip Thrust Jump",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Single-Leg-Hip-Thrust-Jump.gif",
  "category": "hip"
},
{
  "name": "Foam Roller Glutes",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Foam-Roller-Glutes.gif",
  "category": "hip"
},
{
  "name": "Foam Roller Inner Thigh Adductor Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Foam-Roller-Inner-Thigh-Adductor-Stretch.gif",
  "category": "hip"
},
{
  "name": "90/90 Hip Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/08/90-90-Hip-Stretch.gif",
  "category": "hip"
},
{
  "name": "Stiff Leg Deadlift",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/01/Stiff-Leg-Deadlift.gif",
  "category": "hip"
},
{
  "name": "Cable Forward Lunge",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Cable-Forward-Lunge.gif",
  "category": "hip"
},
{
  "name": "Kneeling Cable Pull Through",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Cable-Kneeling-Pull-Through.gif",
  "category": "hip"
},
{
  "name": "Cable Front Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Cable-Front-Squat.gif",
  "category": "hip"
},
{
  "name": "Trap Bar Jump Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/02/trap-bar-jump-squat.gif",
  "category": "hip"
},
{
  "name": "Box Jump to Pistol Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/02/Box-Jump-to-Pistol-Squat.gif",
  "category": "hip"
},
{
  "name": "Box Jump 2 to 1",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/02/Box-Jump-2-to-1.gif",
  "category": "hip"
},
{
  "name": "Box Jump 1 to 2",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/02/Box-Jump-1-to-2.gif",
  "category": "hip"
},
{
  "name": "Single Leg Box Jump",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/02/Single-Leg-Box-Jump.gif",
  "category": "hip"
},
{
  "name": "Barbell Jump Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/01/Barbell-Jump-Squat.gif",
  "category": "hip"
},
{
  "name": "Frog Pose",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/12/Frog-Pose-mandukasana.gif",
  "category": "hip"
},
{
  "name": "ATG Split Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/12/ATG-Split-Squat.gif",
  "category": "hip"
},
{
  "name": "Kettlebell Clean and Press",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/06/Kettlebell-Clean-and-Press.gif",
  "category": "hip"
},
{
  "name": "Seated Piriformis Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/12/Seated-Piriformis-Stretch.gif",
  "category": "hip"
},
{
  "name": "Barbell Pin Front Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/12/Barbell-Pin-Squat.gif",
  "category": "hip"
},
{
  "name": "Hip Extension On Bench",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Hip-Extension-On-Bench.gif",
  "category": "hip"
},
{
  "name": "Donkey Kick on Smith Machine",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Donkey-Kick-on-Smith-Machine.gif",
  "category": "hip"
},
{
  "name": "Glute Bridge on Bench",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Glute-Bridge-on-Bench.gif",
  "category": "hip"
},
{
  "name": "Donkey Kick on Leg Extension Machine",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Donkey-Kick-on-Leg-Extension-Machine.gif",
  "category": "hip"
},
{
  "name": "Hip Thrust on The Leg Extension Machine",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Hip-Thrust-on-The-Leg-Extension-Machine.gif",
  "category": "hip"
},
{
  "name": "Hip Thrust Machine",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Hip-Thrust-Machine.gif",
  "category": "hip"
},
{
  "name": "Squat on The Abductor Machine",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Squat-on-The-Abductor-Machine.gif",
  "category": "hip"
},
{
  "name": "Barbell Single Leg Hip Thrust",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Barbell-Single-Leg-Hip-Thrust.gif",
  "category": "hip"
},
{
  "name": "Pelvic Tilt",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Pelvic-Tilt.gif",
  "category": "hip"
},
{
  "name": "Glute Bridge One Leg on Bench",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Glute-Bridge-One-Leg-on-Bench.gif",
  "category": "hip"
},
{
  "name": "Unilateral Bridge",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Unilateral-Bridge.gif",
  "category": "hip"
},
{
  "name": "Side Bridge Hip Abduction",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Side-Bridge-Hip-Abduction.gif",
  "category": "hip"
},
{
  "name": "Straight Leg Kickback",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Straight-Leg-Kickback.gif",
  "category": "hip"
},
{
  "name": "Decline Bench Dumbbell Lunge",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Decline-Bench-Dumbbell-Lunge.gif",
  "category": "hip"
},
{
  "name": "Banded Standing Glute Kickback",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Banded-Standing-Glute-Kickback.gif",
  "category": "hip"
},
{
  "name": "Banded Seated Hip Abduction",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Banded-Seated-Hip-Abduction.gif",
  "category": "hip"
},
{
  "name": "Banded Single Leg Glute Bridge",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Banded-Single-Leg-Glute-Bridge.gif",
  "category": "hip"
},
{
  "name": "Banded Glute Bridge",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Banded-Glute-Bridge.gif",
  "category": "hip"
},
{
  "name": "Lateral Leg Swings",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/06/Lateral-Leg-Swings.gif",
  "category": "hip"
},
{
  "name": "Banded Walk",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Banded-Walk.gif",
  "category": "hip"
},
{
  "name": "Band Side Lying Clam",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Band-Side-Lying-Clam.gif",
  "category": "hip"
},
{
  "name": "Resistance Band Lateral Walk",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Resistance-Band-Lateral-Walk.gif",
  "category": "hip"
},
{
  "name": "Banded Glute Kickbacks",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Banded-Glute-Kickbacks.gif",
  "category": "hip"
},
{
  "name": "Banded Donkey Kicks",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Banded-Donkey-Kicks.gif",
  "category": "hip"
},
{
  "name": "Banded Thigh Fly",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Banded-Thigh-Fly.gif",
  "category": "hip"
},
{
  "name": "Band Side Lying Leg Lift",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Band-Side-Lying-Leg-Lift.gif",
  "category": "hip"
},
{
  "name": "Banded Fire Hydrant",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Banded-Fire-Hydrant.gif",
  "category": "hip"
},
{
  "name": "Kneeling Jump Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Kneeling-Jump-Squat.gif",
  "category": "hip"
},
{
  "name": "Banded Kettlebell Goblet Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/10/Banded-Kettlebell-Goblet-Squat.gif",
  "category": "hip"
},
{
  "name": "Kettlebell Front Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/10/Kettlebell-front-squat.gif",
  "category": "hip"
},
{
  "name": "Single Knee To Chest",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/10/Single-Knee-To-Chest-Stretch.gif",
  "category": "hip"
},
{
  "name": "Pistol Squat to Box",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/10/Pistol-Squat-to-Box.gif",
  "category": "hip"
},
{
  "name": "Frog Pump",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/10/Frog-Pump.gif",
  "category": "hip"
},
{
  "name": "Landmine Deadlift",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/10/Landmine-Deadlift.gif",
  "category": "hip"
},
{
  "name": "Band Seated Hip External Rotation",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Band-Seated-Hip-External-Rotation.gif",
  "category": "hip"
},
{
  "name": "Band Seated Hip Internal Rotation",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Band-Seated-Hip-Internal-Rotation.gif",
  "category": "hip"
},
{
  "name": "Landmine Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/10/Landmine-Squat.gif",
  "category": "hip"
},
{
  "name": "Rack Pull",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/08/barbell-rack-pull.gif",
  "category": "hip"
},
{
  "name": "Standing Knee Hugs",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/STANDING-KNEE-HUGS.gif",
  "category": "hip"
},
{
  "name": "Fire Hydrant",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Fire-Hydrant.gif",
  "category": "hip"
},
{
  "name": "Snap Jumps",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/SNAP-JUMPS.gif",
  "category": "hip"
},
{
  "name": "Piriformis Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Piriformis-Stretch.gif",
  "category": "hip"
},
{
  "name": "Half Kneeling Hip Flexor Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Kneeling-Hip-Flexor-Stretch-1-360x360.png",
  "category": "hip"
},
{
  "name": "Barbell Glute Bridge",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/12/Barbell-Glute-Bridge.gif",
  "category": "hip"
},
{
  "name": "Cable Hip Extension",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Cable-Hip-Extension.gif",
  "category": "hip"
},
{
  "name": "Cable Hip Abduction",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Cable-Hip-Abduction.gif",
  "category": "hip"
},
{
  "name": "Donkey Kicks",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Donkey-Kicks.gif",
  "category": "hip"
},
{
  "name": "High Knee Run",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/08/High-Knee-Run.gif",
  "category": "hip"
},
{
  "name": "Inner Thigh Side Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/INNER-THIGH-SIDE-STRETCH.gif",
  "category": "hip"
},
{
  "name": "Plank Leg Lift",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Plank-Leg-Lift.gif",
  "category": "hip"
},
{
  "name": "Skater",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Skater.gif",
  "category": "hip"
},
{
  "name": "Butterfly Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Butterfly-Stretch.gif",
  "category": "hip"
},
{
  "name": "Glute Bridge",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Glute-Bridge-.gif",
  "category": "hip"
},
{
  "name": "Arm Leg Raises",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/arm-leg-raise.gif",
  "category": "hip"
},
{
  "name": "Dumbbell Forward Leaning Lunge",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/09/dumbbell-forward-leaning-lunge.gif",
  "category": "hip"
},
{
  "name": "Dumbbell Reverse Lunge",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/09/Dumbell-reverse-lunge.gif",
  "category": "hip"
},
{
  "name": "Bodyweight Bulgarian Split Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Bodyweight-Bulgarian-Split-Squat.gif",
  "category": "hip"
},
{
  "name": "Dumbbell Sumo Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/dumbbell-sumo-squat.gif",
  "category": "hip"
},
{
  "name": "Hip Adduction Machine",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/HIP-ADDUCTION-MACHINE.gif",
  "category": "hip"
},
{
  "name": "Hip Abduction Machine",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/HiP-ABDUCTION-MACHINE.gif",
  "category": "hip"
},
{
  "name": "Zercher Deadlift",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/10/zercher-deadlift.gif",
  "category": "hip"
},
{
  "name": "Dumbbell Pull Through",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/10/Dumbbell-Pull-Through.gif",
  "category": "hip"
},
{
  "name": "Jefferson Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/10/jefferson-squat.gif",
  "category": "hip"
},
{
  "name": "Glute Ham Raise",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/07/Glute-Ham-Raise.gif",
  "category": "hip"
},
{
  "name": "TRX Pistol Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/01/TRX-Pistol-Squat.gif",
  "category": "hip"
},
{
  "name": "Sitting Wide Leg Adductor Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/06/Sitting-Wide-Leg-Adductor-Stretch.gif",
  "category": "hip"
},
{
  "name": "Standing Wide Knees Adductor Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/06/Standing-Wide-Knees-Adductor-Stretch.gif",
  "category": "hip"
},
{
  "name": "Standing Wide Leg Adductor Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/06/Standing-Wide-Leg-Adductor-Stretch.gif",
  "category": "hip"
},
{
  "name": "Hip Circles",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/06/Hip-Circles-Stretch.gif",
  "category": "hip"
},
{
  "name": "One Arm Kettlebell Swing",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/07/One-Arm-Kettlebell-Swing.gif",
  "category": "hip"
},
{
  "name": "Resistance Band Overhead Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/01/Resistance-Band-Overhead-Squat.gif",
  "category": "hip"
},
{
  "name": "Lever Standing Hip Extension",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/11/Lever-Standing-Hip-Extension.gif",
  "category": "hip"
},
{
  "name": "Wall Ball",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/01/wall-ball.gif",
  "category": "hip"
},
{
  "name": "Kicks Leg Bent",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/12/Kicks-Leg-Bent.gif",
  "category": "hip"
},
{
  "name": "Kneeling Leg Out Adductor Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/12/Kneeling-Leg-Out-Adductor-Stretch.gif",
  "category": "hip"
},
{
  "name": "Happy Baby Pose",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/12/Happy-Baby-Pose.gif",
  "category": "hip"
},
{
  "name": "Kettlebell Figure 8",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/09/Kettlebell-Figure-8.gif",
  "category": "hip"
},
{
  "name": "Smith Machine Hip Thrust",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/09/Smith-Machine-Hip-Thrust.gif",
  "category": "hip"
},
{
  "name": "Resistance Band Hip Thrust",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/09/Resistance-Band-Hip-Thrust.gif",
  "category": "hip"
},
{
  "name": "Resistance Band Hip Thrusts on Knees",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/09/Resistance-Band-Hip-Thrusts-on-Knees.gif",
  "category": "hip"
},
{
  "name": "Barbell Single Leg Deadlift",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/09/Barbell-Single-Leg-Deadlift.gif",
  "category": "hip"
},
{
  "name": "Dumbbell Single Leg Deadlift",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/09/Dumbbell-Single-Leg-Deadlift.gif",
  "category": "hip"
},
{
  "name": "Dumbbell Bench Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/10/dumbbell-bench-squat.gif",
  "category": "hip"
},
{
  "name": "Pendulum Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/10/Pendulum-Squat.gif",
  "category": "hip"
},
{
  "name": "Dumbbell Iron Cross",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/07/Dumbbell-Iron-Cross.gif",
  "category": "hip"
},
{
  "name": "Box Pistol Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/07/Box-pistol-Squat.gif",
  "category": "hip"
},
{
  "name": "Sitting Rotation Hip Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/07/Sitting-Rotation-Hip-Stretch.gif",
  "category": "hip"
},
{
  "name": "Supported One Leg Standing Hip Flexor And Knee Extensor Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/07/Supported-One-Leg-Standing-Hip-Flexor-And-Knee-Extensor-Stretch.gif",
  "category": "hip"
},
{
  "name": "Squat mobility Complex",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/07/Squat-mobility-Complex.gif",
  "category": "hip"
},
{
  "name": "Side Lying Hip Adduction",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/06/Side-Lying-Hip-Adduction.gif",
  "category": "hip"
},
{
  "name": "Side Hip Abduction",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/06/Side-Hip-Abduction.gif",
  "category": "hip"
},
{
  "name": "Side Lying Feet Raise",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/06/Side-Lying-Feet-Raise.gif",
  "category": "hip"
},
{
  "name": "Single Stiff Leg Deadlift With Resistance Band",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/05/Single-stiff-leg-deadlift.gif",
  "category": "hip"
},
{
  "name": "Pull through With Resistance Band",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/05/Pull-through-Hips.gif",
  "category": "hip"
},
{
  "name": "Swing | Gymstick",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/05/Swing-Gymstick.gif",
  "category": "hip"
},
{
  "name": "Single Leg Reverse Hyperextension | Gymstick",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/05/Single-Leg-Reverse-Hyperextension.gif",
  "category": "hip"
},
{
  "name": "Split Squat | Gymstick",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/05/Split-Squat-Gymstick.gif",
  "category": "hip"
},
{
  "name": "Squat | Gymstick",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/05/Squat-Gymstick.gif",
  "category": "hip"
},
{
  "name": "Kneeling Single Leg Kick | Gymstick",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/05/Kneeling-Single-Leg-Kick.gif",
  "category": "hip"
},
{
  "name": "Pin Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/05/Pin-Squat.gif",
  "category": "hip"
},
{
  "name": "The Box Jump",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2015/07/The-Box-Jump.gif",
  "category": "hip"
},



{
  "name": "Bodyweight Plie Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2025/04/Bodyweight-Plie-Squat.gif",
  "category": "leg"
},
{
  "name": "Smith Machine Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2024/10/smith-machine-squat.gif",
  "category": "leg"
},
{
  "name": "Dumbbell Cossack Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2024/09/dumbbell-cossack-squat.gif",
  "category": "leg"
},
{
  "name": "Dumbbell Goblet Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/01/Dumbbell-Goblet-Squat.gif",
  "category": "leg"
},
{
  "name": "Curtsy Lunge",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/09/curtsy-lunge.gif",
  "category": "leg"
},
{
  "name": "5 Dot Drills",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/12/5-Dot-drills-agility-exercise.gif",
  "category": "leg"
},
{
  "name": "High Knee Lunge on Bosu Ball",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/09/High-Knee-Lunge-on-Bosu-Ball.gif",
  "category": "leg"
},
{
  "name": "Standing Leg Circles",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/10/Standing-Leg-Circles.gif",
  "category": "leg"
},
{
  "name": "Static Lunge",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/10/Static-Lunge.gif",
  "category": "leg"
},
{
  "name": "Dumbbell Walking Lunge",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/09/dumbbell-lunges.gif",
  "category": "leg"
},
{
  "name": "Dumbbell Good Morning",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/10/Dumbbell-Good-Morning.gif",
  "category": "leg"
},
{
  "name": "Dumbbell Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/09/Dumbbell-Squat.gif",
  "category": "leg"
},
{
  "name": "Depth Jump to Hurdle Hop",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/09/Depth-Jump-to-Hurdle-Hop.gif",
  "category": "leg"
},
{
  "name": "Power Lunge",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/09/power-lunge.gif",
  "category": "leg"
},
{
  "name": "Dumbbell Deadlift",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/09/dumbbell-deadlifts.gif",
  "category": "leg"
},
{
  "name": "Dumbbell Sumo Deadlift",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/09/dumbbell-sumo-deadlift.gif",
  "category": "leg"
},
{
  "name": "Bodyweight Lunge",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/07/bodyweight-lunges.gif",
  "category": "leg"
},
{
  "name": "Bulgarian Split Squat Jump",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/03/Bulgarian-Jump-Squat.gif",
  "category": "leg"
},
{
  "name": "Barbell Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/BARBELL-SQUAT.gif",
  "category": "leg"
},
{
  "name": "Leg Press",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2015/11/Leg-Press.gif",
  "category": "leg"
},
{
  "name": "Plie Dumbbell Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/01/Sumo-Plie-Dumbbell-Squat.gif",
  "category": "leg"
},
{
  "name": "Deadlift",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Barbell-Deadlift.gif",
  "category": "leg"
},
{
  "name": "Leg Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Leg-Curl.gif",
  "category": "leg"
},
{
  "name": "Seated Leg Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/08/Seated-Leg-Curl.gif",
  "category": "leg"
},
{
  "name": "Leg Extension",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/LEG-EXTENSION.gif",
  "category": "leg"
},
{
  "name": "Romanian Deadlift",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Barbell-Romanian-Deadlift.gif",
  "category": "leg"
},
{
  "name": "Barbell Hack Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Barbell-Hack-Squat.gif",
  "category": "leg"
},
{
  "name": "Barbell Sumo Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Barbell-sumo-squat.gif",
  "category": "leg"
},
{
  "name": "Good Morning",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Barbell-Good-Morning.gif",
  "category": "leg"
},
{
  "name": "Dumbbell Bulgarian Split Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Dumbbell-Bulgarian-Split-Squat.gif",
  "category": "leg"
},
{
  "name": "Dumbbell Romanian Deadlift",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Dumbbell-Romanian-Deadlift.gif",
  "category": "leg"
},
{
  "name": "Hack Squats Machine",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Sled-Hack-Squat.gif",
  "category": "leg"
},
{
  "name": "Sumo Deadlift",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/04/Barbell-Sumo-Deadlift.gif",
  "category": "leg"
},
{
  "name": "Pistol Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Pistol-Squat.gif",
  "category": "leg"
},
{
  "name": "Dumbbell Lunge",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Dumbbell-Lunge.gif",
  "category": "leg"
},
{
  "name": "Dumbbell Straight Leg Deadlift",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/04/Dumbbell-Straight-Leg-Deadlift.gif",
  "category": "leg"
},
{
  "name": "Lever Side Hip Abduction",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/04/Lever-Side-Hip-Abduction.gif",
  "category": "leg"
},
{
  "name": "Bodyweight Sumo Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/BODYWEIGHT-SUMO-SQUAT.gif",
  "category": "leg"
},
{
  "name": "Hawaiian Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Hawaiian-Squat-exercise.gif",
  "category": "leg"
},
{
  "name": "Lever Standing Leg Raise",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/09/Lever-Standing-Leg-Raise.gif",
  "category": "leg"
},
{
  "name": "Lever Side Hip Adduction",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Lever-Side-Hip-Adduction.gif",
  "category": "leg"
},
{
  "name": "Barbell Bulgarian Split Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Barbell-Bulgarian-Split-Squat.gif",
  "category": "leg"
},
{
  "name": "Lever Deadlift",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Lever-Deadlift.gif",
  "category": "leg"
},
{
  "name": "Dumbbell Rear Lunge",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Dumbbell-Rear-Lunge.gif",
  "category": "leg"
},
{
  "name": "Barbell Lunge",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Barbell-Lunge.gif",
  "category": "leg"
},
{
  "name": "Barbell Lateral Lunge",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Barbell-Lateral-Lunge.gif",
  "category": "leg"
},
{
  "name": "Side Lunge",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Side-Lunge-Stretch.gif",
  "category": "leg"
},
{
  "name": "Cable Hip Adduction",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Cable-Hips-Adduction.gif",
  "category": "leg"
},
{
  "name": "Zig Zag Hops Plyometric",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Zig-Zag-Hops-Plyometric.gif",
  "category": "leg"
},
{
  "name": "Bodyweight Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/bodyweight-squat-full-version.gif",
  "category": "leg"
},
{
  "name": "Upavistha Konasana",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Upavistha-Konasana.gif",
  "category": "leg"
},
{
  "name": "Seated Hamstring Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Seated-Hamstring-Stretch.gif",
  "category": "leg"
},
{
  "name": "Kneeling Quad Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Kneeling-Quad-Stretch.gif",
  "category": "leg"
},
{
  "name": "Lateral Speed Step",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Lateral-Speed-Step.gif",
  "category": "leg"
},
{
  "name": "Seated Groin / Adductor Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Seated-Adductor-Groin-Stretch.gif",
  "category": "leg"
},
{
  "name": "Reverse Lunge Knee Lift",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Reverse-Lunge-Knee.gif",
  "category": "leg"
},
{
  "name": "Lying Hamstring Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Hamstrings-Lying-Stretch.gif",
  "category": "leg"
},
{
  "name": "Curtsy Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Curtsey-Squat.gif",
  "category": "leg"
},
{
  "name": "Cable Goblet Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Cable-Squat.gif",
  "category": "leg"
},
{
  "name": "Thigh fly (Adductor Magnus Stretch)",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Adductor-Magnus-Stretch.gif",
  "category": "leg"
},
{
  "name": "Split Jump Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Split-Squat.gif",
  "category": "leg"
},
{
  "name": "Cossack Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Cossack-Squat.gif",
  "category": "leg"
},
{
  "name": "Seated Side Crunch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Seated-Side-Crunches.gif",
  "category": "leg"
},
{
  "name": "Standing Cross Leg Hamstring Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Standing-Cross-Leg-Hamstring-Stretch.gif",
  "category": "leg"
},
{
  "name": "Backward Jump",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Backward-Jumping.gif",
  "category": "leg"
},
{
  "name": "Jumping jack",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Jumping-jack.gif",
  "category": "leg"
},
{
  "name": "Single Leg Broad Jump",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Single-Leg-Broad-Jump.gif",
  "category": "leg"
},
{
  "name": "Bodyweight Windmill",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Bodyweight-Windmill.gif",
  "category": "leg"
},
{
  "name": "Jump Squats",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Jump-Squat.gif",
  "category": "leg"
},
{
  "name": "Landmine Squat to Press",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/04/Landmine-Press.gif",
  "category": "leg"
},
{
  "name": "Barbell Clean and Press",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/04/Barbell-Clean-and-Press-.gif",
  "category": "leg"
},
{
  "name": "Dumbbell Lateral Step Up",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Dumbbell-Lateral-Step-Up.gif",
  "category": "leg"
},
{
  "name": "Lateral Step-up",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/04/Lateral-Step-up.gif",
  "category": "leg"
},
{
  "name": "Step Up + Opposite Elbow to Knee Twist",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/04/Step-Up-Opposite-Elbow-to-Knee-Twist.gif",
  "category": "leg"
},
{
  "name": "Barbell Step-Up",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Barbell-Step-Up.gif",
  "category": "leg"
},
{
  "name": "Lying Glute Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/08/Lying-glute-stretch.gif",
  "category": "leg"
},
{
  "name": "Lying Dumbbell Leg Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/04/Lying-Dumbbell-Leg-Curl.gif",
  "category": "leg"
},
{
  "name": "Plank With Arm And Leg Lift",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/04/Plank-with-Arm-and-Leg-Lift.gif",
  "category": "leg"
},
{
  "name": "Weighted Front Plank",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/04/Weighted-Front-Plank.gif",
  "category": "leg"
},
{
  "name": "Smith Machine Good Morning",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Smith-Machine-Good-Morning.gif",
  "category": "leg"
},
{
  "name": "Bodyweight Walking Lunge",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/09/bodyweight-walking-lunge.gif",
  "category": "leg"
},
{
  "name": "Wall Sit",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Wall-Sit-238x360.png",
  "category": "leg"
},
{
  "name": "High Knee Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/11/High-Knee-Squat.gif",
  "category": "leg"
},
{
  "name": "Kettlebell Pistol Squats",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/09/Kettlebell-Pistol-Squats.gif",
  "category": "leg"
},
{
  "name": "Kettlebell Split Snatch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/09/Kettlebell-Split-Snatch.gif",
  "category": "leg"
},
{
  "name": "Kettlebell Swings",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/09/Kettlebell-Swings.gif",
  "category": "leg"
},
{
  "name": "Bodyweight Box Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/07/Bodyweight-Box-Squat.gif",
  "category": "leg"
},
{
  "name": "Step Up Single Leg Balance with Bicep Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Step-Up-Single-Leg-Balance-with-Bicep-Curl.gif",
  "category": "leg"
},
{
  "name": "Dumbbell Step-Up",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/12/Dumbeel-Step-Up.gif",
  "category": "leg"
},
{
  "name": "Belt Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/01/belt-squat.gif",
  "category": "leg"
},
{
  "name": "Lever Single Leg Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Lever-Single-Leg-Curl.gif",
  "category": "leg"
},
{
  "name": "Reverse Lunge",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/08/bodyweight-reverse-lunge.gif",
  "category": "leg"
},
{
  "name": "Single Leg Step Down",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/10/Single-Leg-Step-Down.gif",
  "category": "leg"
},
{
  "name": "Boat Pose",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/01/Boat-Pose-Stretch.gif",
  "category": "leg"
},
{
  "name": "Long Jump",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/03/Long-Jump-Plyometrics.gif",
  "category": "leg"
},
{
  "name": "Lever Assisted Single Leg Press",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Lever-Assisted-Leg-Press.gif",
  "category": "leg"
},
{
  "name": "Nordic Hamstring Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Nordic-Hamstring-Curl.gif",
  "category": "leg"
},
{
  "name": "One Arm Kettlebell Snatch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/03/One-Arm-Kettlebell-Snatch-exercise.gif",
  "category": "leg"
},
{
  "name": "Front Plank With Arm And Leg Lift",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/08/Front-Plank-With-Arm-And-Leg-Lift.gif",
  "category": "leg"
},
{
  "name": "Horizontal Leg Press",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/08/Lever-Horizontal-Leg-Press.gif",
  "category": "leg"
},
{
  "name": "Resistance Band Toe Touch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/08/Resistance-Band-Toe-Touch.gif",
  "category": "leg"
},
{
  "name": "Kneeling Hip Flexor Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/08/Kneeling-Hip-Flexor-Stretch.gif",
  "category": "leg"
},
{
  "name": "Standing Quadriceps Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/08/Standing-Quadriceps-Stretch.gif",
  "category": "leg"
},
{
  "name": "Exercise Ball Wall Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/08/Exercise-Ball-Wall-Squat.gif",
  "category": "leg"
},
{
  "name": "Leg Curl On Stability Ball",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/08/leg-curl-on-stability-ball.gif",
  "category": "leg"
},
{
  "name": "Kettlebell Clean and Jerk",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Kettlebell-Clean-and-Jerk.gif",
  "category": "leg"
},
{
  "name": "Kettlebell Goblet Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/kettlebell-goblet-squat.gif",
  "category": "leg"
},
{
  "name": "Kettlebell Deadlift",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/kettlebell-deadlift.gif",
  "category": "leg"
},
{
  "name": "Barbell Bench Front Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Barbell-Bench-Front-Squat.gif",
  "category": "leg"
},
{
  "name": "Standing Toe Touches",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/04/Standing-Toe-Touches.gif",
  "category": "leg"
},
{
  "name": "Standing Side Toe Touching",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/04/Standing-Side-Toe-Touching.gif",
  "category": "leg"
},
{
  "name": "Dumbbell Split Jump",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/04/Dumbbell-Split-Jump.gif",
  "category": "leg"
},
{
  "name": "Banded Step-up",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/04/Banded-Step-up.gif",
  "category": "leg"
},
{
  "name": "Barbell Curtsey Lunge",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/04/Barbell-Curtsey-Lunge.gif",
  "category": "leg"
},
{
  "name": "Dumbbell Jump Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/04/Dumbbell-Jump-Squat.gif",
  "category": "leg"
},
{
  "name": "Barbell Split Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/04/Barbell-Split-Squat.gif",
  "category": "leg"
},
{
  "name": "All Fours Squad Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/10/All-Fours-Squad-Stretch.gif",
  "category": "leg"
},
{
  "name": "Burpees",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/burpees.gif",
  "category": "leg"
},
{
  "name": "Lever Kneeling Leg Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/09/Lever-Kneeling-Leg-Curl-.gif",
  "category": "leg"
},
{
  "name": "Seated Toe Touches",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Seated-Toe-Touches.gif",
  "category": "leg"
},
{
  "name": "Reverse Hack Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/10/Reverse-Hack-Squat.gif",
  "category": "leg"
},
{
  "name": "Duck Walk",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/09/Duck-Walk.gif",
  "category": "leg"
},
{
  "name": "Trap Bar Deadlift",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Trap-Bar-Deadlift.gif",
  "category": "leg"
},
{
  "name": "Zercher Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Zercher-Squat.gif",
  "category": "leg"
},
{
  "name": "Barbell Front Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/front-squat.gif",
  "category": "leg"
},
{
  "name": "Standing Hamstring Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Standing-Hamstring-Stretch.gif",
  "category": "leg"
},
{
  "name": "Kettlebell Thruster",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Kettlebell-Thruster.gif",
  "category": "leg"
},
{
  "name": "One Arm Dumbbell Snatch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/One-Arm-Dumbbell-Snatch.gif",
  "category": "leg"
},
{
  "name": "Single Leg Press",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/04/Single-Leg-Press.gif",
  "category": "leg"
},
{
  "name": "Landmine Lunge",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/10/Landmine-Lunge.gif",
  "category": "leg"
},
{
  "name": "Single Leg Extension",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/07/Single-Leg-Extension.gif",
  "category": "leg"
},
{
  "name": "Smith Machine Leg Press",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/07/Smith-Machine-Leg-Press.gif",
  "category": "leg"
},
{
  "name": "Smith Machine Lunge",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/07/Smith-Machine-Lunge.gif",
  "category": "leg"
},
{
  "name": "Skater Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/07/Skater-Squat.gif",
  "category": "leg"
},
{
  "name": "Shrimp Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/shrimp-squats.gif",
  "category": "leg"
},
{
  "name": "Towel Leg Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Towel-Leg-Curl.gif",
  "category": "leg"
},
{
  "name": "Foam Roller IT (iliotibial Band) Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Foam-Roller-IT-iliotibial-Band-Stretch.gif",
  "category": "leg"
},
{
  "name": "Foam Roller Quads",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Foam-Roller-Quads.gif",
  "category": "leg"
},
{
  "name": "Foam Roller Inner Thigh Adductor Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Foam-Roller-Inner-Thigh-Adductor-Stretch.gif",
  "category": "leg"
},
{
  "name": "Foam Roller Hamstrings",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Foam-Roller-Hamstrings.gif",
  "category": "leg"
},
{
  "name": "Foam Roller Plantar Fasciitis",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Foam-Roller-Plantar-Fasciitis.gif",
  "category": "leg"
},
{
  "name": "90/90 Hip Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/08/90-90-Hip-Stretch.gif",
  "category": "leg"
},
{
  "name": "Stiff Leg Deadlift",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/01/Stiff-Leg-Deadlift.gif",
  "category": "leg"
},
{
  "name": "Dumbbell Goblet Curtsey Lunge",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Dumbbell-Goblet-Curtsey-Lunge.gif",
  "category": "leg"
},
{
  "name": "Cable Forward Lunge",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Cable-Forward-Lunge.gif",
  "category": "leg"
},
{
  "name": "Cable Lunge",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Cable-Lunge.gif",
  "category": "leg"
},
{
  "name": "Cable Front Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Cable-Front-Squat.gif",
  "category": "leg"
},
{
  "name": "Bodyweight Kneeling Sissy Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/02/Bodyweight-Kneeling-Sissy-Squat.gif",
  "category": "leg"
},
{
  "name": "Trap Bar Jump Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/02/trap-bar-jump-squat.gif",
  "category": "leg"
},
{
  "name": "Box Jump to Pistol Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/02/Box-Jump-to-Pistol-Squat.gif",
  "category": "leg"
},
{
  "name": "Box Jump 2 to 1",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/02/Box-Jump-2-to-1.gif",
  "category": "leg"
},
{
  "name": "Box Jump 1 to 2",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/02/Box-Jump-1-to-2.gif",
  "category": "leg"
},
{
  "name": "Single Leg Box Jump",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/02/Single-Leg-Box-Jump.gif",
  "category": "leg"
},
{
  "name": "Bow Pose",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Bow-Yoga-Pose.gif",
  "category": "leg"
},
{
  "name": "Seated Straight Leg Calf Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Seated-Straight-Leg-Calf-Stretch.gif",
  "category": "leg"
},
{
  "name": "Crouching Heel Back Calf Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Crouching-Heel-Back-Calf-Stretch.gif",
  "category": "leg"
},
{
  "name": "Barbell Jump Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/01/Barbell-Jump-Squat.gif",
  "category": "leg"
},
{
  "name": "Frog Pose",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/12/Frog-Pose-mandukasana.gif",
  "category": "leg"
},
{
  "name": "ATG Split Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/12/ATG-Split-Squat.gif",
  "category": "leg"
},
{
  "name": "Kettlebell Clean and Press",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/06/Kettlebell-Clean-and-Press.gif",
  "category": "leg"
},
{
  "name": "Seated Piriformis Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/12/Seated-Piriformis-Stretch.gif",
  "category": "leg"
},
{
  "name": "Barbell Pin Front Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/12/Barbell-Pin-Squat.gif",
  "category": "leg"
},
{
  "name": "Heel Touch Side Kick Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/12/Heel-Touch-Side-Kick-Squat.gif",
  "category": "leg"
},
{
  "name": "Decline Bench Dumbbell Lunge",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Decline-Bench-Dumbbell-Lunge.gif",
  "category": "leg"
},
{
  "name": "Lateral Leg Swings",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/06/Lateral-Leg-Swings.gif",
  "category": "leg"
},
{
  "name": "Banded Walk",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Banded-Walk.gif",
  "category": "leg"
},
{
  "name": "Resistance Band Lateral Walk",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Resistance-Band-Lateral-Walk.gif",
  "category": "leg"
},
{
  "name": "Kneeling Jump Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Kneeling-Jump-Squat.gif",
  "category": "leg"
},
{
  "name": "Banded Split Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/10/Banded-Split-Squat.gif",
  "category": "leg"
},
{
  "name": "Banded Kettlebell Goblet Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/10/Banded-Kettlebell-Goblet-Squat.gif",
  "category": "leg"
},
{
  "name": "Banded Lunge",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/10/Banded-Lunge.gif",
  "category": "leg"
},
{
  "name": "Banded Leg Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/10/Banded-Leg-Curl.gif",
  "category": "leg"
},
{
  "name": "Standing Single Leg Curl Machine",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/10/Standing-Single-Leg-Curl-Machine.gif",
  "category": "leg"
},
{
  "name": "Decline Dumbbell Leg Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/10/Decline-Dumbbell-Leg-Curl.gif",
  "category": "leg"
},
{
  "name": "Kettlebell Front Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/10/Kettlebell-front-squat.gif",
  "category": "leg"
},
{
  "name": "Single Knee To Chest",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/10/Single-Knee-To-Chest-Stretch.gif",
  "category": "leg"
},
{
  "name": "Pistol Squat to Box",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/10/Pistol-Squat-to-Box.gif",
  "category": "leg"
},
{
  "name": "Landmine Deadlift",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/10/Landmine-Deadlift.gif",
  "category": "leg"
},
{
  "name": "Landmine Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/10/Landmine-Squat.gif",
  "category": "leg"
},
{
  "name": "Sissy Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/10/sissy-squat.gif",
  "category": "leg"
},
{
  "name": "Rack Pull",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/08/barbell-rack-pull.gif",
  "category": "leg"
},
{
  "name": "Standing Knee Hugs",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/STANDING-KNEE-HUGS.gif",
  "category": "leg"
},
{
  "name": "Step Up with Knee Raises",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Step-up.gif",
  "category": "leg"
},
{
  "name": "Snap Jumps",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/SNAP-JUMPS.gif",
  "category": "leg"
},
{
  "name": "Piriformis Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Piriformis-Stretch.gif",
  "category": "leg"
},
{
  "name": "Half Kneeling Hip Flexor Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Kneeling-Hip-Flexor-Stretch-1-360x360.png",
  "category": "leg"
},
{
  "name": "High Knee Run",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/08/High-Knee-Run.gif",
  "category": "leg"
},
{
  "name": "High Knee Skips",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/High-Knee-Skips_Cardio.gif",
  "category": "leg"
},
{
  "name": "Inner Thigh Side Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/INNER-THIGH-SIDE-STRETCH.gif",
  "category": "leg"
},
{
  "name": "Skater",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Skater.gif",
  "category": "leg"
},
{
  "name": "Butterfly Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Butterfly-Stretch.gif",
  "category": "leg"
},
{
  "name": "Dumbbell Forward Leaning Lunge",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/09/dumbbell-forward-leaning-lunge.gif",
  "category": "leg"
},
{
  "name": "Dumbbell Reverse Lunge",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/09/Dumbell-reverse-lunge.gif",
  "category": "leg"
},
{
  "name": "Dumbbell Pistol Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/09/Dumbell-Pistol-Squat.gif",
  "category": "leg"
},
{
  "name": "Bodyweight Bulgarian Split Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Bodyweight-Bulgarian-Split-Squat.gif",
  "category": "leg"
},
{
  "name": "Dumbbell Sumo Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/dumbbell-sumo-squat.gif",
  "category": "leg"
},
{
  "name": "Hip Adduction Machine",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/HIP-ADDUCTION-MACHINE.gif",
  "category": "leg"
},
{
  "name": "Hip Abduction Machine",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/HiP-ABDUCTION-MACHINE.gif",
  "category": "leg"
},
{
  "name": "Seated Banded Leg Extension",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/07/Seated-Banded-Leg-Extension.gif",
  "category": "leg"
},
{
  "name": "Zercher Deadlift",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/10/zercher-deadlift.gif",
  "category": "leg"
},
{
  "name": "Supported Pistol Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/10/Supported-Pistol-Squat.gif",
  "category": "leg"
},
{
  "name": "Barbell Thruster",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/10/thruster.gif",
  "category": "leg"
},
{
  "name": "Dumbbell Pull Through",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/10/Dumbbell-Pull-Through.gif",
  "category": "leg"
},
{
  "name": "Jefferson Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/10/jefferson-squat.gif",
  "category": "leg"
},
{
  "name": "Glute Ham Raise",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/07/Glute-Ham-Raise.gif",
  "category": "leg"
},
{
  "name": "TRX Pistol Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/01/TRX-Pistol-Squat.gif",
  "category": "leg"
},
{
  "name": "Sitting Wide Leg Adductor Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/06/Sitting-Wide-Leg-Adductor-Stretch.gif",
  "category": "leg"
},
{
  "name": "Standing Wide Knees Adductor Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/06/Standing-Wide-Knees-Adductor-Stretch.gif",
  "category": "leg"
},
{
  "name": "Standing Wide Leg Adductor Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/06/Standing-Wide-Leg-Adductor-Stretch.gif",
  "category": "leg"
},
{
  "name": "Knee Circles",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/06/Knee-Circles.gif",
  "category": "leg"
},
{
  "name": "Resistance Band Overhead Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/01/Resistance-Band-Overhead-Squat.gif",
  "category": "leg"
},
{
  "name": "Hell Slide",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/08/Hell-Slide.gif",
  "category": "leg"
},
{
  "name": "Wall Ball",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/01/wall-ball.gif",
  "category": "leg"
},
{
  "name": "Kneeling Leg Out Adductor Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/12/Kneeling-Leg-Out-Adductor-Stretch.gif",
  "category": "leg"
},
{
  "name": "Half Frog Pose",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/12/Half-Frog-Pose-ardha-bhekasana.gif",
  "category": "leg"
},
{
  "name": "Happy Baby Pose",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/12/Happy-Baby-Pose.gif",
  "category": "leg"
},
{
  "name": "Kettlebell Figure 8",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/09/Kettlebell-Figure-8.gif",
  "category": "leg"
},
{
  "name": "Barbell Single Leg Deadlift",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/09/Barbell-Single-Leg-Deadlift.gif",
  "category": "leg"
},
{
  "name": "Dumbbell Single Leg Deadlift",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/09/Dumbbell-Single-Leg-Deadlift.gif",
  "category": "leg"
},
{
  "name": "Seated Leg Extension with Resistance Band",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/07/Seated-Leg-Extension-with-Resistance-Band.gif",
  "category": "leg"
},
{
  "name": "Good Morning With Resistance Band",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/07/Good-Morning-With-Resistance-Band.gif",
  "category": "leg"
},
{
  "name": "Dumbbell Bench Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/10/dumbbell-bench-squat.gif",
  "category": "leg"
},
{
  "name": "Pendulum Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/10/Pendulum-Squat.gif",
  "category": "leg"
},
{
  "name": "Dumbbell Iron Cross",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/07/Dumbbell-Iron-Cross.gif",
  "category": "leg"
},
{
  "name": "Box Pistol Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/07/Box-pistol-Squat.gif",
  "category": "leg"
},
{
  "name": "Sitting Rotation Hip Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/07/Sitting-Rotation-Hip-Stretch.gif",
  "category": "leg"
},
{
  "name": "Supported One Leg Standing Hip Flexor And Knee Extensor Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/07/Supported-One-Leg-Standing-Hip-Flexor-And-Knee-Extensor-Stretch.gif",
  "category": "leg"
},
{
  "name": "Squat mobility Complex",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/07/Squat-mobility-Complex.gif",
  "category": "leg"
},
{
  "name": "Standing Straight Leg Raise With Resistance Band",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/05/Standing-straight-leg-raise.gif",
  "category": "leg"
},
{
  "name": "Standing Leg Raise With Resistance Band",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/05/Standing-Leg-Raise.gif",
  "category": "leg"
},
{
  "name": "Standing Leg Extension With Resistance Band",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/05/Standing-leg-extension.gif",
  "category": "leg"
},
{
  "name": "Standing Leg Curl With Resistance Band",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/05/Standing-leg-curl.gif",
  "category": "leg"
},
{
  "name": "Split Squat | Gymstick",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/05/Split-Squat-Gymstick.gif",
  "category": "leg"
},
{
  "name": "Squat | Gymstick",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/05/Squat-Gymstick.gif",
  "category": "leg"
},
{
  "name": "Banded Lying Leg Curl",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/05/Lying-leg-curl.gif",
  "category": "leg"
},
{
  "name": "Lying Alternate Leg Press | Gymstick",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/05/Lying-Alternate-Leg-Press.gif",
  "category": "leg"
},
{
  "name": "Pin Squat",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/05/Pin-Squat.gif",
  "category": "leg"
},
{
  "name": "The Box Jump",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2015/07/The-Box-Jump.gif",
  "category": "leg"
},

{
  "name": "Weighted Lateral Neck Flexion",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Lying-Weighted-Lateral-Neck-Flexion.gif",
  "category": "neck"
},
{
  "name": "Weighted Lying Neck Extension (Neck Harness)",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/08/Weighted-Lying-Neck-Extension.gif",
  "category": "neck"
},
{
  "name": "Weighted Lying Neck Flexion (Neck Harness)",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/08/Weighted-Lying-Neck-Flexion.gif",
  "category": "neck"
},
{
  "name": "Gittleson Shrug",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/01/Dumbbell-Seated-Gittleson-Shrug.gif",
  "category": "neck"
},
{
  "name": "Diagonal Neck Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/07/Diagonal-Neck-Stretch-360x360.png",
  "category": "neck"
},
{
  "name": "Neck Rotation Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/07/Rotating-Neck-Stretch.gif",
  "category": "neck"
},
{
  "name": "Neck Flexion Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/07/Neck-Flexion-Stretch-360x360.png",
  "category": "neck"
},
{
  "name": "Neck Extension Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/07/Neck-Extension-Stretching-360x360.png",
  "category": "neck"
},
{
  "name": "Side Neck Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Side-Neck-Stretch.gif",
  "category": "neck"
},
{
  "name": "Side Push Neck Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Side-Push-Neck-Stretch.gif",
  "category": "neck"
},
{
  "name": "Front and Back Neck Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Front-and-Back-Neck-Stretch.gif",
  "category": "neck"
},
{
  "name": "Chin Tuck",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Chin-Tuck.gif",
  "category": "neck"
},
{
  "name": "Prone Cervical Extension",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Prone-Cervical-Extension.gif",
  "category": "neck"
},
{
  "name": "Kneeling Neck Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Kneeling-Neck-Stretch.gif",
  "category": "neck"
},
{
  "name": "Weighted Neck Harness Extension",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Weighted-Neck-Harness-Extension.gif",
  "category": "neck"
},
{
  "name": "Lying Weighted Neck Flexion",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Lying-Weighted-Neck-Flexion.gif",
  "category": "neck"
},
{
  "name": "Lying Weighted Neck Extension",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Lying-Weighted-Neck-Extension.gif",
  "category": "neck"
},
{
  "name": "Lever Neck Right Side Flexion (plate loaded)",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Lever-Neck-Right-Side-Flexion-plate-loaded.gif",
  "category": "neck"
},
{
  "name": "Lever Neck Extension (plate loaded)",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Lever-Neck-Extension-plate-loaded.gif",
  "category": "neck"
},
{
  "name": "Cable Seated Neck Flexion with head harness",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Cable-Seated-Neck-Flexion-with-head-harness.gif",
  "category": "neck"
},
{
  "name": "Cable Seated Neck Extension with head harness",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Cable-Seated-Neck-Extension-with-head-harness.gif",
  "category": "neck"
},
{
  "name": "Sphinx Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Sphinx-Stretch.gif",
  "category": "neck"
},
{
  "name": "Floor Hyperextension",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/04/Floor-Hyperextension-1.gif",
  "category": "neck"
},
{
  "name": "Bhujangasana | Cobra Abdominal Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/abdominal-stretch.gif",
  "category": "neck"
},
{
  "name": "Fish Pose",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Fish-Pose-Matsyasana.gif",
  "category": "neck"
},
{
  "name": "Superman",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Superman-exercise.gif",
  "category": "neck"
},



{
  "name": "Seated Barbell Shoulder Press",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Dumbbell Push Press",
  "image": "Full Body, Shoulders",
  "category": "shoulders"
},
{
  "name": "Standing Dumbbell Shoulder Press",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Arm Scissors",
  "image": "Chest, Shoulders",
  "category": "shoulders"
},
{
  "name": "Side Arm Raises",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Arm Circles",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Dumbbell Lateral Raise",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Dumbbell Shoulder Press",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Smith Machine Behind Neck Press",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Smith Machine Shoulder Press",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Cable Lateral Raise",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "45 Degree Incline Row",
  "image": "Shoulders, Trapezius",
  "category": "shoulders"
},
{
  "name": "Lever Shoulder Press",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Standing Close Grip Military Press",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Barbell Military Press (Overhead press)",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Dumbbell Chest Supported Lateral Raises",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Dumbbell 6 Way Raise",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Dumbbell 4 Way Lateral Raise",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Alternating Dumbbell Front Raise",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Two Arm Cable Front Raise",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Two Arm Dumbbell Front Raise",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Dumbbell Front Raise",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Cable Front Raise",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Leaning Single Arm Dumbbell Lateral Raise",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Seated Behind Neck Press",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Rear Delt Fly Machine",
  "image": "Shoulders, Trapezius",
  "category": "shoulders"
},
{
  "name": "Seated Rear Lateral Dumbbell Raise",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Half Arnold Press",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Arnold Press",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Seated Dumbbell Lateral Raise",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Cable Rear Delt Fly",
  "image": "Shoulders, Trapezius",
  "category": "shoulders"
},
{
  "name": "Bent Over Lateral Raise",
  "image": "Shoulders, Trapezius",
  "category": "shoulders"
},
{
  "name": "Bent Arm Lateral Raise",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Cable Upright Row",
  "image": "Shoulders, Trapezius",
  "category": "shoulders"
},
{
  "name": "Face Pull",
  "image": "Shoulders, Trapezius",
  "category": "shoulders"
},
{
  "name": "Half Kneeling High Cable Row Rope",
  "image": "Shoulders, Trapezius",
  "category": "shoulders"
},
{
  "name": "Leaning Cable Lateral Raise",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Dumbbell Raise",
  "image": "Shoulders, Trapezius",
  "category": "shoulders"
},
{
  "name": "Dumbbell Upright Row",
  "image": "Shoulders, Trapezius",
  "category": "shoulders"
},
{
  "name": "Bodyweight Military Press",
  "image": "Shoulders, Trapezius",
  "category": "shoulders"
},
{
  "name": "Push Press",
  "image": "Full Body, Shoulders",
  "category": "shoulders"
},
{
  "name": "Ez Bar Upright Row",
  "image": "Shoulders, Trapezius",
  "category": "shoulders"
},
{
  "name": "Dumbbell Lying One-Arm Rear Lateral Raise",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Lateral Raise Machine",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Scott Press",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Band Pull-Apart",
  "image": "Shoulders, Trapezius",
  "category": "shoulders"
},
{
  "name": "Bent Over Reverse Cable Fly",
  "image": "Shoulders, Trapezius",
  "category": "shoulders"
},
{
  "name": "Bent-Over Barbell Reverse Raise",
  "image": "Shoulders, Trapezius",
  "category": "shoulders"
},
{
  "name": "Weighted Round Arm",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Weight Plate Front Raise",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Two Arm Cable Lateral Raise",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Landmine Squat to Press",
  "image": "Full Body, Hip, Leg, Shoulders",
  "category": "shoulders"
},
{
  "name": "Cable Shoulder Press",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Barbell Rear Delt Raise",
  "image": "Shoulders, Trapezius",
  "category": "shoulders"
},
{
  "name": "Double Cable Front Raise",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Standing Smith Machine Shoulder Press",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Dumbbell W Press",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Dumbbell One Arm Shoulder Press",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Dumbbell Scaption",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Barbell Clean and Press",
  "image": "Full Body, Leg, Shoulders",
  "category": "shoulders"
},
{
  "name": "Dumbbell Cuban Press",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Dumbbell Cuban External Rotation",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Standing Alternating Dumbbell Shoulder Press",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Cable External Shoulder Rotation",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Cable Internal Shoulder Rotation",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Across Chest Shoulder Stretch",
  "image": "Back / Wing, Shoulders",
  "category": "shoulders"
},
{
  "name": "Standing Reach Up Back rotation Stretch",
  "image": "Back / Wing, Shoulders",
  "category": "shoulders"
},
{
  "name": "Shoulder Stretch Behind The Back",
  "image": "Back / Wing, Chest, Shoulders, Triceps",
  "category": "shoulders"
},
{
  "name": "Incline Dumbbell Side Lateral Raise",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Dumbbell Side Lying Rear Delt Raise",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Lying Cable Reverse Fly",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Single Arm Circles",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Dumbbell Lateral to Front Raise",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "One-Arm Bent Over Cable Lateral Raise",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Handstand Push-Up",
  "image": "Calisthenic, Shoulders",
  "category": "shoulders"
},
{
  "name": "EZ Bar Underhand Press",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Dumbbell Lying External Shoulder Rotation",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Incline Dumbbell Reverse Fly",
  "image": "Shoulders, Trapezius",
  "category": "shoulders"
},
{
  "name": "Incline Dumbbell Y-Raise",
  "image": "Shoulders, Trapezius",
  "category": "shoulders"
},
{
  "name": "Dumbbell Incline T-Raise",
  "image": "Shoulders, Trapezius",
  "category": "shoulders"
},
{
  "name": "Bench Supported Dumbbell External Rotation",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Dumbbell Seated Bent Over Rear Delt Row",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Dumbbell Standing Palms In Press",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Lying Shoulder Press",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Dumbbell Rear Delt Row",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Lever Lateral Raise",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Kettlebell One-Arm Military Press",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Kettlebell Split Snatch",
  "image": "Hip, Leg, Shoulders",
  "category": "shoulders"
},
{
  "name": "Kettlebell Windmill",
  "image": "Abs, Shoulders",
  "category": "shoulders"
},
{
  "name": "Kettlebell Swings",
  "image": "Abs, Full Body, Hip, Leg, Shoulders",
  "category": "shoulders"
},
{
  "name": "Kettlebell Arnold Press",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Bent Over Rear Delt Fly | Gymstick",
  "image": "Shoulders, Trapezius",
  "category": "shoulders"
},
{
  "name": "Cable Seated Shoulder Internal Rotation",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Half Kneeling Cable External Rotation",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Landmine Lateral Raise",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Seated Dumbbell Front Raise",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Scapular Protraction and Retraction",
  "image": "Back / Wing, Shoulders, Trapezius",
  "category": "shoulders"
},
{
  "name": "One Arm Kettlebell Snatch",
  "image": "Full Body, Hip, Leg, Shoulders",
  "category": "shoulders"
},
{
  "name": "Cross Cable Face Pull",
  "image": "Shoulders, Trapezius",
  "category": "shoulders"
},
{
  "name": "One Arm Landmine Row",
  "image": "Back / Wing, Shoulders",
  "category": "shoulders"
},
{
  "name": "Resistance Band Seated Shoulder Press",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Bench Pike Push-up",
  "image": "Calisthenic, Shoulders",
  "category": "shoulders"
},
{
  "name": "Pike Push-up",
  "image": "Calisthenic, Chest, Shoulders",
  "category": "shoulders"
},
{
  "name": "Tall Kneeling One Arm Kettlebell Press",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Kettlebell Clean and Jerk",
  "image": "Cardio, Full Body, Hip, Leg, Shoulders",
  "category": "shoulders"
},
{
  "name": "Full Range Of Motion Lat Pulldown",
  "image": "Back / Wing, Shoulders",
  "category": "shoulders"
},
{
  "name": "Lever Shoulder Press (Hammer Grip)",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Dumbbell Lying Rear Lateral Raise",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Lever Reverse Shoulder Press",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Side Lying Rear Delt Dumbbell Raise",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Scapula Dips",
  "image": "Shoulders, Trapezius",
  "category": "shoulders"
},
{
  "name": "Ez-Bar Incline Front Raise",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Back Lever",
  "image": "Back / Wing, Calisthenic, Full Body, Shoulders",
  "category": "shoulders"
},
{
  "name": "Barbell Front Raise Twist",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Kettlebell Shoulder Press",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Wall-Supported Handstand Push-Ups",
  "image": "Calisthenic, Shoulders, Triceps",
  "category": "shoulders"
},
{
  "name": "Towel Shoulder Stretch",
  "image": "Back / Wing, Shoulders, Triceps",
  "category": "shoulders"
},
{
  "name": "Kettlebell Thruster",
  "image": "Hip, Leg, Shoulders",
  "category": "shoulders"
},
{
  "name": "One Arm Dumbbell Snatch",
  "image": "Full Body, Hip, Leg, Shoulders",
  "category": "shoulders"
},
{
  "name": "Band Front Lateral Raise",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Shoulder Pendulum",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "90-Degree Cable External Rotation",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "90-degree Cable Internal Rotation",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Seated Ballerina Exercise",
  "image": "Shoulders, Trapezius",
  "category": "shoulders"
},
{
  "name": "Seated Scapular Retraction Exercise",
  "image": "Shoulders, Trapezius",
  "category": "shoulders"
},
{
  "name": "Foam Roller Posterior Shoulder",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Foam Roller Front Shoulder and Chest",
  "image": "Chest, Shoulders",
  "category": "shoulders"
},
{
  "name": "Rotator Cuff Stretch",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Assisted Reverse Stretch (Chest And Shoulder)",
  "image": "Chest, Shoulders",
  "category": "shoulders"
},
{
  "name": "Lying Upper Body Rotation",
  "image": "Abs, Back / Wing, Chest, Erector Spinae, Shoulders",
  "category": "shoulders"
},
{
  "name": "Kneeling Back Rotation",
  "image": "Erector Spinae, Shoulders",
  "category": "shoulders"
},
{
  "name": "Serratus Wall Slide With Foam Roller",
  "image": "Shoulders, Trapezius",
  "category": "shoulders"
},
{
  "name": "Wall Supported Arm Raises",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Backhand Raise",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Dumbbell Seated Cuban Press",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Kneeling Cable Shoulder Press",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Wall Slides",
  "image": "Back / Wing, Shoulders",
  "category": "shoulders"
},
{
  "name": "Kneeling T-spine Rotation",
  "image": "Abs, Back / Wing, Erector Spinae, Shoulders",
  "category": "shoulders"
},
{
  "name": "Plate Loaded Shoulder Press",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Chest Supported Dumbbell Front Raises",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "One-Arm Dumbbell Upright Row",
  "image": "Shoulders, Trapezius",
  "category": "shoulders"
},
{
  "name": "Single Arm Arnold Press",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Kneeling Landmine Press",
  "image": "Chest, Shoulders",
  "category": "shoulders"
},
{
  "name": "Pike Push-Up Between Chairs",
  "image": "Chest, Shoulders",
  "category": "shoulders"
},
{
  "name": "Kettlebell Clean and Press",
  "image": "Full Body, Hip, Leg, Shoulders",
  "category": "shoulders"
},
{
  "name": "Dumbbell Z Press",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Cable Y Raise",
  "image": "Shoulders, Trapezius",
  "category": "shoulders"
},
{
  "name": "Alternate Dumbbell Lateral Raise",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Back Slaps Wrap Around Stretch",
  "image": "Back / Wing, Chest, Shoulders",
  "category": "shoulders"
},
{
  "name": "Reaction Ball Throw",
  "image": "Chest, Shoulders, Triceps",
  "category": "shoulders"
},
{
  "name": "Front Rack PVC Stretch",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Lever High Row",
  "image": "Back / Wing, Shoulders",
  "category": "shoulders"
},
{
  "name": "Cable Half Kneeling Pallof Press",
  "image": "Abs, Chest, Shoulders",
  "category": "shoulders"
},
{
  "name": "Chest and Front of Shoulder Stretch",
  "image": "Chest, Shoulders",
  "category": "shoulders"
},
{
  "name": "Shoulder External Rotation",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Shoulder Internal Rotation",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Lateral Raise with Towel on Wall",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Alternating Shoulder Flexion",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Banded Shoulder External Rotation",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Banded Shoulder Flexion",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Banded Shoulder Extension",
  "image": "Back / Wing, Shoulders",
  "category": "shoulders"
},
{
  "name": "Band Single Arm Shoulder Press",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Handstand Push-ups Between Benches",
  "image": "Calisthenic, Shoulders, Triceps",
  "category": "shoulders"
},
{
  "name": "Kipping Handstand Push-up",
  "image": "Calisthenic, Full Body, Shoulders, Triceps",
  "category": "shoulders"
},
{
  "name": "Bent-Over Dumbbell Rear Delt Raise With Head On Bench",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Hindu Push-ups",
  "image": "Abs, Calisthenic, Erector Spinae, Shoulders",
  "category": "shoulders"
},
{
  "name": "Barbell Upright Row",
  "image": "Shoulders, Trapezius",
  "category": "shoulders"
},
{
  "name": "Barbell Front Raise",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Corner Wall Stretch",
  "image": "Chest, Shoulders",
  "category": "shoulders"
},
{
  "name": "Barbell Thruster",
  "image": "Full Body, Leg, Shoulders",
  "category": "shoulders"
},
{
  "name": "One Arm Kettlebell Swing",
  "image": "Full Body, Hip, Shoulders",
  "category": "shoulders"
},
{
  "name": "Standing Reverse Shoulder Stretch",
  "image": "Biceps, Shoulders",
  "category": "shoulders"
},
{
  "name": "Resistance Band Bent Over Rear Delt Fly",
  "image": "Shoulders, Trapezius",
  "category": "shoulders"
},
{
  "name": "Medicine ball Overhead Slam",
  "image": "Back / Wing, Full Body, Shoulders",
  "category": "shoulders"
},
{
  "name": "Doorway Pec and Shoulder Stretch",
  "image": "Chest, Shoulders",
  "category": "shoulders"
},
{
  "name": "Wall Ball",
  "image": "Full Body, Hip, Leg, Shoulders",
  "category": "shoulders"
},
{
  "name": "Resistance Band Pull Apart",
  "image": "Shoulders, Trapezius",
  "category": "shoulders"
},
{
  "name": "Kettlebell Lateral Raise",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Dumbbell Windmill",
  "image": "Abs, Shoulders",
  "category": "shoulders"
},
{
  "name": "Dumbbell Iron Cross",
  "image": "Full Body, Hip, Leg, Shoulders",
  "category": "shoulders"
},
{
  "name": "Incline Landmine Press",
  "image": "Chest, Shoulders",
  "category": "shoulders"
},
{
  "name": "Medicine Ball Overhead Throw",
  "image": "Chest, Shoulders, Triceps",
  "category": "shoulders"
},
{
  "name": "One Arm Medicine Ball Slam",
  "image": "Abs, Chest, Full Body, Shoulders",
  "category": "shoulders"
},
{
  "name": "Dumbbell Single Arm Lateral Raise",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Dumbbell Seated Alternate Front Raise",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Swing | Gymstick",
  "image": "Erector Spinae, Hip, Shoulders",
  "category": "shoulders"
},
{
  "name": "Side Bend Press | Gymstick",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Single Arm Upright Row | Gymstick",
  "image": "Shoulders, Trapezius",
  "category": "shoulders"
},
{
  "name": "Behind the Head Military Press | Gymstick",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Skier | Gymstick",
  "image": "Shoulders",
  "category": "shoulders"
},
{
  "name": "Face Pull With Resistance Band",
  "image": "Shoulders, Trapezius",
  "category": "shoulders"
},
{
  "name": "Bent Over Row | Gymstick",
  "image": "Back / Wing, Shoulders",
  "category": "shoulders"
},
{
  "name": "Battle Rope",
  "image": "Back / Wing, Cardio, Full Body, Shoulders",
  "category": "shoulders"
},



{
  "name": "Overhead Shrug",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/07/overhead-shrug.gif",
  "category": "trapezius"
},
{
  "name": "Gittleson Shrug",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/01/Dumbbell-Seated-Gittleson-Shrug.gif",
  "category": "trapezius"
},
{
  "name": "45 Degree Incline Row",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/45-Degree-Incline-Row.gif",
  "category": "trapezius"
},
{
  "name": "Dumbbell Shrug",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/04/Dumbbell-Shrug.gif",
  "category": "trapezius"
},
{
  "name": "Cable Shrug",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/04/Cable-Shrug.gif",
  "category": "trapezius"
},
{
  "name": "Barbell Shrug",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Barbell-Shrug.gif",
  "category": "trapezius"
},
{
  "name": "Behind The Back Barbell Shrug",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/03/Behind-The-Back-Barbell-Shrug-Reverse-Barbell-Shrug.gif",
  "category": "trapezius"
},
{
  "name": "Dumbbell Incline Shrug",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/04/Dumbbell-Incline-Shrug.gif",
  "category": "trapezius"
},
{
  "name": "Prone Incline Shrug",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/04/Dumbbell-Decline-Shrug.gif",
  "category": "trapezius"
},
{
  "name": "Lever Shrug",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/04/Lever-Shrug.gif",
  "category": "trapezius"
},
{
  "name": "Rear Delt Fly Machine",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Rear-Delt-Machine-Flys.gif",
  "category": "trapezius"
},
{
  "name": "Lever Gripless Shrug",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Lever-Gripless-Shrug.gif",
  "category": "trapezius"
},
{
  "name": "Cable Rear Delt Fly",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/cable-rear-delt-fly.gif",
  "category": "trapezius"
},
{
  "name": "Bent Over Lateral Raise",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Bent-Over-Lateral-Raise.gif",
  "category": "trapezius"
},
{
  "name": "Cable Upright Row",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Cable-Upright-Row.gif",
  "category": "trapezius"
},
{
  "name": "Face Pull",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Face-Pull.gif",
  "category": "trapezius"
},
{
  "name": "Half Kneeling High Cable Row Rope",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/04/Half-Kneeling-High-Cable-Row-Rope.gif",
  "category": "trapezius"
},
{
  "name": "Dumbbell Raise",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/04/Dumbbell-Raise.gif",
  "category": "trapezius"
},
{
  "name": "Dumbbell Upright Row",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/04/Dumbbell-Upright-Row.gif",
  "category": "trapezius"
},
{
  "name": "Bodyweight Military Press",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/04/Bodyweight-Military-Press.gif",
  "category": "trapezius"
},
{
  "name": "Kneeling High Pulley Row",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/09/Kneeling-High-Pulley-Row.gif",
  "category": "trapezius"
},
{
  "name": "Ez Bar Upright Row",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Barbell-Upright-Row.gif",
  "category": "trapezius"
},
{
  "name": "Band Pull-Apart",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Band-pull-apart.gif",
  "category": "trapezius"
},
{
  "name": "Bent Over Reverse Cable Fly",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/04/bent-over-reverse-cable-fly.gif",
  "category": "trapezius"
},
{
  "name": "Bent-Over Barbell Reverse Raise",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/04/Bent-Over-Barbell-Reverse-Raise.gif",
  "category": "trapezius"
},
{
  "name": "Barbell Rear Delt Raise",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/04/Barbell-Rear-Delt-Raise.gif",
  "category": "trapezius"
},
{
  "name": "Smith Machine Shrug",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/10/smith-machine-shrug.gif",
  "category": "trapezius"
},
{
  "name": "Incline Dumbbell Reverse Fly",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Dumbbell-Reverse-Fly.gif",
  "category": "trapezius"
},
{
  "name": "Incline Dumbbell Y-Raise",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/10/Incline-Dumbbell-Y-Raise.gif",
  "category": "trapezius"
},
{
  "name": "Dumbbell Incline T-Raise",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/09/Dumbbell-Incline-T-Raise.gif",
  "category": "trapezius"
},
{
  "name": "Swimming",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Swimming.gif",
  "category": "trapezius"
},
{
  "name": "Bent Over Rear Delt Fly | Gymstick",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/05/Bent-Over-Rear-Delt-Fly-Gymstick.gif",
  "category": "trapezius"
},
{
  "name": "Scapular Protraction and Retraction",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/10/Scapular-Protraction-and-Retraction.gif",
  "category": "trapezius"
},
{
  "name": "Cross Cable Face Pull",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/04/Cross-Cable-Face-Pull.gif",
  "category": "trapezius"
},
{
  "name": "Elbow Reverse Push-Up",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/08/Elbow-Reverse-Push-Up.gif",
  "category": "trapezius"
},
{
  "name": "Scapula Dips",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/09/Scapula-Dips.gif",
  "category": "trapezius"
},
{
  "name": "Push-Up Plus",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Push-Up-Plus.gif",
  "category": "trapezius"
},
{
  "name": "Seated Ballerina Exercise",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Seated-Ballerina.gif",
  "category": "trapezius"
},
{
  "name": "Seated Scapular Retraction Exercise",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Seated-Scapular-Retraction-Exercise.gif",
  "category": "trapezius"
},
{
  "name": "Foam Roller Rhomboids",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Roll-Rhomboids.gif",
  "category": "trapezius"
},
{
  "name": "Foam Roller Upper Back",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Foam-Roller-Upper-Back.gif",
  "category": "trapezius"
},
{
  "name": "Scapula Pull-up",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/01/Scapula-Pull-up.gif",
  "category": "trapezius"
},
{
  "name": "Serratus Wall Slide With Foam Roller",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Serratus-Wall-Slide-With-Foam-Roller.gif",
  "category": "trapezius"
},
{
  "name": "Dip Shrugs (Serratus Shrugs)",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Dip-Shrugs.gif",
  "category": "trapezius"
},
{
  "name": "Wide Grip Barbell Bent Over Row Plus",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/02/Wide-Grip-Barbell-Bent-Over-Row-Plus.gif",
  "category": "trapezius"
},
{
  "name": "Wide Grip Alternate Barbell Bent Over Row Plus",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/02/Wide-Grip-Alternate-Barbell-Bent-Over-Row-Plus.gif",
  "category": "trapezius"
},
{
  "name": "One-Arm Dumbbell Upright Row",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/12/One-Arm-Dumbbell-Upright-Row.gif",
  "category": "trapezius"
},
{
  "name": "Cable Y Raise",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/12/cable-y-raise.gif",
  "category": "trapezius"
},
{
  "name": "Barbell Upright Row",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/barbell-uprightrow.gif",
  "category": "trapezius"
},
{
  "name": "Resistance Band Bent Over Rear Delt Fly",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/01/Resistance-Band-Bent-Over-Rear-Delt-Fly.gif",
  "category": "trapezius"
},
{
  "name": "Resistance Band Pull Apart",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/12/Resistance-Band-Pull-Apart.gif",
  "category": "trapezius"
},
{
  "name": "Single Arm Upright Row | Gymstick",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/05/Standing-Single-Arm-Upright-Row.gif",
  "category": "trapezius"
},
{
  "name": "Face Pull With Resistance Band",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/05/Face-pull.gif",
  "category": "trapezius"
},

{
  "name": "One-Arm Single-Leg Bench Dips",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2025/04/One-arm-Single-leg-Bench-Dips.gif",
  "category": "triceps"
},
{
  "name": "Barbell JM Press",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2024/12/Barbell-JM-Press.gif",
  "category": "triceps"
},
{
  "name": "One Arm Triceps Pushdown",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/11/One-arm-triceps-pushdown.gif",
  "category": "triceps"
},
{
  "name": "Dumbbell Kickback",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Dumbbell-Kickback.gif",
  "category": "triceps"
},
{
  "name": "One-Arm Reverse Pushdown",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/One-Arm-Reverse-Push-Down.gif",
  "category": "triceps"
},
{
  "name": "Push-down",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Pushdown.gif",
  "category": "triceps"
},
{
  "name": "Bench Dips",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Bench-Dips.gif",
  "category": "triceps"
},
{
  "name": "Triceps Dips",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Triceps-Dips.gif",
  "category": "triceps"
},
{
  "name": "One-Arm Lying Triceps Extension",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/04/One-Arm-Lying-Triceps-Extension.gif",
  "category": "triceps"
},
{
  "name": "Cable Rope Overhead Triceps Extension",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/04/Cable-Rope-Overhead-Triceps-Extension.gif",
  "category": "triceps"
},
{
  "name": "Lever Triceps Dip",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/04/Lever-Overhand-Triceps-Dip.gif",
  "category": "triceps"
},
{
  "name": "Lying Barbell Triceps Extension",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Barbell-Triceps-Extension.gif",
  "category": "triceps"
},
{
  "name": "Cable Tricep Kickback",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Cable-Tricep-Kickback.gif",
  "category": "triceps"
},
{
  "name": "Triceps Dips on Floor",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/04/Triceps-dips-on-floors.gif",
  "category": "triceps"
},
{
  "name": "Dumbbell Seated Front and Back Tate Press",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/09/Dumbbell-Seated-Front-and-Back-Tate-Press.gif",
  "category": "triceps"
},
{
  "name": "Kneeling Cable Triceps Extension",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/09/Kneeling-Cable-Extension.gif",
  "category": "triceps"
},
{
  "name": "Cable Rear Drive",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/09/Cable-Rear-Drive.gif",
  "category": "triceps"
},
{
  "name": "Narrow Grip Wall Push-Up",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Narrow-Grip-Wall-Push-Up.gif",
  "category": "triceps"
},
{
  "name": "Shoulder Stretch Behind The Back",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/04/Shoulder-Stretch-Behind-Back.gif",
  "category": "triceps"
},
{
  "name": "Body Ups",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Body-Ups.gif",
  "category": "triceps"
},
{
  "name": "Wall Push-up",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/04/Wall-Push-ups.gif",
  "category": "triceps"
},
{
  "name": "Cable Lying Triceps Extensions",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/04/Cable-Lying-Triceps-Extensions.gif",
  "category": "triceps"
},
{
  "name": "Chair Dips",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/04/CHAIR-DIPS.gif",
  "category": "triceps"
},
{
  "name": "Seated One-Arm Dumbbell Triceps Extension",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Seated-One-Arm-Dumbbell-Triceps-Extension.gif",
  "category": "triceps"
},
{
  "name": "Seated Dumbbell Triceps Extension",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Seated-Dumbbell-Triceps-Extension.gif",
  "category": "triceps"
},
{
  "name": "Lever Triceps Extension",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/04/Lever-Tricep-Extension.gif",
  "category": "triceps"
},
{
  "name": "Bench Dips on Floor",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/04/Triceps-Dips-on-Floor.gif",
  "category": "triceps"
},
{
  "name": "Parallel Bar Dips",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/04/parallel-bar-dip.gif",
  "category": "triceps"
},
{
  "name": "Dumbbell Skull Crusher",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Dumbbell-Skull-Crusher.gif",
  "category": "triceps"
},
{
  "name": "Dumbbell Incline Two-Arm Extension",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Dumbbell-Incline-Two-Arm-Extension.gif",
  "category": "triceps"
},
{
  "name": "One-Arm Pronated Dumbbell Triceps Extension",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/One-Arm-Pronated-Dumbbell-Triceps-Extension-.gif",
  "category": "triceps"
},
{
  "name": "Seated EZ-Bar Overhead Triceps Extension",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Seated-EZ-Bar-Overhead-Triceps-Extension.gif",
  "category": "triceps"
},
{
  "name": "Cable Incline Triceps Extension",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/09/Cable-Incline-Triceps-Extension.gif",
  "category": "triceps"
},
{
  "name": "Reverse Push-up",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/09/Reverse-Push-up.gif",
  "category": "triceps"
},
{
  "name": "Cable Side Triceps Extension",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/09/Cable-Side-Triceps-Extension.gif",
  "category": "triceps"
},
{
  "name": "Incline EZ-Bar Triceps Extension",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/08/EZ-Barbell-Incline-Triceps-Extension.gif",
  "category": "triceps"
},
{
  "name": "High Pulley Overhead Tricep Extension",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/High-Pulley-Overhead-Tricep-Extension.gif",
  "category": "triceps"
},
{
  "name": "Rope Pushdown",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Rope-Pushdown.gif",
  "category": "triceps"
},
{
  "name": "Reverse Grip Pushdown",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Reverse-Grip-Pushdown.gif",
  "category": "triceps"
},
{
  "name": "Cross Arm Push-up",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/09/Cross-Arm-Push-up.gif",
  "category": "triceps"
},
{
  "name": "Cable Concentration Tricep Extension",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/09/Cable-Concentration-Extension-on-knee.gif",
  "category": "triceps"
},
{
  "name": "Close-Grip Dumbbell Press",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/10/Close-Grip-Dumbbell-Press.gif",
  "category": "triceps"
},
{
  "name": "Single Dumbbell Close-grip Press",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/10/Single-Dumbbell-Close-grip-Press.gif",
  "category": "triceps"
},
{
  "name": "Kneeling Diamond Push-Up",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/04/Knee-Push-Up.gif",
  "category": "triceps"
},
{
  "name": "Dips Between Chairs",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/04/Dips-Between-Chairs.gif",
  "category": "triceps"
},
{
  "name": "Cable One-Arm Overhead Triceps Extension",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Cable-One-Arm-Overhead-Triceps-Extension.gif",
  "category": "triceps"
},
{
  "name": "Standing Barbell Triceps Extension",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/Standing-Barbell-Triceps-Extension.gif",
  "category": "triceps"
},
{
  "name": "Impossible Dips",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/01/Impossible-Dips.gif",
  "category": "triceps"
},
{
  "name": "Korean Dips",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/01/Korean-Dips.gif",
  "category": "triceps"
},
{
  "name": "Straight Bar Dip",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/01/Straight-Bar-Dip.gif",
  "category": "triceps"
},
{
  "name": "Exercise Ball Triceps Extension",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/08/Exercise-Ball-Supine-Triceps-Extension.gif",
  "category": "triceps"
},
{
  "name": "Dumbbell Decline One-Arm Hammer Press",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/09/Dumbbell-Decline-One-Arm-Hammer-Press.gif",
  "category": "triceps"
},
{
  "name": "Triceps Extension Machine",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/09/Triceps-Extension-Machine.gif",
  "category": "triceps"
},
{
  "name": "Triceps Dip Machine",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/09/Triceps-Dip-Machine.gif",
  "category": "triceps"
},
{
  "name": "Single-Arm Push-up",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/09/Single-Arm-Push-up.gif",
  "category": "triceps"
},
{
  "name": "Wall-Supported Handstand Push-Ups",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/07/wall-supported-handstand-push-up.gif",
  "category": "triceps"
},
{
  "name": "Towel Shoulder Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/10/Stretch-With-Towel.gif",
  "category": "triceps"
},
{
  "name": "Decline Close-Grip Bench To Skull Crusher",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/01/Decline-Close-Grip-Bench-To-Skull-Crusher.gif",
  "category": "triceps"
},
{
  "name": "Barbell One Arm Floor Press",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Barbell-One-Arm-Floor-Press.gif",
  "category": "triceps"
},
{
  "name": "Assisted Triceps Dips",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/11/Asisted-Triceps-Dips.gif",
  "category": "triceps"
},
{
  "name": "Reaction Ball Throw",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/08/Reaction-Ball-Throw-Agility-Ball-Drill-.gif",
  "category": "triceps"
},
{
  "name": "Standing Triceps Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Triceps-Stretch.gif",
  "category": "triceps"
},
{
  "name": "Forearm Push-up",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Forearm-Push-up.gif",
  "category": "triceps"
},
{
  "name": "EZ-Bar Bent Arm Pullover",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/EZ-Bar-Bent-Arm-Pullover.gif",
  "category": "triceps"
},
{
  "name": "Low Cable Tricep Kickback",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/10/Low-Cable-Tricep-Kickback.gif",
  "category": "triceps"
},
{
  "name": "Band Skull Crusher",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Band-Skull-Crusher.gif",
  "category": "triceps"
},
{
  "name": "Band Pushdown",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Band-Pushdown.gif",
  "category": "triceps"
},
{
  "name": "Decline Dumbbell Triceps Extension",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Decline-Dumbbell-Triceps-Extension.gif",
  "category": "triceps"
},
{
  "name": "Dumbbell Tate Press",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Dumbbell-Tate-Press.gif",
  "category": "triceps"
},
{
  "name": "Handstand Push-ups Between Benches",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/07/Handstand-Push-ups-Between-Benches.gif",
  "category": "triceps"
},
{
  "name": "Kipping Handstand Push-up",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/07/kipping-handstand-push-up.gif",
  "category": "triceps"
},
{
  "name": "Bent Over Kickback",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Bent-Over-Triceps-Kickback.gif",
  "category": "triceps"
},
{
  "name": "Close Grip Bench Press",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Close-Grip-Bench-Press.gif",
  "category": "triceps"
},
{
  "name": "Dumbbell Triceps Extension",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Dumbbell-Triceps-Extension.gif",
  "category": "triceps"
},
{
  "name": "Diamond Push-up",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Diamond-Push-up.gif",
  "category": "triceps"
},
{
  "name": "Band Pushdown (Neutral Grip)",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/07/Triceps-Extension-with-Resistance-Bands.gif",
  "category": "triceps"
},
{
  "name": "Alternating Lying Dumbbell Triceps Extension",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Alternating-Lying-Dumbbell-Triceps-Extension.gif",
  "category": "triceps"
},
{
  "name": "Barbell Reverse Grip Skullcrusher",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Barbell-Reverse-Grip-Skullcrusher-1.gif",
  "category": "triceps"
},
{
  "name": "Barbell Lying Back of the Head Tricep Extension",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Barbell-Lying-Back-of-the-Head-Tricep-Extension.gif",
  "category": "triceps"
},
{
  "name": "EZ Bar Lying Close Grip Triceps Extension Behind Head",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/EZ-Bar-Lying-Close-Grip-Triceps-Extension-Behind-Head.gif",
  "category": "triceps"
},
{
  "name": "Kneeling Cable Triceps Extension",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Kneeling-Cable-Triceps-Extension.gif",
  "category": "triceps"
},
{
  "name": "Close-Grip Reverse Bench Press",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Barbell-Reverse-Close-grip-Bench-Press.gif",
  "category": "triceps"
},
{
  "name": "One Arm High Pulley Overhead Tricep Extension",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Cable-One-Arm-High-Pulley-Overhead-Tricep-Extension.gif",
  "category": "triceps"
},
{
  "name": "Cable Crossover Triceps Extension",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Cable-Crossover-Triceps-Extension.gif",
  "category": "triceps"
},
{
  "name": "Side One Arm Reverse Pushdown",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Side-One-Arm-Reverse-Pushdown.gif",
  "category": "triceps"
},
{
  "name": "Bodyweight Skull Crushers",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Bodyweight-Skull-Crushers.gif",
  "category": "triceps"
},
{
  "name": "V-bar Pushdown",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/V-bar-Pushdown.gif",
  "category": "triceps"
},
{
  "name": "Cable Rope Lying Tricep Extension",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Cable-Rope-Lying-on-Floor-Tricep-Extension.gif",
  "category": "triceps"
},
{
  "name": "Cable Lying Triceps Extension",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Cable-Lying-Triceps-Extension.gif",
  "category": "triceps"
},
{
  "name": "Close Grip Knee Push-up",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/07/Close-Grip-Knee-Push-up.gif",
  "category": "triceps"
},
{
  "name": "Supine Medicine Ball Chest Throw",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/06/Supine-Medicine-Ball-Chest-Throw-exercise.gif",
  "category": "triceps"
},
{
  "name": "Reverse Dips",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/04/Reverse-Dips.gif",
  "category": "triceps"
},
{
  "name": "Full Planche Push-Up",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/07/Planche-Push-Up.gif",
  "category": "triceps"
},
{
  "name": "Archer Push-Up",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/07/Archer-Push-Up.gif",
  "category": "triceps"
},
{
  "name": "Ring Dips",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/07/Ring-Dips.gif",
  "category": "triceps"
},
{
  "name": "Single Arm Raise Push-up",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/08/Single-Arm-Raise-Push-up.gif",
  "category": "triceps"
},
{
  "name": "Suspended Push-Up",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/08/Suspended-Push-Up.gif",
  "category": "triceps"
},
{
  "name": "Close-grip Dumbbell Push-Up",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/08/Close-grip-Dumbbell-Push-Up.gif",
  "category": "triceps"
},
{
  "name": "Medicine Ball Push-Up",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/08/Medicine-Ball-Push-Up.gif",
  "category": "triceps"
},
{
  "name": "Single-Arm Push-Up on a Medicine Ball",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/08/Single-Arm-Push-Up-on-Medicine-Ball.gif",
  "category": "triceps"
},
{
  "name": "Medicine Ball Overhead Throw",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/09/Medicine-Ball-Overhead-Throw.gif",
  "category": "triceps"
},
{
  "name": "Rear Drive With Resistance Band",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/05/Rear-Drive.gif",
  "category": "triceps"
},
{
  "name": "Standing Triceps Extension | Gymstick",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/05/Standing-Triceps-Extension.gif",
  "category": "triceps"
},
{
  "name": "Banded Overhead Triceps Extension",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2020/05/Banded-Triceps-Extension.gif",
  "category": "triceps"
},
{
  "name": "Overhead Triceps Extension | Gymstick",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/05/Overhead-Triceps-Extension.gif",
  "category": "triceps"
},



{
  "name": "Warrior 1 Pose",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/01/Warrior-1-Pose.gif",
  "category": "yoga"
},
{
  "name": "Warrior 2 Pose",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/01/Warrior-2-Pose.gif",
  "category": "yoga"
},
{
  "name": "Warrior 3 Pose",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/01/Warrior-3-Pose.gif",
  "category": "yoga"
},
{
  "name": "Humble Warrior Pose",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/01/Humble-Warrior-Pose.gif",
  "category": "yoga"
},
{
  "name": "Reverse Warrior Pose (Viparita Virabhadrasana)",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/01/Reverse-Warrior-Viparita-Virabhadrasana.gif",
  "category": "yoga"
},
{
  "name": "Ustrasana",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/01/Ustrasana.gif",
  "category": "yoga"
},
{
  "name": "Utthita Trikonasana (Extended Triangle Pose)",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2023/01/Utthita-Trikonasana-Extended-Triangle-Pose.gif",
  "category": "yoga"
},
{
  "name": "Tiger Yoga Pose",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/05/Tiger-Yoga-Pose.gif",
  "category": "yoga"
},
{
  "name": "Bhekasana Frog Pose",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/05/Bhekasana.gif",
  "category": "yoga"
},
{
  "name": "Balasana | Child Pose",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/05/Balasana-Child-Pose.gif",
  "category": "yoga"
},
{
  "name": "Anuvittasana | Standing Backbend Pose",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/05/Anuvittasana-Standing-Backbend-Pose.gif",
  "category": "yoga"
},
{
  "name": "Anjaneyasana | Low Lunge Pose",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/05/Anjaneyasana-Low-Lunge-Pose.gif",
  "category": "yoga"
},
{
  "name": "Eka Pada Setu Bandha Sarvangasana",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/05/Eka-Pada-Setu-Bandha-Sarvangasana.gif",
  "category": "yoga"
},
{
  "name": "Dandayamana Bharmanasana | Balancing Table Pose",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/05/Dandayamana-Bharmanasana-Balancing-Table-Pose.gif",
  "category": "yoga"
},
{
  "name": "Chaturanga Dandasana | Low Plank Pose",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/05/Chaturanga-Dandasana-Low-Plank-Pose.gif",
  "category": "yoga"
},
{
  "name": "Bitilasana | Cow Pose",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/05/Bitilasana-Cow-Pose.gif",
  "category": "yoga"
},
{
  "name": "Pada Hastasana | Hands to Feet Pose",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/05/Pada-Hastasana-Hands-to-Feet-Pose.gif",
  "category": "yoga"
},
{
  "name": "Titli Asana | Butterfly Pose",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/05/Titli-Asana-Butterfly-Pose.gif",
  "category": "yoga"
},
{
  "name": "Baddha Konasana | Butterfly Pose",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/05/Badhakonasana-Butterfly-Pose-1.gif",
  "category": "yoga"
},
{
  "name": "Makarasana - Crocodile Pose",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/05/Crocodile-Yoga-Pose.gif",
  "category": "yoga"
},
{
  "name": "Ardha Uttanasana | Standing Half Forward Bend",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/05/Ardha-Uttanasana-Standing-Half-Forward-Bend.gif",
  "category": "yoga"
},
{
  "name": "Ardha Kapotasana - Half Pigeon Pose",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/05/Ardha-Kapotasana-Half-Pigeon-Pose-360x360.png",
  "category": "yoga"
},
{
  "name": "Advasana | Reverse Corpse Pose",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/05/Advasana-Reverse-Corpse-Pose.gif",
  "category": "yoga"
},
{
  "name": "Adho Mukha Vrksasana Yoga | Handstand Pose",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/05/handstand-push-up.gif",
  "category": "yoga"
},
{
  "name": "Adho Mukha Svanasana | Downward Facing Dog",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/05/Adho-Mukha-Svanasana-Downward-Facing-Dog-360x360.png",
  "category": "yoga"
},
{
  "name": "Tadasana | Mountain Pose",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/05/Tadasana-Mountain-Pose.gif",
  "category": "yoga"
},
{
  "name": "Supta Baddha Konasana | Reclining Bound Angle",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/05/Supta-Baddha-Konasana-Reclining-Bound-Angle.gif",
  "category": "yoga"
},
{
  "name": "Viparita Karani | Legs ups the Wall Pose",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/05/Legs-up-The-Wall-Yoga-Pose-360x360.png",
  "category": "yoga"
},
{
  "name": "Supta Matsyendrasana | Supine Spinal Twist",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/05/Supta-Matsyendrasana-Supine-Spinal-Twist-360x360.png",
  "category": "yoga"
},
{
  "name": "Samakonasana | Straight Angle Pose",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/05/Samakonasana-Straight-Angle-Pose.gif",
  "category": "yoga"
},
{
  "name": "Shoulderstand | Salamba Sarvangasana",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/05/Shoulder-Stand-Yoga-Pose-360x360.png",
  "category": "yoga"
},
{
  "name": "Nauka Sanchalanasan | Rowing the Boat Pose",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/05/Rowing-Boat-Yoga-Pose.gif",
  "category": "yoga"
},
{
  "name": "Malasana | Squat Pose or Garland Pose",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/05/Malasana-Squat-Pose-or-Garland-Pose-360x360.png",
  "category": "yoga"
},
{
  "name": "Full Lotus Pose",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/05/Full-Lotus-Pose-360x360.png",
  "category": "yoga"
},
{
  "name": "Halasana | Plow Pose",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/05/Plow-Yoga-Pose-360x360.png",
  "category": "yoga"
},
{
  "name": "Locust Pose",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/05/Locust-Yoga-Pose-360x360.png",
  "category": "yoga"
},
{
  "name": "Wheel Pose | Chakrasana | Urdhva Dhanurasana",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/05/Wheel-Pose-Yoga-Pose.gif",
  "category": "yoga"
},
{
  "name": "Garudasana | Eagle Pose",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/05/The-Eagle-Yoga-Pose.gif",
  "category": "yoga"
},
{
  "name": "Crab Pose",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/05/Crab-Pose.gif",
  "category": "yoga"
},
{
  "name": "Childs Pose To Cobra Pose",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/05/Child-to-Cobra-Pose.gif",
  "category": "yoga"
},
{
  "name": "Camel Pose",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/05/Camel-Pose-360x360.png",
  "category": "yoga"
},
{
  "name": "Bridge Pose",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/05/Bridge-Pose.gif",
  "category": "yoga"
},
{
  "name": "Saithalyasana (Animal Relaxation Pose)",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/05/Saithalyasana-Animal-Relaxation-Pose-360x360.png",
  "category": "yoga"
},
{
  "name": "Upavistha Konasana",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/05/Upavistha-Konasana.gif",
  "category": "yoga"
},
{
  "name": "Bhujangasana | Cobra Abdominal Stretch",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/06/abdominal-stretch.gif",
  "category": "yoga"
},
{
  "name": "Fish Pose",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/02/Fish-Pose-Matsyasana.gif",
  "category": "yoga"
},
{
  "name": "Bow Pose",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Bow-Yoga-Pose.gif",
  "category": "yoga"
},
{
  "name": "Cat Cow Pose",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/cat-cow.gif",
  "category": "yoga"
},
{
  "name": "Abdominal Bracing",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/08/Abdominal-bracing-exercise-386x386.png",
  "category": "yoga"
},
{
  "name": "Double Pigeon Pose",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2021/02/Double-Pigeon-Pose.gif",
  "category": "yoga"
},
{
  "name": "Frog Pose",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/12/Frog-Pose-mandukasana.gif",
  "category": "yoga"
},
{
  "name": "Supine Spinal Twist",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/12/Supine-Spinal-Twist.gif",
  "category": "yoga"
},
{
  "name": "Parsva Balasana | Thread the Needle Pose",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/05/Parsva-Balasana-Thread-the-Needle-Pose.gif",
  "category": "yoga"
},
{
  "name": "Half Frog Pose",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/12/Half-Frog-Pose-ardha-bhekasana.gif",
  "category": "yoga"
},
{
  "name": "Happy Baby Pose",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/12/Happy-Baby-Pose.gif",
  "category": "yoga"
},
{
  "name": "Dhanurasana | Rocking Bow Pose",
  "image": "https://fitnessprogramer.com/wp-content/uploads/2022/05/Dhanurasana-Rocking-Bow-Pose.gif",
  "category": "yoga"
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
           <option value="" selected>Select exercise type</option>
         <option value="chest">Chest</option>
                   <option value="abs">Abs</option>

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
       <div class="alternative-exercise-list row"></div>
     `;

     section.appendChild(alternativeFilter);
     const category = card.dataset.category;
     alternativeFilter.querySelector('.alternative-exercise-filter').value = category;
     populateAlternativeExercises(alternativeFilter, category, card);
     alternativeFilter.scrollIntoView({ behavior: 'smooth', block: 'start' });

     alternativeFilter.querySelector('.alternative-exercise-filter').addEventListener('change', function() {
       populateAlternativeExercises(alternativeFilter, this.value, card);
     });
   }



// Add this to your existing JavaScript code

function createScrollToFilterButton() {
 // Create the floating button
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
 scrollButton.style.display = 'none'; // Hidden by default
 
 // Add to document
 document.body.appendChild(scrollButton);
 
 // Scroll to active filter function
 scrollButton.addEventListener('click', () => {
   const activeFilter = document.querySelector('.exercise-filter');
   if (activeFilter) {
     activeFilter.scrollIntoView({ 
       behavior: 'smooth', 
       block: 'start'
     });
   }
 });
 
 // Show/hide button based on filter visibility
 document.addEventListener('click', (e) => {
   if (e.target.closest('.add-alternative-btn')) {
     setTimeout(() => {
       const activeFilter = document.querySelector('.alternative-filter-row');
       scrollButton.style.display = activeFilter ? 'block' : 'none';
     }, 100);
   }
 });
}

// Initialize the button when DOM is loaded
document.addEventListener('DOMContentLoaded', createScrollToFilterButton);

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
             <input type="number" class="form-control alt-sets-input" min="1" value="3">

             <label class="form-label">REPS</label>
             <input type="number" class="form-control alt-reps-input" min="1" value="10">

             <label class="form-label">RPE</label>
             <input type="number" class="form-control alt-rpe-input" min="1" max="10" value="7">

             <label class="form-label">REST (min)</label>
             <input type="number" class="form-control alt-rest-input" min="0" step="0.5" value="2">

             <label class="form-label">TECHNIQUE</label>
             <input type="text" class="form-control alt-technique-input" placeholder="e.g., Drop set">

             <label class="form-label">CUSTOM IMAGE (optional)</label>
             <input type="file" class="form-control alt-custom-image-input" accept="image/*">
           </div>
           <button class="btn btn-outline-success select-alternative-btn w-100 mt-2">Select as Alternative</button>
         </div>
       `;
       exerciseList.appendChild(col);

       const altCard = col.querySelector('.exercise-card');
       const inputs = [
         'alt-sets-input', 'alt-reps-input', 'alt-rpe-input', 
         'alt-rest-input', 'alt-technique-input',
         'alt-custom-image-input'
       ];
       
       inputs.forEach(cls => {
         altCard.querySelector(`.${cls}`).addEventListener('change', function() {
           if (altCard.classList.contains('selected-alternative')) {
             updateAlternativeData(mainCard, altCard);
           }
         });
       });
     });

     container.querySelectorAll('.select-alternative-btn').forEach(btn => {
       btn.addEventListener('click', function() {
         const altCard = this.closest('.exercise-card');
         const isSelected = altCard.classList.contains('selected-alternative');
         
         if (isSelected) {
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
           container.querySelectorAll('.selected-alternative').forEach(c => {
             c.classList.remove('selected-alternative');
             c.querySelector('.select-alternative-btn').textContent = 'Select as Alternative';
           });
           
           altCard.classList.add('selected-alternative');
           this.textContent = 'Selected as Alternative';
           updateAlternativeData(mainCard, altCard);
           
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

   function updateAlternativeData(mainCard, altCard) {
     const altData = {
       name: altCard.dataset.name,
       image: altCard.dataset.image,
       sets: altCard.querySelector('.alt-sets-input').value || '3',
       reps: altCard.querySelector('.alt-reps-input').value || '10',
       rpe: altCard.querySelector('.alt-rpe-input').value || '7',
       rest: altCard.querySelector('.alt-rest-input').value || '2',
       technique: altCard.querySelector('.alt-technique-input').value || ''
     };

     const customImageInput = altCard.querySelector('.alt-custom-image-input');
     if (customImageInput.files.length > 0) {
       altData.customImage = URL.createObjectURL(customImageInput.files[0]);
     }

     mainCard.dataset.alternative = JSON.stringify(altData);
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

     let isValid = true;
     allSections.forEach(sec => {
       const selectedCards = sec.querySelectorAll('.exercise-card.selected');
       selectedCards.forEach(card => {
         if (!card.querySelector('.sets-input').value ||
             !card.querySelector('.reps-input').value ||
             !card.querySelector('.rpe-input').value ||
             !card.querySelector('.rest-input').value) {
           isValid = false;
           card.scrollIntoView({ behavior: 'smooth', block: 'center' });
           card.style.border = '2px solid red';
         }
         
         if (card.dataset.alternative) {
           const altData = JSON.parse(card.dataset.alternative);
           if (!altData.sets || !altData.reps || !altData.rpe || !altData.rest) {
             isValid = false;
             card.scrollIntoView({ behavior: 'smooth', block: 'center' });
             card.style.border = '2px solid red';
           }
         }
       });
     });

     if (!isValid) {
       alert('Please fill all required fields for all selected exercises');
       return;
     }

     for (const sec of allSections) {
       const customDay = sec.querySelector('.custom-day')?.value.trim();
       const dayType = sec.querySelector('.day-type')?.value;

       const selectedCards = sec.querySelectorAll('.exercise-card.selected');
       const exercises = [];
       
       for (const card of selectedCards) {
         const exercise = {
           name: card.dataset.name,
           image: card.dataset.image,
           sets: card.querySelector('.sets-input').value || '3',
           reps: card.querySelector('.reps-input').value || '10',
           rpe: card.querySelector('.rpe-input').value || '7',
           rest: card.querySelector('.rest-input').value || '2',
           technique: card.querySelector('.technique-input').value || ''
         };
         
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
         
         if (card.dataset.alternative) {
           const altData = JSON.parse(card.dataset.alternative);
           exercise.alternative = {
             name: altData.name,
             image: altData.image,
             sets: altData.sets || '3',
             reps: altData.reps || '10',
             rpe: altData.rpe || '7',
             rest: altData.rest || '2',
             technique: altData.technique || ''
           };

           if (altData.customImage) {
             const blob = dataURItoBlob(altData.customImage);
             if (blob) {
               const formData = new FormData();
               formData.append('file', blob);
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
           }
         }
         
         exercises.push(exercise);
       }

       if (dayType && exercises.length > 0) {
         sections.push({
           day_type: dayType,
           custom_day: customDay || null,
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

     try {
       JSON.stringify(payload);
     } catch (e) {
       alert('Error preparing data: ' + e.message);
       return;
     }

     fetch('save_training.php', {
       method: 'POST',
       headers: { 'Content-Type': 'application/json' },
       body: JSON.stringify(payload)
     })
     .then(res => res.json())
.then(data => {
    if (data.success) {
        alert(data.message);
        console.log('Insert ID:', data.insert_id);
        if (data.redirect) {
            window.location.href = data.redirect;
        }
    } else {
        throw new Error(data.message);
    }
})

     .catch(err => {
       alert('Error: ' + err.message);
       console.error('Error:', err);
     });
   });
 </script>
</body>
</html>