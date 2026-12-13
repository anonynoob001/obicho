<?php $this->extends('dashboard', ['title' => $title]); ?>
  <style>
@media (max-width: 767px) {
  :root {
    --wheelWidth: 350px;
    --itemWidth: 40px;
  }
  .wheel-item .text img {
    display: none;
  }
}
.img-select-animal > img {
    opacity: 0.6;
    width: 100%;
    height: 100%;
    border-radius: 8px;
    position: relative;
    object-fit: scale-down;
    object-position: center;
}
.img-select-animal {
background-image: url(https://i0.wp.com/maquinadoesporte.com.br/wp-content/uploads/2023/03/neo_quimica_arena.jpg?fit=1248%2C598&ssl=1);
background-size: cover;
}
  </style>
<article class="container-groups" style="" id="animais">
    <div class="header-groups header-games">
        <h1 class="title">Escolha um <span>Time</span></h1>
        <h2 class="subtitle">E o valor que deseja apostar</h2>
    </div>
    <div class="item-purchase value-bet">
        <label for="valueBet">R$</label>
        <input type="tel" placeholder="00,00" id="valueBet" value="1,00">
    </div>
    <div class="container-select-animal">
        <div class="content-select-animal" onclick="selecionarAnimal('GREMIO')">
            <div class="img-select-animal keyboard-group key-group-1" data-selected-time="0" data-bicho-grupo="1">
                <img src="./assets/images/teams/img-time-1.png">
            </div>
        </div>
        <div class="content-select-animal" onclick="selecionarAnimal('BAHIA')">
            <div class="img-select-animal keyboard-group key-group-2" data-selected-time="0" data-bicho-grupo="2">
                <img src="./assets/images/teams/img-time-2.png">
            </div>
        </div>
        <div class="content-select-animal" onclick="selecionarAnimal('ATLETICO MINEIRO')">
            <div class="img-select-animal keyboard-group key-group-3" data-selected-time="0" data-bicho-grupo="3">
                <img src="./assets/images/teams/img-time-3.png">
            </div>
        </div>
        <div class="content-select-animal" onclick="selecionarAnimal('GOIAS')">
            <div class="img-select-animal keyboard-group key-group-4" data-selected-time="0" data-bicho-grupo="4">
                <img src="./assets/images/teams/img-time-4.png">
            </div>
        </div>
        <div class="content-select-animal" onclick="selecionarAnimal('CORITIBA')">
            <div class="img-select-animal keyboard-group key-group-5" data-selected-time="0" data-bicho-grupo="5">
                <img src="./assets/images/teams/img-time-5.png">
            </div>
        </div>
        <div class="content-select-animal" onclick="selecionarAnimal('VASCO')">
            <div class="img-select-animal keyboard-group key-group-6" data-selected-time="0" data-bicho-grupo="6">
                <img src="./assets/images/teams/img-time-6.png">
            </div>
        </div>
        <div class="content-select-animal" onclick="selecionarAnimal('BOTAFOGO')">
            <div class="img-select-animal keyboard-group key-group-7" data-selected-time="0" data-bicho-grupo="7">
                <img src="./assets/images/teams/img-time-7.png">
            </div>
        </div>
        <div class="content-select-animal" onclick="selecionarAnimal('FLAMENGO')">
            <div class="img-select-animal keyboard-group key-group-8" data-selected-time="0" data-bicho-grupo="8">
                <img src="./assets/images/teams/img-time-8.png">
            </div>
        </div>
        <div class="content-select-animal" onclick="selecionarAnimal('SANTOS')">
            <div class="img-select-animal keyboard-group key-group-9" data-selected-time="0" data-bicho-grupo="9">
                <img src="./assets/images/teams/img-time-9.png">
            </div>
        </div>
        <div class="content-select-animal" onclick="selecionarAnimal('FORTALEZA')">
            <div class="img-select-animal keyboard-group key-group-10" data-selected-time="0" data-bicho-grupo="10">
                <img src="./assets/images/teams/img-time-10.png">
            </div>
        </div>
        <div class="content-select-animal" onclick="selecionarAnimal('CRUZEIRO')">
            <div class="img-select-animal keyboard-group key-group-11" data-selected-time="0" data-bicho-grupo="11">
                <img src="./assets/images/teams/img-time-11.png">
            </div>
        </div>
        <div class="content-select-animal" onclick="selecionarAnimal('ATLETICO PARANAENSE')">
            <div class="img-select-animal keyboard-group key-group-12" data-selected-time="0" data-bicho-grupo="12">
                <img src="./assets/images/teams/img-time-12.png">
            </div>
        </div>
        <div class="content-select-animal" onclick="selecionarAnimal('INTERNACIONAL')">
            <div class="img-select-animal keyboard-group key-group-13" data-selected-time="0" data-bicho-grupo="13">
                <img src="./assets/images/teams/img-time-13.png">
            </div>
        </div>
        <div class="content-select-animal" onclick="selecionarAnimal('RB BRAGANTINO')">
            <div class="img-select-animal keyboard-group key-group-14" data-selected-time="0" data-bicho-grupo="14">
                <img src="./assets/images/teams/img-time-14.png">
            </div>
        </div>
        <div class="content-select-animal" onclick="selecionarAnimal('FLUMINENSE')">
            <div class="img-select-animal keyboard-group key-group-15" data-selected-time="0" data-bicho-grupo="15">
                <img src="./assets/images/teams/img-time-15.png">
            </div>
        </div>
        <div class="content-select-animal" onclick="selecionarAnimal('CORINTHIANS')">
            <div class="img-select-animal keyboard-group key-group-16" data-selected-time="0" data-bicho-grupo="16">
                <img src="./assets/images/teams/img-time-16.png">
            </div>
        </div>
        <div class="content-select-animal" onclick="selecionarAnimal('PALMEIRAS')">
            <div class="img-select-animal keyboard-group key-group-17" data-selected-time="0" data-bicho-grupo="17">
                <img src="./assets/images/teams/img-time-17.png">
            </div>
        </div>
        <div class="content-select-animal" onclick="selecionarAnimal('CEARÁ')">
            <div class="img-select-animal keyboard-group key-group-18" data-selected-time="0" data-bicho-grupo="18">
                <img src="./assets/images/teams/img-time-18.png">
            </div>
        </div>
        <div class="content-select-animal" onclick="selecionarAnimal('BAYERN DE MUNIQUE')">
            <div class="img-select-animal keyboard-group key-group-19" data-selected-time="0" data-bicho-grupo="19">
                <img src="./assets/images/teams/img-time-19.png">
            </div>
        </div>
        <div class="content-select-animal" onclick="selecionarAnimal('JUVENTUS')">
            <div class="img-select-animal keyboard-group key-group-20" data-selected-time="0" data-bicho-grupo="20">
                <img src="./assets/images/teams/img-time-20.png">
            </div>
        </div>
        <div class="content-select-animal" onclick="selecionarAnimal('PSG')">
            <div class="img-select-animal keyboard-group key-group-21" data-selected-time="0" data-bicho-grupo="21">
                <img src="./assets/images/teams/img-time-21.png">
            </div>
        </div>
        <div class="content-select-animal" onclick="selecionarAnimal('BARCELONA')">
            <div class="img-select-animal keyboard-group key-group-22" data-selected-time="0" data-bicho-grupo="22">
                <img src="./assets/images/teams/img-time-22.png">
            </div>
        </div>
        <div class="content-select-animal" onclick="selecionarAnimal('LIVERPOOL')">
            <div class="img-select-animal keyboard-group key-group-23" data-selected-time="0" data-bicho-grupo="23">
                <img src="./assets/images/teams/img-time-23.png">
            </div>
        </div>
        <div class="content-select-animal" onclick="selecionarAnimal('REAL MADRID')">
            <div class="img-select-animal keyboard-group key-group-24" data-selected-time="0" data-bicho-grupo="24">
                <img src="./assets/images/teams/img-time-24.png">
            </div>
        </div>
        <div class="content-select-animal" onclick="selecionarAnimal('MANCHESTER CITY')">
            <div class="img-select-animal keyboard-group key-group-25" data-selected-time="0" data-bicho-grupo="25">
                <img src="./assets/images/teams/img-time-25.png">
            </div>
        </div>
    </div>
    <div class="next-step-desktop">
        <div class="next-step" style="display: none;">
            <button class="btn-next" data-nextstep=".container-lotteries" disabled="">Próximo</button>
        </div>
    </div>
</article>


  <br>

    <div class="header-groups header-games" id="select" style="display: none">
        <h1 class="title">Time escolhido <span id="selectAnimal">Time</span></h1>
        <h2 class="subtitle">Valor: <span id="valorAposta"></span></h2>
    </div>
<div class="container" style="
    max-width: 1440px;
    margin-inline: auto;
    display: flex;
    justify-content: center;
    align-items: center;
    margin-top: 15px;
">

  <br>
<div class="wheel" style="display: none" id="roleta">
  <div class="wheel-inner">
    <div class="wheel-item two">
      <span class="text"><img width="35" height="35" src="assets/images/teams/img-time-2.png"></span>
      <span class="team-name">Bahia</span>
    </div>
    <div class="wheel-item three">
      <span class="text"><img width="35" height="35" src="assets/images/teams/img-time-3.png"></span>
      <span class="team-name">Atlético</span>
    </div>
    <div class="wheel-item four">
      <span class="text"><img width="35" height="35" src="assets/images/teams/img-time-4.png"></span>
      <span class="team-name">Goiás</span>
    </div>
    <div class="wheel-item five">
      <span class="text"><img width="35" height="35" src="assets/images/teams/img-time-5.png"></span>
      <span class="team-name">Coritiba</span>
    </div>
    <div class="wheel-item six">
      <span class="text"><img width="35" height="35" src="assets/images/teams/img-time-6.png"></span>
      <span class="team-name">Vasco</span>
    </div>
    <div class="wheel-item one">
      <span class="text"><img width="35" height="35" src="assets/images/teams/img-time-1.png"></span>
      <span class="team-name">Grêmio</span>
    </div>
    <div class="wheel-item seven">
      <span class="text"><img width="35" height="35" src="assets/images/teams/img-time-7.png"></span>
      <span class="team-name">Botafogo</span>
    </div>
    <div class="wheel-item eight">
      <span class="text"><img width="35" height="35" src="assets/images/teams/img-time-8.png"></span>
      <span class="team-name">Flamengo</span>
    </div>
    <div class="wheel-item nine">
      <span class="text"><img width="35" height="35" src="assets/images/teams/img-time-9.png"></span>
      <span class="team-name">Santos</span>
    </div>
    <div class="wheel-item ten">
      <span class="text"><img width="35" height="35" src="assets/images/teams/img-time-10.png"></span>
      <span class="team-name">Fortaleza</span>
    </div>
    <div class="wheel-item eleven">
      <span class="text"><img width="35" height="35" src="assets/images/teams/img-time-11.png"></span>
      <span class="team-name">Cruzeiro</span>
    </div>
    <div class="wheel-item twelve">
      <span class="text"><img width="35" height="35" src="assets/images/teams/img-time-12.png"></span>
      <span class="team-name">Athletico</span>
    </div>
    <div class="wheel-item thirteen">
      <span class="text"><img width="35" height="35" src="assets/images/teams/img-time-13.png"></span>
      <span class="team-name">Internacional</span>
    </div>
    <div class="wheel-item fourteen">
      <span class="text"><img width="35" height="35" src="assets/images/teams/img-time-14.png"></span>
      <span class="team-name">Bragantino</span>
    </div>
    <div class="wheel-item fifteen">
      <span class="text"><img width="35" height="35" src="assets/images/teams/img-time-15.png"></span>
      <span class="team-name">Fluminense</span>
    </div>
    <div class="wheel-item sixteen">
      <span class="text"><img width="35" height="35" src="assets/images/teams/img-time-16.png"></span>
      <span class="team-name">Corinthians</span>
    </div>
    <div class="wheel-item seventeen">
      <span class="text"><img width="35" height="35" src="assets/images/teams/img-time-17.png"></span>
      <span class="team-name">Palmeiras</span>
    </div>
    <div class="wheel-item eighteen">
      <span class="text"><img width="35" height="35" src="assets/images/teams/img-time-18.png"></span>
      <span class="team-name">Ceará</span>
    </div>
    <div class="wheel-item nineteen">
      <span class="text"><img width="35" height="35" src="assets/images/teams/img-time-19.png"></span>
      <span class="team-name">Bayern</span>
    </div>
    <div class="wheel-item twenty">
      <span class="text"><img width="35" height="35" src="assets/images/teams/img-time-20.png"></span>
      <span class="team-name">Juventus</span>
    </div>
    <div class="wheel-item twenty-one">
      <span class="text"><img width="35" height="35" src="assets/images/teams/img-time-21.png"></span>
      <span class="team-name">PSG</span>
    </div>
    <div class="wheel-item twenty-two">
      <span class="text"><img width="35" height="35" src="assets/images/teams/img-time-22.png"></span>
      <span class="team-name">Barcelona</span>
    </div>
    <div class="wheel-item twenty-three">
      <span class="text"><img width="35" height="35" src="assets/images/teams/img-time-23.png"></span>
      <span class="team-name">Liverpool</span>
    </div>
    <div class="wheel-item twenty-four">
      <span class="text"><img width="35" height="35" src="assets/images/teams/img-time-24.png"></span>
      <span class="team-name">Real</span>
    </div>
    <div class="wheel-item twenty-five">
      <span class="text"><img width="35" height="35" src="assets/images/teams/img-time-25.png"></span>
      <span class="team-name">City</span>
    </div>

    <style>
      .team-name {
        transform: rotate(-90deg) translateX(-400%);
        color: #000;
        max-width: 46%;
        position: absolute;
        z-index: 200;
        font-size: 10px; /* Ajuste o tamanho da fonte conforme necessário */
        font-family: Helvetica Neue,Helvetica,Arial,sans-serif; 
        text-transform: uppercase;
    font-weight: bold;
      }
      .spin-roleta {
        background-image: url(https://i.imgur.com/ohM7q2e.png);
    background-size: 190px;
    background-position: center;
        width: 113px;
    height: 113px;
      }
    </style>
  </div>

    <button class="spin-roleta" onclick="apostar()"></button>
    <div class="marker">

    </div>
  </div>
  </div>
  <section id="listItemsGame" style="display: none;">
    <div class="container-list-items">
        <div class="container-bets">
            <div class="content-bets"></div>
            <button title="Ver outras apostas" class="btn btn-scroll-bets">
                <i class="fas fa-chevron-right"></i>
            </button>
        </div>
        <div class="content-amount">
            <div class="amount">
                <h2>TOTAL APOSTAS</h2>
                <div class="value-bet">
                    <span>R$</span>
                    <span class="money-total" id="valorBet">1,00</span>
                </div>
            </div>
            <div class="next-step-mobile">
                <div class="next-step">
                    <button class="btn-next" data-nextstep=".container-groups">Próximo</button>
                </div>
            </div>
        </div>
    </div>
</section>
<br>

  <script src="rolettav10.js"></script>