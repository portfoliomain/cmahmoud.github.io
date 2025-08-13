<?php
// nutrition_plan.php
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Nutrition Plan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .selected {
            background-color: #d1e7dd !important;
        }
        .item-card {
            border: 1px solid #ccc;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 8px;
        }
        
        /* Image Results Grid */
        #results {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
            margin-top: 15px;
        }
        .result-item {
            height: 150px;
            position: relative;
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            overflow: hidden;
        }
        .result-item img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            padding: 5px;
            cursor: pointer;
            transition: all 0.2s;
        }
        .result-item img:hover {
            transform: scale(1.03);
        }
        
        /* Selected Image Preview */
        #selectedContainer {
            min-height: 200px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f8f9fa;
            border: 1px dashed #ccc;
            border-radius: 5px;
            margin-top: 10px;
            position: relative;
        }
        #selectedContainer img {
            max-width: 100%;
            max-height: 200px;
            object-fit: contain;
        }
        .btn-remove-image {
            position: absolute;
            top: 5px;
            right: 5px;
            width: 25px;
            height: 25px;
            padding: 0;
            border-radius: 50%;
        }
    </style>
</head>
<body>

<div class="container-fluid p-4">
    <form id="nutritionForm" method="post" action="process_plan.php">
        <div class="row">
            <div class="col-md-6 border-end">
                <h5>Meal</h5>
                <label class="form-label">Meal:</label>
                <select id="mealSelector" class="form-select mb-3" multiple name="meals[]">
                    <option>Breakfast</option>
                    <option>Pre-breakfast</option>
                    <option>Lunch</option>
                    <option>Dinner</option>
                    <option>Snack</option>
                    <option>Pre-workout</option>
                    <option>Post-workout</option>
                </select>
                <label class="form-label">Another meal?</label>
                <input type="text" name="meal_input" id="mealInput" class="form-control mb-3" placeholder="Type meal...">
            </div>

            <div class="col-md-6">
                <h5>Day</h5>
                <label class="form-label">Day:</label>
                <select id="daySelector" class="form-select mb-3" multiple name="days[]">
                    <?php for ($i = 1; $i <= 10; $i++): ?>
                        <option><?= $i ?></option>
                    <?php endfor; ?>
                </select>
                <label class="form-label">Another day?</label>
                <input type="text" name="day_input" id="dayInput" class="form-control mb-3" placeholder="Type day...">
            </div>
        </div>

        <div class="text-center mt-4">
            <button type="button" class="btn btn-primary" id="showItemsBtn">Select Items</button>
        </div>

        <div id="itemsSection" style="display: none;" class="mt-5">
            <div class="row">
                <div class="col-md-6">
                    <h5>Items</h5>
                    <div class="row row-cols-1 row-cols-sm-2 g-4">
                        <?php
                        $items = [
                            ["id" => 1, "name" => "Chicken Breast", "image" => "https://via.placeholder.com/80", "calories" => 165],
                            ["id" => 2, "name" => "Brown Rice", "image" => "https://via.placeholder.com/80", "calories" => 215],
                            ["id" => 3, "name" => "Boiled Egg", "image" => "https://via.placeholder.com/80", "calories" => 78],
                        ];
                        foreach ($items as $item): ?>
                            <div class="col">
                                <div class="item-card" data-item-id="<?= $item['id'] ?>">
                                    <img src="<?= $item['image'] ?>" class="img-fluid mb-2" alt="<?= $item['name'] ?>">
                                    <h6><?= $item['name'] ?></h6>
                                    <label class="form-label">Calories: <span class="defaultCalories"><?= $item['calories'] ?></span> kcal</label>
                                    <input type="number" class="form-control caloriesInput mb-2" placeholder="Custom calories">

                                    <label class="form-label">Count</label>
                                    <div class="input-group mb-2">
                                        <button type="button" class="btn btn-outline-secondary decrement">-</button>
                                        <input type="number" class="form-control countInput" value="1">
                                        <button type="button" class="btn btn-outline-secondary increment">+</button>
                                    </div>

                                    <label class="form-label">Quantity</label>
                                    <div class="input-group mb-2">
                                        <input type="number" class="form-control quantityInput" value="100">
                                        <select class="form-select quantityType">
                                            <option>grams</option>
                                            <option>ml</option>
                                        </select>
                                    </div>

                                    <input type="hidden" class="itemName" value="<?= $item['name'] ?>">
                                    <button type="button" class="btn btn-outline-success w-100 addToPlanBtn">Add to Plan</button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="col-md-6">
                    <h5>Custom Items</h5>
                    <div class="col" id="custom-item-col">
                        <div class="item-card" id="custom-food-item" data-item-id="custom">
                            <h6>Add Custom Food Item</h6>
                            
                            <div class="mb-3">
                                <label class="form-label">Food Name:</label>
                                <input type="text" id="customFoodName" class="form-control itemName" placeholder="Enter food name">
                                <div id="calorieInfo" class="small text-muted mt-1"></div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Search Image:</label>
                                <div class="input-group">
                                    <input type="text" id="searchInput" class="form-control" placeholder="مثال: دجاج or chicken">
                                    <button type="button" class="btn btn-primary" onclick="searchImages(event)">Search</button>
                                </div>
                            </div>

                            <div id="results"></div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Selected Image:</label>
                                <div id="selectedContainer" class="p-3">
                                    <p class="text-muted mb-0">No image selected</p>
                                </div>
                            </div>

                            <label class="form-label">Calories:</label>
                            <input type="number" class="form-control caloriesInput mb-3" placeholder="Custom calories">

                            <label class="form-label">Count</label>
                            <div class="input-group mb-3">
                                <button type="button" class="btn btn-outline-secondary decrement">-</button>
                                <input type="number" class="form-control countInput" value="1">
                                <button type="button" class="btn btn-outline-secondary increment">+</button>
                            </div>

                            <label class="form-label">Quantity</label>
                            <div class="input-group mb-3">
                                <input type="number" class="form-control quantityInput" value="100">
                                <select class="form-select quantityType">
                                    <option>grams</option>
                                    <option>ml</option>
                                </select>
                            </div>

                            <button type="button" class="btn btn-outline-success w-100 addToPlanBtn">Add to Plan</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center mt-5">
                <input type="text" name="plan_name" id="planName" class="form-control d-inline-block w-50 mb-3" placeholder="Plan Name" required>
                <input type="hidden" name="selected_items" id="selectedItemsInput">
                <button type="submit" class="btn btn-success">Send Plan</button>
            </div>
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const showBtn = document.getElementById("showItemsBtn");
    if (showBtn) {
        showBtn.addEventListener("click", () => {
            document.getElementById("itemsSection").style.display = "block";
        });
    }

    document.querySelectorAll(".increment").forEach(btn => {
        btn.addEventListener("click", function () {
            const input = this.previousElementSibling;
            if (input) input.value = parseInt(input.value) + 1;
        });
    });

    document.querySelectorAll(".decrement").forEach(btn => {
        btn.addEventListener("click", function () {
            const input = this.nextElementSibling;
            if (input) input.value = Math.max(1, parseInt(input.value) - 1);
        });
    });

    document.querySelectorAll(".addToPlanBtn").forEach(button => {
        button.addEventListener("click", function () {
            const card = this.closest(".item-card");
            if (card) {
                card.classList.toggle("selected");
                this.textContent = card.classList.contains("selected") ? "Added" : "Add to Plan";
            }
        });
    });

    // Custom food item calorie lookup
    document.getElementById('customFoodName')?.addEventListener('blur', async function() {
        const foodName = this.value.trim();
        if (!foodName) return;
        
        const calorieInfo = document.getElementById('calorieInfo');
        calorieInfo.textContent = "Fetching calorie data...";
        
        try {
            const response = await fetch(`https://api.edamam.com/api/nutrition-data?app_id=YOUR_APP_ID&app_key=YOUR_APP_KEY&ingr=${encodeURIComponent(foodName)}`);
            const data = await response.json();
            
            if (data.calories) {
                const caloriesPer100g = Math.round(data.calories / (data.totalWeight / 100));
                calorieInfo.innerHTML = `Calories per 100g: <strong>${caloriesPer100g || 'N/A'}</strong>`;
                
                document.querySelector('#custom-food-item .quantityInput')?.addEventListener('input', function() {
                    const weight = parseFloat(this.value) || 0;
                    const caloriesInput = document.querySelector('#custom-food-item .caloriesInput');
                    if (caloriesInput && caloriesPer100g) {
                        caloriesInput.value = Math.round((weight * caloriesPer100g) / 100);
                    }
                });
            } else {
                calorieInfo.textContent = "Calorie data not found";
            }
        } catch (error) {
            console.error("Error fetching calories:", error);
            calorieInfo.textContent = "Error fetching calorie data";
        }
    });

    // Image search functionality - EXACT COPY FROM YOUR WORKING VERSION
    window.searchImages = function(event) {
        event.preventDefault();
        event.stopPropagation();

        const query = document.getElementById('searchInput').value.trim();
        if (!query) return;

        const container = document.getElementById('results');
        container.innerHTML = "<div class='loading'>Loading images...</div>";

        fetch(`proxy.php?q=${encodeURIComponent(query)}`)
            .then(res => res.json())
            .then(data => {
                if (data.error) {
                    container.innerHTML = `<div class="error">${data.error}</div>`;
                    return;
                }
                container.innerHTML = "";
                data.results.forEach(src => {
                    const img = document.createElement('img');
                    img.src = src;
                    img.onclick = (e) => {
                        e.preventDefault();
                        selectImage(src);
                    };
                    container.appendChild(img);
                });
            })
            .catch(err => {
                container.innerHTML = "<div class='error'>Failed to load images</div>";
                console.error("Image search error:", err);
            });
    };

    // Image selection handler - EXACT COPY FROM YOUR WORKING VERSION
    window.selectImage = function(src) {
        const selectedContainer = document.getElementById('selectedContainer');
        selectedContainer.innerHTML = "";
        const image = document.createElement('img');
        image.src = src;
        selectedContainer.appendChild(image);
    };

    // Form submission handler
    document.getElementById("nutritionForm").addEventListener("submit", function (e) {
        const meals = [...document.getElementById("mealSelector").selectedOptions].map(o => o.value);
        const days = [...document.getElementById("daySelector").selectedOptions].map(o => o.value);
        const mealInput = document.getElementById("mealInput").value.trim();
        const dayInput = document.getElementById("dayInput").value.trim();

        const finalMeals = meals.length ? meals : (mealInput ? [mealInput] : []);
        const finalDays = days.length ? days : (dayInput ? [dayInput] : []);

        if (!finalMeals.length || !finalDays.length) {
            e.preventDefault();
            alert("Please select at least one meal and one day.");
            return;
        }

        const selectedItems = [];
        document.querySelectorAll(".item-card.selected").forEach(card => {
            const selectedImage = card.querySelector('#selectedContainer img');
            const imageSrc = selectedImage ? selectedImage.src : '';
            
            selectedItems.push({
                id: card.dataset.itemId,
                name: card.querySelector(".itemName").value,
                count: card.querySelector(".countInput").value,
                quantity: card.querySelector(".quantityInput").value,
                quantity_type: card.querySelector(".quantityType").value,
                calories: card.querySelector(".caloriesInput").value || card.querySelector(".defaultCalories")?.textContent || '0',
                image: imageSrc
            });
        });

        document.getElementById("selectedItemsInput").value = JSON.stringify({
            meals: finalMeals,
            days: finalDays,
            items: selectedItems
        });
    });
});
</script>

<style>
    #results img{max-width: 50%;}
    
</style>
</body>
</html>