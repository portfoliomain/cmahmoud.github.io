<?php
// Database connection (include your db.php)
include 'db.php';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nutrition Plan Creator</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .section-container {
            min-height: 300px;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            padding: 20px;
            margin-bottom: 20px;
        }
        .item-card {
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 15px;
            margin-bottom: 15px;
            transition: all 0.3s;
        }
        .item-card.added {
            background-color: #e8f5e9;
            border-color: #a5d6a7;
        }
        .quantity-control {
            display: flex;
            align-items: center;
        }
        .quantity-control button {
            width: 30px;
            height: 30px;
        }
        .quantity-control input {
            width: 60px;
            text-align: center;
            margin: 0 5px;
        }
        #part2 {
            display: none;
        }
    </style>
</head>
<body>
    <div class="container mt-4">
        <h1 class="text-center mb-4">Nutrition Plan Creator</h1>
        
        <!-- Part 1 -->
        <div id="part1">
            <div class="row">
                <!-- Meal Selection -->
                <div class="col-md-6">
                    <div class="section-container">
                        <div class="mb-3">
                            <label class="form-label">Meal:</label>
                            <select class="form-select" multiple id="mealSelect">
                                <option value="Breakfast">Breakfast</option>
                                <option value="Pre-breakfast">Pre-breakfast</option>
                                <option value="Lunch">Lunch</option>
                                <option value="Dinner">Dinner</option>
                                <option value="Snack">Snack</option>
                                <option value="Pre-workout">Pre-workout</option>
                                <option value="Post-workout">Post-workout</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Another meal?</label>
                            <input type="text" class="form-control" id="mealInput">
                        </div>
                    </div>
                </div>
                
                <!-- Day Selection -->
                <div class="col-md-6">
                    <div class="section-container">
                        <div class="mb-3">
                            <label class="form-label">Day:</label>
                            <select class="form-select" multiple id="daySelect">
                                <?php for($i=1; $i<=10; $i++): ?>
                                    <option value="Day <?= $i ?>">Day <?= $i ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Another day?</label>
                            <input type="text" class="form-control" id="dayInput">
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-3">
                <button class="btn btn-primary" id="selectItemsBtn">Select Items</button>
            </div>
        </div>
        
        <!-- Part 2 -->
        <div id="part2">
            <div class="row">
                <!-- Items Section -->
                <div class="col-md-6">
                    <div class="section-container">
                        <h3>Select Items</h3>
                        <div class="row" id="itemsContainer">
                            <!-- Items will be loaded here -->
                            <?php
                            // Example items - in real app you would fetch these from database
                            $items = [
                                ['name' => 'Chicken Breast', 'image' => 'https://example.com/chicken.jpg', 'calories' => 165],
                                ['name' => 'Brown Rice', 'image' => 'https://example.com/rice.jpg', 'calories' => 215],
                                ['name' => 'Broccoli', 'image' => 'https://example.com/broccoli.jpg', 'calories' => 55],
                                ['name' => 'Salmon', 'image' => 'https://example.com/salmon.jpg', 'calories' => 208],
                                ['name' => 'Sweet Potato', 'image' => 'https://example.com/sweetpotato.jpg', 'calories' => 86],
                                ['name' => 'Eggs', 'image' => 'https://example.com/eggs.jpg', 'calories' => 68]
                            ];
                            
                            foreach($items as $item): ?>
                            <div class="col-md-6 col-12">
                                <div class="item-card" data-name="<?= htmlspecialchars($item['name']) ?>">
                                    <img src="<?= $item['image'] ?>" alt="<?= htmlspecialchars($item['name']) ?>" class="img-fluid mb-2" style="max-height: 100px;">
                                    <h5><?= htmlspecialchars($item['name']) ?></h5>
                                    
                                    <div class="mb-2">
                                        <label>Count:</label>
                                        <div class="quantity-control">
                                            <button class="btn btn-sm btn-outline-secondary count-minus">-</button>
                                            <input type="number" class="form-control count" value="1" min="1">
                                            <button class="btn btn-sm btn-outline-secondary count-plus">+</button>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-2">
                                        <label>Quantity:</label>
                                        <div class="d-flex">
                                            <div class="quantity-control me-2">
                                                <button class="btn btn-sm btn-outline-secondary quantity-minus">-</button>
                                                <input type="number" class="form-control quantity" value="100" min="1">
                                                <button class="btn btn-sm btn-outline-secondary quantity-plus">+</button>
                                            </div>
                                            <select class="form-select unit">
                                                <option value="g">grams</option>
                                                <option value="ml">ml</option>
                                            </select>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-2">
                                        <small>Calories: <strong class="item-calories"><?= $item['calories'] ?></strong> per 100g</small>
                                        <input type="number" class="form-control calories-input mt-1" placeholder="Override calories">
                                    </div>
                                    
                                    <button class="btn btn-success add-to-plan-btn">Add to Plan</button>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                
                <!-- Custom Item Section -->
                <div class="col-md-6">
                    <div class="section-container">
                        <h3>Custom Item</h3>
                        <div class="item-card" id="custom-food-item">
                            <div class="mb-3">
                                <label class="form-label">Food Name:</label>
                                <input type="text" class="form-control" id="customFoodName" placeholder="Enter food name">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Search Image:</label>
                                <div class="input-group">
                                    <input type="text" class="form-control" id="searchInput" placeholder="e.g. chicken or دجاج">
                                    <button class="btn btn-primary" id="searchImagesBtn">Search</button>
                                </div>
                                <div id="imageResults" class="mt-2 d-flex flex-wrap"></div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Selected Image:</label>
                                <div id="selectedImageContainer" class="text-center">
                                    <img id="selectedImage" src="" style="max-height: 150px; display: none;" class="img-thumbnail mb-2">
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label>Count:</label>
                                <div class="quantity-control">
                                    <button class="btn btn-sm btn-outline-secondary custom-count-minus">-</button>
                                    <input type="number" class="form-control custom-count" value="1" min="1">
                                    <button class="btn btn-sm btn-outline-secondary custom-count-plus">+</button>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label>Quantity:</label>
                                <div class="d-flex">
                                    <div class="quantity-control me-2">
                                        <button class="btn btn-sm btn-outline-secondary custom-quantity-minus">-</button>
                                        <input type="number" class="form-control custom-quantity" value="100" min="1">
                                        <button class="btn btn-sm btn-outline-secondary custom-quantity-plus">+</button>
                                    </div>
                                    <select class="form-select custom-unit">
                                        <option value="g">grams</option>
                                        <option value="ml">ml</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <small>Calories: <strong id="customItemCalories">--</strong> per 100g</small>
                                <input type="number" class="form-control custom-calories-input mt-1" placeholder="Enter calories">
                            </div>
                            
                            <button class="btn btn-success" id="addCustomItemBtn">Add Custom Item to Plan</button>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row mt-4">
                <div class="col-md-8 offset-md-2">
                    <div class="input-group mb-3">
                        <span class="input-group-text">Plan Name</span>
                        <input type="text" class="form-control" id="planName" required>
                        <button class="btn btn-primary" id="sendPlanBtn">Send Plan</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Part 1 functionality
        document.getElementById('selectItemsBtn').addEventListener('click', function() {
            const mealSelect = document.getElementById('mealSelect');
            const daySelect = document.getElementById('daySelect');
            
            // Validate selections
            if (mealSelect.selectedOptions.length === 0 && document.getElementById('mealInput').value.trim() === '') {
                alert('Please select at least one meal or enter a custom meal');
                return;
            }
            
            if (daySelect.selectedOptions.length === 0 && document.getElementById('dayInput').value.trim() === '') {
                alert('Please select at least one day or enter a custom day');
                return;
            }
            
            // Show part 2
            document.getElementById('part1').style.display = 'none';
            document.getElementById('part2').style.display = 'block';
        });
        
        // Item quantity controls
        document.querySelectorAll('.count-plus').forEach(btn => {
            btn.addEventListener('click', function() {
                const input = this.parentNode.querySelector('.count');
                input.value = parseInt(input.value) + 1;
            });
        });
        
        document.querySelectorAll('.count-minus').forEach(btn => {
            btn.addEventListener('click', function() {
                const input = this.parentNode.querySelector('.count');
                if (parseInt(input.value) > 1) {
                    input.value = parseInt(input.value) - 1;
                }
            });
        });
        
        document.querySelectorAll('.quantity-plus').forEach(btn => {
            btn.addEventListener('click', function() {
                const input = this.parentNode.querySelector('.quantity');
                input.value = parseInt(input.value) + 10;
            });
        });
        
        document.querySelectorAll('.quantity-minus').forEach(btn => {
            btn.addEventListener('click', function() {
                const input = this.parentNode.querySelector('.quantity');
                if (parseInt(input.value) > 10) {
                    input.value = parseInt(input.value) - 10;
                }
            });
        });
        
        // Custom item quantity controls
        document.querySelector('.custom-count-plus').addEventListener('click', function() {
            const input = document.querySelector('.custom-count');
            input.value = parseInt(input.value) + 1;
        });
        
        document.querySelector('.custom-count-minus').addEventListener('click', function() {
            const input = document.querySelector('.custom-count');
            if (parseInt(input.value) > 1) {
                input.value = parseInt(input.value) - 1;
            }
        });
        
        document.querySelector('.custom-quantity-plus').addEventListener('click', function() {
            const input = document.querySelector('.custom-quantity');
            input.value = parseInt(input.value) + 10;
        });
        
        document.querySelector('.custom-quantity-minus').addEventListener('click', function() {
            const input = document.querySelector('.custom-quantity');
            if (parseInt(input.value) > 10) {
                input.value = parseInt(input.value) - 10;
            }
        });
        
        // Add/remove items to plan
        document.querySelectorAll('.add-to-plan-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const itemCard = this.closest('.item-card');
                if (itemCard.classList.contains('added')) {
                    itemCard.classList.remove('added');
                    this.textContent = 'Add to Plan';
                    this.classList.remove('btn-info');
                    this.classList.add('btn-success');
                } else {
                    itemCard.classList.add('added');
                    this.textContent = 'Added';
                    this.classList.remove('btn-success');
                    this.classList.add('btn-info');
                }
            });
        });
        
        // Custom item image search (simplified)
        document.getElementById('searchImagesBtn').addEventListener('click', function() {
            const query = document.getElementById('searchInput').value.trim();
            if (!query) return;
            
            // In a real app, you would make an API call here
            const resultsContainer = document.getElementById('imageResults');
            resultsContainer.innerHTML = '<div class="text-center w-100">Image search functionality would go here</div>';
        });
        
        // Custom item calories lookup
        document.getElementById('customFoodName').addEventListener('blur', function() {
            const foodName = this.value.trim();
            if (!foodName) return;
            
            // In a real app, you would make an API call here
            document.getElementById('customItemCalories').textContent = '--';
        });
        
        // Add custom item to plan
        document.getElementById('addCustomItemBtn').addEventListener('click', function() {
            const foodName = document.getElementById('customFoodName').value.trim();
            if (!foodName) {
                alert('Please enter a food name');
                return;
            }
            
            if (this.textContent === 'Added') {
                this.textContent = 'Add Custom Item to Plan';
                this.classList.remove('btn-info');
                this.classList.add('btn-success');
            } else {
                this.textContent = 'Added';
                this.classList.remove('btn-success');
                this.classList.add('btn-info');
            }
        });
        
        // Send plan
        document.getElementById('sendPlanBtn').addEventListener('click', function() {
            const planName = document.getElementById('planName').value.trim();
            if (!planName) {
                alert('Please enter a plan name');
                return;
            }
            
            // Collect all data
            const mealSelect = document.getElementById('mealSelect');
            const mealInput = document.getElementById('mealInput');
            const daySelect = document.getElementById('daySelect');
            const dayInput = document.getElementById('dayInput');
            
            const meals = [];
            if (mealSelect.selectedOptions.length > 0) {
                Array.from(mealSelect.selectedOptions).forEach(opt => meals.push(opt.value));
            } else if (mealInput.value.trim()) {
                meals.push(mealInput.value.trim());
            }
            
            const days = [];
            if (daySelect.selectedOptions.length > 0) {
                Array.from(daySelect.selectedOptions).forEach(opt => days.push(opt.value));
            } else if (dayInput.value.trim()) {
                days.push(dayInput.value.trim());
            }
            
            const selectedItems = [];
            document.querySelectorAll('.item-card.added').forEach(card => {
                const isCustom = card.id === 'custom-food-item';
                
                const item = {
                    name: isCustom ? document.getElementById('customFoodName').value.trim() : card.dataset.name,
                    count: isCustom ? parseInt(document.querySelector('.custom-count').value) : parseInt(card.querySelector('.count').value),
                    quantity: isCustom ? parseInt(document.querySelector('.custom-quantity').value) : parseInt(card.querySelector('.quantity').value),
                    unit: isCustom ? document.querySelector('.custom-unit').value : card.querySelector('.unit').value,
                    calories: isCustom ? 
                        (document.querySelector('.custom-calories-input').value || document.getElementById('customItemCalories').textContent) :
                        (card.querySelector('.calories-input').value || card.querySelector('.item-calories').textContent),
                    image: isCustom ? document.getElementById('selectedImage').src || '' : card.querySelector('img').src,
                    isCustom: isCustom
                };
                
                selectedItems.push(item);
            });
            
            // Prepare data for submission
            const planData = {
                plan_name: planName,
                meals: meals,
                days: days,
                items: selectedItems.filter(item => !item.isCustom),
                custom_items: selectedItems.filter(item => item.isCustom)
            };
            
            // In a real app, you would send this to the server
            console.log('Plan data to be saved:', planData);
            alert('Plan saved successfully! (Check console for data)');
        });
    </script>
</body>
</html>