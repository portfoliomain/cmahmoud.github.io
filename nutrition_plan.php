<?php
// nutrition_plan.php

// Error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include database connection
require_once 'db.php';

// Verify database connection
if ($conn->connect_error) {
    http_response_code(500);
    die(json_encode(['success' => false, 'error' => 'Database connection failed: ' . $conn->connect_error]));
}

// Handle AJAX requests
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    header('Content-Type: application/json');
    
    try {
        if ($_POST['action'] === 'save_custom_item') {
            // Validate input
            if (empty($_POST['item'])) {
                throw new Exception('No item data received');
            }

            $item = json_decode($_POST['item'], true);
            
            if ($item === null && json_last_error() !== JSON_ERROR_NONE) {
                throw new Exception('Invalid JSON: ' . json_last_error_msg());
            }

            // Required fields validation
            $required = ['id', 'name', 'calories', 'count', 'quantity'];
            foreach ($required as $field) {
                if (!isset($item[$field]) || empty($item[$field])) {
                    throw new Exception("Missing required field: $field");
                }
            }

            // Set defaults for optional fields
            $defaults = [
                'image' => '',
                'quantity_type' => 'grams',
                'category' => 'other',
                'is_alternative' => 0,
                'parent_id' => null,
                'alternatives' => []
            ];
            
            foreach ($defaults as $key => $value) {
                $item[$key] = $item[$key] ?? $value;
            }

            // Prepare and execute statement
       $stmt = $conn->prepare("INSERT INTO custom_items 
    (id, name, image, calories, count, quantity, quantity_type, category, is_alternative, parent_id) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?) 
    ON DUPLICATE KEY UPDATE 
    name = VALUES(name), 
    image = VALUES(image), 
    calories = VALUES(calories), 
    count = VALUES(count), 
    quantity = VALUES(quantity), 
    quantity_type = VALUES(quantity_type), 
    category = VALUES(category), 
    is_alternative = VALUES(is_alternative), 
    parent_id = VALUES(parent_id)");

            
            if ($stmt === false) {
                throw new Exception('Database prepare failed: ' . $conn->error);
            }

            $alternativesJson = json_encode($item['alternatives']);
    $stmt->bind_param(
    "sssiiissis",
    $item['id'],
    $item['name'],
    $item['image'],
    $item['calories'],
    $item['count'],
    $item['quantity'],
    $item['quantity_type'],
    $item['category'],
    $item['is_alternative'],
    $item['parent_id']
);

            if (!$stmt->execute()) {
                throw new Exception('Execution failed: ' . $stmt->error);
            }

            $stmt->close();
            echo json_encode(['success' => true, 'id' => $item['id']]);
            exit;

        } elseif ($_POST['action'] === 'delete_custom_item') {
            if (empty($_POST['id'])) {
                throw new Exception('No item ID specified');
            }

            // First check if this is a parent item with alternatives
            $id = $_POST['id'];
            $stmt = $conn->prepare("SELECT COUNT(*) as alt_count FROM custom_items WHERE parent_id = ?");
            $stmt->bind_param("s", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();
            
            if ($row['alt_count'] > 0) {
                throw new Exception('Cannot delete item with existing alternatives');
            }

            $stmt = $conn->prepare("DELETE FROM custom_items WHERE id = ?");
            if ($stmt === false) {
                throw new Exception('Database prepare failed: ' . $conn->error);
            }

            $stmt->bind_param("s", $id);
            $result = $stmt->execute();
            
            if (!$result) {
                throw new Exception('Delete failed: ' . $stmt->error);
            }

            echo json_encode(['success' => true, 'deleted' => $stmt->affected_rows]);
            $stmt->close();
            exit;

        } elseif ($_POST['action'] === 'get_alternatives') {
            if (empty($_POST['parentId'])) {
                throw new Exception('No parent ID specified');
            }

            $stmt = $conn->prepare("SELECT * FROM custom_items WHERE parent_id = ?");
            if ($stmt === false) {
                throw new Exception('Database prepare failed: ' . $conn->error);
            }

            $stmt->bind_param("s", $_POST['parentId']);
            
            if (!$stmt->execute()) {
                throw new Exception('Query failed: ' . $stmt->error);
            }

            $result = $stmt->get_result();
            $alternatives = $result->fetch_all(MYSQLI_ASSOC);
            $stmt->close();

            echo json_encode([
                'success' => true, 
                'alternatives' => $alternatives,
                'count' => count($alternatives)
            ]);
            exit;

        } elseif ($_POST['action'] === 'update_alternatives') {
            if (empty($_POST['parentId']) || empty($_POST['alternatives'])) {
                throw new Exception('Missing required parameters');
            }
            
            $parentId = $_POST['parentId'];
            $alternatives = $_POST['alternatives'];
            
            $stmt = $conn->prepare("UPDATE custom_items SET alternatives = ? WHERE id = ?");
            if ($stmt === false) {
                throw new Exception('Database prepare failed: ' . $conn->error);
            }
            
            $stmt->bind_param("ss", $alternatives, $parentId);
            
            if (!$stmt->execute()) {
                throw new Exception('Update failed: ' . $stmt->error);
            }
            
            echo json_encode(['success' => true]);
            $stmt->close();
            exit;
        }
        
        throw new Exception('Invalid action specified');
        
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'error' => $e->getMessage()
        ]);
        exit;
    }
}

