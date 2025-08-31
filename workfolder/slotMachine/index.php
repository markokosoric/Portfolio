<?php

$fruits = [
    '1.png',
    '2.png',
    '3.png',
    '4.png',
    '5.png',
    '6.png',
    '7.png'
];

$slot1 = rand(0, count($fruits) - 1);
$slot2 = rand(0, count($fruits) - 1);
$slot3 = rand(0, count($fruits) - 1);

if ($slot1 == $slot2 && $slot2 == $slot3){
    $result = "You won the jackpot!";
}
else if ($slot1 == $slot2 || $slot2 == $slot3 || $slot1 == $slot3){
    $result = "You won!";
}
else{
    $result = "You lose. Try again!";
}
?>

<!DOCTYPE html>
<!-- A very simple PHP Template. Sam Scott, McMaster University, 2025 -->
<html>

<head>
    <title>TODO supply a title</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        #slot-machine {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            font-family: Arial, sans-serif;
            min-height: 95vh;
        }
        #slots {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin: 20px;
        }
        .slot img {
            margin: 10px;
            width: 250px;
            height: 250px;
        }
        #spin-button {
            margin: 20px;
            padding: 10px 20px;
            font-size: 16px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        #spin-button:hover {
            background-color: #45a049;
        }
    </style>
</head>

<body>
    <div id="slot-machine">
        <h1 id="title">Slot Machine</h1>

        <div id="slots">
            <div class="slot"><img src="images/<?=$fruits[$slot1] ?>" alt="Fruit"></div>
            <div class="slot"><img src="images/<?=$fruits[$slot2] ?>" alt="Fruit"></div>
            <div class="slot"><img src="images/<?=$fruits[$slot3] ?>" alt="Fruit"></div>
        </div>

        <div id="result">
            <?= $result ?>
        </div>
        <button onclick="window.location.reload()" id="spin-button">SPIN AGAIN</button>
    </div>
</body>

</html>