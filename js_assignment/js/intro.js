/**
 * Author: Marko Kosoric, Student Number: 400591276
 * Date: 25/02/2025
 * Description: This JavaScript file handles the logic for the Rock-Paper-Scissors game. It includes event listeners for user interactions, 
 * functions to determine the winner of each round, and updates the game state (scores, images, and UI) accordingly. The game continues 
 * until one player reaches 3 wins.
 */

// Wait for the window to load before executing the script
window.addEventListener("load", function (event) {

    // Select all elements with the class 'button'
    const buttons = document.querySelectorAll('.button');

    // Select various DOM elements by their IDs
    const playButton = document.getElementById('playButton');
    const name = document.getElementById('name');
    const age = document.getElementById('age');
    const colour = document.getElementById('colour');
    const warning = document.getElementById('warning');
    const container = document.getElementById('container');
    const container2 = document.getElementById('container2');
    const container3 = document.getElementById('container3');
    const container4 = document.getElementById('container4');
    const container5 = document.getElementById('container5');
    const rock = document.getElementById('rock');
    const paper = document.getElementById('paper');
    const scissors = document.getElementById('scissors');
    const nextButton = document.getElementById('nextButton');
    const playerScoreText = document.getElementById('playerScore');
    const opponentScoreText = document.getElementById('opponentScore');
    const opponentImage = document.getElementById('opponentImage');
    const playerWin = document.getElementById("playerWin");
    const opponentWin = document.getElementById("opponentWin");
    const draw = document.getElementById("draw");
    const win = document.getElementById("win");
    const lose = document.getElementById("lose");
    const playAgainButton = document.getElementById("playAgainButton");
    const quitButton = document.getElementById("quitButton");
    const helpButton = document.getElementById("helpButton");
    const backButton = document.getElementById("backButton");

    // Initialize game variables
    let playerScore = 0;
    let opponentScore = 0;
    let playerName = "";

    /**
     * Generates a random choice for the opponent (rock, paper, or scissors).
     * @returns {string} - The opponent's choice ("rock", "paper", or "scissors").
     */
    function getOpponentChoice() {
        const options = ["rock", "paper", "scissors"];
        const randomIndex = Math.floor(Math.random() * options.length);
        return options[randomIndex];
    }

    /**
     * Determines the winner of a round based on the player's and opponent's choices.
     * @param {string} player - The player's choice ("rock", "paper", or "scissors").
     * @param {string} opponent - The opponent's choice ("rock", "paper", or "scissors").
     * @returns {string} - The result of the round ("player", "opponent", or "draw").
     */
    function determineWinner(player, opponent) {
        if (player === opponent) {
            return "draw";
        }
        else if ((player === "rock" && opponent === "scissors") || (player === "paper" && opponent === "rock") || (player === "scissors" && opponent === "paper")) {
            return "player";
        }
        return "opponent";
    }

    /**
     * Updates the score and displays the result of the round.
     * @param {string} winner - The winner of the round ("player", "opponent", or "draw").
     */
    function updateScore(winner) {
        if (winner === "player") {
            playerScore++;
            playerScoreText.textContent = playerName + "'s Score: " + playerScore;
            opponentWin.style.display = "none";
            draw.style.display = "none";
            playerWin.style.display = "flex";
        }
        else if (winner === "opponent") {
            opponentScore++;
            opponentScoreText.textContent = "Opponent's Score: " + opponentScore;
            opponentWin.style.display = "flex";
            draw.style.display = "none";
            playerWin.style.display = "none";
        }
        else if (winner === "draw") {
            opponentWin.style.display = "none";
            draw.style.display = "flex";
            playerWin.style.display = "none";
        }
    }

    /**
     * Updates the opponent's image based on their choice.
     * @param {string} opponent - The opponent's choice ("rock", "paper", or "scissors").
     */
    function updateImage(opponent) {
        if (opponent === "rock") {
            opponentImage.src = "images/rock.png";
        }
        else if (opponent === "paper") {
            opponentImage.src = "images/paper.png";
        }
        else if (opponent === "scissors") {
            opponentImage.src = "images/scissors.png";
        }
    }

    /**
     * Handles the player's choice of rock, paper, or scissors.
     * @param {Event} event - The click event triggered by the player's choice.
     */
    function rpsButton(event) {
        container2.style.display = "none";
        container3.style.display = "flex";
        const playerChoice = event.currentTarget.id;
        const opponentChoice = getOpponentChoice();

        const winner = determineWinner(playerChoice, opponentChoice);
        updateImage(opponentChoice);
        updateScore(winner);
    }

    // Event listener for the "Play" button
    playButton.addEventListener("click", function (event) {
        if (name.value.trim() === "" || parseInt(age.value) <= 0 || colour.value === "") {
            warning.style.display = "block";
        }
        else {
            playerName = name.value.trim();

            container.style.display = "none";
            container2.style.display = "flex";
            document.body.style.background = colour.value;

            // Get user's chosen color
            const userColor = colour.value;

            // Remove any previous dynamic style if exists
            const existingStyle = document.getElementById("dynamicStyle");
            if (existingStyle) {
                existingStyle.remove();
            }

            // Create a new style element
            const style = document.createElement("style");
            style.id = "dynamicStyle";
            style.innerHTML = `
                .rpsImage img:hover {
                    background-color: ${userColor} !important;
                }
            `;

            // Append the new style to the head
            document.head.appendChild(style);

            // Update button colors
            for (let i = 0; i < buttons.length; i++) {
                buttons[i].style.background = userColor;
            }
            playerScoreText.textContent = playerName + "'s Score: 0";

            // Update the lose text color
            lose.style.color = userColor;
        }
    });

    // Event listeners for rock, paper, and scissors buttons
    rock.addEventListener("click", rpsButton);
    paper.addEventListener("click", rpsButton);
    scissors.addEventListener("click", rpsButton);

    // Event listener for the "Next" button
    nextButton.addEventListener("click", function (event) {
        container3.style.display = "none";
        container2.style.display = "flex";

        // Check if the player or opponent has won the game
        if (playerScore >= 3) {
            container2.style.display = "none";
            container3.style.display = "none";
            container4.style.display = "flex";
            win.style.display = "flex";
            lose.style.display = "none";
        }
        else if (opponentScore >= 3) {
            container2.style.display = "none";
            container3.style.display = "none";
            container4.style.display = "flex";
            win.style.display = "none";
            lose.style.display = "flex";
        }
    });

    // Event listener for the "Play Again" button
    playAgainButton.addEventListener("click", function (event) {
        playerScore = 0;
        opponentScore = 0;
        container4.style.display = "none";
        container2.style.display = "flex";
        playerScoreText.textContent = playerName + "'s Score: 0";
        opponentScoreText.textContent = "Opponent's Score: 0";
    });

    // Event listener for the "Quit" button
    quitButton.addEventListener("click", function (event) {
        playerScore = 0;
        opponentScore = 0;
        container4.style.display = "none";
        container.style.display = "flex";
        playerScoreText.textContent = playerName + "'s Score: 0";
        opponentScoreText.textContent = "Opponent's Score: 0";
    });

    // Event listener for the "Help" button
    helpButton.addEventListener("click", function (event) {
        container2.style.display = "none";
        container5.style.display = "flex";
    });

    // Event listener for the "Back" button
    backButton.addEventListener("click", function (event) {
        container2.style.display = "flex";
        container5.style.display = "none";
    });

});