<?php
/*
- Author: Marko Kosoric (400591276)
- Date: 1 Apr 2025
-
- Description: Handles score submission to database. Updates existing player records
- or creates new entries. Displays top 10 players leaderboard.
*/

// Database connection
try {
    $dbh = new PDO("mysql:host=localhost;dbname=kosoricm_db", "kosoricm", "MacShark123_");
} catch (Exception $e) {
    die("ERROR: Couldn't connect. {$e->getMessage()}");
}

// Get and validate POST parameters
$email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
$name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);
$result = filter_input(INPUT_POST, 'result', FILTER_SANITIZE_STRING);

if ($email == false || $email == null|| $name == false || $name == null || $result == false || $result == false) {
    die("Invalid input parameters");
}

// Check if user exists
$command = "SELECT * FROM players WHERE email = ?";
$stmt = $dbh->prepare($command);
$args = [$email];
$success = $stmt->execute($args);
$user = $stmt->fetch();

$today = date('Y-m-d');

if ($user) {
    // Update existing player
    $wins = $user['wins'] + ($result === 'win' ? 1 : 0);
    $losses = $user['losses'] + ($result === 'loss' ? 1 : 0);
    
    $command2 = "UPDATE players SET name = ?, wins = ?, losses = ?, last_played = ? WHERE email = ?";
    $update = $dbh->prepare($command2);
    $args2 = [$name, $wins, $losses, $today, $email];
    $success2 = $update->execute($args2);
} else {
    // Create new player
    $wins = $result === 'win' ? 1 : 0;
    $losses = $result === 'loss' ? 1 : 0;
    
    $command3 = "INSERT INTO players (email, name, wins, losses, last_played) VALUES (?, ?, ?, ?, ?)";
    $insert = $dbh->prepare($command3);
    $args3 = [$email, $name, $wins, $losses, $today];
    $insert->execute($args3);
}

// Get top 10 players

$stmt = $dbh->prepare("SELECT name, wins, losses, last_played FROM players ORDER BY wins DESC LIMIT 10");
$stmt->execute();
$topPlayers = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Hunt the Wumpus - Score Saved</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/wumpus.css">
</head>
<body>
    <div id="container">
        <h1>Score Saved!</h1>
        <!-- Results display -->
        <p>Your game has been recorded.</p>
        <p>Wins: <?= $wins ?>, Losses: <?= $losses ?></p>
        
        <!-- Leaderboard table -->
        <h2>Top 10 Players</h2>
        <table>
            <!-- Table headers -->
            <tr>
                <th>Name</th>
                <th>Wins</th>
                <th>Losses</th>
                <th>Last Played</th>
            </tr>
            <?php
                for ($i = 0; $i < count($topPlayers); $i++) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($topPlayers[$i]['name']) . "</td>";
                    echo "<td>" . $topPlayers[$i]['wins'] . "</td>";
                    echo "<td>" . $topPlayers[$i]['losses'] . "</td>";
                    echo "<td>" . $topPlayers[$i]['last_played'] . "</td>";
                    echo "</tr>";
                }
            ?>
        </table>
        
        <p><a href="index.php">Play Again</a></p>
    </div>
</body>
</html>