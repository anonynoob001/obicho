const wheel = document.querySelector('.wheel');
const wheelInner = document.querySelector('.wheel-inner');
const spinButton = document.querySelector('.spin');
const items = document.querySelectorAll('.wheel-item');
const itemAngle = 360 / items.length;

let spinning = false;

function girar(animal){
      if (!spinning) {
        spinning = true;
        const spins = 3; // Número de giros (pode ser ajustado)
        const targetAngle = animal * itemAngle + spins * 360;

        wheelInner.style.transition = 'transform 3s cubic-bezier(0.25, 0.1, 0.25, 1)';
        wheelInner.style.transform = `rotate(${targetAngle}deg)`;

        setTimeout(() => {
            spinning = false;
            wheelInner.style.transition = 'none';
            const finalAngle = targetAngle % 360;
            wheelInner.style.transform = `rotate(${finalAngle}deg)`;
            confetti();
        }, 3000); // Permita tempo para a animação de giro
    }
}