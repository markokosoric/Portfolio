<?php
session_start();

if (!isset($_SESSION['target'])) {
    echo "<p>Session expired or invalid access. <a href='page1.html'>Start over</a></p>";
    exit;
}

$guess = filter_input(INPUT_POST, 'guess', FILTER_VALIDATE_INT);
$target = $_SESSION['target'];

if ($guess === false) {
    die("Invalid guess. <a href='page2.php'>Try again</a>");
}

?>
<!DOCTYPE html>
<html>
<head><title>Guessing Game - Step 3</title></head>
<body>
  <?php if ($guess == $target): ?>
    <h2>🎉 Congratulations! You guessed the number: <?= $target ?>!</h2>
    <?php session_destroy(); ?>
    <p><a href="index.html">Play again</a></p>
  <?php else: ?>
    <h2>❌ Nope! <?= $guess < $target ? "Too low." : "Too high." ?></h2>
    <p><a href="page2.php">Try again</a></p>
  <?php endif; ?>
</body>
</html>
