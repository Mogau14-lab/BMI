<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>BMI Calculator</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>BMI Calculator</h1>
        <?php
        // Initialize variables
        $firstName = $lastName = $age = $weight = $height = '';
        $result = '';
        $bmi = '';
        $interpretation = '';

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Get and sanitize input
            $firstName = htmlspecialchars(trim($_POST['first_name'] ?? ''));
            $lastName = htmlspecialchars(trim($_POST['last_name'] ?? ''));
            $age = filter_input(INPUT_POST, 'age', FILTER_VALIDATE_INT);
            $weight = filter_input(INPUT_POST, 'weight', FILTER_VALIDATE_FLOAT);
            $height = filter_input(INPUT_POST, 'height', FILTER_VALIDATE_FLOAT);

            $errors = [];

            // Validation checks
            if (empty($firstName)) {
                $errors[] = "First name is required.";
            } elseif (strlen($firstName) < 2) {
                $errors[] = "First name must be at least 2 characters.";
            } elseif (strlen($firstName) > 50) {
                $errors[] = "First name must not exceed 50 characters.";
            }

            if (empty($lastName)) {
                $errors[] = "Last name is required.";
            } elseif (strlen($lastName) < 2) {
                $errors[] = "Last name must be at least 2 characters.";
            } elseif (strlen($lastName) > 50) {
                $errors[] = "Last name must not exceed 50 characters.";
            }

            if ($age === false || $age <= 0) {
                $errors[] = "Age must be a positive integer.";
            } elseif ($age > 150) {
                $errors[] = "Age must be realistic (max 150).";
            }

            if ($weight === false || $weight <= 0) {
                $errors[] = "Weight must be a positive number.";
            } elseif ($weight > 500) {
                $errors[] = "Weight seems unrealistic (max 500 kg).";
            }

            if ($height === false || $height <= 0) {
                $errors[] = "Height must be a positive number.";
            } elseif ($height < 0.5) {
                $errors[] = "Height seems unrealistic (min 0.5 m).";
            } elseif ($height > 2.5) {
                $errors[] = "Height seems unrealistic (max 2.5 m).";
            }

            if (empty($errors)) {
                // Calculate BMI
                $bmi = $weight / ($height * $height);
                $bmi = round($bmi, 2);

                // Interpretation
                if ($bmi < 18.5) {
                    $interpretation = "Underweight";
                } elseif ($bmi < 25) {
                    $interpretation = "Normal weight";
                } elseif ($bmi < 30) {
                    $interpretation = "Overweight";
                } else {
                    $interpretation = "Obese";
                }

                $result = "Hello $firstName $lastName, your BMI is $bmi ($interpretation).";
            } else {
                $result = "<ul class='errors'><li>" . implode("</li><li>", $errors) . "</li></ul>";
            }
        }
        ?>

        <form method="post" action="" id="bmiForm">
            <label for="first_name">First Name</label>
            <input type="text" id="first_name" name="first_name" value="<?php echo htmlspecialchars($firstName); ?>" required minlength="2" maxlength="50" placeholder="Enter your first name">

            <label for="last_name">Last Name</label>
            <input type="text" id="last_name" name="last_name" value="<?php echo htmlspecialchars($lastName); ?>" required minlength="2" maxlength="50" placeholder="Enter your last name">

            <label for="age">Age</label>
            <input type="number" id="age" name="age" value="<?php echo htmlspecialchars($age); ?>" required min="1" max="150" placeholder="Enter your age">

            <label for="weight">Weight (kg)</label>
            <input type="number" step="0.1" id="weight" name="weight" value="<?php echo htmlspecialchars($weight); ?>" required min="0.1" max="500" placeholder="Enter your weight">

            <label for="height">Height (m)</label>
            <input type="number" step="0.01" id="height" name="height" value="<?php echo htmlspecialchars($height); ?>" required min="0.5" max="2.5" placeholder="Enter your height">

            <button type="submit">Calculate</button>
        </form>

        <?php if ($result): ?>
            <div class="result"><?php echo $result; ?></div>
        <?php endif; ?>

        <div class="quiz-link">
            <a href="quiz.php" class="button">Start Quiz!</a>
        </div>
    </div>

    <script>
        document.getElementById('bmiForm').addEventListener('submit', function(e) {
            const firstName = document.getElementById('first_name').value.trim();
            const lastName = document.getElementById('last_name').value.trim();
            const age = parseInt(document.getElementById('age').value);
            const weight = parseFloat(document.getElementById('weight').value);
            const height = parseFloat(document.getElementById('height').value);

            // Client-side validation
            if (!firstName || firstName.length < 2) {
                alert('First name must be at least 2 characters');
                e.preventDefault();
                return;
            }
            if (!lastName || lastName.length < 2) {
                alert('Last name must be at least 2 characters');
                e.preventDefault();
                return;
            }
            if (age < 1 || age > 150) {
                alert('Age must be between 1 and 150');
                e.preventDefault();
                return;
            }
            if (weight < 0.1 || weight > 500) {
                alert('Weight must be between 0.1 and 500 kg');
                e.preventDefault();
                return;
            }
            if (height < 0.5 || height > 2.5) {
                alert('Height must be between 0.5 and 2.5 meters');
                e.preventDefault();
                return;
            }
        });
    </script>
</body>
</html>
