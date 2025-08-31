<?php
session_start();


if (!isset($_SESSION['target'])) {
    $min = filter_input(INPUT_GET, 'min', FILTER_VALIDATE_INT);
    $max = filter_input(INPUT_GET, 'max', FILTER_VALIDATE_INT);

    if ($min === false || $max === false || $min >= $max) {
        die("Invalid range. <a href='page1.html'>Try again</a>.");
    }

    $_SESSION['target'] = rand($min, $max);
    $_SESSION['min'] = $min;
    $_SESSION['max'] = $max;
}


$min = $_SESSION['min'];
$max = $_SESSION['max'];
?>

<!DOCTYPE html>
<html>
<head><title>Guessing Game - Step 2</title></head>
<body>
  <h2>Guess the Number (between <?= $min ?> and <?= $max ?>)</h2>
  <form action="page3.php" method="post">
    Your Guess: <input type="number" name="guess" required>
    <button type="submit">Submit Guess</button>
  </form>
</body>
</html>
