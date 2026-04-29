<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to BMI Calculator</title>
    <link rel="stylesheet" href="styles.css">
    <style>
/* General styles */
body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
    background-color: white;
}

.container {
    display: flex;
    width: 100vw; /* Full viewport width */
    height: 100vh; /* Full viewport height */
    overflow: hidden; /* Prevent scrollbars if not needed */
}

.sidemenu {
    width: 300px; /* Sidebar takes up 20% of the width */
    background-color: #f4f4f4;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    box-sizing: border-box;
}

.bmi-container {
    flex: 1; /* Main content takes up 80% of the width */
    background:url('img/bmi 2.png')no-repeat;
    border-radius: 5px;
    padding: 20px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    box-sizing: border-box;
    background-position: center;
    backdrop-filter: blur(20px);

}

/* Additional styles */
.bmi-container h2 {
    font-size: 24px;
    color: #e82eba;
    margin-bottom: 15px;
}

.form-group {
    margin-bottom: 15px;
}

.form-group label {
    display: block;
    font-weight: bold;
    margin-bottom: 5px;
}

.form-group input[type="number"] {
    width: 100%;
    padding: 8px;
    font-size: 16px;
    border: 1px solid #ccc;
    border-radius: 4px;
    box-sizing: border-box;
}

.form-group button {
    padding: 10px 20px;
    font-size: 16px;
    background-color: #4CAF50;
    color: white;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    transition: background-color 0.3s;
}

.form-group button:hover {
    background-color: #45a049;
}

.bmi-result {
    background-color: #fff;
    border-radius: 5px;
    border: 1px solid #ccc;
    padding: 10px;
    margin-top: 20px;
}

.bmi-result h3 {
    font-size: 20px;
    color: #333;
    margin-bottom: 10px;
}

.bmi-result p {
    margin-bottom: 5px;
}
    </style>
</head>
<body>
    <div class="container">
        <div class="">
            <?php include('sidebar.php'); ?>
        </div>

        <div class="bmi-container">
            <h2>BMI CALCULATOR</h2>
            <form method="post" action="">
                <div class="form-group">
                    <label for="weight">Weight (kg):</label>
                    <input type="number" id="weight" name="weight" required>
                </div>
                <div class="form-group">
                    <label for="height">Height (cm):</label>
                    <input type="number" id="height" name="height" required>
                </div>
                <div class="form-group">
                    <button type="submit" name="calculate_bmi">Calculate BMI</button>
                </div>
            </form>

            <?php
            // Handle BMI calculation on form submission
            if (isset($_POST['calculate_bmi'])) {
                $weight = $_POST['weight'];
                $height = $_POST['height'];

                // Calculate BMI
                $heightInMeters = $height / 100;
                $bmi = $weight / ($heightInMeters * $heightInMeters);

                // Display BMI Result
                echo '<div class="bmi-result">';
                echo '<h3>Your BMI Result</h3>';
                echo "<p><strong>Weight:</strong> $weight kg</p>";
                echo "<p><strong>Height:</strong> $height cm</p>";
                echo "<p><strong>BMI:</strong> " . number_format($bmi, 2) . "</p>";

                // Interpret BMI
                if ($bmi < 18.5) {
                    echo "<p><strong>Category:</strong> Underweight</p>";
                } elseif ($bmi >= 18.5 && $bmi < 25) {
                    echo "<p><strong>Category:</strong> Normal weight</p>";
                } elseif ($bmi >= 25 && $bmi < 30) {
                    echo "<p><strong>Category:</strong> Overweight</p>";
                } elseif ($bmi >= 30) {
                    echo "<p><strong>Category:</strong> Obese</p>";
                }
                echo '</div>'; // Close bmi-result div
            }
            ?>
        </div>
    </div>
    <script>
        document.querySelector('.edit-profile-pic button').addEventListener('click', function() {
            document.querySelector('input[type="file"]').click();
        });

    </script>
</body>
</html>
