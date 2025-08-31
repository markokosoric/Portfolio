<?php
/**
 * One Page App Example...
 * Sam Scott, McMaster University, 2025
 */
 
// get the parameters and filter them

$formSubmitted = $_SERVER['REQUEST_METHOD'] === 'POST';

$serverName = filter_input(INPUT_POST, "serverName", FILTER_SANITIZE_SPECIAL_CHARS);
$customerEmail = filter_input(INPUT_POST, "customerEmail", FILTER_VALIDATE_EMAIL);
$customerEmailConfirm = filter_input(INPUT_POST, "customerEmailConfirm", FILTER_VALIDATE_EMAIL);
$bill = filter_input(INPUT_POST, "bill", FILTER_VALIDATE_FLOAT);
$tip = filter_input(INPUT_POST, "tip", FILTER_VALIDATE_INT);
$creditCard = filter_input(INPUT_POST, "creditCard", FILTER_SANITIZE_NUMBER_INT);

// compute answer only if the parameters were ok
$paramsok = false;
if ($serverName !== null && 
    $customerEmail !== false && $customerEmail !== null &&
    $customerEmailConfirm !== false && $customerEmailConfirm !== null &&
    $customerEmail === $customerEmailConfirm && 
    $bill !== false && $bill !== null && $bill > 0 && 
    $tip !== false && $tip !== null && $tip >= 0 && 
    $creditCard !== null && 
    strlen($creditCard) === 16 && 
    ctype_digit($creditCard)) {
    $total = $bill + $bill * ($tip / 100);
    $paramsok = true;
}

// VIEW
?><!DOCTYPE html>
<html>
    <head>
        <title>Tip App</title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
    </head>
    <body>
        <h1>Tip App</h1>
        <form action="tipApp.php" method="post">
            <input type="text" name="serverName" placeholder="Server Name" required>
            <input type="email" name="customerEmail" placeholder="Email" required>
            <input type="email" name="customerEmailConfirm" placeholder="Confirm Email" required>
            <input type="number" step="0.01" min="0" name="bill" placeholder="Bill Amount" required>
            <input type="number" min="0" name="tip" placeholder="Tip Percentage" required>
            <input type="text" name="creditCard" placeholder="Credit Card #" required>
            <input type="submit">
        </form>
        <?php
        if ($paramsok) {
            ?>
            <h1>Bill</h1>
            <p><?= $bill ?></p>
            <h1>Tip</h1>
            <p><?= $tip ?></p>
            <h1>Total</h1>
            <p><?= $total ?></p>
            <form action="tipApp.php">
                <input type="submit" value="Clear">
            </form>
            <?php
        }
        else if ($formSubmitted && !$paramsok) {
            ?>
            <h1>Error</h1>
            <form action="tipApp.php">
                <input type="submit" value="Resubmit">
            </form>
            <?php
        }
        ?>
    </body>
</html>