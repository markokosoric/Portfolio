<?php
/*
- Author: Marko Kosoric (400591276)
- Date: 1 Apr 2025
-
- Description: Processes Wumpus hunt results. Checks database for Wumpus presence
- at clicked coordinates and displays outcome. Includes form for saving scores
- with comprehensive email validation.
*/

// Database connection
try {
    $dbh = new PDO("mysql:host=localhost;dbname=kosoricm_db", "kosoricm", "MacShark123_");
} catch (Exception $e) {
    die("ERROR: Couldn't connect. {$e->getMessage()}");
}

// Get row and column from GET parameters
$row = filter_input(INPUT_GET, 'row', FILTER_VALIDATE_INT);
$col = filter_input(INPUT_GET, 'column', FILTER_VALIDATE_INT);

// Validate inputs
if ($row === false || $row === null || $col === false || $col === null || $row < 1 || $row > 7 || $col < 1 || $col > 7) {
    die("Invalid row or column parameters");
}

// Check if Wumpus exists at this location
$command = "SELECT * FROM wumpuses WHERE `row` = ? AND `column` = ?";
$stmt = $dbh->prepare($command);
$args = [$row, $col];
$success = $stmt->execute($args);
$found = $stmt->fetch();



?>
<!DOCTYPE html>
<html>
<head>
    <title>Hunt the Wumpus - Results</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/wumpus.css">
    <script>
         /*
        - Client-side email validation with:
        - Required @ symbol check
        - Domain format validation
        - Real-time error feedback
        */
        window.addEventListener("load", function(event){
            let saveForm = document.getElementById('saveForm');
            let emailInput = document.getElementById('email');
            let emailError = document.getElementById('emailError');
    
            let emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z0-9]+$/;
            
            saveForm.addEventListener("submit", function(event) {
                let email = emailInput.value.trim();
                let isValid = true;
                emailError.textContent = '';

                if (email === '') {
                    emailError.textContent = 'Email is required';
                    isValid = false;
                }
                else if (!email.includes('@')) {
                    emailError.textContent = 'Email must contain @ symbol';
                    isValid = false;
                }
                else if (email.indexOf('@') === 0 || email.indexOf('@') === email.length - 1) {
                    emailError.textContent = '@ cannot be at start or end';
                    isValid = false;
                }
                else {
                    let parts = email.split('@');
                    let parts2 = parts[1].split('.');
                    if (parts.length !== 2 || !parts[1].includes('.')) {
                        emailError.textContent = 'Email must have domain with dot (e.g. example.com)';
                        isValid = false;
                    }
                    else if (parts[1].indexOf('.') === 0 || parts[1].indexOf('.') === parts[1].length - 1) {
                        emailError.textContent = 'Dot cannot be at start or end of domain';
                        isValid = false;
                    }
                    else if ((parts2.length -1) !== 1){
                        emailError.textContent = 'Email must only have one dot in domain';
                        isValid = false;
                    }
                    else if (!/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/.test(email)) {
                        emailError.textContent = 'Please enter a valid email (e.g. user@example.com)';
                        isValid = false;
                    }
                }

                if (!isValid) {
                    event.preventDefault();
                }
            });
        })
    </script>
</head>
<body>
    <div id="container">
        <!-- Display hunt result -->
        <h1><?= $found ? 'You found Sam Scott!' : 'No Sam Scott here!' ?></h1>
        
        <?php if ($found){
            echo '<img src="images/SamScott.png" alt="Sam" style="max-width: 300px;">';
        }else{
            echo '<img src="images/SadFace.png" alt="No Sam" style="max-width: 300px;">';
        }?>
        
        <!-- Score recording form -->
        <h2>Record your score</h2>
        <!-- Form fields for email/name -->
        <form id="saveForm" action="save.php" method="post">
            <input type="hidden" name="result" value="<?= $found ? 'win' : 'loss' ?>">
            
            <div>
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
                <span id="emailError" style="color: red;"></span>
            </div>
            
            <div>
                <label for="name">Name:</label>
                <input type="text" id="name" name="name" required minlength="2">
            </div>
            
            <button type="submit" id="submitBtn">Save Score</button>
        </form>
    </div>
</body>
</html>