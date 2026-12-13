let spinning = false;
var valorBet = 0;
var animalSelect = [];
var animais = [];
var number = "";
function gerarNumeroExcluindo(arrayExcluir) {
    const numerosPossiveis = [1, 2, 3, 4, 5, 6];

    // Filtrar números possíveis removendo os números do array a serem excluídos
    const numerosDisponiveis = numerosPossiveis.filter(num => !arrayExcluir.includes(num));

    // Verificar se ainda há números disponíveis
    if (numerosDisponiveis.length === 0) {
        console.log("Não há números disponíveis após a exclusão.");
        return null;
    }
//https://t.me/networksistemas
    // Gerar um número aleatório entre os números disponíveis
    const numeroAleatorio = numerosDisponiveis[Math.floor(Math.random() * numerosDisponiveis.length)];

    return numeroAleatorio;
}
function deselecionarAnimal(animalSel) {
//https://t.me/networksistemas
  // Remover o animal do array
  const indexToRemove = animais.indexOf(animalSel);
  if (indexToRemove !== -1) {
    animalSelect.splice(indexToRemove, 1);
  }
//https://t.me/networksistemas
  // Atualizar a exibição e a lógica associada à seleção do animal
  var animalSelectt = animalSelect.join(", ");
  document.getElementById("selectAnimal").innerText = animalSelectt;
//https://t.me/networksistemas
  // Atualizar o valor da aposta
  var valor = document.getElementById("valueBet").value;
  document.getElementById("valorBet").innerHTML = calcularMultiplicacaoEmReal(valor, animais.length);
//https://t.me/networksistemas
  // Restante do código...

  // Remover a exibição do animal da lista de apostas
  $('.content-bets').find('.number-bet:contains(' + animalSel + ')').parent().remove();
}
function selecionarAnimal(animalSel) {
    document.getElementById("vv").style.display = 'none';
    const animaisDisponiveis = { 
        'São Paulo': 1, 'Vasco': 2, 'Corithians': 3, 'Palmeiras': 4, 'Flamengo': 5,
        'Botafogo': 6
    };
    //https://t.me/networksistemas
    var animalId = animaisDisponiveis[animalSel];

    var valor = document.getElementById("valueBet").value;
    valorBet = valor;

    if (animais.includes(animalId)) {
        // Animal já foi selecionado, faça o que for necessário (exibir mensagem, retornar, etc.)
        //https://t.me/networksistemas
    Toast.fire({
        icon: 'error',
        title: 'Animal ja selecionado!',
        timer: 1500,
    });
        return;
    }
//https://t.me/networksistemas
    if (animalSelect == "" || animalSelect == null || animalSelect == undefined){
        document.getElementById("ir").style.display = "block";
        animalSelect.push(animalSel);
    } else {
        animalSelect.push(animalSel);
    }
//https://t.me/networksistemas
    animais.push(animalId);

    document.getElementById("valorBet").innerHTML = calcularMultiplicacaoEmReal(valor, animais.length);

    document.getElementById("selectAnimal").innerText = animalSelect.join(", ");

    var valorap = calcularMultiplicacaoEmReal(valor, animais.length);
    var lucro = calcularMultiplicacaoEmReal(valorap, 6);
    document.getElementById("valorAposta").innerText = " R$ " + valorap;
//https://t.me/networksistemas
    const addGuesses = `
        <div class="item-list" title="Selecionar">
            <span class="clear-bet" onclick="deselecionarAnimal('${animalSel}')">
                <i class="fas fa-trash-alt"></i>
            </span>
            <span class="number-bet">
                ${animalSel} - ${animalId}
            </span>
        </div>
    `;
    //https://t.me/networksistemas
    const newItemGuess = $(addGuesses).hide();
    $('.content-bets').append(newItemGuess);
    newItemGuess.fadeIn(500);
    $('#listItemsGame').removeClass('hide').fadeIn(500);
    
    Toast.fire({
        icon: 'success',
        title: 'Jogo adicionado com sucesso!',
        timer: 1500,
    });
}
//https://t.me/networksistemas
  function roleta(){
    if (animais.length == 0){

    Toast.fire({
        icon: 'error',
        title: 'Primeiro você deve selecionar sua aposta!',
        timer: 1500,
    });
//https://t.me/networksistemas
    } else {
    $('#listItemsGame').hide();
        document.getElementById("animais").style.display = "none";
    
    //https://t.me/networksistemas
    document.getElementById("select").style.display = "block";
    document.getElementById("dados").style.display = "block";}
  }
