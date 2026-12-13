const wheel = document.querySelector('.wheel');
const wheelInner = document.querySelector('.wheel-inner');
const spinButton = document.querySelector('.spin');
const items = document.querySelectorAll('.wheel-item');
const itemAngle = 360 / items.length;

let spinning = false;
var valorBet = 0;
var animalSelect = "";
function calcularMultiplicacaoEmReal(numero1, numero2) {
    // Remove possíveis pontos e substitui vírgulas por pontos para permitir a conversão correta para float
    const numero1Formatado = numero1.replace(/\./g, '').replace(',', '.');

    // Converte os valores para float e realiza a multiplicação
    const resultado = parseFloat(numero1Formatado) * parseFloat(18);

    // Formata o resultado como valor em Real
    const resultadoFormatado = new Intl.NumberFormat('pt-BR', {
        style: 'currency',
        currency: 'BRL'
    }).format(resultado);

    return resultadoFormatado;
}
  function selecionarAnimal(animal){
    var valor = document.getElementById("valueBet").value;
    valorBet = valor;
    animalSelect = animal;
    document.getElementById("valorBet").innerHTML = valor;
    document.getElementById("animais").style.display = "none";
    document.getElementById("select").style.display = "block";
    document.getElementById("roleta").style.display = "block";

    document.getElementById("selectAnimal").innerText = animal;
    document.getElementById("valorAposta").innerText = " R$ " + valor + " Possivel Lucro: " + calcularMultiplicacaoEmReal(valor);
  
              Toast.fire({
                icon: 'warning',
                title: 'Vamos la, aperte na bola para jogar!',
              });
  }
 function apostar() {
    $.ajax({
        url: '/api/roleta/apostar',
        method: 'POST',
        data: JSON.stringify({ valorAposta: valorBet }),
        success: function (data) {
            // Aqui você processa o resultado retornado pelo servidor
            if (data == 'ganhou') {
                // Renderiza o giro com o animal indicado
                const animais = {
        'VASCO': 1, 'CORITIBA': 2, 'GOIAS': 3, 'ATLETICO MINEIRO': 4, 'BAHIA': 5,
        'GREMIO': 6, 'MANCHESTER CITY': 7, 'REAL': 8, 'LIVERPOOL': 9, 'BARCELONA': 10,
        'PSG': 11, 'JUVENTUS': 12, 'BAYERN DE MUNIQUE': 13, 'CEARÁ': 14, 'PALMEIRAS': 15,
        'CORINTHIANS': 16, 'FLUMINENSE': 17, 'RB BRAGANTINO': 18, 'INTERNACIONAL': 19, 'ATLETICO PARANAENSE': 20,
        'CRUZEIRO': 21, 'FORTALEZA': 22, 'SANTOS': 23, 'FLAMENGO': 24, 'BOTAFOGO': 25
    };

                var an = animais[animalSelect];
                loop(an, true);
            } else if(data == "semsaldo"){

              Toast.fire({
                icon: 'error',
                title: 'Que pena, você não tem saldo para efetuar essa aposta!',
              });
            } else if(data == "minimo"){

              Toast.fire({
                icon: 'error',
                title: 'Você precisa apostar um valor maior que 1,00  R$!',
              });
            } else {
                // Renderiza um animal aleatório que não seja o selecionado
const animais = {
    'VASCO': 1, 'CORITIBA': 2, 'GOIAS': 3, 'ATLETICO MINEIRO': 4, 'BAHIA': 5,
    'GREMIO': 6, 'MANCHESTER CITY': 7, 'REAL': 8, 'LIVERPOOL': 9, 'BARCELONA': 10,
    'PSG': 11, 'JUVENTUS': 12, 'BAYERN DE MUNIQUE': 13, 'CEARÁ': 14, 'PALMEIRAS': 15,
    'CORINTHIANS': 16, 'FLUMINENSE': 17, 'RB BRAGANTINO': 18, 'INTERNACIONAL': 19, 'ATLETICO PARANAENSE': 20,
    'CRUZEIRO': 21, 'FORTALEZA': 22, 'SANTOS': 23, 'FLAMENGO': 24, 'BOTAFOGO': 25
};

                var animals = animais[animalSelect];
                var animal = Math.floor(Math.random() * 24);
                if (animal == animals) {
                    animal = Math.floor(Math.random() * 24);
                }
                if (animal == animals) {
                    animal = Math.floor(Math.random() * 24);
                }
                loop(animal, false);
            }
        },
        error: function (error) {
            console.error('Erro na chamada AJAX:', error);
        }
    });
}

function loop(animal, win){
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

        if (win){
              Toast.fire({
                icon: 'success',
                title: 'Parabéns, você venceu sua aposta!',
              });
              updateBalance();
        } else {

              Toast.fire({
                icon: 'error',
                title: 'Que pena, você perdeu sua aposta!',
              });
              updateBalance();
        }
        }, 3000); // Permita tempo para a animação de giro
    }
}
