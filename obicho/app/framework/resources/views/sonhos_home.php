<?php $this->extends('dashboard', ['title' => $title]); ?>


<div class="container-dreams">
    <div class="container-responsive content-dreams">
      <div class="search-header-dreams" style="visibility: visible;">
        <h1>O que você sonhou?</h1>
        <h2>Descubra o significado do seu sonho e os palpites</h2>
        <div class="input-group">
          <input type="text" id="inputSearchDreams" placeholder="Digite uma palavra">
          <label for="inputSearchDreams" class="search-result"><i class="fas fa-search"></i></label>
        </div>
        <div class="message-error" style="display: none;"></div>
      </div>
      <div class="result-search-result" style="display: none;">

      </div>
    </div>
  </div>

  <script>
function searchDreamsByWord(word) {
  axios.get(`./api/dreams/search/${word}`)
    .then(response => {
      const data = response.data;
    })
    .catch(error => {
    });
}

function getDreamDetails(title) {
  var loading = `
  <div class="loading-div">
    <i class="fas fa-spinner fa-pulse"></i>
  </div>`;
  $('.result-search-result').show();
  $('.result-search-result').html(loading);

  axios.get(`https://bichomania.bet/api/dreams/word/${title}`)
  .then(response => {
    const data = response.data;
    let imgAnimal;
    switch (data.animal) {
      case "Avestruz":
        imgAnimal = 'img-bicho-1.jpg';
        break;
      case "Águia":
        imgAnimal = 'img-bicho-2.jpg';
        break;
      case "Burro":
        imgAnimal = 'img-bicho-3.jpg';
        break;
      case "Borboleta":
        imgAnimal = 'img-bicho-4.jpg';
        break;
      case "Cachorro":
        imgAnimal = 'img-bicho-5.jpg';
        break;
      case "Cabra":
        imgAnimal = 'img-bicho-6.jpg';
        break;
      case "Carneiro":
        imgAnimal = 'img-bicho-7.jpg';
        break;
      case "Camelo":
        imgAnimal = 'img-bicho-8.jpg';
        break;
      case "Cobra":
        imgAnimal = 'img-bicho-9.jpg';
        break;
      case "Coelho":
        imgAnimal = 'img-bicho-10.jpg';
        break;
      case "Cavalo":
        imgAnimal = 'img-bicho-11.jpg';
        break;
      case "Elefante":
        imgAnimal = 'img-bicho-12.jpg';
        break;
      case "Galo":
        imgAnimal = 'img-bicho-13.jpg';
        break;
      case "Gato":
        imgAnimal = 'img-bicho-14.jpg';
        break;
      case "Jacaré":
        imgAnimal = 'img-bicho-15.jpg';
        break;
      case "Leão":
        imgAnimal = 'img-bicho-16.jpg';
        break;
      case "Macaco":
        imgAnimal = 'img-bicho-17.jpg';
        break;
      case "Porco":
        imgAnimal = 'img-bicho-18.jpg';
        break;
      case "Pavão":
        imgAnimal = 'img-bicho-19.jpg';
        break;
      case "Peru":
        imgAnimal = 'img-bicho-20.jpg';
        break;
      case "Touro":
        imgAnimal = 'img-bicho-21.jpg';
        break;
      case "Tigre":
        imgAnimal = 'img-bicho-22.jpg';
        break;
      case "Urso":
        imgAnimal = 'img-bicho-23.jpg';
        break;
      case "Veado":
        imgAnimal = 'img-bicho-24.jpg';
        break;
      case "Vaca":
        imgAnimal = 'img-bicho-25.jpg';
        break;
    }
    if (data == '') {
      $('.message-error').show();
      $('.message-error').removeClass('success');
      $('.message-error').html(`Essa palavra não existe ou está incorreta!`);
      setTimeout(() => {
        $('.message-error').fadeOut(250);
      }, 5000);
      $('.result-search-result').hide();
      return;
    }
    $('.search-header-dreams h1').html(`O que você sonhou? Sonhei com ${title}.`);
    $('.message-error').fadeOut(250);
    let meaningItem = `
      <div class="item-meaning">
        <h1>Significado</h1>
        <p>${data.summary}</p>
      </div>
      `;
    let guessItem = `
      <div class="item-guess">
        <h1>Sugestão de palpite</h1>
        <div class="search-guess">
          <div class="result-guess">
            <div class="guess-dreams">
              <div class="item-guess-dreams">
                <div class="modalitie-dream">Grupo</div>
                <hr class="line-dreams">
                <div class="number-dream">${data.group}</div>
              </div>
              <div class="item-guess-dreams">
                <div class="modalitie-dream">Dezena</div>
                <hr class="line-dreams">
                <div class="number-dream">${data.ten}</div>
              </div>
              <div class="item-guess-dreams">
                <div class="modalitie-dream">Centena</div>
                <hr class="line-dreams">
                <div class="number-dream">${data.hundred}</div>
              </div>
              <div class="item-guess-dreams">
                <div class="modalitie-dream">Milhar</div>
                <hr class="line-dreams">
                <div class="number-dream">${data.thousand}</div>
              </div>
            </div>
          </div>
          <div class="result-guess-img">
            <img src="./assets/images/animals/${imgAnimal}" alt="">
            <span>${data.animal}</span>
          </div>
        </div>
      </div>
      `;

    $('.result-search-result').html(meaningItem + guessItem);
  })
    .catch(error => {
      $('.result-search-result').hide();
      $('.message-error').show();
      $('.message-error').removeClass('success');
      $('.message-error').html(error);
      setTimeout(() => {
        $('.message-error').fadeOut(250);
      }, 10000);
    });
}

$('#inputSearchDreams').on('keyup', function () {
  const searchTerm = $(this).val();

  if (searchTerm.length >= 3) {
    searchDreamsByWord(searchTerm);
  }
});
$(document).on('click', '.search-result', function () {
  const title = $("#inputSearchDreams").val();
  getDreamDetails(title);
});

function handleEnterKeyPress(event) {
  if (event.keyCode === 13) {
    const title = $("#inputSearchDreams").val();
    getDreamDetails(title);
  }
}

$("#inputSearchDreams").on("keyup", handleEnterKeyPress);
  </script>