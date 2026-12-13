<?php $this->extends('dashboard', ['title' => $title]); ?>
<style>
.item-nav-result {
    margin: 20px 30px!important;
    min-width: 150px!important;
    text-align: start!important;
    color: #000 !important;
    opacity: .6!important;
}
.nav-results-desktop {
    display: flex!important;
    flex-direction: column!important;
    background: #ffffff !important;
    border-radius: 20px 0 0 20px!important;
    padding: 15px 0!important;
    color: black;
}
.table-body-results .row-table-results {
    border-bottom: 1px solid rgb(111 108 153 / 20%)!important;
    padding: 15px 0!important;
    color: black;
}
.area-results {
    width: 100%!important;
    background: #ffffff!important;
    border-radius: 0 20px 20px 0!important;
    padding: 20px 15px!important;
    overflow-x: auto!important;
}
.results-mobile-guesses .row-results span:first-child {
    width: 40px!important;
    height: 40px!important;
    display: flex!important;
    align-items: center!important;
    justify-content: center!important;
    background: #FDD880!important;
    border-radius: 100px!important;
    color: #fff!important;
}
</style>
<section id="resultados" class="container-results">
   <article class="content-results container-responsive" style="visibility: visible;display: flex;align-items: center;justify-content: center;max-width: 1200px;width: 100%;">
      <div class="header-content-results">
        <div class="content-header-results">
          <h1>Resultados</h1>
          <div class="date-result">
            <button class="btn btn-date-result btn-result-back">
              <i class="fas fa-chevron-left"></i>
            </button>
            <span id="dateResult" data-time="1" data-date="0000-00-00"></span>
            <button class="btn btn-date-result btn-result-next d-none">
              <i class="fas fa-chevron-right"></i>
            </button>
          </div>
        </div>
        <div class="content-header-results">
          <span class="span-results">
            <i class="fas fa-chart-pie"></i>
            <h2>Deu no poste</h2>
          </span>
        </div>
      </div>
      <div class="results-desktop">
        <div class="nav-results-desktop">
          <!-- LOTERIAS -->
        </div>
        <div class="area-results">
          <div class="table-results">
            <div class="table-head-results">
              <div class="row-table-results">
                <span class="item-table-results">HORÁRIO</span>
                <span class="item-table-results">
                  <h1>1°</h1>
                </span>
                <span class="item-table-results">
                  <h1>2°</h1>
                </span>
                <span class="item-table-results">
                  <h1>3°</h1>
                </span>
                <span class="item-table-results">
                  <h1>4°</h1>
                </span>
                <span class="item-table-results">
                  <h1>5°</h1>
                </span>
                <span class="item-table-results">
                  <h1>6°</h1>
                </span>
                <span class="item-table-results">
                  <h1>7°</h1>
                </span>
              </div>
            </div>
            <div class="table-body-results">

            </div>
          </div>
        </div>

      </div>

      <div class="results-mobile">
        <div class="header-mobile-results">
          <div class="nav-results-mobile">
          </div>
        </div>

        <div class="area-results-mobile">

        </div>
      </div>
    </article>
  </section>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/luxon/3.3.0/luxon.min.js"
    integrity="sha512-KKbQg5o92MwtJKR9sfm/HkREzfyzNMiKPIQ7i7SZOxwEdiNCm4Svayn2DBq7MKEdrqPJUOSIpy1v6PpFlCQ0YA=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/axios/1.4.0/axios.min.js"
    integrity="sha512-uMtXmF28A2Ab/JJO2t/vYhlaa/3ahUOgj1Zf27M5rOo8/+fcTUVH0/E0ll68njmjrLqOBjXM3V9NiPFL5ywWPQ=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script>
  	
  const dataHojeSaoPaulo = luxon.DateTime.now().setZone('America/Sao_Paulo');
  const formato1 = dataHojeSaoPaulo.toFormat('yyyy-MM-dd');
  const formato2 = dataHojeSaoPaulo.toFormat('dd/MM/yyyy');
  const dataOntemSaoPaulo = dataHojeSaoPaulo.minus({
    days: 1
  });
  const formatoOntem1 = dataOntemSaoPaulo.toFormat('yyyy-MM-dd');
  const formatoOntem2 = dataOntemSaoPaulo.toFormat('dd/MM/yyyy');

  	$.ajax({
  url: 'api/game/groupslottery',
  method: 'GET',
  success: function(data) {  
      let selectLotterie = ``;
      for (let i = 0; i < data.length; i++) {
        let isActive = i === 0 ? ' active' : '';
        if (![7, 10, 11].includes(Number(data[i].campo_grupo_loteria_ident))) {
          selectLotterie += `
          <button data-group-ident="${
            data[i].campo_grupo_loteria_ident
          }" class="item-nav-result${isActive}">
            ${data[i].campo_nome_grupo_loteria.split('-')[1]}
          </button>`;
        }
      }

      $('.nav-results-desktop').append(selectLotterie);
      $('.nav-results-mobile').append(selectLotterie);

      $('#dateResult').text(formato2);
      $('#dateResult').data('date', formato1);
      $('#dateResult').data('time', 1);
      searchResults(formato1, 12);
  },
  error: function() {
    alert('Ocorreu algum erro ao buscar grupo de loterias!');
  }
});

