<?php
session_start();
header('Content-Type: application/json');

$bet = filter_input(INPUT_GET, 'bet', FILTER_VALIDATE_INT);

if (!isset($_SESSION['credits'])) {
    $_SESSION['credits'] = 10;
}

if ($bet === false || $bet < 1) {
    echo json_encode(['error' => 'Invalid bet.']);
    exit;
}
if ($bet > $_SESSION['credits']) {
    echo json_encode(['error' => 'Not enough credits!']);
    exit;
}

$symbols = [1, 2, 3, 4, 5, 6, 7]; 
$reels = [
    $symbols[array_rand($symbols)],
    $symbols[array_rand($symbols)],
    $symbols[array_rand($symbols)]
];


$payout = 0;
$counts = array_count_values($reels);
if (in_array(3, $counts)) {
    $payout = $bet * 5;
} elseif (in_array(2, $counts)) {
    $payout = $bet * 2;
}

$_SESSION['credits'] += $payout - $bet;

if ($_SESSION['credits'] <= 0) {
    session_destroy();
    echo json_encode([
        'reels' => $reels,
        'payout' => $payout,
        'credits' => 0
    ]);
    exit;
}


echo json_encode([
    'reels' => $reels,
    'payout' => $payout,
    'credits' => $_SESSION['credits']
]);