// Fetch existing custom items (non-alternatives)
try {
    $result = $conn->query("SELECT * FROM custom_items WHERE is_alternative = 0");
    if ($result === false) {
        throw new Exception('Query failed: ' . $conn->error);
    }

    $customItems = [];
    while ($row = $result->fetch_assoc()) {
        $customItems[] = $row;
    }
    $result->free();

} catch (Exception $e) {
    error_log('Error fetching custom items: ' . $e->getMessage());
    $customItems = [];
}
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
        
        /* Custom item display */
        .custom-item-display {
            border: 1px solid #dee2e6;
            border-radius: 5px;
            padding: 10px;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
        }
        .custom-item-display img {
            width: 60px;
            height: 60px;
            object-fit: cover;
            margin-right: 15px;
            border-radius: 4px;
        }
        .custom-item-display .item-name {
            flex-grow: 1;
            font-weight: bold;
        }
        .custom-item-display .btn-group {
            margin-left: 10px;
        }
        #customItemsContainer {
            margin-top: 15px;
        }
        
        /* Filter section */
        .filter-section {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .filter-section select {
            max-width: 200px;
            display: inline-block;
            margin-right: 10px;
        }
        
        /* Alternative item section */
        .alternative-item-section {
            margin-top: 15px;
            padding: 10px;
            background-color: #f8f9fa;
            border-radius: 5px;
            border: 1px dashed #ccc;
        }
        .alternative-item {
            margin-bottom: 10px;
            padding: 8px;
            background-color: #fff;
            border-radius: 4px;
            border: 1px solid #dee2e6;
        }
        .btn-add-alternative {
            margin-top: 5px;
        }
        .alternative-item-title {
            font-weight: bold;
            margin-bottom: 5px;
        }
        .alternative-item-actions {
            margin-top: 5px;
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
            <!-- Filter Section -->
            <div class="filter-section">
                <h5>Filter Items</h5>
                <select id="categoryFilter" class="form-select">
                    <option value="all">All Categories</option>
                    <option value="vegetables">Vegetables</option>
                    <option value="fruits">Fruits</option>
                    <option value="proteins">Proteins</option>
                    <option value="dairy">Dairy</option>
                    <option value="grains">Grains</option>
                    <option value="nuts">Nuts & Seeds</option>
                </select>
                <button type="button" class="btn btn-outline-secondary" id="resetFilters">Reset</button>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <h5>Items</h5>
                    <div class="row row-cols-1 row-cols-sm-2 g-4" id="itemsContainer">
                        <?php
                        // ITEMS PLACEHOLDER - Replace with your actual items array
          $items = [
    // Vegetables
    ["id" => 1, "name" => "Potato for Frying", "image" => "https://cdn.mafrservices.com/sys-master-root/hb2/h51/35139573841950/157967_main.jpg", "calories" => 93, "category" => "vegetables"],
    ["id" => 2, "name" => "Arugula", "image" => "https://thefreshandnatural.com/wp-content/uploads/2020/05/ROUCKET-BUNCH.jpg", "calories" => 25, "category" => "vegetables"],
    ["id" => 3, "name" => "Asparagus", "image" => "https://cdn.mafrservices.com/sys-master-root/h7c/heb/35139576823838/32762_main.jpg", "calories" => 20, "category" => "vegetables"],
    ["id" => 4, "name" => "Beetroot", "image" => "https://images.unsplash.com/photo-1587486912758-4367d2015d6c", "calories" => 43, "category" => "vegetables"],
    ["id" => 5, "name" => "Bell Pepper", "image" => "https://images.unsplash.com/photo-1572721794563-b799a41226ac", "calories" => 31, "category" => "vegetables"],
    ["id" => 6, "name" => "Broccoli", "image" => "https://images.unsplash.com/photo-1459411621453-7b03977f4bfc", "calories" => 55, "category" => "vegetables"],
    ["id" => 7, "name" => "Brussels Sprouts", "image" => "https://cdn.mafrservices.com/sys-master-root/h07/hf0/10197368897566/32621_1.jpg", "calories" => 43, "category" => "vegetables"],
    ["id" => 8, "name" => "Cabbage", "image" => "https://images.unsplash.com/photo-1486328228599-85db4443971f", "calories" => 25, "category" => "vegetables"],
    ["id" => 9, "name" => "Carrot", "image" => "https://images.unsplash.com/photo-1445282768818-728615cc910a", "calories" => 41, "category" => "vegetables"],
    ["id" => 10, "name" => "Cauliflower", "image" => "https://images.unsplash.com/photo-1510627498534-cf7e9002facc", "calories" => 25, "category" => "vegetables"],
    ["id" => 11, "name" => "Celery", "image" => "https://images.unsplash.com/photo-1580391564590-aeca65c5e2d3", "calories" => 16, "category" => "vegetables"],
    ["id" => 12, "name" => "Cucumber", "image" => "https://images.unsplash.com/photo-1531170887152-6b21ba4ce8ae", "calories" => 16, "category" => "vegetables"],
    ["id" => 13, "name" => "Eggplant", "image" => "https://images.unsplash.com/photo-1528825950832-560a4a11473a", "calories" => 25, "category" => "vegetables"],
    ["id" => 14, "name" => "Green Beans", "image" => "https://images.unsplash.com/photo-1531857475897-48f2102b7566", "calories" => 31, "category" => "vegetables"],
    ["id" => 15, "name" => "Kale", "image" => "https://images.unsplash.com/photo-1518977676601-b53f82aba655", "calories" => 49, "category" => "vegetables"],
    ["id" => 16, "name" => "Lettuce", "image" => "https://images.unsplash.com/photo-1589469224608-c84d02c71b94", "calories" => 15, "category" => "vegetables"],
    ["id" => 17, "name" => "Mushrooms", "image" => "https://images.unsplash.com/photo-1504545102780-26774c1bb073", "calories" => 22, "category" => "vegetables"],
    ["id" => 18, "name" => "Onion", "image" => "https://images.unsplash.com/photo-1585849834908-3481231155e8", "calories" => 40, "category" => "vegetables"],
    ["id" => 19, "name" => "Peas", "image" => "https://images.unsplash.com/photo-1563565375-f3fdfdbefa83", "calories" => 81, "category" => "vegetables"],
    ["id" => 20, "name" => "Spinach", "image" => "https://images.unsplash.com/photo-1576045057995-568f588f82fb", "calories" => 23, "category" => "vegetables"],
    ["id" => 21, "name" => "Sweet Potato", "image" => "https://images.unsplash.com/photo-1603048719535-ec7b77391172", "calories" => 86, "category" => "vegetables"],
    ["id" => 22, "name" => "Tomato", "image" => "https://images.unsplash.com/photo-1517666005606-69dea9b54865", "calories" => 18, "category" => "vegetables"],
    ["id" => 23, "name" => "Zucchini", "image" => "https://images.unsplash.com/photo-1691480291894-75229c2bfd44", "calories" => 17, "category" => "vegetables"],
    
    // Fruits
    ["id" => 34, "name" => "Strawberry", "image" => "https://images.unsplash.com/photo-1686370641627-b024e0562d6e", "calories" => 32, "category" => "fruits"],
    ["id" => 35, "name" => "Banana", "image" => "https://images.unsplash.com/photo-1528825871115-3581a5387919", "calories" => 89, "category" => "fruits"],
    ["id" => 36, "name" => "Apple", "image" => "https://images.unsplash.com/photo-1688023665981-a00957459e0d", "calories" => 52, "category" => "fruits"],
    ["id" => 37, "name" => "Lemon", "image" => "https://images.unsplash.com/photo-1519625149185-7626ff3a86bf", "calories" => 29, "category" => "fruits"],
    ["id" => 38, "name" => "Fig", "image" => "https://images.unsplash.com/photo-1571337547740-a56ef4b5aa05", "calories" => 74, "category" => "fruits"],
    ["id" => 39, "name" => "Grapes", "image" => "https://images.unsplash.com/photo-1615485925763-86786288908a", "calories" => 69, "category" => "fruits"],
    ["id" => 40, "name" => "Kiwi", "image" => "https://images.unsplash.com/photo-1699029330848-335e7e2c073f", "calories" => 61, "category" => "fruits"],
    ["id" => 41, "name" => "Mango", "image" => "https://images.unsplash.com/photo-1620878439719-0348b19e4d5a", "calories" => 60, "category" => "fruits"],
    ["id" => 42, "name" => "Orange", "image" => "https://images.unsplash.com/photo-1643996317182-5b01f9725953", "calories" => 47, "category" => "fruits"],
    ["id" => 43, "name" => "Peach", "image" => "https://images.unsplash.com/photo-1622296620653-6f431117c62d", "calories" => 39, "category" => "fruits"],
    ["id" => 44, "name" => "Pear", "image" => "https://images.unsplash.com/photo-1603048719535-ec7b77391172", "calories" => 57, "category" => "fruits"],
    ["id" => 45, "name" => "Pineapple", "image" => "https://images.unsplash.com/photo-1715896809746-8644dbf797f9", "calories" => 50, "category" => "fruits"],
    ["id" => 46, "name" => "Pomegranate", "image" => "https://images.unsplash.com/photo-1617460179348-023bbee0b8b5", "calories" => 83, "category" => "fruits"],
    ["id" => 47, "name" => "Raspberry", "image" => "https://images.unsplash.com/photo-1562440499-64c9a111f713", "calories" => 52, "category" => "fruits"],
    ["id" => 48, "name" => "Watermelon", "image" => "https://images.unsplash.com/photo-1589984662646-e7b2e4962f18", "calories" => 30, "category" => "fruits"],
    
    // Proteins
    ["id" => 60, "name" => "Chicken Breast", "image" => "https://images.unsplash.com/photo-1667819576336-e78d61b5f2e2", "calories" => 165, "category" => "proteins"],
    ["id" => 61, "name" => "Salmon", "image" => "https://images.unsplash.com/photo-1519708227418-c8fd9a32b7a2", "calories" => 208, "category" => "proteins"],
    ["id" => 62, "name" => "Tuna", "image" => "https://images.unsplash.com/photo-1561561769-00e9e3b5a7e1", "calories" => 144, "category" => "proteins"],
    ["id" => 63, "name" => "Shrimp", "image" => "https://images.unsplash.com/photo-1578069744397-2f3942a02a7b", "calories" => 99, "category" => "proteins"],
    ["id" => 64, "name" => "Eggs", "image" => "https://images.unsplash.com/photo-1708319789534-88bde042833d", "calories" => 143, "category" => "proteins"],
    ["id" => 65, "name" => "Turkey Breast", "image" => "https://images.unsplash.com/photo-1601050690597-df0568f70950", "calories" => 135, "category" => "proteins"],
    ["id" => 66, "name" => "Lean Beef", "image" => "https://images.unsplash.com/photo-1695683948382-868cd8d516fe", "calories" => 250, "category" => "proteins"],
    ["id" => 67, "name" => "Pork Tenderloin", "image" => "https://images.unsplash.com/photo-1603048719535-ec7b77391172", "calories" => 143, "category" => "proteins"],
    ["id" => 68, "name" => "Tofu", "image" => "https://images.unsplash.com/photo-1601050690597-df0568f70950", "calories" => 76, "category" => "proteins"],
    ["id" => 69, "name" => "Tempeh", "image" => "https://images.unsplash.com/photo-1561561769-00e9e3b5a7e1", "calories" => 193, "category" => "proteins"],
    ["id" => 71, "name" => "Chickpeas", "image" => "https://images.unsplash.com/photo-1600841909485-03146c24b014", "calories" => 164, "category" => "proteins"],

    // Dairy
    ["id" => 73, "name" => "Cottage Cheese", "image" => "https://images.unsplash.com/photo-1550583724-b2692b85b150", "calories" => 98, "category" => "dairy"],
    ["id" => 74, "name" => "Greek Yogurt", "image" => "https://images.unsplash.com/photo-1571212515416-fef01fc43637", "calories" => 59, "category" => "dairy"],
    ["id" => 75, "name" => "Skim Milk", "image" => "https://images.unsplash.com/photo-1550583724-b2692b85b150", "calories" => 34, "category" => "dairy"],
    ["id" => 77, "name" => "Mozzarella", "image" => "https://images.unsplash.com/photo-1601050690597-df0568f70950", "calories" => 280, "category" => "dairy"],
    ["id" => 79, "name" => "Butter", "image" => "https://images.unsplash.com/photo-1589984662646-e7b2e4962f18", "calories" => 717, "category" => "dairy"],
    ["id" => 81, "name" => "Kefir", "image" => "https://images.unsplash.com/photo-1563565375-f3fdfdbefa83", "calories" => 41, "category" => "dairy"],
    
    // Grains

    // Nuts & Seeds
    ["id" => 91, "name" => "Almonds", "image" => "https://images.unsplash.com/photo-1622296620653-6f431117c62d", "calories" => 579, "category" => "nuts"],
    ["id" => 93, "name" => "Peanuts", "image" => "https://images.unsplash.com/photo-1635843122601-f09e510f17f7", "calories" => 567, "category" => "nuts"],
];                        
                        foreach ($items as $item): ?>
                            <div class="col item" data-category="<?= $item['category'] ?>">
                                <div class="item-card" data-item-id="<?= $item['id'] ?>">
                                    <img src="<?= $item['image'] ?>" class="img-fluid mb-2" alt="<?= $item['name'] ?>">
                                    <h6><?= $item['name'] ?></h6>
                                    <div class="badge bg-secondary mb-2"><?= ucfirst($item['category']) ?></div>
                                    <label class="form-label">Calories: <span class="defaultCalories"><?= $item['calories'] ?></span> kcal per 100g</label>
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
                                    <input type="hidden" class="itemImage" value="<?= $item['image'] ?>">
                                    <input type="hidden" class="itemCategory" value="<?= $item['category'] ?>">
                                    
                                    <button type="button" class="btn btn-outline-success w-100 addToPlanBtn">Add to Plan</button>
                                    
                                    <!-- Alternative items section -->
                                    <div class="alternatives-container" id="alternatives-<?= $item['id'] ?>">
                                        <h6>Alternative Items</h6>
                                        <div class="alternative-items-list"></div>
                                        <button type="button" class="btn btn-sm btn-outline-primary btn-add-alternative" data-item-id="<?= $item['id'] ?>">+ Add Alternative</button>
                                    </div>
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
                                <label class="form-label">Category:</label>
                                <select id="customCategory" class="form-select">
                                    <option value="vegetables">Vegetables</option>
                                    <option value="fruits">Fruits</option>
                                    <option value="proteins">Proteins</option>
                                    <option value="dairy">Dairy</option>
                                    <option value="grains">Grains</option>
                                    <option value="nuts">Nuts & Seeds</option>
                                    <option value="other">Other</option>
                                </select>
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
                            <input type="number" id="customCalories" class="form-control caloriesInput mb-3" placeholder="Custom calories">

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

                            <button type="button" class="btn btn-outline-success w-100 addToPlanBtn" id="addCustomItemBtn">Add to Plan</button>
                        </div>
                        
                        <div id="customItemsContainer">
                            <?php foreach ($customItems as $item): ?>
                                <div class="custom-item-display" data-item-id="<?= htmlspecialchars($item['id']) ?>">
                                    <?php if ($item['image']): ?>
                                        <img src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>">
                                    <?php else: ?>
                                        <div style="width:60px;height:60px;background:#eee;margin-right:15px;"></div>
                                    <?php endif; ?>
                                    <div class="item-name"><?= htmlspecialchars($item['name']) ?></div>
                                    <div class="badge bg-secondary"><?= ucfirst(htmlspecialchars($item['category'])) ?></div>
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-sm btn-outline-primary edit-btn">Edit</button>
                                        <button type="button" class="btn btn-sm btn-outline-danger delete-btn">Delete</button>
                                    </div>
                                    <input type="hidden" class="itemName" value="<?= htmlspecialchars($item['name']) ?>">
                                    <input type="hidden" class="caloriesInput" value="<?= htmlspecialchars($item['calories']) ?>">
                                    <input type="hidden" class="countInput" value="<?= htmlspecialchars($item['count']) ?>">
                                    <input type="hidden" class="quantityInput" value="<?= htmlspecialchars($item['quantity']) ?>">
                                    <input type="hidden" class="quantityType" value="<?= htmlspecialchars($item['quantity_type']) ?>">
                                    <input type="hidden" class="itemImage" value="<?= htmlspecialchars($item['image']) ?>">
                                    <input type="hidden" class="itemCategory" value="<?= htmlspecialchars($item['category']) ?>">
                                    <input type="hidden" class="itemAlternatives" value='<?= htmlspecialchars(json_encode($item['alternatives'])) ?>'>
                                </div>
                            <?php endforeach; ?>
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
    // Filter functionality
    const categoryFilter = document.getElementById('categoryFilter');
    const resetFilters = document.getElementById('resetFilters');
    const itemsContainer = document.getElementById('itemsContainer');
    
    categoryFilter.addEventListener('change', function() {
        const selectedCategory = this.value;
        const items = itemsContainer.querySelectorAll('.item');
        
        items.forEach(item => {
            if (selectedCategory === 'all' || item.dataset.category === selectedCategory) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });
    });
    
    resetFilters.addEventListener('click', function() {
        categoryFilter.value = 'all';
        itemsContainer.querySelectorAll('.item').forEach(item => {
            item.style.display = 'block';
        });
    });

    // Show items section
    const showBtn = document.getElementById("showItemsBtn");
    if (showBtn) {
        showBtn.addEventListener("click", () => {
            document.getElementById("itemsSection").style.display = "block";
        });
    }

    // Increment/decrement buttons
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

    // Add to plan buttons for regular items
    document.querySelectorAll(".addToPlanBtn:not(#addCustomItemBtn)").forEach(button => {
        button.addEventListener("click", function () {
            const card = this.closest(".item-card");
            if (card) {
                card.classList.toggle("selected");
                this.textContent = card.classList.contains("selected") ? "Added" : "Add to Plan";
            }
        });
    });

    // Custom item functionality
    const addCustomItemBtn = document.getElementById('addCustomItemBtn');
    const customItemsContainer = document.getElementById('customItemsContainer');
    const customFoodForm = document.getElementById('custom-food-item');
    
    addCustomItemBtn.addEventListener('click', async function() {
        const foodName = document.getElementById('customFoodName').value.trim();
        const calories = customFoodForm.querySelector('.caloriesInput').value;
        const count = customFoodForm.querySelector('.countInput').value;
        const quantity = customFoodForm.querySelector('.quantityInput').value;
        const quantityType = customFoodForm.querySelector('.quantityType').value;
        const category = document.getElementById('customCategory').value;
        const selectedImage = document.querySelector('#selectedContainer img');
        const imageSrc = selectedImage ? selectedImage.src : '';
        
        if (!foodName) {
            alert('Please enter a food name');
            return;
        }
        
        // Create unique ID for the custom item
        const itemId = 'custom-' + Date.now();
        
        // Prepare item data
        const itemData = {
            id: itemId,
            name: foodName,
            image: imageSrc,
            calories: calories || 0,
            count: count || 1,
            quantity: quantity || 100,
            quantity_type: quantityType || 'grams',
            category: category || 'other',
            is_alternative: 0,
            parent_id: null
        };
        
        try {
            // Save to database
            const response = await fetch('nutrition_plan.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `action=save_custom_item&item=${encodeURIComponent(JSON.stringify(itemData))}`
            });
            
            const result = await response.json();
            
            if (!result.success) {
                throw new Error(result.error || 'Failed to save item');
            }
            
            // Create the display element
            const itemElement = document.createElement('div');
            itemElement.className = 'custom-item-display';
            itemElement.dataset.itemId = itemId;
            itemElement.innerHTML = `
                ${imageSrc ? `<img src="${imageSrc}" alt="${foodName}">` : '<div style="width:60px;height:60px;background:#eee;margin-right:15px;"></div>'}
                <div class="item-name">${foodName}</div>
                <div class="badge bg-secondary">${category.charAt(0).toUpperCase() + category.slice(1)}</div>
                <div class="btn-group">
                    <button type="button" class="btn btn-sm btn-outline-primary edit-btn">Edit</button>
                    <button type="button" class="btn btn-sm btn-outline-danger delete-btn">Delete</button>
                </div>
                <input type="hidden" class="itemName" value="${foodName}">
                <input type="hidden" class="caloriesInput" value="${calories}">
                <input type="hidden" class="countInput" value="${count}">
                <input type="hidden" class="quantityInput" value="${quantity}">
                <input type="hidden" class="quantityType" value="${quantityType}">
                <input type="hidden" class="itemImage" value="${imageSrc}">
                <input type="hidden" class="itemCategory" value="${category}">
                <input type="hidden" class="itemAlternatives" value='[]'>
            `;
            
            customItemsContainer.appendChild(itemElement);
            
            // Add event listeners for edit and delete
            itemElement.querySelector('.edit-btn').addEventListener('click', function() {
                editCustomItem(itemElement);
            });
            
            itemElement.querySelector('.delete-btn').addEventListener('click', async function() {
                if (confirm('Are you sure you want to delete this item?')) {
                    try {
                        const response = await fetch('nutrition_plan.php', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/x-www-form-urlencoded',
                            },
                            body: `action=delete_custom_item&id=${itemId}`
                        });
                        
                        const result = await response.json();
                        
                        if (result.success) {
                            itemElement.remove();
                        } else {
                            throw new Error(result.error || 'Failed to delete item');
                        }
                    } catch (error) {
                        console.error('Delete error:', error);
                        alert('Failed to delete item: ' + error.message);
                    }
                }
            });
            
            // Clear the form
            clearCustomItemForm();
            
        } catch (error) {
            console.error('Save error:', error);
            alert('Failed to save item: ' + error.message);
        }
    });
    
    function editCustomItem(itemElement) {
        // Clear the form first
        clearCustomItemForm();
        
        // Populate form with item data
        document.getElementById('customFoodName').value = itemElement.querySelector('.itemName').value;
        customFoodForm.querySelector('.caloriesInput').value = itemElement.querySelector('.caloriesInput').value;
        customFoodForm.querySelector('.countInput').value = itemElement.querySelector('.countInput').value;
        customFoodForm.querySelector('.quantityInput').value = itemElement.querySelector('.quantityInput').value;
        customFoodForm.querySelector('.quantityType').value = itemElement.querySelector('.quantityType').value;
        document.getElementById('customCategory').value = itemElement.querySelector('.itemCategory').value;
        
        const imageSrc = itemElement.querySelector('.itemImage').value;
        if (imageSrc) {
            const selectedContainer = document.getElementById('selectedContainer');
            selectedContainer.innerHTML = '';
            const img = document.createElement('img');
            img.src = imageSrc;
            selectedContainer.appendChild(img);
        }
        
        // Remove the item from display
        itemElement.remove();
    }
    
    function clearCustomItemForm() {
        document.getElementById('customFoodName').value = '';
        document.getElementById('calorieInfo').textContent = '';
        customFoodForm.querySelector('.caloriesInput').value = '';
        customFoodForm.querySelector('.countInput').value = '1';
        customFoodForm.querySelector('.quantityInput').value = '100';
        customFoodForm.querySelector('.quantityType').value = 'grams';
        document.getElementById('customCategory').value = 'vegetables';
        document.getElementById('results').innerHTML = '';
        document.getElementById('selectedContainer').innerHTML = '<p class="text-muted mb-0">No image selected</p>';
    }

    // Initialize existing custom items with event listeners
    document.querySelectorAll('#customItemsContainer .custom-item-display').forEach(item => {
        item.querySelector('.edit-btn').addEventListener('click', function() {
            editCustomItem(item);
        });
        
        item.querySelector('.delete-btn').addEventListener('click', async function() {
            if (confirm('Are you sure you want to delete this item?')) {
                const itemId = item.dataset.itemId;
                try {
                    const response = await fetch('nutrition_plan.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                        },
                        body: `action=delete_custom_item&id=${itemId}`
                    });
                    
                    const result = await response.json();
                    
                    if (result.success) {
                        item.remove();
                    } else {
                        throw new Error(result.error || 'Failed to delete item');
                    }
                } catch (error) {
                    console.error('Delete error:', error);
                    alert('Failed to delete item: ' + error.message);
                }
            }
        });
    });

    // Alternative item functionality
    function setupAlternativeItemButtons() {
        document.querySelectorAll('.btn-add-alternative').forEach(button => {
            button.addEventListener('click', function() {
                const parentId = this.dataset.itemId;
                const parentCard = this.closest('.item-card');
                const alternativesContainer = parentCard.querySelector('.alternative-items-list');
                
                // Create a new custom item form specifically for this alternative
                const altForm = document.createElement('div');
                altForm.className = 'alternative-custom-form';
                altForm.innerHTML = `
                    <div class="item-card" data-item-id="custom-alt-${parentId}">
                        <h6>Add Alternative Item</h6>
                        
                        <div class="mb-3">
                            <label class="form-label">Food Name:</label>
                            <input type="text" class="form-control itemName" placeholder="Enter food name">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Category:</label>
                            <select class="form-select">
                                <option value="vegetables">Vegetables</option>
                                <option value="fruits">Fruits</option>
                                <option value="proteins">Proteins</option>
                                <option value="dairy">Dairy</option>
                                <option value="grains">Grains</option>
                                <option value="nuts">Nuts & Seeds</option>
                                <option value="other">Other</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Search Image:</label>
                            <div class="input-group">
                                <input type="text" class="form-control searchInput" placeholder="Search for image">
                                <button type="button" class="btn btn-primary btn-search-image">Search</button>
                            </div>
                        </div>

                        <div class="image-results"></div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Selected Image:</label>
                            <div class="selected-image-container p-3">
                                <p class="text-muted mb-0">No image selected</p>
                            </div>
                        </div>

                        <label class="form-label">Calories:</label>
                        <input type="number" class="form-control caloriesInput mb-3" placeholder="Enter calories">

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

                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-outline-success btn-save-alternative" data-parent-id="${parentId}">Save Alternative</button>
                            <button type="button" class="btn btn-outline-secondary btn-cancel-alternative">Cancel</button>
                        </div>
                    </div>
                `;
                
                // Insert the form after the button
                this.insertAdjacentElement('afterend', altForm);
                
                // Hide the add button
                this.style.display = 'none';
                
                // Set up event listeners for the new form
                const searchBtn = altForm.querySelector('.btn-search-image');
                const saveBtn = altForm.querySelector('.btn-save-alternative');
                const cancelBtn = altForm.querySelector('.btn-cancel-alternative');
                const incrementBtn = altForm.querySelector('.increment');
                const decrementBtn = altForm.querySelector('.decrement');
                
                // Search images
                searchBtn.addEventListener('click', function() {
                    const query = altForm.querySelector('.searchInput').value.trim();
                    if (!query) return;

                    const resultsContainer = altForm.querySelector('.image-results');
                    resultsContainer.innerHTML = "<div>Loading images...</div>";

                    fetch(`proxy.php?q=${encodeURIComponent(query)}`)
                        .then(res => res.json())
                        .then(data => {
                            if (data.error) {
                                resultsContainer.innerHTML = `<div class="error">${data.error}</div>`;
                                return;
                            }
                            resultsContainer.innerHTML = "";
                            data.results.forEach(src => {
                                const img = document.createElement('img');
                                img.src = src;
                                img.style.maxWidth = '100px';
                                img.style.cursor = 'pointer';
                                img.onclick = (e) => {
                                    e.preventDefault();
                                    const selectedContainer = altForm.querySelector('.selected-image-container');
                                    selectedContainer.innerHTML = "";
                                    const selectedImg = document.createElement('img');
                                    selectedImg.src = src;
                                    selectedImg.style.maxWidth = '100%';
                                    selectedContainer.appendChild(selectedImg);
                                };
                                resultsContainer.appendChild(img);
                            });
                        })
                        .catch(err => {
                            resultsContainer.innerHTML = "<div class='error'>Failed to load images</div>";
                            console.error("Image search error:", err);
                        });
                });
                
                // Increment/decrement
                incrementBtn.addEventListener('click', function() {
                    const input = this.previousElementSibling;
                    input.value = parseInt(input.value) + 1;
                });
                
                decrementBtn.addEventListener('click', function() {
                    const input = this.nextElementSibling;
                    input.value = Math.max(1, parseInt(input.value) - 1);
                });
                
                // Cancel button
                cancelBtn.addEventListener('click', function() {
                    altForm.remove();
                    const addButton = altForm.previousElementSibling;
                    if (addButton && addButton.classList.contains('btn-add-alternative')) {
                        addButton.style.display = 'block';
                    }
                });
                
                // Save alternative
      saveBtn.addEventListener('click', async function() {
    const name = altForm.querySelector('.itemName').value.trim();
    const calories = altForm.querySelector('.caloriesInput').value;
    const count = altForm.querySelector('.countInput').value;
    const quantity = altForm.querySelector('.quantityInput').value;
    const quantityType = altForm.querySelector('.quantityType').value;
    const category = altForm.querySelector('select').value;
    const selectedImg = altForm.querySelector('.selected-image-container img');
    const imageSrc = selectedImg ? selectedImg.src : '';
    
    if (!name) {
        alert('Please enter a food name');
        return;
    }
    
    const itemId = 'custom-alt-' + parentId + '-' + Date.now();
    
    const itemData = {
        id: itemId,
        name: name,
        image: imageSrc,
        calories: calories || 0,
        count: count || 1,
        quantity: quantity || 100,
        quantity_type: quantityType || 'grams',
        category: category || 'other',
        is_alternative: 1,
        parent_id: parentId
    };
    
    try {
        const response = await fetch('nutrition_plan.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `action=save_custom_item&item=${encodeURIComponent(JSON.stringify(itemData))}`
        });
        
        const result = await response.json();
        
        if (!result.success) {
            throw new Error(result.error || 'Failed to save alternative item');
        }
        
        const altItem = document.createElement('div');
        altItem.className = 'alternative-item';
        altItem.dataset.itemId = itemId;
        altItem.innerHTML = `
            <div class="alternative-item-title">${name}</div>
            <div>${calories} kcal per ${quantity}${quantityType}</div>
            <div class="alternative-item-actions">
                <button type="button" class="btn btn-sm btn-outline-primary btn-edit-alternative">Edit</button>
                <button type="button" class="btn btn-sm btn-outline-danger btn-remove-alternative">Remove</button>
            </div>
            <input type="hidden" class="alt-item-id" value="${itemId}">
        `;
        
        alternativesContainer.appendChild(altItem);
        
        altItem.querySelector('.btn-remove-alternative').addEventListener('click', async function() {
            if (confirm('Are you sure you want to remove this alternative?')) {
                try {
                    const response = await fetch('nutrition_plan.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                        },
                        body: `action=delete_custom_item&id=${itemId}`
                    });
                    
                    const result = await response.json();
                    
                    if (result.success) {
                        altItem.remove();
                    } else {
                        throw new Error(result.error || 'Failed to delete alternative');
                    }
                } catch (error) {
                    console.error('Delete alternative error:', error);
                    alert('Failed to remove alternative: ' + error.message);
                }
            }
        });
        
        altForm.remove();
        
    } catch (error) {
        console.error('Save alternative error:', error);
        alert('Failed to save alternative: ' + error.message);
    }
});
            });
        });
    }
    
    // Load existing alternatives when page loads
    document.querySelectorAll('.item-card').forEach(card => {
        const itemId = card.dataset.itemId;
        if (itemId && itemId !== 'custom') {
            const alternativesContainer = card.querySelector('.alternative-items-list');
            if (alternativesContainer) {
                loadAlternatives(itemId, alternativesContainer);
            }
        }
    });
    
    async function loadAlternatives(parentId, container) {
        try {
            const response = await fetch('nutrition_plan.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `action=get_alternatives&parentId=${parentId}`
            });
            
            const result = await response.json();
            
            if (result.success && result.alternatives.length > 0) {
                result.alternatives.forEach(alt => {
                    const altItem = document.createElement('div');
                    altItem.className = 'alternative-item';
                    altItem.dataset.itemId = alt.id;
                    altItem.innerHTML = `
                        <div class="alternative-item-title">${alt.name}</div>
                        <div>${alt.calories} kcal per ${alt.quantity}${alt.quantity_type}</div>
                        <div class="alternative-item-actions">
                            <button type="button" class="btn btn-sm btn-outline-primary btn-edit-alternative">Edit</button>
                            <button type="button" class="btn btn-sm btn-outline-danger btn-remove-alternative">Remove</button>
                        </div>
                        <input type="hidden" class="alt-item-id" value="${alt.id}">
                    `;
                    
                    container.appendChild(altItem);
                    
                    // Add remove event listener
                    altItem.querySelector('.btn-remove-alternative').addEventListener('click', async function() {
                        if (confirm('Are you sure you want to remove this alternative?')) {
                            try {
                                const response = await fetch('nutrition_plan.php', {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/x-www-form-urlencoded',
                                    },
                                    body: `action=delete_custom_item&id=${alt.id}`
                                });
                                
                                const result = await response.json();
                                
                                if (result.success) {
                                    altItem.remove();
                                } else {
                                    throw new Error(result.error || 'Failed to delete alternative');
                                }
                            } catch (error) {
                                console.error('Delete alternative error:', error);
                                alert('Failed to remove alternative: ' + error.message);
                            }
                        }
                    });
                });
            }
        } catch (error) {
            console.error('Load alternatives error:', error);
        }
    }
    
    // Initialize alternative item buttons
    setupAlternativeItemButtons();

    // Custom food item calorie lookup
    document.getElementById('customFoodName')?.addEventListener('blur', async function() {
        const foodName = this.value.trim();
        if (!foodName) return;
        
        const calorieInfo = document.getElementById('calorieInfo');
        calorieInfo.textContent = "Fetching calorie data...";
        
        try {
            // First try Edamam API
            const edamamResponse = await fetch(`https://api.edamam.com/api/nutrition-data?app_id=YOUR_APP_ID&app_key=YOUR_APP_KEY&ingr=${encodeURIComponent(foodName)}`);
            const edamamData = await edamamResponse.json();
            
            if (edamamData.calories) {
                const caloriesPer100g = Math.round(edamamData.calories / (edamamData.totalWeight / 100));
                calorieInfo.innerHTML = `Calories per 100g: <strong>${caloriesPer100g || 'N/A'}</strong>`;
                document.getElementById('customCalories').value = caloriesPer100g;
                
                document.querySelector('#custom-food-item .quantityInput')?.addEventListener('input', function() {
                    const weight = parseFloat(this.value) || 0;
                    const caloriesInput = document.querySelector('#custom-food-item .caloriesInput');
                    if (caloriesInput && caloriesPer100g) {
                        caloriesInput.value = Math.round((weight * caloriesPer100g) / 100);
                    }
                });
            } else {
                // Fallback to generic calorie database
                const genericCalories = await fetchGenericCalories(foodName);
                if (genericCalories) {
                    calorieInfo.innerHTML = `Estimated calories per 100g: <strong>${genericCalories}</strong>`;
                    document.getElementById('customCalories').value = genericCalories;
                } else {
                    calorieInfo.textContent = "Calorie data not found - please enter manually";
                }
            }
        } catch (error) {
            console.error("Error fetching calories:", error);
            calorieInfo.textContent = "Error fetching calorie data - please enter manually";
        }
    });

    async function fetchGenericCalories(foodName) {
        // This is a simplified example - you would implement your own lookup
        const calorieMap = {
            'chicken breast': 165,
            'brown rice': 215,
            'boiled egg': 78,
            'salmon': 208,
            'broccoli': 55,
        };
        
        const lowerName = foodName.toLowerCase();
        return calorieMap[lowerName] || null;
    }

    // Image search functionality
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

    // Image selection handler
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
        // Add regular selected items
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
                image: imageSrc,
                category: card.closest('.item').dataset.category
            });
        });
        
        // Add custom items
        document.querySelectorAll(".custom-item-display").forEach(item => {
            const alternatives = [];
            const altItems = item.querySelector('.itemAlternatives')?.value;
            if (altItems) {
                try {
                    const parsedAlts = JSON.parse(altItems);
                    parsedAlts.forEach(alt => {
                        const altItem = document.querySelector(`.custom-item-display[data-item-id="${alt.id}"]`);
                        if (altItem) {
                            alternatives.push({
                                id: alt.id,
                                name: altItem.querySelector('.itemName').value,
                                calories: altItem.querySelector('.caloriesInput').value,
                                quantity: altItem.querySelector('.quantityInput').value,
                                quantity_type: altItem.querySelector('.quantityType').value,
                                image: altItem.querySelector('.itemImage').value,
                                category: altItem.querySelector('.itemCategory').value
                            });
                        }
                    });
                } catch (e) {
                    console.error('Error parsing alternatives:', e);
                }
            }
            
            selectedItems.push({
                id: item.dataset.itemId,
                name: item.querySelector(".itemName").value,
                count: item.querySelector(".countInput").value,
                quantity: item.querySelector(".quantityInput").value,
                quantity_type: item.querySelector(".quantityType").value,
                calories: item.querySelector(".caloriesInput").value || '0',
                image: item.querySelector(".itemImage").value || '',
                category: item.querySelector(".itemCategory").value || 'other',
                alternatives: alternatives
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