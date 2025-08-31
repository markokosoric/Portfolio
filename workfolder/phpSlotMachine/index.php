<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
  <title>PHP Slot Machine</title>
  <style>
    body { font-family: sans-serif; text-align: center; margin-top: 40px; }
    .reels img { width: 100px; height: 100px; margin: 10px; }
    .controls, .message { margin-top: 20px; }
  </style>
</head>
<body>
  <h1>PHP Slot Machine</h1>

  <div class="reels" id="reels">
    <img src="images/1.png">
    <img src="images/2.png">
    <img src="images/3.png">
  </div>

  <div class="controls">
    <label>Bet: <input type="number" id="bet" value="1" min="1"></label>
    <button id="spin">Spin</button>
  </div>

  <div class="message" id="message">You have <span id="credits">10</span> credits.</div>

  <script>
    const spinBtn = document.getElementById('spin');
    const betInput = document.getElementById('bet');
    const messageDiv = document.getElementById('message');
    const reelsDiv = document.getElementById('reels');
    const creditsSpan = document.getElementById('credits');

    spinBtn.addEventListener('click', () => {
      const bet = parseInt(betInput.value);
      fetch(`spin.php?bet=${bet}`)
        .then(res => res.json())
        .then(data => {
          if (data.error) {
            messageDiv.innerText = data.error;
            return;
          }


          reelsDiv.innerHTML = '';
          data.reels.forEach(num => {
            const img = document.createElement('img');
            img.src = `images/${num}.png`;
            reelsDiv.appendChild(img);
          });


          creditsSpan.innerText = data.credits;
          if (data.payout > 0) {
            messageDiv.innerText = `You won ${data.payout} credits! Current: ${data.credits}`;
          } else {
            messageDiv.innerText = `No win. Current: ${data.credits}`;
          }

          if (data.credits <= 0) {
            messageDiv.innerText += "\n Game Over! Refresh to restart.";
            spinBtn.disabled = true;
          }
        });
    });
  </script>
</body>
</html>
