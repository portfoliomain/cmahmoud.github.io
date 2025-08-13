<?php
// =========================
// Debugging: POST Dump
// =========================
$rawData = $_POST['data'] ?? null;
$trainingType = $_POST['trainingType'] ?? null;

function debug_output($label, $value) {
    echo "<div class='alert alert-secondary'><strong>$label:</strong><pre>" . htmlspecialchars(print_r($value, true)) . "</pre></div>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Received Training Plan</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        .caret { display: none; }
        .training-section {
            margin-bottom: 30px;
            page-break-inside: avoid;
        }
        .exercise-col {
            margin-bottom: 20px;
        }
        @media print {
            .no-print { display: none; }
        }
        .alert { padding: 10px; margin: 10px 0; }
    </style>
</head>
<body>

<?php include 'header.php'; ?>

<div class="container">
    <div class="text-center">
        <h1>Received Training Plan</h1>

        <?php if ($trainingType): ?>
            <div class="alert alert-info mb-3">
                <h3>Training Type: <?= htmlspecialchars($trainingType) ?></h3>
            </div>
        <?php endif; ?>

        <div class="mb-3 no-print">
            <label for="userSelect">Send to User:</label>
            <select id="userSelect" class="form-control">
                <?php
                $conn = new mysqli("127.0.0.1:3306", "u397573888_nutrition", "Eldiary@01154365122", "u397573888_nutrition");
                if ($conn->connect_error) {
                    die("❌ DB Connection failed: " . $conn->connect_error);
                }

                $result = $conn->query("SELECT id, username FROM users");
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<option value='{$row['id']}'>" . htmlspecialchars($row['username']) . "</option>";
                    }
                } else {
                    echo "<option>No users found</option>";
                }

                $conn->close();
                ?>
            </select>
        </div>

        <button id="sendDataBtn" class="btn btn-success no-print">Send Training Plan</button>

        <?php
        if (!$rawData) {
            echo "<div class='alert alert-danger'>❌ No training data received.</div>";
        } else {
            $decodedData = json_decode($rawData, true);

            debug_output("Raw JSON", $rawData);
            debug_output("Decoded Array", $decodedData);

            if (json_last_error() !== JSON_ERROR_NONE) {
                echo "<div class='alert alert-danger'>❌ JSON Error: " . json_last_error_msg() . "</div>";
            } elseif (is_array($decodedData)) {
                foreach ($decodedData as $section) {
                    echo '<div class="training-section">';
                    echo '<h2>' . htmlspecialchars($section['day']) . '</h2>';
                    echo '<div class="row">';

                    foreach ($section['data'] as $exercise) {
                        echo '<div class="col-md-12 exercise-col">';
                        echo '<div class="card mt-3">';
                        echo '<div class="card-header">' . htmlspecialchars($exercise['exercise']) . '</div>';
                        echo '<div class="card-body">';
                        echo '<div class="row font-weight-bold">';
                        echo '<div class="col">IMAGE</div><div class="col">SETS</div><div class="col">REPS</div><div class="col">RPE</div><div class="col">REST</div><div class="col">TECHNIQUE</div>';
                        echo '</div>';
                        echo '<div class="row">';
                        echo '<div class="col"><img src="' . htmlspecialchars($exercise['image']) . '" style="max-width:100px"></div>';
                        echo '<div class="col">' . htmlspecialchars($exercise['sets'] ?? '-') . '</div>';
                        echo '<div class="col">' . htmlspecialchars($exercise['reps'] ?? '-') . '</div>';
                        echo '<div class="col">' . htmlspecialchars($exercise['rpe'] ?? '-') . '</div>';
                        echo '<div class="col">' . htmlspecialchars($exercise['rest'] ?? '-') . '</div>';
                        echo '<div class="col">' . htmlspecialchars($exercise['technique'] ?? '-') . '</div>';
                        echo '</div>';
                        echo '</div></div></div>';
                    }

                    echo '</div></div>';
                }
            } else {
                echo "<div class='alert alert-warning'>⚠️ Decoded data is not in expected array format.</div>";
            }
        }
        ?>

        <button id="printPdfBtn" class="btn btn-warning mt-3 no-print">Print as PDF</button>
    </div>
</div>

<script>
document.getElementById('printPdfBtn').onclick = () => window.print();

document.getElementById('sendDataBtn').onclick = () => {
    const selectedUser = document.getElementById('userSelect').value;
    const data = <?= json_encode($rawData ?? '') ?>;
    const trainingType = <?= json_encode($trainingType ?? '') ?>;

    if (!selectedUser) {
        alert("Please select a user first.");
        return;
    }

    fetch('save_training_plan.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
            client_id: selectedUser,
            training_type: trainingType,
            plan_data: JSON.parse(data)
        })
    })
    .then(res => res.json())
    .then(resp => {
        if (resp.status === 'success') {
            alert('✅ Training plan sent successfully.');
        } else {
            alert('❌ Error: ' + (resp.message || 'Unknown error'));
        }
    })
    .catch(err => {
        console.error('❌ Network Error:', err);
        alert('❌ Failed to send training plan.');
    });
};
</script>
</body>
</html>
