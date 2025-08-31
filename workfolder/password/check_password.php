<?php
$password = filter_input(INPUT_POST, "password", FILTER_UNSAFE_RAW);

if ($password === null) {
    echo "No password provided";
    exit;
}

$hasUpper = preg_match('/[A-Z]/', $password);
$hasLower = preg_match('/[a-z]/', $password);
$hasDigit = preg_match('/\d/', $password);
$hasSymbol = preg_match('/[^a-zA-Z\d]/', $password);
$isLongEnough = strlen($password) >= 6;

if ($hasUpper && $hasLower && $hasDigit && $hasSymbol && $isLongEnough) {
    echo "OK";
} else {
    echo "Invalid";
}
?>
