window.addEventListener("load", function(event) {

    let counter = 0;
    let rabbit = 1;

    const rabbits = [
        document.getElementById('rabbit1'),
        document.getElementById('rabbit2'),
        document.getElementById('rabbit3'),
        document.getElementById('rabbit4')
    ];

    let noEggsMessage = document.getElementById('noeggs');
    let slowMessage = document.getElementById('slow')

    function moveRabbit(event){
        counter++;
        if (counter === 4){
            noEggsMessage.style.visibility = 'visible';
        }
        else if (counter === 20){
            slowMessage.style.visibility = 'visible';
        }

        if (rabbit < rabbits.length) {
            rabbits[rabbit - 1].style.visibility = 'hidden';
            rabbits[rabbit].style.visibility = 'visible';
            rabbit++;
        }
        else {
            rabbits[rabbit - 1].style.visibility = 'hidden';
            rabbits[0].style.visibility = 'visible';
            rabbit = 1;
        }

    }

    rabbits[0].addEventListener('mouseover', moveRabbit);
    rabbits[1].addEventListener('mouseover', moveRabbit);
    rabbits[2].addEventListener('mouseover', moveRabbit);
    rabbits[3].addEventListener('mouseover', moveRabbit);

});
