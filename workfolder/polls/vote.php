<?php

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $poll_id = filter_input(INPUT_POST, "poll_id", FILTER_VALIDATE_INT);
    $option = filter_input(INPUT_POST, "option", FILTER_VALIDATE_INT);

    if ($poll_id === false || $option === false) {
        die("Invalid input: Poll ID and Option must be integers.");
    }

    if ($option < 1 || $option > 4) {
        die("Invalid option: Must be between 1 and 4.");
    }

    try {
        $pdo = new PDO("mysql:host=localhost;dbname=kosoricm_db", "kosoricm", "MacShark123_");
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


        $stmt = $pdo->prepare("SELECT * FROM poll WHERE id = ?");
        $args = [$poll_id];
        $stmt->execute($args);
        $poll = $stmt->fetch();

        if (!$poll) {
            die("Invalid poll ID.");
        }


        $column = "vote" . $option;


        if (!in_array($column, ['vote1', 'vote2', 'vote3', 'vote4'])) {
            die("Invalid column.");
        }

        $update = $pdo->prepare("UPDATE poll SET $column = $column + 1 WHERE id = ?");
        $success = $update->execute([$poll_id]);

        if ($success) {
            echo "Your vote has been recorded successfully!";
        } else {
            echo "Vote failed to be recorded.";
        }

    } catch (PDOException $e) {
        echo "Database error: " . $e->getMessage();
    }
}
?>
