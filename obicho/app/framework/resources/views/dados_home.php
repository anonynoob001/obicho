<?php $this->extends('dashboard', ['title' => $title]); ?>
<style>
.img-select-animal > img {
    opacity: 0.6;
    width: 25%;
    height: 100%;
    border-radius: 8px;
    position: relative;
    object-fit: cover;
    object-position: center;
}
.content-select-animal {
    height: 110px;
    width: calc(100% / 6 - 10px);
    margin: 5px;
}
.img-select-animal {
    width: 100%;
    height: 100%;
    cursor: pointer;
    position: relative;
    transition: all 0.2s;
    border-radius: 10px;
    background-color: #000;
    overflow: hidden;
    background-image: url(https://i0.wp.com/maquinadoesporte.com.br/wp-content/uploads/2023/03/neo_quimica_arena.jpg?fit=1248%2C598&ssl=1);
    background-size: cover;
}


.content-select-animal {
    width: calc(100% / 3 - 5px) !important;
}
@media (max-width: 767px) {
.content-select-animal {
    height: 80px !important;
    width: calc(100% / 3 - 5px) !important;
    margin: 2px !important;
}
.dice {
    width: 110px;
    height: 110px;
    position: relative;
    margin: 7px;
    border-radius: 10px;
    box-shadow: 0 0 10px rgb(0 0 0);
}
.dice img {
    width: 100px !important;
    height: 100px !important;
}
}
.dice {
  box-shadow: 0 0 10px rgb(0 0 0) !important;
}
main {
background-image: url(https://i.imgur.com/wOXqx4r.jpg);
  background-size: cover;
}
</style>
  <article class="container-groups" style="" id="animais">
    <div class="header-groups header-games">
        <h1 class="title">Escolha um <span>Time</span></h1>
        <h2 class="subtitle">E o valor que deseja apostar</h2>
    </div>
    <div class="item-purchase value-bet" id="vv">
                <label for="valueBet">R$</label>
                <input type="tel" placeholder="00,00" id="valueBet" value="1,00">
            </div>
    <div class="container-select-animal">
      <div class="content-select-animal" onclick="selecionarAnimal('São Paulo')">
        <div class="img-select-animal keyboard-group key-group-1" data-selected-time="0" data-bicho-grupo="1">
        <img src="./assets/images/times/saopaulo.png">
        <p class="number">1</p>
        <p class="title">São Paulo</p>
          </div>
      </div>
      <div class="content-select-animal" onclick="selecionarAnimal('Vasco')">
        <div class="img-select-animal keyboard-group key-group-2" data-selected-time="0" data-bicho-grupo="2">
        <img src="./assets/images/times/vasco.png">
        <p class="number">2</p>
        <p class="title">Vasco</p>
          </div>
      </div>
      <div class="content-select-animal" onclick="selecionarAnimal('Corithians')">
        <div class="img-select-animal keyboard-group key-group-3" data-selected-time="0" data-bicho-grupo="3">
        <img src="./assets/images/times/corithians.png">
        <p class="number">3</p>
        <p class="title">Corithians</p>
          </div>
      </div>
      <div class="content-select-animal" onclick="selecionarAnimal('Palmeiras')">
        <div class="img-select-animal keyboard-group key-group-4" data-selected-time="0" data-bicho-grupo="4">
        <img src="./assets/images/times/palmeiras.png">
        <p class="number">4</p>
        <p class="title">Palmeiras</p>
          </div>
      </div>
      <div class="content-select-animal" onclick="selecionarAnimal('Flamengo')">
        <div class="img-select-animal keyboard-group key-group-5" data-selected-time="0" data-bicho-grupo="5">
        <img src="./assets/images/times/flamengo.png">
        <p class="number">5</p>
        <p class="title">Flamengo</p>
          </div>
      </div>
      <div class="content-select-animal" onclick="selecionarAnimal('Botafogo')">
        <div class="img-select-animal keyboard-group key-group-6" data-selected-time="0" data-bicho-grupo="6">
        <img src="./assets/images/times/Botafogo.png">
        <p class="number">6</p>
        <p class="title">Botafogo</p>
          </div>
      </div></div>

      <center>

            <button class="btn-next" id="ir" style="display: none" onclick="roleta()">Próximo</button>
      </center>
</article>

  <br>

    <div class="header-groups" id="select" style="display: none">
        <h1 class="title">Time escolhido <span id="selectAnimal">Animal</span></h1>
        <h2 class="subtitle text-white">Valor: <span id="valorAposta"></span></h2>
        <h2 class="subtitle text-white">Possível  Lucro: <span id="valorLucro">Ate 6x Valor da aposta</span></h2>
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
<center>
  <div id="dados" style="display: none">
<br>
  <div class="dice-container"></div><br>
  <button onclick="apostar()" type="button" class="py-1 px-4 text-sm rounded text-black font-sm bg-green-800">Sortear</button>
</center>
  </div>
  <section id="listItemsGame" style="display: none;">
    <div class="container-list-items">
        <div class="container-bets">
            <div class="content-bets"></div>
        </div>
        <div class="content-amount">
            <div class="amount">
                <h2>TOTAL APOSTAS</h2>
                <div class="value-bet">
                    <span>R$</span>
                    <span class="money-total" id="valorBet">1,00</span>
                </div>
            </div>
        </div>
    </div>
</section>
<br>
  <script src="dicev54.js"></script>
