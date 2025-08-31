window.addEventListener("load",function(event){

    function LotteryBall() {
        const value = Math.floor(Math.random()*100);
        const colour = ["white", "red"];
        const x = Math.floor(Math.random() + 0.5);
        return {color: colour[x], points: value};
    }


    const balls = Array.from({length:100}, () => LotteryBall());

    let gamePoints = 0;
    const drawnBalls = new Set();

    do {
        const x = prompt("Enter a ball number to draw from 0 to 99.");
        const currentBall = parseInt(x);

        if ( currentBall < 0 || currentBall >= 100 || isNaN(currentBall)) {
            alert("Invalid input. Please enter a number between 0 and 99.");
            continue;
        }

        if (drawnBalls.has(x)) {
            alert("You have already pickedd this Ball. Try Again.");
            continue;
        }

        const ball = balls[x];
        drawnBalls.add(x);
        alert("You drew ball " + x + "\nColour: " + ball.color + "\n" + "Points: " + ball.points);

        if (ball.color === "red") {
            gamePoints -= ball.points;
            alert("You drew a red ball. Minus\xa0" + ball.points + "\xa0points.\n" + "Game over!");
            break;
        } 
        else {
            gamePoints += ball.points;
            alert("You drew a white ball. Plus\xa0" + ball.points + "\xa0points.");
        }
    } while (confirm("Would you to draw again?"))

    alert("Final score: " + gamePoints);


   
});