function calcularMultiplicacaoEmReal(numero1, numero2) {
    // Remove possíveis pontos e substitui vírgulas por pontos para permitir a conversão correta para float
    const numero1Formatado = numero1.replace(/\./g, '').replace(',', '.').replace('R$ ', '');

    // Converte os valores para float e realiza a multiplicação
    const resultado = parseFloat(numero1Formatado) * parseFloat(numero2);

    // Formata o resultado como valor em Real
    const resultadoFormatado = new Intl.NumberFormat('pt-BR', {
        style: 'currency',
        currency: 'BRL'
    }).format(resultado);
//https://t.me/networksistemas
    return resultadoFormatado;
}
  function adicionarNumeroSorteado(arr, x) {
  // Sorteia um número do array
  const numeroSorteado = arr[Math.floor(Math.random() * arr.length)];
  var s = x;
  // Atualiza o array com o número sorteado e a variável x
  const novoArray = arr.map(item => {
    if (item === numeroSorteado) {
      return { number: item, count: x };
    } else {
      s++;
      if (s <= 6){
      return { number: item, count: 1 };
      } else {
      return { number: item, count: 0 };
      }
    }
  });
//https://t.me/networksistemas
  // Se o número sorteado não estiver no array, adiciona ao final
  if (!arr.includes(numeroSorteado)) {
    novoArray.push({ number: numeroSorteado, count: x });
  }
  return novoArray;
}
 function apostar() {
    $.ajax({
        url: '/api/dados/apostar',
        method: 'POST',
        data: JSON.stringify({ valorAposta: valorBet, numeros: animais.length }),
        success: function (data) {
            // Aqui você processa o resultado retornado pelo servidor
            if (data !== '0' && data !== 0) {
                // Renderiza o giro com o animal indicado
                gerardados(animais, data);

                  setTimeout(() => {
                          Toast.fire({
                            icon: 'success',
                            title: 'Você ganhou '+data+'x, o seu lucro foi de '+calcularMultiplicacaoEmReal(valorBet, data)+'!',
                          });
              updateBalance();
             }, 1100);

            } else if(data == "semsaldo"){
              Toast.fire({
                icon: 'error',
                title: 'Que pena, você não tem saldo para efetuar essa aposta!',
              });
            } else if(data == "minimo"){

              Toast.fire({
                icon: 'error',
                title: 'Você precisa apostar um valor maior que 1,00 R$!',
              });
            } else {
                gerardados(animais, data);

  setTimeout(() => {
              
              Toast.fire({
                icon: 'error',
                title: 'Que pena, você perdeu :( !',
              });
              updateBalance();
             }, 1100);
            }
        },
        error: function (error) {
            console.error('Erro na chamada AJAX:', error);
        }
    });
}
function createDice(number) {
    const dotPositionMatrix = {
        1: "/assets/images/times/saopaulo.png",
        2:"/assets/images/times/vasco.png",
        3:"/assets/images/times/corithians.png",
        4: "/assets/images/times/palmeiras.png",
        5:"/assets/images/times/flamengo.png",
        6: "/assets/images/times/botafogo.png"
        
    };
    const dice = document.createElement("div");

         dice.classList.add("dice");
        const dot = document.createElement("img");
        dot.src = dotPositionMatrix[number]; // Set the path to your image
        dice.appendChild(dot);

    return dice;
}

function randomizeDice(diceContainer, numberOfDice) {
    diceContainer.innerHTML = "";

    for (let i = 0; i < numberOfDice; i++) {
        const random = Math.floor((Math.random() * 6) + 1);
        const dice = createDice(random);

        diceContainer.appendChild(dice);
    }
}
//https://t.me/networksistemas
function numberDice(diceContainer, numberOfDice, apostas) {
    diceContainer.innerHTML = "";

    // Cria um array com os números dos dados
    const diceNumbers = [];

    // Preenche a lista com números apostados
    const numbersToAppear = [];
    apostas.forEach(aposta => {
        for (let i = 0; i < (aposta.count || 1); i++) {
            numbersToAppear.push(aposta.number);
        }
    });
//https://t.me/networksistemas
    // Embaralha os números apostados para garantir uma ordem aleatória
    for (let i = numbersToAppear.length - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1));
        [numbersToAppear[i], numbersToAppear[j]] = [numbersToAppear[j], numbersToAppear[i]];
    }

    // Preenche a lista com números não apostados
    const remainingNumbers = Array.from({ length: numberOfDice - numbersToAppear.length }, () =>
        Math.floor((Math.random() * 6) + 1)
    );
//https://t.me/networksistemas
    // Combina as duas listas
    const allNumbers = numbersToAppear.concat(remainingNumbers);

    // Embaralha o array para obter uma ordem aleatória
    for (let i = allNumbers.length - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1));
        [allNumbers[i], allNumbers[j]] = [allNumbers[j], allNumbers[i]];
    }
//https://t.me/networksistemas
    // Garante que cada número apostado apareça no máximo o número de vezes especificado
    const countApostados = {};
    for (let i = 0; i < numberOfDice; i++) {
        const num = allNumbers[i];
        countApostados[num] = countApostados[num] ? countApostados[num] + 1 : 1;
        const aposta = apostas.find(aposta => aposta.number === num);
        const maxCount = aposta ? aposta.count : 1;
        
        if (countApostados[num] <= maxCount) {
            diceNumbers.push(num);
        } else {
            diceNumbers.push(gerarNumeroExcluindo(numbersToAppear));
        }
    }
//https://t.me/networksistemas
    // Cria e adiciona os dados ao container
    for (let i = 0; i < numberOfDice; i++) {
        const dice = createDice(diceNumbers[i]);
        diceContainer.appendChild(dice);
    }
}

//https://t.me/networksistemas
const NUMBER_OF_DICE = 6;
const diceContainer = document.querySelector(".dice-container");
const btnRollDice = document.querySelector(".btn-roll-dice");

randomizeDice(diceContainer, NUMBER_OF_DICE);

function gerardados(animais, vitorias){
    vitorias = parseInt(vitorias);
    const NUMBER_OF_DICE = 6;
    const diceContainer = document.querySelector(".dice-container");
        const interval = setInterval(() => {
        randomizeDice(diceContainer, NUMBER_OF_DICE);
    }, 50);

    setTimeout(() => {
     clearInterval(interval);
     const diceContainer = document.querySelector(".dice-container");
     numberDice(diceContainer, NUMBER_OF_DICE, adicionarNumeroSorteado(animais,vitorias))
 }, 1000);

}