$('.content-results').on('click', '.item-nav-result', function() {
  const grupoIdentSearch = $(this).data('group-ident');
  const dateSearch = $('#dateResult').data('date');
  searchResults(dateSearch, grupoIdentSearch);
});


  $('.date-result').on('click', '.btn-date-result', function () {
    const time = Number($('#dateResult').data('time'));
    if (time === 1) {
      // valores de hoje
      $('#dateResult').data('time', 0);
      $('#dateResult').text(formatoOntem2);
      $('#dateResult').data('date', formatoOntem1);
      $(this).hide();
      $('.btn-result-next').show();
    } else {
      // valores de ontem
      $('#dateResult').text(formato2);
      $('#dateResult').data('date', formato1);
      $('#dateResult').data('time', 1);
      $(this).hide();
      $('.btn-result-back').show();
    }
    const grupoIdentSearch = $('.nav-results-desktop')
      .find('.active')
      .data('group-ident');
    const dateSearch = $('#dateResult').data('date');
    searchResults(dateSearch, grupoIdentSearch);
  });

function searchResults(date, groupLotteryIdent) {
  $('.table-results, .area-results-mobile').html(`
    <div class="loading-div">
      <i class="fas fa-spinner fa-pulse"></i>
    </div>`);

  $.ajax({
    url: `api/game/results/${date}/${groupLotteryIdent}`,
    method: 'GET',
    success: function(data) {
      let htmlResults = '';
      let htmlResultsMobile = '';

      if (data.length > 0) {
        for (let i = 0; i < data.length; i++) {
            htmlResults += `<div class="row-table-results">
                  <span class="item-table-results">${data[i].campo_loteria_descricao}</span>
                  <span class="item-table-results">${data[i].campo_resultado_primeira_colocacao} - ${data[i].campo_resultado_primeiro_grupo}</span>
                  <span class="item-table-results">${data[i].campo_resultado_segunda_colocacao} - ${data[i].campo_resultado_segundo_grupo}</span>
                  <span class="item-table-results">${data[i].campo_resultado_terceira_colocacao} - ${data[i].campo_resultado_terceiro_grupo}</span>
                  <span class="item-table-results">${data[i].campo_resultado_quarta_colocacao} - ${data[i].campo_resultado_quarto_grupo}</span>
                  <span class="item-table-results">${data[i].campo_resultado_quinta_colocacao} - ${data[i].campo_resultado_quinto_grupo}</span>
                  <span class="item-table-results">${data[i].campo_resultado_sexta_colocacao} - ${data[i].campo_resultado_sexto_grupo}</span>
                  <span class="item-table-results">${data[i].campo_resultado_setima_colocacao} - ${data[i].campo_resultado_setimo_grupo}</span>
                </div>`;
            htmlResultsMobile += `<div class="item-results-mobile">
                <div class="results-img">
                  <h1 class="lot-ident">${data[i].campo_loteria_descricao}</h1>
                  <img src="./assets/images/animals/img-bicho-${data[i].campo_resultado_primeiro_grupo}.jpg" alt="">
                </div>
                <div class="results-mobile-guesses">
                  <div class="row-results">
                    <span class="active">1°</span>
                    <span>${data[i].campo_resultado_primeira_colocacao} - ${data[i].campo_resultado_primeiro_grupo}</span>
                  </div>
                  <div class="row-results">
                    <span>2°</span>
                    <span>${data[i].campo_resultado_segunda_colocacao} - ${data[i].campo_resultado_segundo_grupo}</span>
                  </div>
                  <div class="row-results">
                    <span>3°</span>
                    <span>${data[i].campo_resultado_terceira_colocacao} - ${data[i].campo_resultado_terceiro_grupo}</span>
                  </div>
                  <div class="row-results">
                    <span>4°</span>
                    <span>${data[i].campo_resultado_quarta_colocacao} - ${data[i].campo_resultado_quarto_grupo}</span>
                  </div>
                  <div class="row-results">
                    <span>5°</span>
                    <span>${data[i].campo_resultado_quinta_colocacao} - ${data[i].campo_resultado_quinto_grupo}</span>
                  </div>
                  <div class="row-results">
                    <span>6°</span>
                    <span>${data[i].campo_resultado_sexta_colocacao} - ${data[i].campo_resultado_sexto_grupo}</span>
                  </div>
                  <div class="row-results">
                    <span>7°</span>
                    <span>${data[i].campo_resultado_setima_colocacao} - ${data[i].campo_resultado_setimo_grupo}</span>
                  </div>
                </div>
              </div>`;
        }
          // HEADER
          $('.table-head-results').show(200);
          // BODY RESULTS
          $('.table-results').html(`
            <div class="table-head-results" style="">
              <div class="row-table-results">
                <span class="item-table-results">HORÁRIO</span>
                <span class="item-table-results">
                  <h1>1°</h1>
                </span>
                <span class="item-table-results">
                  <h1>2°</h1>
                </span>
                <span class="item-table-results">
                  <h1>3°</h1>
                </span>
                <span class="item-table-results">
                  <h1>4°</h1>
                </span>
                <span class="item-table-results">
                  <h1>5°</h1>
                </span>
                <span class="item-table-results">
                  <h1>6°</h1>
                </span>
                <span class="item-table-results">
                  <h1>7°</h1>
                </span>
              </div>
            </div>
            <div class="table-body-results">${htmlResults}</div>`);
          $('.area-results-mobile').html(htmlResultsMobile);
          // REMOVE LOADING
          $('.table-results').children('.empty-result').remove();
          $('.table-results').children('.loading-div').remove();
      } else {
        let selectedLot = $('.item-nav-result.active').eq(0).text();
        $('.table-results').children('.loading-div').remove();
        $('.table-results').html(`
          <div class="empty-result">
            <h1>Ainda não temos resultados para <strong>${selectedLot}</strong> 😥 <br> Mas estamos sempre atualizando, fique atento!</h1>
          </div>`);
        $('.area-results-mobile').html(`
          <div class="empty-result">
            <h1>Ainda não temos resultados para <strong>${selectedLot}</strong> 😥 <br> Mas estamos sempre atualizando, fique atento!</h1>
          </div>`);
      }
    },
    error: function() {
      alert('Ocorreu algum erro ao buscar resultados!');
    }
  });
}


  $(document).on('click', '.item-nav-result', function () {
    $('.item-nav-result').removeClass('active');
    $(this).addClass('active');
  });
  </script>