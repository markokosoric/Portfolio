<?php
header('Content-Type: application/json');

$min = filter_input(INPUT_GET, 'min', FILTER_VALIDATE_INT);
$max = filter_input(INPUT_GET, 'max', FILTER_VALIDATE_INT);

if ($min === false || $max === false || $min < 0 || $max < 0 || $min > $max) {
    echo json_encode(["error" => "Invalid input range."]);
    exit;
}

try {
    $pdo = new PDO("mysql:host=localhost;dbname=kosoricm_db", "kosoricm", "MacShark123_");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $pdo->prepare("SELECT Name, Population, CountryCode FROM City WHERE Population BETWEEN ? AND ?");
    $args = [$min, $max];
    $stmt->execute($args);
    $cities = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($cities);
} catch (PDOException $e) {
    echo json_encode(["error" => "Database error: " . $e->getMessage()]);
}
?>

